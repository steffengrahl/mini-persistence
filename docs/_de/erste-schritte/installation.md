---
title: Installation
nav_order: 2
parent: Erste Schritte
published: true
---

# Installation

Für Mini Persistence brauchst du PHP 8.3 oder neuer innerhalb der PHP-8-Reihe und die PHP-Erweiterung PDO. Composer ist der empfohlene Installationsweg, aber keine Voraussetzung: Du kannst die Bibliothek auch manuell herunterladen und einbinden.

## Installation mit Composer

Wechsle im Terminal in das Verzeichnis deines PHP-Projekts und führe dort folgenden Befehl aus:

```bash
composer require steffengrahl/mini-persistence
```

Composer lädt Mini Persistence in das `vendor`-Verzeichnis und richtet den Autoloader ein. Binde ihn in der PHP-Datei ein, mit der deine Website startet, zum Beispiel in der `index.php`:

```php
require_once __DIR__ . '/vendor/autoload.php';
```

Wenn dein Projekt Composer bereits verwendet, fügt der Befehl die Bibliothek als Abhängigkeit hinzu und aktualisiert die Composer-Dateien. Der Vorteil gegenüber dem manuellen Download: Composer verwaltet die installierte Version zusammen mit den Projektabhängigkeiten und stellt den Autoloader bereit. Bei späteren Installationen, etwa auf einem anderen Entwicklungs- oder Server-System, lassen sich die Abhängigkeiten anhand der Composer-Dateien reproduzierbar installieren.

## Manueller Download

Wenn du Composer noch nicht verwendest, kannst du Mini Persistence aus dem [GitHub-Repository](https://github.com/steffengrahl/mini-persistence) herunterladen. Lade das Repository als ZIP-Archiv herunter, entpacke es und kopiere den Ordner `src` in dein Projekt, zum Beispiel nach `lib/mini-persistence/src`. Die Bibliothek bringt keine zusätzlichen Laufzeit-Abhängigkeiten mit, benötigt aber weiterhin PHP 8.3 oder neuer innerhalb der PHP-8-Reihe sowie PDO.

Füge in der PHP-Datei, mit der deine Website startet (zum Beispiel in der `index.php`), für jede Datei aus `src` eine `require_once`-Zeile ein. Verwende die Zeilen in dieser Reihenfolge:

```php
require_once __DIR__ . '/lib/mini-persistence/src/EntityInterface.php';
require_once __DIR__ . '/lib/mini-persistence/src/EntityTrait.php';
require_once __DIR__ . '/lib/mini-persistence/src/IdentifierQuoter.php';
require_once __DIR__ . '/lib/mini-persistence/src/MySqlIdentifierQuoter.php';
require_once __DIR__ . '/lib/mini-persistence/src/StandardIdentifierQuoter.php';
require_once __DIR__ . '/lib/mini-persistence/src/OrderDirection.php';
require_once __DIR__ . '/lib/mini-persistence/src/BaseRepository.php';
```

Wenn du den Ordner `src` an einem anderen Ort abgelegt hast, passe den Pfad in jeder Zeile entsprechend an. Bei dieser Installationsart musst du neue Versionen selbst herunterladen und die PHP-Dateien bei Bedarf austauschen. Composer nimmt dir die Verwaltung der Dateien und Abhängigkeiten ab und ist deshalb für die meisten Projekte bequemer.

[Einführung]({{ site.baseurl }}/de/erste-schritte/einfuehrung/) • Installation • [Schnellstart]({{ site.baseurl }}/de/erste-schritte/schnellstart/)
{: .center }
