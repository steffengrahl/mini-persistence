# Mini Persistence

[![MIT-Lizenz](https://img.shields.io/badge/License-MIT-green.svg)](https://choosealicense.com/licenses/mit/)
![PHP >=8.3](https://img.shields.io/badge/PHP-%3E%3D8.3-777BB4?logo=php&logoColor=white)

Mini Persistence ist eine kleine PHP-Bibliothek, die dabei hilft, Datenbankzeilen als PHP-Objekte einzulesen. Sie verwendet PDO, die integrierte Datenbankschnittstelle von PHP, und Composer für Installation und Autoloading.

Sie ist ein leichtgewichtiger Repository-Helfer, kein vollständiger ORM: Sie erstellt weder Tabellen noch implementiert sie konkrete Insert-, Update- und Delete-Operationen. Das Datenbankschema wird separat erstellt und gepflegt. Konkrete Repositories stellen die Implementierungen der abstrakten Methoden `insert()` und `update()` bereit, und `save()` leitet Entities abhängig davon, ob sie eine ID haben, an eine dieser Methoden weiter.

Ein funktionsfähiges Beispiel findet sich im Repository [mini-persistence-demo](https://github.com/steffengrahl/mini-persistence-demo).

[English](README.md)

## Inhaltsverzeichnis

- [Voraussetzungen](#voraussetzungen)
- [Installation](#installation)
- [Verwendung/Beispiele](#verwendungbeispiele)
  - [SQLite](#sqlite)
  - [MariaDB](#mariadb)
  - [MySQL](#mysql)
  - [PostgreSQL](#postgresql)
- [Dokumentation](#dokumentation)
- [Mitwirken](#mitwirken)
- [Lizenz](#lizenz)

## Voraussetzungen

- PHP 8.3 oder neuer (8.x): führt den Bibliothekscode aus.
- [Composer](https://getcomposer.org/download/): installiert Abhängigkeiten und lädt sie automatisch.
- [PHP PDO](https://www.php.net/manual/en/pdo.connections.php): stellt eine Verbindung zur Datenbank her.

## Installation

Den folgenden Befehl im Projektverzeichnis ausführen:

```bash
composer require steffengrahl/mini-persistence
```

Anschließend den Autoloader von Composer im PHP-Skript laden:

```php
require __DIR__ . '/vendor/autoload.php';
```

## Verwendung/Beispiele

Jedes der folgenden Beispiele besteht aus drei Teilen: eine PDO-Verbindung und ein Repository in der `bootstrap.php` der Anwendung erstellen, die Entity und das Repository in zwei separaten Dateien definieren und anschließend das Repository im PHP-Code verwenden. Die Verbindung einmal pro Anwendungslauf erstellen und für Abfragen und andere Repositories wiederverwenden; nicht für jede Abfrage eine neue Verbindung öffnen. Den passenden PDO-Treiber installieren (`pdo_sqlite` für SQLite, `pdo_mysql` für MariaDB und MySQL oder `pdo_pgsql` für PostgreSQL).

Im Konstruktor des Repositories übergibt `MyRecord::class` den Namen der Entity-Klasse an `BaseRepository`. Dieser Klassenname teilt PDO mit, welche PHP-Klasse für jede Datenbankzeile erstellt werden soll. Die Syntax `::class` vermeidet es, den Klassennamen als String fest zu kodieren, und aktualisiert ihn automatisch, wenn die Klasse umbenannt oder verschoben wird.

Die Primärschlüsselspalte muss `id` heißen; eigene Primärschlüsselnamen werden derzeit nicht unterstützt. `EntityTrait` stellt die private, nullable Property `$id` sowie die Methoden `getId()` und `setId()` bereit.

Die Quotierung von Bezeichnern wird anhand der PDO-Verbindung automatisch ausgewählt: MySQL und MariaDB verwenden Backticks, SQLite und PostgreSQL hingegen standardmäßige doppelte Anführungszeichen. Um die Vorgabe zu überschreiben, kann dem Repository-Konstruktor ein `IdentifierQuoter` übergeben werden.

Mini Persistence verwendet `SELECT *`, sodass `PDO::FETCH_CLASS` jede Tabellenspalte direkt in die Entity lädt. Für jede Spalte eine Property mit demselben Namen deklarieren, auch wenn auf sie nicht über einen Getter zugegriffen wird; nicht deklarierte Properties können unter PHP 8.2 und neuer Deprecation-Warnungen verursachen. PDO ruft beim Laden von Zeilen die Setter der Entity nicht auf.

### SQLite

#### 1. Verbindung herstellen und Repository erstellen

Die Einrichtung der Verbindung in `bootstrap.php` ablegen und diese Datei einmal an der Stelle der Anwendung einbinden, die Datenbankzugriff benötigt:

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/MyRecord.php';
require_once __DIR__ . '/src/MyRecordRepository.php';

$pdo = new \PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

$repository = new MyRecordRepository($pdo);
```

#### 2. Dateien für Entity und Repository erstellen

Dies sind zwei verschiedene Dateien. Die Entity implementiert `EntityInterface` und verwendet `EntityTrait`; ihre privaten, typisierten Properties sollten jeder Spalte der Tabelle entsprechen.

`src/MyRecord.php`:

```php
<?php

use MiniPersistence\EntityInterface;
use MiniPersistence\EntityTrait;

final class MyRecord implements EntityInterface
{
    use EntityTrait;

    private string $name;
    private string $status;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}
```

`src/MyRecordRepository.php`:

```php
<?php

use MiniPersistence\BaseRepository;
use MiniPersistence\EntityInterface;

final class MyRecordRepository extends BaseRepository
{
    protected string $tableName = 'my_table_name';

    public function __construct(\PDO $pdo)
    {
        parent::__construct($pdo, MyRecord::class);
    }

    protected function insert(EntityInterface $entity): void
    {
        // Insert the entity and assign the generated primary key using setId().
        // $entity->setId($this->pdo->lastInsertId());
    }

    protected function update(EntityInterface $entity): void
    {
        // Update the existing database row.
    }
}
```

`my_table_name`, `name` und `status` sind Platzhalter: Diese durch Namen aus dem eigenen Schema ersetzen.

Jedes konkrete Repository muss `insert()` und `update()` implementieren. `save()` ruft `insert()` auf, wenn `getId()` `null` zurückgibt, und andernfalls `update()`; `insert()` sollte die generierte ID an der Entity setzen.

#### 3. Datensätze suchen

```php
<?php

// Find one row by its primary-key value.
$record = $repository->find(42);

// Find one row by a property value.
$record = $repository->findOneBy(['name' => 'Ada']);

// Find all rows matching the criteria as a list.
$records = $repository->findBy(['status' => 'active']);

foreach ($records as $record) {
    echo $record->getName() . PHP_EOL;
}
```

`find()` und `findOneBy()` geben jeweils eine Entity oder `null` zurück. `findBy()` gibt immer eine Liste von Entities zurück: eine leere Liste, wenn es keine Treffer gibt, oder eine Liste mit jeder passenden Entity.

### MariaDB

#### 1. Verbindung herstellen und Repository erstellen

Den Treiber `pdo_mysql` verwenden. Die Verbindungsdaten durch den eigenen MariaDB-Host, die Datenbank und die Zugangsdaten ersetzen; echte Passwörter nicht in der Versionsverwaltung speichern. Diese PDO-Verbindung einmal in `bootstrap.php` erstellen und wiederverwenden.

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/MyRecord.php';
require_once __DIR__ . '/src/MyRecordRepository.php';

$pdo = new \PDO(
    'mysql:host=127.0.0.1;port=3306;dbname=your_database;charset=utf8mb4',
    'your_username',
    'your_password'
);
$pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

$repository = new MyRecordRepository($pdo);
```

#### 2. Dateien für Entity und Repository erstellen

Diese beiden separaten Dateien sind für MariaDB und MySQL identisch; sie verwenden `BaseRepository` aus diesem Paket.

`src/MyRecord.php`:

```php
<?php

use MiniPersistence\EntityInterface;
use MiniPersistence\EntityTrait;

final class MyRecord implements EntityInterface
{
    use EntityTrait;

    private string $name;
    private string $status;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}
```

`src/MyRecordRepository.php`:

```php
<?php

use MiniPersistence\BaseRepository;
use MiniPersistence\EntityInterface;
final class MyRecordRepository extends BaseRepository
{
    protected string $tableName = 'my_table_name';

    public function __construct(\PDO $pdo)
    {
        parent::__construct($pdo, MyRecord::class);
    }

    protected function insert(EntityInterface $entity): void
    {
        // Insert the entity and assign the generated primary key using setId().
        // $entity->setId($this->pdo->lastInsertId());
    }

    protected function update(EntityInterface $entity): void
    {
        // Update the existing database row.
    }
}
```

Die Beispielnamen für Tabelle und Properties durch die entsprechenden Namen in der eigenen Datenbank ersetzen.

#### 3. Datensätze suchen

```php
<?php

$record = $repository->find(42);
$record = $repository->findOneBy(['name' => 'Ada']);

$records = $repository->findBy(['status' => 'active']);

foreach ($records as $record) {
    echo $record->getName() . PHP_EOL;
}
```

Die erste Suche verwendet die Primärschlüsselspalte `id`, die zweite sucht nach einer passenden Property und die dritte liefert alle passenden Zeilen als Liste.

### MySQL

#### 1. Verbindung herstellen und Repository erstellen

Den Treiber `pdo_mysql` und die eigenen MySQL-Verbindungsdaten verwenden. Die PDO-Verbindung einmal in `bootstrap.php` erstellen und mit dem Repository teilen, statt für jede Abfrage eine neue Verbindung herzustellen. Echte Zugangsdaten nicht in der Versionsverwaltung speichern.

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/MyRecord.php';
require_once __DIR__ . '/src/MyRecordRepository.php';

$pdo = new \PDO(
    'mysql:host=127.0.0.1;port=3306;dbname=your_database;charset=utf8mb4',
    'your_username',
    'your_password'
);
$pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

$repository = new MyRecordRepository($pdo);
```

#### 2. Dateien für Entity und Repository erstellen

Dies sind zwei separate PHP-Dateien; dieselben Definitionen funktionieren für MySQL und MariaDB.

`src/MyRecord.php`:

```php
<?php

use MiniPersistence\EntityInterface;
use MiniPersistence\EntityTrait;

final class MyRecord implements EntityInterface
{
    use EntityTrait;

    private string $name;
    private string $status;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}
```

`src/MyRecordRepository.php`:

```php
<?php

use MiniPersistence\BaseRepository;
use MiniPersistence\EntityInterface;
final class MyRecordRepository extends BaseRepository
{
    protected string $tableName = 'my_table_name';

    public function __construct(\PDO $pdo)
    {
        parent::__construct($pdo, MyRecord::class);
    }

    protected function insert(EntityInterface $entity): void
    {
        // Insert the entity and assign the generated primary key using setId().
        // $entity->setId($this->pdo->lastInsertId());
    }

    protected function update(EntityInterface $entity): void
    {
        // Update the existing database row.
    }
}
```

Die Platzhalter durch die tatsächlichen Namen des eigenen Schemas ersetzen.

#### 3. Datensätze suchen

```php
<?php

$record = $repository->find(42);
$record = $repository->findOneBy(['name' => 'Ada']);

$records = $repository->findBy(['status' => 'active']);

foreach ($records as $record) {
    echo $record->getName() . PHP_EOL;
}
```

Die erste Suche verwendet die Primärschlüsselspalte `id`, die zweite sucht nach einer passenden Property und die dritte liefert alle passenden Zeilen als Liste.

### PostgreSQL

#### 1. Verbindung herstellen und Repository erstellen

Den Treiber `pdo_pgsql` und die eigenen PostgreSQL-Verbindungsdaten verwenden. Die PDO-Verbindung einmal in `bootstrap.php` erstellen und mit dem Repository teilen, statt für jede Abfrage eine neue Verbindung herzustellen. Echte Zugangsdaten nicht in der Versionsverwaltung speichern.

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/MyRecord.php';
require_once __DIR__ . '/src/MyRecordRepository.php';

$pdo = new \PDO(
    'pgsql:host=127.0.0.1;port=5432;dbname=your_database',
    'your_username',
    'your_password'
);
$pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

$repository = new MyRecordRepository($pdo);
```

#### 2. Dateien für Entity und Repository erstellen

Dies sind zwei separate PHP-Dateien. PostgreSQL verwendet die standardmäßige Quotierung von Bezeichnern mit doppelten Anführungszeichen, die anhand des PDO-Treibers `pgsql` automatisch ausgewählt wird.

`src/MyRecord.php`:

```php
<?php

use MiniPersistence\EntityInterface;
use MiniPersistence\EntityTrait;

final class MyRecord implements EntityInterface
{
    use EntityTrait;

    private string $name;
    private string $status;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }
}
```

`src/MyRecordRepository.php`:

```php
<?php

use MiniPersistence\BaseRepository;
use MiniPersistence\EntityInterface;

final class MyRecordRepository extends BaseRepository
{
    protected string $tableName = 'my_table_name';

    public function __construct(\PDO $pdo)
    {
        parent::__construct($pdo, MyRecord::class);
    }

    protected function insert(EntityInterface $entity): void
    {
        // Insert the entity and assign the generated primary key using setId().
    }

    protected function update(EntityInterface $entity): void
    {
        // Update the existing database row.
    }
}
```

Die Platzhalter durch die tatsächlichen Namen des eigenen Schemas ersetzen.

#### 3. Datensätze suchen

```php
<?php

$record = $repository->find(42);
$record = $repository->findOneBy(['name' => 'Ada']);

$records = $repository->findBy(['status' => 'active']);

foreach ($records as $record) {
    echo $record->getName() . PHP_EOL;
}
```

Die erste Suche verwendet die Primärschlüsselspalte `id`, die zweite sucht nach einer passenden Property und die dritte liefert alle passenden Zeilen als Liste.

## Dokumentation

Weitere Informationen findest du in der [Mini-Persistence-Dokumentation](https://steffengrahl.github.io/mini-persistence/de/).

## Mitwirken

Beiträge sind willkommen! Für den Einstieg siehe [CONTRIBUTING.md](CONTRIBUTING.md).

## Lizenz

Dieses Paket ist unter der [MIT-Lizenz](LICENSE) lizenziert.