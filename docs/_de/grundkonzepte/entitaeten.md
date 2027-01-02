---
title: Entitäten
nav_order: 1
parent: Grundkonzepte
published: true
---

# Entitäten

## Was ist eine Entität?

Eine Datenbank speichert zusammengehörige Informationen meist in Tabellen. Stell dir eine Tabelle `notes` für Notizen vor: Jede Zeile ist eine Notiz, und jede Spalte beschreibt eine ihrer Angaben. Die Spalten `title` und `content` könnten zum Beispiel Titel und Text enthalten. Eine weitere Spalte, `id`, enthält den Primärschlüssel. Dieser Wert ist für jede Zeile eindeutig und hilft dabei, genau den richtigen Eintrag wiederzufinden.

In PHP bildet eine Entitätsklasse diese Art von Datenbankeintrag ab. Ein Objekt der Klasse enthält die Werte einer einzelnen Zeile. Aus der Tabelle `notes` könnte zum Beispiel folgender Eintrag geladen werden:

| `id` | `title` | `content` |
| ---: | --- | --- |
| 1 | Urlaubsidee | Im Frühling ein Wochenende an der Ostsee verbringen. |

Das zugehörige PHP-Objekt enthält dann den Titel „Urlaubsidee“, den Text „Im Frühling ein Wochenende an der Ostsee verbringen.“ und die ID `1`. Die Tabelle ist also die Sammlung aller Notizen, während eine Entität jeweils eine einzelne Notiz darstellt.

## Eine Entitätsklasse in PHP

Bei Mini Persistence implementiert eine Entität `EntityInterface` und verwendet üblicherweise `EntityTrait`. Das Interface verlangt Methoden für die ID; das Trait stellt dafür die private Eigenschaft `$id` sowie `getId()` und `setId()` bereit. Die ID entspricht dem Primärschlüssel der Tabelle.

Die übrigen Eigenschaften legst du passend zu den Spalten selbst an. Ihre Namen müssen mit den entsprechenden Spaltennamen übereinstimmen: `title` wird zum Beispiel der privaten Eigenschaft `$title` zugeordnet. Private Eigenschaften verhindern, dass anderer Anwendungscode die Werte beliebig direkt verändert. Getter und Setter bieten dafür einen klaren Zugriff:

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

Wenn ein [Repository]({{ site.baseurl }}/de/grundkonzepte/repositories/) einen Datenbankeintrag lädt, werden die Spalten anhand ihrer Namen den passenden Eigenschaften zugeordnet. Danach kann dein Anwendungscode mit den Gettern auf die Werte zugreifen. Ein Objekt und eine Tabellenzeile sind dabei nicht dasselbe: Das Objekt liegt zunächst im Arbeitsspeicher von PHP. Das Repository übernimmt die Kommunikation mit der Datenbank. Das Erstellen und Ändern von Datensätzen musst du in Mini Persistence mit eigenen Schreibabfragen im Repository ergänzen.

Im [Erste Schritte > Schnellstart]({{ site.baseurl }}/de/erste-schritte/schnellstart/) findest du ein vollständiges Beispiel mit Entity, Repository sowie dem Laden, Einfügen und Aktualisieren von Einträgen.

[Repositories]({{ site.baseurl }}/de/grundkonzepte/repositories/) • [Persistenz]({{ site.baseurl }}/de/grundkonzepte/persistenz/) • Entitäten
{: .center }
