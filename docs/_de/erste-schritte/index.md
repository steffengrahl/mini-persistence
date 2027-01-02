---
title: Erste Schritte
nav_order: 1
permalink: /de/
---

# Erste Schritte

Mini Persistence ist eine schlanke PHP-Bibliothek, mit der sich Datenbankzeilen als PHP-Objekte laden lassen. Sie nutzt PDO für den Datenbankzugriff. [Grundkonzepte > Repositories]({{ site.baseurl }}/de/grundkonzepte/repositories/) bündeln diese Abfragen; die geladenen Daten werden als [Grundkonzepte > Entitäten]({{ site.baseurl }}/de/grundkonzepte/entitaeten/) in PHP dargestellt.

Die Bibliothek ist bewusst kein vollständiges ORM: Sie erstellt oder verwaltet keine Datenbanktabellen und bringt keine fertigen `INSERT`-, `UPDATE`- oder `DELETE`-Abfragen mit. Das Schema und die konkreten Schreiboperationen bleiben Teil deiner Anwendung. Mini Persistence hilft dir dabei, Entities aus Abfrageergebnissen zu laden und die Repository-Struktur dafür bereitzustellen.

Für den Einstieg brauchst du PHP 8.3 oder neuer innerhalb der PHP-8-Reihe und die PHP-Erweiterung PDO, die bei deinem Webhoster meist bereits verfügbar ist. Composer ist der empfohlene Installationsweg, aber du kannst Mini Persistence auch manuell herunterladen und einbinden.

Am besten gehst du die nächsten Seiten der Reihe nach durch:
