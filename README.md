<p align="center">
  <a href="docs/einsatzlyzer-programmvorschau-github.webp">
    <img src="docs/einsatzlyzer-programmvorschau-github.webp" alt="Einsatzlyzer program preview" width="100%">
  </a>
</p>

# Einsatzlyzer

<p align="center">
  <strong>Modern WordPress incident management for fire departments and emergency services.</strong><br>
  <strong>Moderne WordPress-Einsatzverwaltung für Feuerwehren und Hilfsorganisationen.</strong>
</p>

<p align="center">
  <a href="#english">English</a> · <a href="#deutsch">Deutsch</a> ·
  <a href="CHANGELOG.md">Changelog</a> · <a href="RELEASE_NOTES_10.7.1.md">Release notes</a> ·
  <a href="LICENSE">License</a>
</p>

> **Version 10.7.1 · WordPress Plugin · PHP 8.x · GPL-2.0-or-later**  
> **Copyright © 2026 Ralf Ebert. All rights reserved.**

Einsatzlyzer is a comprehensive WordPress incident management system for fire departments and emergency services. It combines structured incident documentation with a responsive public archive, vehicle management, historical weather, OpenStreetMap maps, routing and distance calculation, privacy-conscious dispatch PDF import, SEO tools, annual reports, diagnostics, and complete backup and restore.

Einsatzlyzer ist eine umfassende WordPress-Einsatzverwaltung für Feuerwehren und Hilfsorganisationen. Das Plugin verbindet strukturierte Einsatzdokumentation mit einem responsiven öffentlichen Archiv, Fahrzeugverwaltung, historischen Wetterdaten, OpenStreetMap-Karten, Fahrstrecken- und Entfernungsberechnung, Einsatzdepeschen-Import, SEO-Werkzeugen, Jahresberichten, Diagnose sowie vollständiger Datensicherung und Wiederherstellung.

**Aus Einsatzdepeschen können ausgewählte Daten automatisch übernommen werden.**  
**Selected data can be imported automatically from dispatch reports.**

## Neu in 10.7.1 / What's new in 10.7.1

**Deutsch** · Unter **Beteiligte Feuerwehren / Einheiten** erscheint jede ausgerückte (S3) oder eingetroffene (S4) Wehr einmal. Auch veröffentlichte Berichte zeigen bisherige S3-Einträge sofort an. Beim nächsten Speichern werden die Listen zusammengeführt.

**English** · **Units involved** lists each responding (S3) or on-scene (S4) unit once. Published reports display existing S3 entries immediately. Saving a report merges the lists.

[Änderungen in 10.7.1 / Release notes](RELEASE_NOTES_10.7.1.md) · [Versionsverlauf / Changelog](CHANGELOG.md)

## Schnellzugriff / Quick links

| Deutsch | English |
| --- | --- |
| [Einsatzdepeschen und Fahrzeuge](#einsatzdepeschen-und-fahrzeuge) | [Dispatch reports and vehicles](#dispatch-reports-and-vehicles) |
| [Einsatzberichte, Wetter und Diagnose](#einsatzberichte-wetter-und-diagnose) | [Reports, weather and diagnostics](#reports-weather-and-diagnostics) |
| [Shortcodes](#shortcodes-1) | [Shortcodes](#shortcodes) |
| [Karten und Datenschutz](#karten-und-datenschutz) | [Maps and privacy](#maps-and-privacy) |

## Screenshots / Bildschirmfotos

### Incident management / Einsatzverwaltung

<table>
  <tr>
    <th width="50%">Deutsch</th>
    <th width="50%">English</th>
  </tr>
  <tr>
    <td width="50%" valign="top"><a href="docs/screenshots/all-incidents-german.webp"><img src="docs/screenshots/all-incidents-german.webp" alt="Einsatzverwaltung auf Deutsch" width="100%"></a></td>
    <td width="50%" valign="top"><a href="docs/screenshots/all-incidents-english.webp"><img src="docs/screenshots/all-incidents-english.webp" alt="Incident management in English" width="100%"></a></td>
  </tr>
</table>

### Frontend archive / Einsatzarchiv im Frontend

<table>
  <tr>
    <th width="50%">Deutsch</th>
    <th width="50%">English</th>
  </tr>
  <tr>
    <td width="50%" valign="top"><a href="docs/screenshots/all-incidents-frontpage-german.webp"><img src="docs/screenshots/all-incidents-frontpage-german.webp" alt="Einsatzarchiv auf Deutsch" width="100%"></a></td>
    <td width="50%" valign="top"><a href="docs/screenshots/all-incidents-frontpage-english.webp"><img src="docs/screenshots/all-incidents-frontpage-english.webp" alt="Incident archive in English" width="100%"></a></td>
  </tr>
</table>

### Incident report / Einsatzbericht

<table>
  <tr>
    <th width="50%">Deutsch</th>
    <th width="50%">English</th>
  </tr>
  <tr>
    <td width="50%" valign="top"><a href="docs/screenshots/incident-summary-german.webp"><img src="docs/screenshots/incident-summary-german.webp" alt="Einsatzbericht auf Deutsch" width="100%"></a></td>
    <td width="50%" valign="top"><a href="docs/screenshots/incident-summary-english.webp"><img src="docs/screenshots/incident-summary-english.webp" alt="Incident report in English" width="100%"></a></td>
  </tr>
</table>

### Import and export / Import und Export

<table>
  <tr>
    <th width="50%">Deutsch</th>
    <th width="50%">English</th>
  </tr>
  <tr>
    <td width="50%" valign="top"><a href="docs/screenshots/import-export-german.webp"><img src="docs/screenshots/import-export-german.webp" alt="Import und Export auf Deutsch" width="100%"></a></td>
    <td width="50%" valign="top"><a href="docs/screenshots/import-export-english.webp"><img src="docs/screenshots/import-export-english.webp" alt="Import and export in English" width="100%"></a></td>
  </tr>
</table>

### Mobile incident management / Mobile Einsatzverwaltung

<table>
  <tr>
    <th width="50%">Deutsch</th>
    <th width="50%">English</th>
  </tr>
  <tr>
    <td width="50%" valign="top"><a href="docs/screenshots/all-incidents-mobile-german.webp"><img src="docs/screenshots/all-incidents-mobile-german.webp" alt="Mobile Einsatzverwaltung auf Deutsch" width="100%"></a></td>
    <td width="50%" valign="top"><a href="docs/screenshots/all-incidents-mobile-english.webp"><img src="docs/screenshots/all-incidents-mobile-english.webp" alt="Mobile incident management in English" width="100%"></a></td>
  </tr>
</table>

### Mobile frontend archive / Mobiles Einsatzarchiv im Frontend

<table>
  <tr>
    <th width="50%">Deutsch</th>
    <th width="50%">English</th>
  </tr>
  <tr>
    <td width="50%" valign="top"><a href="docs/screenshots/all-incidents-frontpage-mobile-german.webp"><img src="docs/screenshots/all-incidents-frontpage-mobile-german.webp" alt="Mobiles Einsatzarchiv auf Deutsch" width="100%"></a></td>
    <td width="50%" valign="top"><a href="docs/screenshots/all-incidents-frontpage-mobile-english.webp"><img src="docs/screenshots/all-incidents-frontpage-mobile-english.webp" alt="Mobile incident archive in English" width="100%"></a></td>
  </tr>
</table>

### Mobile incident report / Mobiler Einsatzbericht

<table>
  <tr>
    <th width="50%">Deutsch</th>
    <th width="50%">English</th>
  </tr>
  <tr>
    <td width="50%" valign="top"><a href="docs/screenshots/incident-summary-mobile-german.webp"><img src="docs/screenshots/incident-summary-mobile-german.webp" alt="Mobiler Einsatzbericht auf Deutsch" width="100%"></a></td>
    <td width="50%" valign="top"><a href="docs/screenshots/incident-summary-mobile-english.webp"><img src="docs/screenshots/incident-summary-mobile-english.webp" alt="Mobile incident report in English" width="100%"></a></td>
  </tr>
</table>

### Mobile settings / Mobile Einstellungen

<table>
  <tr>
    <th width="50%">Deutsch</th>
    <th width="50%">English</th>
  </tr>
  <tr>
    <td width="50%" valign="top"><a href="docs/screenshots/settings-mobile-german.webp"><img src="docs/screenshots/settings-mobile-german.webp" alt="Mobile Einstellungen auf Deutsch" width="100%"></a></td>
    <td width="50%" valign="top"><a href="docs/screenshots/settings-mobile-english.webp"><img src="docs/screenshots/settings-mobile-english.webp" alt="Mobile settings in English" width="100%"></a></td>
  </tr>
</table>


---

<a id="english"></a>

# English

## Purpose of the plugin

**Einsatzlyzer 10.7.1** is an independent WordPress plugin for recording, managing and publishing emergency incident reports. It combines a structured administration workflow with a responsive public incident archive and keeps all data under the control of the WordPress site owner.

The plugin is designed for fire departments and emergency organizations that need a modern, practical and privacy-conscious solution for daily incident documentation. Selected data can be imported automatically from dispatch reports after review; existing content is not overwritten without confirmation.

## Main functions

- Dedicated WordPress post type for incident reports
- Structured incident data, short summaries, timelines, units and organizations
- Central vehicle management with radio call signs, stations and own/external classification
- Selectable vehicle assignment directly in the incident editor
- Dispatch PDF import with a review step for each vehicle and unit
- Historical weather data with source and reference-location information
- OpenStreetMap and Leaflet maps with exact, approximate or hidden public positions
- Straight-line distance, road distance and estimated driving time via OSRM
- Single-incident and batch calculation with progress and error handling
- Responsive frontend archive with search, year and incident-type filters
- Modern incident detail pages, image galleries and related incidents
- Quality status, SEO diagnostics and structured-data checks
- Annual reports as PDF, CSV and XLSX
- Complete ZIP backup and restore including media, vehicles, weather and routing data
- Import preview, duplicate detection and selectable import strategy
- Support for Yoast SEO, Rank Math, AIOSEO and SEOPress
- German and English plugin interface
- Optimized desktop, tablet and mobile display

## Dispatch reports and vehicles

The importer reads the resource table on each PDF page. It matches radio call signs to stations and recognizes explicitly named units even without a registered vehicle. Mentions in status messages alone do not select vehicles.

1. Review the unit and status in each row. If S4 is missing, you can confirm arrival manually.
2. Check the vehicle assignments. Only active, assigned vehicles with confirmed arrival count toward vehicle statistics. Units that were only alerted remain internal by default.
3. When importing again, keep the default selection to supplement existing data. **Replace** rebuilds vehicle and unit assignments and review notes, removing manual entries in those fields. Other organizations are preserved.

Search the vehicle list by call sign, vehicle, municipality or station. Importing a separate vehicle file leaves existing incident reports unchanged.

## Reports, weather and diagnostics

- **Reports** · Use the summary for the archive and the full report for details. Enter one event per line, for example `18:42 | Alarm raised`. The detail page also offers related incidents and a print view.
- **Images** · Drag the crosshair on the original image to choose the crop for incident cards. Check the live preview before saving. Manually entered alt text is preserved.
- **Weather** · Open-Meteo provides reconstructed historical grid data. Check the reference location before interpreting the values. You can fetch missing data, refresh all records or retry failed requests. Pause or resume a batch and review errors in the log.
- **Diagnostics** · Search and filter reports to check content, preview images, structured data and indexing separately. The incident list summarizes the results in a single quality indicator.

## Shortcodes

Use `[ffl_jahresstatistik]` for incident counts, incident types, hours, vehicle usage and a year-over-year comparison. To select a year, use `[ffl_jahresstatistik jahr="2026"]`.

For the complete public incident archive, create a WordPress page and insert:

```text
[ffl_einsatz_liste_komplett]
```

Select this page as the incident archive page in the Einsatzlyzer settings.

For the homepage teaser, insert the server-rendered shortcode in a normal shortcode block or an Elementor Shortcode widget:

```text
[ffl_startseite_einsaetze]
```

The homepage shortcode displays the number of published incidents in the current year plus the latest published incidents. The number of cards can be configured from 1 to 5 (default: 3), and the teaser can be enabled or disabled under **Einsatzlyzer → Settings**. Incident cards use the featured image first, then the first image embedded in the report, then the first `_ffl_gallery_ids` image, followed by a neutral dark fallback. No JavaScript is required for the teaser output.

## Installation

1. Open **Plugins → Add New → Upload Plugin** in WordPress.
2. Select `Einsatzlyzer-10.7.1.zip`.
3. Install and activate the plugin.
4. Open **Einsatzlyzer → Settings**.
5. Enter the organization name and configure the incident archive page.
6. Add the shortcode shown above to the selected public page.

The PHP extension `ZipArchive` is required for ZIP import and export.

## Maps and privacy

Einsatzlyzer uses OpenStreetMap and Leaflet. No Google Maps or HERE API key and no billing account are required. The visitor's location is never requested or stored.

Each incident can use an exact location, an approximate location or no public location. Optional route planning opens externally through OpenStreetMap.

Einsatzlyzer normalizes only its own incident-report URLs to include a trailing slash. WordPress permalink rules for other content types are not modified.

The settings can optionally store a response-area polygon made of `latitude,longitude` points. Coordinates are entered in a separate dialog. Visibility can be configured independently for the **archive/overview map** and the **map in individual incident reports**. An open polygon is automatically closed when saved. Polygon points and both visibility settings are included in the complete ZIP backup and restored on import.

### Map data & attribution

Einsatzlyzer displays OpenStreetMap maps through Leaflet and can optionally use OpenTopoMap as a topographic layer. The applicable map attribution is displayed automatically on the map and must remain visible. Details about Leaflet, OpenStreetMap, OpenTopoMap and OSRM are documented in [`THIRD_PARTY_NOTICES.md`](THIRD_PARTY_NOTICES.md).

## Import and export

The plugin creates a complete ZIP backup containing incident reports, media, metadata, vehicle records and assignments, weather information, routing results and plugin settings. Imports are validated before data is written. Existing records can be skipped, updated or imported as copies.

CSV and XLSX exports are intended for review and processing in spreadsheet programs. The complete ZIP backup is the correct format for full restoration.

The source labels assigned to the five external reference links are included in complete backups and restored together with their URLs.
The homepage teaser settings `ffl_home_incidents_enabled` and `ffl_home_incidents_count` are also included in complete backups, restored on import and verified afterwards.

## Plugin language

The plugin interface can be switched independently between German and English. WordPress, the active theme and other plugins keep their own language.

User-entered incident titles, locations, reports and other content are never automatically translated or modified.

## Updating

Existing incident reports and metadata remain intact during a normal plugin update. A complete backup of WordPress files and the database is still recommended before major changes.

## License and author

Einsatzlyzer is released under **GPL-2.0-or-later**. Third-party components retain their own licences. See [`THIRD_PARTY_NOTICES.md`](THIRD_PARTY_NOTICES.md).

**Copyright © 2026 Ralf Ebert. All rights reserved.**

---

<a id="deutsch"></a>

# Deutsch

## Zweck des Plugins

**Einsatzlyzer 10.7.1** ist ein eigenständiges WordPress-Plugin zur Erfassung, Verwaltung und Veröffentlichung von Einsatzberichten. Es verbindet einen strukturierten Arbeitsablauf im WordPress-Backend mit einem responsiven öffentlichen Einsatzarchiv und lässt sämtliche Daten unter der Kontrolle des Websitebetreibers.

Das Plugin richtet sich an Feuerwehren und Hilfsorganisationen, die eine moderne, praxisnahe und datenschutzbewusste Lösung für die tägliche Einsatzdokumentation benötigen. Aus Einsatzdepeschen können nach Prüfung ausgewählte Daten automatisch übernommen werden; vorhandene Inhalte werden nicht ungefragt überschrieben.

## Hauptfunktionen

- eigener WordPress-Inhaltstyp für Einsatzberichte
- strukturierte Einsatzdaten, Kurzfassungen, Zeitachsen, Einheiten und Organisationen
- zentrale Fahrzeugverwaltung mit Funkrufnamen, Ortswehren und eigener/externer Zuordnung
- anklickbare Fahrzeugauswahl direkt im Einsatzeditor
- PDF-Depeschenimport mit Einzelprüfung von Fahrzeugen und Wehren
- historische Wetterdaten mit Quellen- und Bezugsorthinweis
- OpenStreetMap- und Leaflet-Karten mit genauer, angenäherter oder ausgeblendeter Position
- Luftlinie, Fahrstrecke und geschätzte Fahrzeit über OSRM
- Einzel- und Stapelberechnung mit Fortschritt und Fehlerbehandlung
- responsives Frontend-Archiv mit Suche sowie Jahres- und Einsatzartfiltern
- moderne Einsatz-Einzelseiten, Bildergalerien und verwandte Einsätze
- Qualitätsstatus, SEO-Diagnose und Prüfung strukturierter Daten
- Jahresberichte als PDF, CSV und XLSX
- vollständige ZIP-Sicherung und Wiederherstellung einschließlich Medien, Fahrzeugen, Wetter- und Routingdaten
- Importvorschau, Dublettenprüfung und wählbare Importstrategie
- Unterstützung für Yoast SEO, Rank Math, AIOSEO und SEOPress
- deutsche und englische Plugin-Oberfläche
- optimierte Darstellung auf Desktop, Tablet und Smartphone

## Einsatzdepeschen und Fahrzeuge

Der Import liest die Ressourcentabelle jeder PDF-Seite aus. Er ordnet Funkrufnamen den Ortswehren zu und erkennt direkt genannte Wehren auch ohne hinterlegtes Fahrzeug. Eine Erwähnung in einer Rückmeldung allein wählt kein Fahrzeug aus.

1. Prüfe Wehr und Status pro Zeile. Fehlt S4, kannst du die Ankunft manuell bestätigen.
2. Prüfe die Fahrzeugzuordnung. Für die Fahrzeugstatistik zählen nur aktive, zugeordnete Fahrzeuge mit bestätigter Ankunft. Ausschließlich alarmierte Wehren bleiben standardmäßig intern.
3. Beim erneuten Import ergänzt die Vorauswahl vorhandene Angaben. **Ersetzen** ermittelt Fahrzeuge, Wehren und Prüfhinweise neu und entfernt manuelle Einträge in diesen Feldern. Andere Organisationen bleiben erhalten.

Die Fahrzeugliste lässt sich nach Funkrufname, Fahrzeug, Gemeinde oder Ortswehr durchsuchen. Der Import einer separaten Fahrzeugdatei unter **Einsatzlyzer → Fahrzeuge importieren** lässt bestehende Einsatzberichte unverändert.

## Einsatzberichte, Wetter und Diagnose

- **Berichte** · Die Kurzfassung erscheint im Archiv, der ausführliche Bericht auf der Detailseite. Für die Zeitachse genügt eine Zeile pro Ereignis, etwa `18:42 | Alarmierung`. Die Detailseite bietet außerdem verwandte Einsätze und eine Druckansicht.
- **Bilder** · Verschiebe das Fadenkreuz auf dem Originalbild und prüfe den Ausschnitt für die Einsatzkarte in der Live-Vorschau. Manuell eingegebene ALT-Texte bleiben erhalten.
- **Wetter** · Open-Meteo liefert rekonstruierte historische Rasterdaten. Beachte bei der Auswertung den angezeigten Bezugsort. Du kannst fehlende Werte abrufen, alle Daten aktualisieren oder fehlgeschlagene Abrufe wiederholen. Die Stapelverarbeitung lässt sich pausieren und fortsetzen. Fehler stehen im Protokoll.
- **Diagnose** · Mit Suche und Filtern prüfst du Inhalte, Vorschaubilder, strukturierte Daten und Indexierung getrennt. Die Einsatzliste fasst die Ergebnisse in einer Qualitätsanzeige zusammen.

## Shortcodes

`[ffl_jahresstatistik]` zeigt Einsatzzahlen, Einsatzarten, Einsatzstunden, Fahrzeugnutzung und den Vorjahresvergleich. Für ein bestimmtes Jahr verwende beispielsweise `[ffl_jahresstatistik jahr="2026"]`.

Für das vollständige öffentliche Einsatzarchiv eine WordPress-Seite anlegen und dort einfügen:

```text
[ffl_einsatz_liste_komplett]
```

Diese Seite anschließend in den Einsatzlyzer-Einstellungen als Einsatzübersicht auswählen.

Für den Startseiten-Teaser den serverseitigen Shortcode in einen normalen Shortcode-Block oder das Elementor-Shortcode-Widget einfügen:

```text
[ffl_startseite_einsaetze]
```

Der Startseiten-Shortcode zeigt automatisch die Anzahl aller veröffentlichten Einsätze des aktuellen Jahres sowie die neuesten veröffentlichten Einsätze. Die Kartenzahl ist von 1 bis 5 einstellbar (Standard: 3), und der Teaser kann unter **Einsatzlyzer → Einstellungen** ein- oder ausgeschaltet werden. Für das Kartenbild gilt die Reihenfolge Beitragsbild → erstes Bild im Einsatzbericht → erstes Bild aus `_ffl_gallery_ids` → neutrale dunkle Fläche. Die Ausgabe benötigt kein JavaScript.

## Installation

1. In WordPress **Plugins → Installieren → Plugin hochladen** öffnen.
2. `Einsatzlyzer-10.7.1.zip` auswählen.
3. Plugin installieren und aktivieren.
4. **Einsatzlyzer → Einstellungen** öffnen.
5. Organisationsname und Einsatzübersichtsseite einrichten.
6. Den oben genannten Shortcode in die ausgewählte öffentliche Seite einfügen.

Für ZIP-Import und ZIP-Export muss die PHP-Erweiterung `ZipArchive` verfügbar sein.

## Karten und Datenschutz

In den Einstellungen kann optional ein Einsatzgebiet als Polygon aus `Breitengrad,Längengrad`-Punkten hinterlegt werden. Die Eingabe erfolgt in einem separaten Dialog. Für die **Archiv-/Übersichtskarte** und die **Karte im einzelnen Einsatzbericht** lässt sich getrennt festlegen, ob die Umrandung angezeigt wird. Ein nicht geschlossenes Polygon wird beim Speichern automatisch geschlossen. Die Polygonpunkte und beide Anzeigeoptionen sind Bestandteil der vollständigen ZIP-Sicherung und werden beim Import wiederhergestellt.

Einsatzlyzer verwendet OpenStreetMap und Leaflet. Ein Google-Maps- oder HERE-API-Schlüssel und ein Abrechnungskonto sind nicht erforderlich. Der Standort des Besuchers wird nicht abgefragt oder gespeichert.

Für jeden Einsatz kann eine genaue, angenäherte oder keine öffentliche Position gewählt werden. Die optionale Routenplanung wird extern über OpenStreetMap geöffnet.

Einsatzlyzer normalisiert ausschließlich die eigenen URLs zu Einsatzberichten auf einen abschließenden Schrägstrich. Die WordPress-Permalinkregeln anderer Inhaltstypen werden nicht verändert.

### Kartendaten & Quellenangaben

Einsatzlyzer zeigt OpenStreetMap-Karten über Leaflet an und kann optional OpenTopoMap als topografische Kartenebene verwenden. Die jeweils erforderliche Quellenangabe wird automatisch direkt auf der Karte eingeblendet und muss sichtbar bleiben. Details zu Leaflet, OpenStreetMap, OpenTopoMap und OSRM stehen in [`THIRD_PARTY_NOTICES.md`](THIRD_PARTY_NOTICES.md).

## Import und Export

Das Plugin erstellt eine vollständige ZIP-Sicherung mit Einsatzberichten, Medien, Metadaten, Fahrzeugen und Zuordnungen, Wetterdaten, Routingwerten und Plugin-Einstellungen. Ein Import wird geprüft, bevor Daten geschrieben werden. Vorhandene Datensätze können übersprungen, aktualisiert oder als Kopie importiert werden.

CSV- und XLSX-Exporte sind zur Kontrolle und Verarbeitung in Tabellenprogrammen vorgesehen. Für eine vollständige Wiederherstellung ist die vollständige ZIP-Sicherung das richtige Format.

Die Quellangaben der fünf weiterführenden Links werden in vollständigen Sicherungen ausdrücklich mitgesichert und gemeinsam mit den URLs wiederhergestellt.
Auch die Startseiten-Teaser-Einstellungen `ffl_home_incidents_enabled` und `ffl_home_incidents_count` werden vollständig exportiert, importiert und nach der Wiederherstellung geprüft.

## Plugin-Sprache

Die Plugin-Oberfläche kann unabhängig zwischen Deutsch und Englisch umgeschaltet werden. WordPress, das aktive Theme und andere Plugins behalten ihre eigene Sprache.

Selbst eingegebene Einsatztitel, Orte, Berichte und andere Inhalte werden niemals automatisch übersetzt oder verändert.

## Aktualisierung

Vorhandene Einsatzberichte und Metadaten bleiben bei einem normalen Plugin-Update erhalten. Vor größeren Änderungen wird trotzdem eine vollständige Sicherung der WordPress-Dateien und Datenbank empfohlen.

## Lizenz und Autor

Einsatzlyzer wird unter **GPL-2.0-or-later** veröffentlicht. Drittanbieterbestandteile behalten ihre eigenen Lizenzen. Weitere Hinweise stehen in [`THIRD_PARTY_NOTICES.md`](THIRD_PARTY_NOTICES.md).

**Copyright © 2026 Ralf Ebert. Alle Rechte vorbehalten.**
