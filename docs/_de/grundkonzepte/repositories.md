---
title: Repositories
nav_order: 2
parent: Grundkonzepte
published: true
---

# Repositories

## Was ist ein Repository?

Eine Datenbankverbindung und ein Repository sind zwei verschiedene Dinge. Die Verbindung stellt den technischen Kontakt zur Datenbank her. In PHP wird sie häufig mit PDO aufgebaut. Das Repository verwendet diese Verbindung, um Datenbankabfragen an einer zentralen Stelle zu bündeln.

Du kannst dir die Verbindung wie eine Leitung zur Datenbank vorstellen. Das Repository ist dann der Teil deiner Anwendung, der über diese Leitung gezielt mit den gespeicherten Daten arbeitet. Es nimmt der Anwendung nicht die Datenbank ab und enthält auch nicht selbst die Daten. Stattdessen bietet es passende Methoden an, zum Beispiel um eine Notiz zu laden oder zu speichern.

Repositories werden häufig einer [Entität]({{ site.baseurl }}/de/grundkonzepte/entitaeten/) oder einer Tabelle zugeordnet. So kann ein `NoteRepository` die Abfragen für die Tabelle `notes` und die Entitätsklasse `Note` übernehmen. Die Entität beschreibt dabei die Daten eines einzelnen Eintrags; das Repository kümmert sich darum, wie diese Daten aus der Datenbank geladen oder dorthin geschrieben werden.

## Repositories in Mini Persistence

In Mini Persistence erstellst du für deine Tabelle eine eigene Klasse, die von `BaseRepository` erbt. Beim Erzeugen übergibst du die bereits vorhandene PDO-Verbindung und die passende Entitätsklasse. Außerdem legst du den Namen der Tabelle fest:

```php
parent::__construct($pdo, Note::class);
$this->tableName = 'notes';
```

Das Beispiel zeigt nur die Grundeinrichtung. Weil `BaseRepository` das Einfügen und Aktualisieren nicht vorgibt, muss die konkrete Repository-Klasse außerdem die Methoden `insert()` und `update()` mit eigenen SQL-Abfragen umsetzen. Der [Erste Schritte > Schnellstart]({{ site.baseurl }}/de/erste-schritte/schnellstart/) zeigt ein vollständiges Beispiel dafür.

Die PDO-Verbindung wird also außerhalb des Repositorys erstellt und dann an dieses übergeben. Das Repository erstellt keine Verbindung und legt auch keine Tabellen an. Es verwendet die übergebene Verbindung für seine Datenbankabfragen.

## Einträge mit `BaseRepository` suchen

`BaseRepository` stellt drei allgemeine Suchmethoden bereit:

- `find($id)` sucht nach dem Primärschlüssel `id`. Wenn es keinen passenden Eintrag gibt, erhältst du `null`.
- `findOneBy($criteria)` sucht anhand einfacher Bedingungen und liefert höchstens eine Entität oder `null` zurück.
- `findBy($criteria, $orderBy, $limit, $offset)` liefert eine Liste passender Entitäten. Die Liste ist leer, wenn kein Eintrag passt. Über die zusätzlichen Argumente kannst du die Ergebnisse sortieren und begrenzen.

Zum Beispiel kann ein Repository so verwendet werden:

```php
<?php

use App\Note;
use App\NoteRepository;

$notes = new NoteRepository($pdo);

$note = $notes->find(1);
if (!$note instanceof Note) {
    http_response_code(404);
    exit('Notiz nicht gefunden.');
}

echo $note->getTitle();

$matchingNotes = $notes->findBy(['title' => 'Urlaubsidee']);
```

Bei `findOneBy()` und `findBy()` beziehen sich die Kriterien auf Spaltennamen. Mehrere Kriterien werden mit `AND` verknüpft. `findBy([])` sucht ohne Bedingungen und liefert damit alle Einträge der Tabelle. Die Rückgabewerte der Suchmethoden sind Entitätsobjekte; die Spaltenwerte werden den passenden Eigenschaften der Entitätsklasse zugeordnet.

## Einträge speichern und eigene Abfragen

Die Methode `save()` entscheidet anhand des Primärschlüssels der Entität, welche Schreibmethode aufgerufen wird. Hat die Entität noch keine ID, ruft `save()` `insert()` auf. Hat sie bereits eine ID, ruft `save()` `update()` auf, damit der Eintrag mit diesem Primärschlüssel geändert wird. Die eigentlichen SQL-Abfragen und das Übernehmen einer neu vergebenen ID implementierst du in deinem Repository selbst.

Du kannst außerdem eigene Methoden für Abfragen ergänzen, die nicht zu den drei allgemeinen Suchmethoden passen, etwa eine Methode zum Zählen von Einträgen oder eine Suche mit speziellen Bedingungen. So bleiben die Datenbankabfragen für eine Entität an einer Stelle gesammelt.

[Entitäten]({{ site.baseurl }}/de/grundkonzepte/entitaeten/) • [Persistenz]({{ site.baseurl }}/de/grundkonzepte/persistenz/) • Repositories
{: .center }
