---
title: Schnellstart
nav_order: 3
parent: Erste Schritte
published: true
---

# Schnellstart

In diesem Beispiel geht es nur um den PHP-Code. Es wird angenommen, dass du Mini Persistence bereits [eingebunden]({{ site.baseurl }}/de/erste-schritte/installation/), eine PDO-Verbindung `$pdo` hergestellt und eine Tabelle `notes` angelegt hast. Die Tabelle hat die Spalten `id`, `title`, `content`, `created_at` und `updated_at`. `id` ist der automatisch vergebene Primärschlüssel: Er kennzeichnet jeden Datenbankeintrag eindeutig. `title` und `content` enthalten Text, `created_at` und `updated_at` Datum und Uhrzeit.

## PHP-Klasse für einen Datenbankeintrag anlegen

Eine [Grundkonzepte > Entität]({{ site.baseurl }}/de/grundkonzepte/entitaeten/) ist ein PHP-Objekt für einen Datenbankeintrag. Wenn Mini Persistence eine Datenbankzeile lädt, ordnet PDO ihre Spalten anhand des Namens den gleichnamigen Eigenschaften zu: Die Spalte `title` landet zum Beispiel in der Eigenschaft `$title`, und `created_at` in `$created_at`. Deshalb müssen die Eigenschaftsnamen zu den Spaltennamen passen. Die Eigenschaften bleiben privat; Getter und Setter bilden den Zugriff für den übrigen Anwendungscode.

`EntityTrait` stellt außerdem die private Eigenschaft `$id` mit `getId()` und `setId()` bereit. Sie entspricht dem Primärschlüssel `id` der Tabelle. Mini Persistence verwendet diesen Schlüssel zum Laden und Aktualisieren des richtigen Datenbankeintrags; bei einem neuen Objekt ohne Datenbank-ID wird beim Speichern ein Eintrag eingefügt und die neu vergebene ID übernommen.

Die Datumswerte werden in der Datenbank als Text im Format `YYYY-MM-DD HH:MM:SS` gespeichert. Beim Laden befüllt PDO die Eigenschaften direkt und ruft ihre Setter nicht auf. Darum speichern die privaten Eigenschaften hier zunächst den Text aus der Datenbank; der Getter wandelt ihn in ein `DateTimeImmutable`-Objekt um und der Setter wandelt das Objekt zurück in das Datenbankformat.

```php
<?php

namespace App;

use DateTimeImmutable;
use MiniPersistence\EntityInterface;
use MiniPersistence\EntityTrait;

final class Note implements EntityInterface
{
    use EntityTrait;

    private string $title = '';

    private string $content = '';

    private ?string $created_at = null;

    private ?string $updated_at = null;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->created_at === null ? null : new DateTimeImmutable($this->created_at);
    }

    public function setCreatedAt(?DateTimeImmutable $createdAt): void
    {
        $this->created_at = $createdAt?->format('Y-m-d H:i:s');
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updated_at === null ? null : new DateTimeImmutable($this->updated_at);
    }

    public function setUpdatedAt(?DateTimeImmutable $updatedAt): void
    {
        $this->updated_at = $updatedAt?->format('Y-m-d H:i:s');
    }
}
```

## Tabelle und PHP-Klasse festlegen

Das [Grundkonzepte > Repository]({{ site.baseurl }}/de/grundkonzepte/repositories/) legt die Tabelle und die Entity-Klasse fest. Die drei Suchmethoden kommen von `BaseRepository`. Die Schreibabfragen musst du selbst ergänzen: `insert()` fügt einen Eintrag ein, `update()` ändert einen vorhandenen. Die Zeitpunkte setzt dieses Beispiel beim Einfügen und Aktualisieren auf die aktuelle Zeit.

```php
<?php

namespace App;

use DateTimeImmutable;
use InvalidArgumentException;
use MiniPersistence\BaseRepository;
use MiniPersistence\EntityInterface;
use PDO;

final class NoteRepository extends BaseRepository
{
    public function __construct(private readonly PDO $pdo)
    {
        parent::__construct($pdo, Note::class);
        $this->tableName = 'notes';
    }

    protected function insert(EntityInterface $entity): void
    {
        $note = $this->requireNote($entity);
        $now = new DateTimeImmutable();
        $note->setCreatedAt($now);
        $note->setUpdatedAt($now);

        $statement = $this->pdo->prepare(
            'INSERT INTO notes (title, content, created_at, updated_at) '
            . 'VALUES (:title, :content, :created_at, :updated_at)'
        );
        $statement->execute([
            'title' => $note->getTitle(),
            'content' => $note->getContent(),
            'created_at' => $note->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updated_at' => $note->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ]);

        $note->setId((int) $this->pdo->lastInsertId());
    }

    protected function update(EntityInterface $entity): void
    {
        $note = $this->requireNote($entity);
        $note->setUpdatedAt(new DateTimeImmutable());
        $statement = $this->pdo->prepare(
            'UPDATE notes SET title = :title, content = :content, updated_at = :updated_at '
            . 'WHERE id = :id'
        );
        $statement->execute([
            'id' => $note->getId(),
            'title' => $note->getTitle(),
            'content' => $note->getContent(),
            'updated_at' => $note->getUpdatedAt()?->format('Y-m-d H:i:s'),
        ]);
    }

    public function countByTitle(string $title): int
    {
        $statement = $this->pdo->prepare('SELECT COUNT(*) FROM notes WHERE title = :title');
        $statement->execute(['title' => $title]);

        return (int) $statement->fetchColumn();
    }

    private function requireNote(EntityInterface $entity): Note
    {
        if (!$entity instanceof Note) {
            throw new InvalidArgumentException('This repository can only save notes.');
        }

        return $entity;
    }
}
```

Die Schreibabfragen verwenden benannte Platzhalter wie `:title` und `:id`. Mit `prepare()` bereitest du die SQL-Abfrage vor; die passenden Werte übergibst du anschließend getrennt mit `execute()`. So wird zum Beispiel ein Titel mit Anführungszeichen als Wert behandelt und nicht als Teil des SQL-Befehls. Das schützt vor SQL Injections, bei denen Eingaben die Abfrage verändern sollen. Füge Benutzereingaben deshalb nicht direkt in den SQL-Text ein. Platzhalter können nur Werte ersetzen, keine Tabellen- oder Spaltennamen; diese müssen in der Abfrage feststehen.

## Einträge abfragen

Erzeuge das Repository mit der bereits vorhandenen PDO-Verbindung. `find()` sucht nach der ID. `findOneBy()` sucht nach einfachen Kriterien und gibt höchstens einen Treffer zurück. `findBy()` gibt eine Liste zurück und kann zusätzlich nach Spalten sortieren oder die Anzahl der Ergebnisse begrenzen.

```php
<?php

use App\Note;
use App\NoteRepository;

$notes = new NoteRepository($pdo);

$note = $notes->find(1);
// Prüft, ob kein Note-Objekt gefunden wurde; das ! kehrt die Prüfung um.
if (!$note instanceof Note) {
    http_response_code(404);
    exit('Notiz nicht gefunden.');
}
echo $note->getTitle();

$note = $notes->findOneBy(['title' => 'Einkaufsliste']);
if (!$note instanceof Note) {
    http_response_code(404);
    exit('Notiz nicht gefunden.');
}
echo $note->getContent();

$matchingNotes = $notes->findBy(
    ['title' => 'Einkaufsliste'],
    ['id' => 'ASC'],
    limit: 10
);

foreach ($matchingNotes as $note) {
    if (!$note instanceof Note) {
        http_response_code(500);
        exit('Unerwarteter Datensatztyp.');
    }

    echo $note->getTitle();
}
```

`find()` sucht über den Primärschlüssel `id`; `findOneBy()` und `findBy()` verwenden Kriterien, deren Namen den Spalten entsprechen. Mehrere Kriterien werden mit `AND` verknüpft. `find()` und `findOneBy()` liefern `null`, wenn kein passender Eintrag gefunden wird; prüfe deshalb das Ergebnis, bevor du es verwendest. `findBy()` liefert immer eine Liste, die bei keinem Treffer leer ist. Mit `findBy([])` kannst du alle Einträge der Tabelle laden.

## Eigene Suchmethoden ergänzen

Für Abfragen, die nicht zu den drei allgemeinen Suchmethoden passen, kannst du im Repository eigene Methoden ergänzen. Ein Beispiel ist `countByTitle()`: Die Methode liefert die Anzahl der Einträge mit einem bestimmten Titel, statt die passenden Entities zu laden. Auch hier wird der Suchwert über einen Platzhalter übergeben.

```php
$numberOfNotes = $notes->countByTitle('Einkaufsliste');
echo $numberOfNotes;
```

## Eintrag speichern und später aktualisieren

Beim Speichern berücksichtigt `save()` den Primärschlüssel der Tabelle. Hat eine Entity noch keine ID, gibt es noch keinen zugehörigen Datenbankeintrag: `save()` ruft `insert()` auf. Nach dem Einfügen übernimmt `insert()` die von der Datenbank vergebene Primärschlüssel-ID in die Entity. Wenn du dasselbe Objekt später erneut speicherst, enthält es diese ID; `save()` ruft dann `update()` auf, damit genau der dazugehörige Datensatz geändert wird.

```php
$note = new Note();
$note->setTitle('Einkaufsliste');
$note->setContent('Brot und Äpfel');

$notes->save($note);

$note->setContent('Brot, Äpfel und Milch');
$notes->save($note);
```

Die `INSERT`- und `UPDATE`-Abfragen sowie das Übernehmen der neu vergebenen ID gehören zu deiner Anwendung. Mini Persistence stellt dafür keine fertigen Schreibabfragen bereit.

[Einführung]({{ site.baseurl }}/de/erste-schritte/einfuehrung/) • [Installation]({{ site.baseurl }}/de/erste-schritte/installation/) • Schnellstart
{: .center }
