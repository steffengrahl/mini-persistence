---
title: Persistenz
nav_order: 3
parent: Grundkonzepte
published: true
---

# Persistenz

## Was bedeutet Persistenz?

Persistenz bedeutet, dass Daten dauerhaft gespeichert werden und auch nach dem Ende eines Programms wieder zur Verfügung stehen. Bei einer Datenbank werden solche Daten zum Beispiel in Tabellen abgelegt. Eine Zeile kann dabei einen einzelnen Eintrag darstellen, etwa eine Notiz mit Titel und Text.

Ein PHP-Objekt lebt zunächst nur im Arbeitsspeicher. Bei einer typischen Webanwendung führt eine Anfrage (Request) an den Server dazu, dass PHP den Programmcode ausführt und eine Antwort (Response) erstellt. Ein dabei erzeugtes Objekt existiert höchstens bis zum Ende dieser Verarbeitung. Bei einer späteren Anfrage steht es nicht mehr zur Verfügung. Damit die Notiz dann wieder geladen werden kann, müssen ihre Werte in die Datenbank geschrieben werden. Das spätere Lesen aus der Datenbank erzeugt ein neues PHP-Objekt mit diesen Werten.

Wichtig ist der Unterschied zwischen einer Änderung am Objekt und einer Änderung in der Datenbank: Wenn du den Titel einer geladenen Notiz in PHP änderst, ist zunächst nur das Objekt im Arbeitsspeicher verändert. Erst eine passende Schreibabfrage überträgt die Änderung in die Datenbank.

## Persistenz in Mini Persistence

Mini Persistence unterstützt dich bei der Kommunikation zwischen PHP-Objekten und Datenbankeinträgen. Ein [Repository]({{ site.baseurl }}/de/grundkonzepte/repositories/) verwendet eine PDO-Verbindung, um Einträge zu suchen und die gefundenen Spaltenwerte den passenden Eigenschaften einer [Entität]({{ site.baseurl }}/de/grundkonzepte/entitaeten/) zuzuordnen. Die Methoden `find()`, `findOneBy()` und `findBy()` übernehmen diese Suchaufgaben.

Das Paket verfolgt Änderungen an Entitätsobjekten nicht automatisch. Es baut auch keine SQL-Abfragen zum Einfügen oder Aktualisieren für dich zusammen. Stattdessen ruft `save()` je nach Primärschlüssel der Entität die passende Methode in deinem Repository auf:

- Hat die Entität noch keine ID, ruft `save()` `insert()` auf. Diese Methode muss den neuen Datensatz einfügen und die von der Datenbank vergebene ID in der Entität speichern.
- Hat die Entität bereits eine ID, ruft `save()` `update()` auf. Diese Methode muss den vorhandenen Datensatz mit dieser ID aktualisieren.

So kannst du beispielsweise eine Notiz laden, ihren Text mit einem Setter ändern und anschließend `save()` aufrufen. Die Änderung wird aber nur dann dauerhaft gespeichert, wenn deine `update()`-Methode eine passende SQL-Abfrage ausführt. Bei einer neuen Notiz gilt dasselbe für `insert()`.

Der [Erste Schritte > Schnellstart]({{ site.baseurl }}/de/erste-schritte/schnellstart/) zeigt ein vollständiges Beispiel mit Suchmethoden sowie eigenen Schreibabfragen für das Einfügen und Aktualisieren.

[Entitäten]({{ site.baseurl }}/de/grundkonzepte/entitaeten/) • [Repositories]({{ site.baseurl }}/de/grundkonzepte/repositories/) • Persistenz
{: .center }
