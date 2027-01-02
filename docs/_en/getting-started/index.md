---
title: Getting Started
nav_order: 1
permalink: /en/
---

# Getting Started

Mini Persistence is a lightweight PHP library for loading database rows as PHP objects. It uses PDO to access the database. [Core Concepts > Repositories]({{ site.baseurl }}/en/core-concepts/repositories/) group these queries, and the loaded data is represented in PHP as [Core Concepts > Entities]({{ site.baseurl }}/en/core-concepts/entites/).

The library is deliberately not a full ORM: it does not create or manage database tables, nor does it provide ready-made `INSERT`, `UPDATE`, or `DELETE` queries. The schema and the actual write operations remain part of your application. Mini Persistence helps you load entities from query results and provides the repository structure for doing so.

To get started, you need PHP 8.3 or later, Composer, and the PHP PDO extension. The appropriate PDO driver for your database must also be available. Composer installs Mini Persistence and provides the autoloader.

It is best to go through the following pages in order:
