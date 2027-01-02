---
title: Introduction
nav_order: 1
parent: Getting Started
published: true
---

# Introduction

## Data between the database and the application

A relational database stores information in tables and rows. PHP applications, on the other hand, usually work with objects that bring data and behavior together. [Core Concepts > Persistence]({{ site.baseurl }}/en/core-concepts/persistence/) is the part of an application that stores such data permanently and makes it available again later. This is about more than transferring individual values: the application also needs to define how its objects correspond to tables and how changes make their way back to the database.

Mini Persistence focuses on a small, clearly defined part of this connection. Using PDO, the library loads database rows as [Core Concepts > Entities]({{ site.baseurl }}/en/core-concepts/entites/) and provides [Core Concepts > Repositories]({{ site.baseurl }}/en/core-concepts/repositories/) for that purpose. A repository groups access to a particular kind of entity; for example, application code can find a record by its ID or by simple criteria instead of spreading those access details across many places. The entities and repositories remain PHP code in your application.

## What an ORM handles

An Object-Relational Mapper (ORM) connects an application's object model with its relational data model. Well-known PHP examples include [Doctrine ORM](https://www.doctrine-project.org/projects/orm.html) and [Propel](https://propelorm.org/). They offer much more than loading a single row: depending on the tool and its configuration, they can manage mappings between classes and tables, represent relationships between entities, detect changes to objects, and derive database operations from them.

These capabilities address demanding tasks. For example, a relationship such as “a customer has many orders” needs to be translated into both data models. The ORM must know which keys connect the relationship, when related entities should be loaded, and how changes on both sides should be stored. There are also concerns such as transactions, entity lifecycle, and avoiding unnecessary queries. These mechanisms help keep a larger object model consistent with the database, but they also introduce additional concepts and rules.

Queries and the schema can also involve their own layers. A QueryBuilder lets you compose queries programmatically instead of writing every SQL query directly as a string; in return, you need to understand its API and how it maps to SQL. Schema and migration tools help describe table structures and track changes across development stages. Depending on the ORM and the project, configuration, code generation, or other tools may also be involved. This complexity is not an end in itself: it mainly comes from the breadth of tasks the ORM automates and coordinates.

## Mini Persistence's deliberately smaller scope

Mini Persistence takes a narrower approach. It provides repository methods for loading entities, for example by ID or using simple criteria. However, it is not a full ORM: it does not manage relationships between entities, provide a general-purpose QueryBuilder, or create or migrate tables. It also does not prescribe concrete write queries. A repository in your application implements how entities are inserted and updated; the schema is maintained independently.

This means less automation and fewer ORM-specific concepts for a project to adopt. Rather than imposing a comprehensive model for relationships, queries, and schema, Mini Persistence leaves these decisions to the application and supports data access where a repository helper is sufficient. This can be a good fit when you want to control SQL and the database schema yourself, or when you need only a lightweight way to access entities.

Simplicity also comes with a clear boundary: for complex relationships, extensive change tracking, or many dynamic queries, you need to design the appropriate solutions yourself. If your project needs these tasks to be centrally automated, a full ORM such as Doctrine or Propel may be a better fit. Mini Persistence is particularly useful when you genuinely want its smaller feature set—not because the additional capabilities of larger ORMs are inherently unnecessary.

Introduction • [Installation]({{ site.baseurl }}/en/getting-started/installation/) • [Quick Start]({{ site.baseurl }}/en/getting-started/quick_start/)
{: .center }
