---
title: Entities
nav_order: 1
parent: Core Concepts
published: true
---

# Entities

## What is an entity?

A database usually stores related information in tables. Imagine a table called `notes` for notes: each row is one note, and each column describes one of its pieces of information. The `title` and `content` columns might contain the title and text. Another column, `id`, contains the primary key. This value is unique for each row and helps identify exactly the right record.

In PHP, an entity class represents this kind of database record. An object of the class contains the values from a single row. For example, the following record could be loaded from the `notes` table:

| `id` | `title` | `content` |
| ---: | --- | --- |
| 1 | Holiday idea | Spend a weekend on the Baltic Sea in spring. |

The corresponding PHP object then contains the title “Holiday idea,” the text “Spend a weekend on the Baltic Sea in spring,” and the ID `1`. The table is the collection of all notes, while each entity represents one individual note.

## An entity class in PHP

In Mini Persistence, an entity implements `EntityInterface` and typically uses `EntityTrait`. The interface requires methods for the ID; the trait provides the private `$id` property along with `getId()` and `setId()`. The ID corresponds to the table's primary key.

You define the remaining properties to match the columns. Their names must match the corresponding column names: for example, the `title` column is mapped to the private `$title` property. Private properties prevent other application code from changing their values directly. Getters and setters provide a clear way to access them:

```php
<?php

namespace App;

use MiniPersistence\EntityInterface;
use MiniPersistence\EntityTrait;

final class Note implements EntityInterface
{
    use EntityTrait;

    private string $title = '';

    private string $content = '';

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
}
```

When a [repository]({{ site.baseurl }}/en/core-concepts/repositories/) loads a database record, the columns are mapped to the matching properties by name. Your application code can then access the values through the getters. An object and a table row are not the same thing: the object first exists in PHP's memory. The repository handles communication with the database. In Mini Persistence, you add your own write queries to the repository to create and change records.

The [Getting Started > Quick Start]({{ site.baseurl }}/en/getting-started/quick_start/) has a complete example with an entity and repository, including how to load, insert, and update records.

[Repositories]({{ site.baseurl }}/en/core-concepts/repositories/) • [Persistence]({{ site.baseurl }}/en/core-concepts/persistence/) • Entities
{: .center }
