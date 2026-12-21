# Einsatzlyzer 10.7.0

## Deutsch

- Der Depeschenimport liest die Ressourcentabelle seitenweise. Die Vorschau unterscheidet Alarm, Ausrücken (S3) und Ankunft (S4). Nennungen in Rückmeldungen lösen keine Fahrzeugauswahl aus.
- Die Fahrzeugverwaltung liefert die Ortswehr zum Funkrufnamen. Jede Wehr erscheint einmal in der höchsten bestätigten Kategorie. Direkt benannte Wehren werden auch ohne hinterlegtes Fahrzeug erkannt.
- Vor der Übernahme lassen sich Wehr und Status pro Zeile korrigieren. Nur aktive, zugeordnete Fahrzeuge mit „Vor Ort“ gelangen über den Import in die Fahrzeugstatistik. Ohne S4 kann die Ankunft manuell bestätigt werden.
- Unter „Kräfte & Mittel“ bleiben zusätzlich alarmierte Einheiten zunächst intern. Bei Freigabe erscheinen die Namen im Einsatzbericht unter „Zusätzlich alarmiert“. Ungeklärte Zuordnungen und Prüfhinweise bleiben intern.
- Beim erneuten Import ergänzt die Vorauswahl vorhandene Angaben. „Ersetzen“ führt die Zuordnung für Fahrzeuge, Wehren und Prüfhinweise neu aus und entfernt bisherige manuelle Angaben in diesen Feldern. Andere Organisationen bleiben erhalten.
- Bestehende Berichte werden beim Update nicht geändert. Die vollständige Datensicherung umfasst die neuen Metadaten wie bisher über das Backup-Schema 7.

## English

- Dispatch import reads resource tables across pages and distinguishes alerts, response (S3) and arrival (S4). Mentions in incident notes do not select vehicles.
- Call signs use the vehicle registry. Each station appears once at its highest confirmed status. Named brigades can be imported without a vehicle.
- Review stations and statuses before importing. Only active registered vehicles marked “On scene” enter vehicle statistics through the import. Missing S4 can be confirmed manually.
- Additional alerted units are internal by default. Enable them per incident to display their names under “Also alerted”. Review notes and unresolved identifiers stay internal.
- Repeat imports append by default. Replace rebuilds the vehicles, units and review notes and clears previous manual entries in those fields. Other organizations are preserved.
- Existing reports remain unchanged on update. Full backups include the new metadata through schema 7.
