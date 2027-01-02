---
title: Repositories
nav_order: 2
parent: Core Concepts
published: true
---

# Repositories

## What is a repository?

A database connection and a repository are two different things. The connection provides the technical link to the database. In PHP, it is often created with PDO. The repository uses this connection to group database queries in one central place.

You can think of the connection as a line to the database. The repository is the part of your application that uses this line to work with the stored data. It does not replace the database or contain the data itself. Instead, it provides suitable methods, for example to load or save a note.

Repositories are often associated with an [entity]({{ site.baseurl }}/en/core-concepts/entites/) or a table. For example, a `NoteRepository` can handle queries for the `notes` table and the `Note` entity class. The entity describes the data for one record; the repository takes care of how that data is loaded from or written to the database.

## Repositories in Mini Persistence

In Mini Persistence, you create a class for your table that extends `BaseRepository`. When creating it, you pass in the existing PDO connection and the corresponding entity class. You also set the table name:

```php
parent::__construct($pdo, Note::class);
$this->tableName = 'notes';
```

This example shows only the basic setup. Since `BaseRepository` does not provide the insert and update operations, the concrete repository class must also implement the `insert()` and `update()` methods with its own SQL queries. The [Getting Started > Quick Start]({{ site.baseurl }}/en/getting-started/quick_start/) shows a complete example.

The PDO connection is created outside the repository and then passed to it. The repository does not create a connection or set up tables. It uses the connection it receives to run its database queries.

## Finding records with `BaseRepository`

`BaseRepository` provides three general search methods:

- `find($id)` searches by the primary key `id`. If there is no matching record, it returns `null`.
- `findOneBy($criteria)` searches using simple conditions and returns at most one entity or `null`.
- `findBy($criteria, $orderBy, $limit, $offset)` returns a list of matching entities. The list is empty if nothing matches. You can use the additional arguments to sort and limit the results.

For example, a repository can be used like this:

```php
<?php

use App\Note;
use App\NoteRepository;

$notes = new NoteRepository($pdo);

$note = $notes->find(1);
if (!$note instanceof Note) {
    http_response_code(404);
    exit('Note not found.');
}

echo $note->getTitle();

$matchingNotes = $notes->findBy(['title' => 'Holiday idea']);
```

For `findOneBy()` and `findBy()`, the criteria refer to column names. Multiple criteria are joined with `AND`. Calling `findBy([])` searches without conditions and therefore returns all records in the table. The search methods return entity objects, with column values mapped to the matching properties of the entity class.

## Saving records and adding custom queries

The `save()` method uses the entity's primary key to decide which write method to call. If the entity does not yet have an ID, `save()` calls `insert()`. If it already has an ID, `save()` calls `update()` to change the record with that primary key. You implement the actual SQL queries and assign any newly generated ID in your repository.

You can also add your own methods for queries that do not fit the three general search methods, such as a method that counts records or a search with specific conditions. This keeps the database queries for an entity together in one place.

[Entities]({{ site.baseurl }}/en/core-concepts/entites/) • [Persistence]({{ site.baseurl }}/en/core-concepts/persistence/) • Repositories
{: .center }
