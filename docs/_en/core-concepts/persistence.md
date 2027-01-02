---
title: Persistence
nav_order: 3
parent: Core Concepts
published: true
---

# Persistence

## What does persistence mean?

Persistence means that data is stored permanently and remains available after a program has ended. In a database, this data is stored in tables, for example. A row can represent a single record, such as a note with a title and text.

A PHP object initially exists only in memory. In a typical web application, a request to the server causes PHP to execute the code and create a response. An object created during this process exists at most until that processing ends, and often for less time. It is no longer available during a later request. To load the note again then, its values must be written to the database. Reading the data from the database later creates a new PHP object with those values.

It is important to distinguish between changing an object and changing the database: if you change the title of a loaded note in PHP, only the object in memory has changed so far. A suitable write query is needed to transfer that change to the database.

## Persistence in Mini Persistence

Mini Persistence helps you communicate between PHP objects and database records. A [repository]({{ site.baseurl }}/en/core-concepts/repositories/) uses a PDO connection to search for records and map the returned column values to the matching properties of an [entity]({{ site.baseurl }}/en/core-concepts/entites/). The methods `find()`, `findOneBy()`, and `findBy()` handle these searches.

The package does not automatically track changes to entity objects. It also does not build SQL queries for inserting or updating records for you. Instead, depending on the entity's primary key, `save()` calls the appropriate method in your repository:

- If the entity does not yet have an ID, `save()` calls `insert()`. This method must insert the new record and store the ID assigned by the database in the entity.
- If the entity already has an ID, `save()` calls `update()`. This method must update the existing record with that ID.

For example, you can load a note, change its text with a setter, and then call `save()`. The change is only stored permanently if your `update()` method runs a suitable SQL query. The same applies to a new note and `insert()`.

The [Quick Start]({{ site.baseurl }}/en/getting-started/quick_start/) shows a complete example with search methods and custom write queries for inserting and updating records. You can find more background in [Entities]({{ site.baseurl }}/en/core-concepts/entites/) and [Repositories]({{ site.baseurl }}/en/core-concepts/repositories/).

[Entities]({{ site.baseurl }}/en/core-concepts/entites/) • [Repositories]({{ site.baseurl }}/en/core-concepts/repositories/) • Persistence
{: .center }