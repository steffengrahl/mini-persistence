---
title: Quick Start
nav_order: 3
parent: Getting Started
published: true
---

# Quick Start

This example focuses only on the PHP code. It assumes that you have already [included Mini Persistence]({{ site.baseurl }}/en/getting-started/installation/), created a PDO connection called `$pdo`, and created a `notes` table. The table has the columns `id`, `title`, `content`, `created_at`, and `updated_at`. `id` is the automatically assigned primary key: it uniquely identifies each database record. `title` and `content` contain text, while `created_at` and `updated_at` contain the date and time.

## Define the PHP class for a database record

A [Core Concepts > Entity]({{ site.baseurl }}/en/core-concepts/entites/) is a PHP object representing a database record. When Mini Persistence loads a database row, PDO maps its columns to properties with matching names: for example, the `title` column is assigned to the `$title` property, and `created_at` to `$created_at`. Property names must therefore match the column names. The properties remain private; getters and setters provide access to the rest of the application code.

`EntityTrait` also provides the private `$id` property along with `getId()` and `setId()`. It corresponds to the table's `id` primary key. Mini Persistence uses this key to load and update the correct database record. When you save a new object that does not yet have a database ID, a record is inserted and the newly assigned ID is stored on the object.

The dates are stored in the database as text in the `YYYY-MM-DD HH:MM:SS` format. When loading a row, PDO fills the properties directly and does not call their setters. The private properties therefore store the text from the database first; the getter converts it to a `DateTimeImmutable` object, and the setter converts the object back to the database format.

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

## Configure the table and PHP class

The [Core Concepts > Repository]({{ site.baseurl }}/en/core-concepts/repositories/) specifies the table and entity class. The three find methods come from `BaseRepository`. You need to add the write queries yourself: `insert()` adds a record, and `update()` changes an existing one. This example sets the timestamps to the current time when inserting or updating.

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

The write queries use named placeholders such as `:title` and `:id`. Use `prepare()` to prepare the SQL query, then pass the matching values separately with `execute()`. For example, a title containing quotation marks is treated as a value, not as part of the SQL command. This helps protect against SQL injection attacks, where input is intended to change the query. Do not insert user input directly into the SQL text. Placeholders can replace values, but not table or column names; those must be fixed in the query.

## Query records

Create the repository using the PDO connection you already have. `find()` searches by ID. `findOneBy()` searches using simple criteria and returns at most one result. `findBy()` returns a list and can also sort by columns or limit the number of results.

```php
<?php

use App\Note;
use App\NoteRepository;

$notes = new NoteRepository($pdo);

$note = $notes->find(1);
// Checks whether no Note object was found; ! reverses the check.
if (!$note instanceof Note) {
    http_response_code(404);
    exit('Note not found.');
}
echo $note->getTitle();

$note = $notes->findOneBy(['title' => 'Shopping list']);
if (!$note instanceof Note) {
    http_response_code(404);
    exit('Note not found.');
}
echo $note->getContent();

$matchingNotes = $notes->findBy(
    ['title' => 'Shopping list'],
    ['id' => 'ASC'],
    limit: 10
);

foreach ($matchingNotes as $note) {
    if (!$note instanceof Note) {
        http_response_code(500);
        exit('Unexpected record type.');
    }

    echo $note->getTitle();
}
```

`find()` searches using the `id` primary key; `findOneBy()` and `findBy()` use criteria whose names match the columns. Multiple criteria are joined with `AND`. `find()` and `findOneBy()` return `null` when no matching record is found, so check the result before using it. `findBy()` always returns a list, which is empty if there are no matches. Use `findBy([])` to load every record in the table.

## Add custom find methods

For queries that do not fit the three general find methods, you can add your own methods to the repository. One example is `countByTitle()`: it returns the number of records with a given title instead of loading the matching entities. The search value is also passed using a placeholder.

```php
$numberOfNotes = $notes->countByTitle('Shopping list');
echo $numberOfNotes;
```

## Save a record and update it later

When saving, `save()` takes the table's primary key into account. If an entity does not yet have an ID, it has no corresponding database record, so `save()` calls `insert()`. After inserting, `insert()` stores the primary key assigned by the database on the entity. If you save the same object again later, it now has that ID; `save()` then calls `update()` to change the matching record.

```php
$note = new Note();
$note->setTitle('Shopping list');
$note->setContent('Bread and apples');

$notes->save($note);

$note->setContent('Bread, apples, and milk');
$notes->save($note);
```

The `INSERT` and `UPDATE` queries, as well as storing the newly assigned ID, are the responsibility of your application. Mini Persistence does not provide ready-made write queries for them.

[Introduction]({{ site.baseurl }}/en/getting-started/introduction/) • [Installation]({{ site.baseurl }}/en/getting-started/installation/) • Quick Start
{: .center }