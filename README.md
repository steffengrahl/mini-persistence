# Mini Persistence

[![MIT License](https://img.shields.io/badge/License-MIT-green.svg)](https://choosealicense.com/licenses/mit/)
![PHP >=8.3](https://img.shields.io/badge/PHP-%3E%3D8.3-777BB4?logo=php&logoColor=white)

Mini Persistence is a small PHP library that helps you read database rows as PHP objects. It uses PDO, PHP's built-in database interface, and Composer for installation and autoloading.

It is a lightweight repository helper, not a full ORM: it does not create your tables or implement concrete insert, update, and delete operations. You create and maintain your database schema separately. Concrete repositories provide the abstract `insert()` and `update()` implementations, and `save()` dispatches entities to one of them based on whether the entity has an ID.

For a working example, see the [mini-persistence-demo](https://github.com/steffengrahl/mini-persistence-demo) repository.

[Deutsch](README.de.md)

## Table of Contents

- [Requirements](#requirements)
- [Installation](#installation)
- [Usage/Examples](#usageexamples)
  - [SQLite](#sqlite)
  - [MariaDB](#mariadb)
  - [MySQL](#mysql)
  - [PostgreSQL](#postgresql)
- [Documentation](#documentation)
- [Contributing](#contributing)
- [License](#license)

## Requirements

- PHP 8.3 or newer (8.x): runs the library code.
- [Composer](https://getcomposer.org/download/): installs and autoloads dependencies.
- [PHP PDO](https://www.php.net/manual/en/pdo.connections.php): connects to your database.

## Installation

Run the following command in your project directory:

```bash
composer require steffengrahl/mini-persistence
```

Then load Composer's autoloader in your PHP script:

```php
require __DIR__ . '/vendor/autoload.php';
```

## Usage/Examples

Each example below has three parts: create one PDO connection and repository in your application's `bootstrap.php`, define the entity and repository in two separate files, then use the repository in your PHP code. Create the connection once per application run and reuse it for queries and other repositories; do not open a new connection for every query. Install the matching PDO driver (`pdo_sqlite` for SQLite, `pdo_mysql` for MariaDB and MySQL, or `pdo_pgsql` for PostgreSQL).

In the repository constructor, `MyRecord::class` gives `BaseRepository` the entity class name. It uses that class name to tell PDO which PHP class to create for each database row. The `::class` syntax avoids hard-coding the class name as a string and updates automatically if you rename or move the class.

The primary-key column must be named `id`; custom primary-key names are not currently supported. `EntityTrait` provides the private nullable `$id` property and the `getId()` and `setId()` methods.

Identifier quoting is selected automatically from the PDO connection: MySQL and MariaDB use backticks, while SQLite and PostgreSQL use standard double quotes. You can pass an `IdentifierQuoter` to the repository constructor to override the default.

Mini Persistence uses `SELECT *`, so `PDO::FETCH_CLASS` loads every table column directly into the entity. Declare a property with the same name for every column, even if you do not access it through a getter; undeclared properties can cause deprecation warnings on PHP 8.2 and newer. PDO does not call the entity's setters when loading rows.

### SQLite

#### 1. Connect and create the repository

Put connection setup in `bootstrap.php` and include it once from the part of your application that needs database access:

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/MyRecord.php';
require_once __DIR__ . '/src/MyRecordRepository.php';

$pdo = new \PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

$repository = new MyRecordRepository($pdo);
```

#### 2. Create the entity and repository files

These are two different files. The entity implements `EntityInterface` and uses `EntityTrait`; its private, typed properties should match every column in the table.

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

`my_table_name`, `name`, and `status` are placeholders: replace them with names from your schema.

Every concrete repository must implement `insert()` and `update()`. `save()` calls `insert()` when `getId()` returns `null`, and calls `update()` otherwise; `insert()` should set the generated ID on the entity.

#### 3. Find records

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

`find()` and `findOneBy()` each return an entity or `null`. `findBy()` always returns a list of entities: an empty list when there are no matches, or a list containing each matching entity.

### MariaDB

#### 1. Connect and create the repository

Use the `pdo_mysql` driver. Replace the connection details with your MariaDB host, database, and credentials; keep real passwords outside source control. Create this PDO connection once in `bootstrap.php` and reuse it.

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

#### 2. Create the entity and repository files

These two separate files are the same for MariaDB and MySQL; they use `BaseRepository` from this package.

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

Replace the example table and property names with the matching names in your database.

#### 3. Find records

```php
<?php

$record = $repository->find(42);
$record = $repository->findOneBy(['name' => 'Ada']);

$records = $repository->findBy(['status' => 'active']);

foreach ($records as $record) {
    echo $record->getName() . PHP_EOL;
}
```

The first lookup uses the `id` primary-key column, the second looks for one matching property, and the third gets all matching rows as a list.

### MySQL

#### 1. Connect and create the repository

Use the `pdo_mysql` driver and your MySQL connection details. Create the PDO connection once in `bootstrap.php`; share it with the repository rather than reconnecting for each query. Keep real credentials out of source control.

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

#### 2. Create the entity and repository files

These are two separate PHP files; the same definitions work for MySQL and MariaDB.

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

Replace the placeholders with your real schema names.

#### 3. Find records

```php
<?php

$record = $repository->find(42);
$record = $repository->findOneBy(['name' => 'Ada']);

$records = $repository->findBy(['status' => 'active']);

foreach ($records as $record) {
    echo $record->getName() . PHP_EOL;
}
```

The first lookup uses the `id` primary-key column, the second looks for one matching property, and the third gets all matching rows as a list.

### PostgreSQL

#### 1. Connect and create the repository

Use the `pdo_pgsql` driver and your PostgreSQL connection details. Create the PDO connection once in `bootstrap.php`; share it with the repository rather than reconnecting for each query. Keep real credentials out of source control.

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

#### 2. Create the entity and repository files

These are two separate PHP files. PostgreSQL uses standard double-quote identifier quoting, selected automatically from the `pgsql` PDO driver.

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

Replace the placeholders with your real schema names.

#### 3. Find records

```php
<?php

$record = $repository->find(42);
$record = $repository->findOneBy(['name' => 'Ada']);

$records = $repository->findBy(['status' => 'active']);

foreach ($records as $record) {
    echo $record->getName() . PHP_EOL;
}
```

The first lookup uses the `id` primary-key column, the second looks for one matching property, and the third gets all matching rows as a list.

## Documentation

For more information, see the [Mini Persistence documentation](https://steffengrahl.github.io/mini-persistence/en/).

## Contributing

Contributions are welcome! See [CONTRIBUTING.md](CONTRIBUTING.md) to get started.

## License

This package is licensed under the [MIT License](LICENSE).
