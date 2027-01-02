---
title: Einführung
nav_order: 1
parent: Erste Schritte
published: true
---

# Einführung

## Daten zwischen Datenbank und Anwendung

Eine relationale Datenbank speichert Informationen in Tabellen und Zeilen. PHP-Anwendungen arbeiten dagegen meist mit Objekten, die Daten und Verhalten zusammenfassen. [Grundkonzepte > Persistenz]({{ site.baseurl }}/de/grundkonzepte/persistenz/) bezeichnet den Teil einer Anwendung, der solche Daten dauerhaft speichert und später wieder verfügbar macht. Dabei geht es nicht nur um das Übertragen einzelner Werte: Die Anwendung muss auch festlegen, wie ihre Objekte zu den Tabellen passen und wie Änderungen zurück in die Datenbank gelangen.

Mini Persistence setzt an einer kleinen, klar umrissenen Stelle dieser Verbindung an. Mit PDO lädt die Bibliothek Datenbankzeilen als [Grundkonzepte > Entitäten]({{ site.baseurl }}/de/grundkonzepte/entitaeten/) und stellt dafür [Grundkonzepte > Repositories]({{ site.baseurl }}/de/grundkonzepte/repositories/) bereit. Ein Repository bündelt den Zugriff auf eine bestimmte Art von Entity; so kann Anwendungscode beispielsweise einen Datensatz über seine ID oder anhand einfacher Kriterien suchen, statt diese Zugriffsdetails an vielen Stellen zu verteilen. Die Entities und Repositories bleiben dabei PHP-Code deiner Anwendung.

## Was ein ORM übernimmt

Ein Object-Relational Mapper (ORM) verbindet das Objektmodell einer Anwendung mit dem relationalen Datenmodell. Bekannte PHP-Beispiele sind [Doctrine ORM](https://www.doctrine-project.org/projects/orm.html) und [Propel](https://propelorm.org/). Sie bieten deutlich mehr als das Laden einer einzelnen Zeile: Je nach Werkzeug und Konfiguration können sie Zuordnungen zwischen Klassen und Tabellen verwalten, Beziehungen zwischen Entities abbilden, Änderungen an Objekten erkennen und daraus Datenbankoperationen ableiten.

Diese Fähigkeiten lösen anspruchsvolle Aufgaben. Eine Beziehung wie „ein Kunde hat viele Bestellungen“ muss beispielsweise in beide Datenmodelle übersetzt werden. Das ORM muss wissen, welche Schlüssel die Beziehung verbinden, wann zugehörige Entities geladen werden und wie Änderungen an beiden Seiten gespeichert werden. Dazu kommen Fragen wie Transaktionen, der Lebenszyklus von Entities und die Vermeidung unnötiger Abfragen. Solche Mechanismen helfen, ein größeres Objektmodell konsistent mit der Datenbank zu halten, bringen aber zusätzliche Konzepte und Regeln mit sich.

Auch Abfragen und das Schema können eigene Ebenen bilden. Ein QueryBuilder erlaubt es, Abfragen programmatisch zusammenzusetzen, ohne jede SQL-Abfrage direkt als String zu formulieren; dafür muss man seine API und ihre Abbildung auf SQL verstehen. Schema- und Migrationswerkzeuge unterstützen dabei, Tabellenstrukturen zu beschreiben und Änderungen über mehrere Entwicklungsstände hinweg nachzuvollziehen. Je nach ORM und Projekt können außerdem Konfiguration, Code-Generierung oder weitere Werkzeuge dazugehören. Diese Komplexität ist nicht Selbstzweck: Sie entsteht vor allem aus der Breite der Aufgaben, die das ORM automatisiert und miteinander abstimmt.

## Der bewusst kleinere Umfang von Mini Persistence

Mini Persistence verfolgt einen engeren Ansatz. Es bietet Repository-Methoden zum Laden von Entities, etwa nach ID oder anhand einfacher Kriterien. Es ist aber kein vollständiges ORM: Es verwaltet keine Beziehungen zwischen Entities, stellt keinen allgemeinen QueryBuilder bereit und erstellt oder migriert keine Tabellen. Auch konkrete Schreibabfragen sind nicht vorgegeben. Ein Repository deiner Anwendung implementiert selbst, wie Entities eingefügt und aktualisiert werden; das Schema wird unabhängig davon gepflegt.

Dadurch gibt es weniger Automatisierung und weniger ORM-spezifische Konzepte, die ein Projekt erst übernehmen muss. Statt ein umfassendes Modell für Beziehungen, Abfragen und Schema vorzugeben, lässt Mini Persistence diese Entscheidungen bei der Anwendung und ergänzt den Datenzugriff dort, wo ein Repository-Helfer genügt. Das kann gut passen, wenn du SQL und das Datenbankschema bewusst selbst kontrollieren möchtest oder nur einen schlanken Einstieg in den Entity-Zugriff brauchst.

Die Einfachheit ist zugleich eine klare Grenze: Bei komplexen Beziehungen, umfangreicher Änderungsverfolgung oder vielen dynamischen Abfragen musst du die passenden Lösungen selbst gestalten. Wenn dein Projekt diese Aufgaben zentral automatisieren soll, kann ein vollständiges ORM wie Doctrine oder Propel besser passen. Mini Persistence ist besonders dann eine sinnvolle Wahl, wenn du den kleineren Funktionsumfang tatsächlich nutzen möchtest – nicht, weil die zusätzlichen Fähigkeiten großer ORMs grundsätzlich unnötig wären.

Einführung • [Installation]({{ site.baseurl }}/de/erste-schritte/installation/) • [Schnellstart]({{ site.baseurl }}/de/erste-schritte/schnellstart/)
{: .center }
