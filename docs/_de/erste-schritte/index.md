---
title: Erste Schritte
nav_order: 1
permalink: /de/
---

# Erste Schritte

Mini Persistence ist eine schlanke PHP-Bibliothek, mit der sich Datenbankzeilen als PHP-Objekte laden lassen. Sie nutzt PDO für den Datenbankzugriff und bietet Repository-Helfer, die den Zugriff auf Entities bündeln.

Die Bibliothek ist bewusst kein vollständiges ORM: Sie erstellt oder verwaltet keine Datenbanktabellen und bringt keine fertigen `INSERT`-, `UPDATE`- oder `DELETE`-Abfragen mit. Das Schema und die konkreten Schreiboperationen bleiben Teil deiner Anwendung. Mini Persistence hilft dir dabei, Entities aus Abfrageergebnissen zu laden und die Repository-Struktur dafür bereitzustellen.

Für den Einstieg brauchst du PHP 8.3 oder neuer, Composer und die PHP-Erweiterung PDO, welche bei deinem Webhoster bereits vorhanden sein sollte.

Am besten gehst du die nächsten Seiten der Reihe nach durch:

1. In der [Einführung]({{ site.baseurl }}/de/erste-schritte/einfuehrung/) lernst du die grundlegenden Bausteine und den vorgesehenen Einsatzbereich kennen.
2. Unter [Installation]({{ site.baseurl }}/de/erste-schritte/installation/) richtest du die Abhängigkeit in deinem PHP-Projekt ein.
3. Der [Schnellstart]({{ site.baseurl }}/de/erste-schritte/schnellstart/) zeigt anschließend den ersten praktischen Einsatz.
