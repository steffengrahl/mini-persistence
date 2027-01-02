---
title: Grundkonzepte
nav_order: 2
---

# Grundkonzepte

Wenn du mit Mini Persistence Daten aus einer Datenbank in PHP verwenden möchtest, helfen dir drei Grundideen dabei, die einzelnen Aufgaben auseinanderzuhalten.

Eine [Entität]({{ site.baseurl }}/de/grundkonzepte/entitaeten/) beschreibt einen einzelnen Eintrag als PHP-Objekt. Ein [Repository]({{ site.baseurl }}/de/grundkonzepte/repositories/) übernimmt die Datenbankabfragen, mit denen solche Einträge geladen werden. Damit die Daten einer Entität auch nach dem Ende einer Anfrage wieder zur Verfügung stehen, müssen sie dauerhaft gespeichert werden. Diese dauerhafte Speicherung nennt man [Persistenz]({{ site.baseurl }}/de/grundkonzepte/persistenz/).

Zusammen bilden diese Konzepte den einfachen Ablauf: Das Repository lädt Daten aus der Datenbank und stellt sie als Entität bereit. Wenn du eine Entität änderst, muss dein Code die Änderung anschließend auch in die Datenbank schreiben. Mini Persistence hilft beim Laden und bei der Zuordnung der Daten; die Schreibabfragen richtest du selbst ein.

Am besten gehst du die nächsten Seiten der Reihe nach durch:
