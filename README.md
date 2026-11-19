# Contao DSB Bundle

> **⚠️ Veraltet – wird nicht mehr weiterentwickelt (19.11.2026).**
> Der Inhalt ist auf vier eigenständige Bundles aufgeteilt:
>
> | Bereich | Nachfolger |
> | --- | --- |
> | Kalenderübersicht mit Deutschlandkarte | [contao-mapcalendar-bundle](https://github.com/Samson1964/contao-mapcalendar-bundle) |
> | Top-10-Spieler (offen und Senioren) | [contao-top10-bundle](https://github.com/Samson1964/contao-top10-bundle) |
> | Mitglieder-Terminverwaltung | [contao-membercalendar-bundle](https://github.com/Samson1964/contao-membercalendar-bundle) |
> | Layout-Helfer | [contao-dsblayout-bundle](https://github.com/Samson1964/contao-dsblayout-bundle) |
>
> Version 1.0.0 dieses Bundles lief nie produktiv. Sie enthält einen Fehler im
> Terminformular: `CalendarEventsHasteModel` erbt von `Contao\Model` statt von
> `Haste\Model\Model`, wodurch die Veranstaltungsarten beim Speichern verloren gehen.
> Die Nachfolger beheben das.

Contao-4.13-Erweiterung mit den Frontend-Modulen und Layout-Helfern für die Website des
Deutschen Schachbundes.

Das Bundle fasst vier zuvor getrennt im Ordner `src/redmind/` abgelegte Erweiterungen
zu einem installierbaren Composer-Paket zusammen und stellt die Kompatibilität mit PHP 8 her.

## Inhalt

| Bereich | Modultyp | Beschreibung |
| --- | --- | --- |
| Kalenderkarte | `mapcalendar` | Terminübersicht mit anklickbarer Deutschlandkarte, Filter nach Veranstaltungsart |
| Top-Spieler | `top10player` | Top 10 nach DWZ/ELO (offen, Frauen, Junioren, Juniorinnen) |
| Top-Spieler Senioren | `topDSBPlayer` | Top 10 der Altersklassen 50+, 65+, 75+ |
| Mitglieder-Termine | `calendar_list` | Liste der eigenen Termine eines angemeldeten Mitglieds |
| Mitglieder-Termine | `calendar_form` | Formular zum Anlegen und Bearbeiten eigener Termine |
| Layout-Helfer | – | Bootstrap-Spalten für Inhaltselemente, H1-Formatierung, Artikel-Hintergrundbilder |

## Voraussetzungen

* PHP 7.4 oder 8.x
* Contao 4.13 LTS
* [MultiColumnWizard](https://packagist.org/packages/menatwork/contao-multicolumnwizard-bundle) ^3.4
* [Haste](https://packagist.org/packages/codefog/contao-haste) **^4.24** (Formular der Mitglieder-Termine)
* [Notification Center](https://packagist.org/packages/terminal42/notification_center) ^1.6

### Warum Haste 4 und nicht Haste 5?

Haste 5 hat den Namespace von `Haste\Form\Form` auf `Codefog\HasteBundle\Form\Form`
umgestellt und die Argumentreihenfolge von `addSubmitFormField()` vertauscht. Das
Formularmodul nutzt die Haste-4-API, deshalb ist die Abhängigkeit auf `^4.24` festgelegt.

Daraus folgt auch die Grenze beim Notification Center: ab Version 1.7 verlangt es
zwingend Haste ^5.0. Solange dieses Bundle auf Haste 4 läuft, bleibt das Notification
Center bei 1.6.x.

Ein Wechsel auf Haste 5 ist überschaubar – betroffen ist ausschließlich
`src/FrontendModule/CalendarFormModule.php`:

1. `use Haste\Form\Form;` → `use Codefog\HasteBundle\Form\Form;`
2. `addSubmitFormField('submit', $label)` → `addSubmitFormField($label, 'submit')`
3. In der `composer.json` `^4.24` → `^5.0` und Notification Center auf `^1.7` heben

## Installation

### Vorab prüfen

Das Bundle ist an Haste 4 gebunden (siehe oben). Deshalb zuerst auf dem Zielsystem
kontrollieren, was dort installiert ist:

```bash
composer show codefog/contao-haste terminal42/notification_center
```

Meldet das Haste 5.x oder Notification Center 1.7.x, lässt sich das Bundle in dieser
Fassung nicht installieren – dann vorher auf die Haste-5-Variante umstellen.

### Paketquelle

Sobald das Repository auf [Packagist](https://packagist.org) eingetragen ist:

```bash
composer require schachbulle/contao-dsb-bundle
```

Ohne Packagist-Eintrag das GitHub-Repository als VCS-Quelle in die `composer.json`
des Projekts eintragen:

```json
"repositories": [
    { "type": "vcs", "url": "https://github.com/Samson1964/contao-dsb-bundle" }
]
```

und danach `composer require schachbulle/contao-dsb-bundle:^1.0`.

### Advisory-Sperre

Composer ab Version 2.9 verweigert die Installation von Contao 4.13, weil für jede
4.13-Version offene Security-Advisories vorliegen. Falls die Installation daran scheitert:

```bash
composer config policy.advisories.block false
```

### Danach

Assets und Datenbank aktualisieren:

```bash
vendor/bin/contao-console contao:install
vendor/bin/contao-console cache:clear --env=prod
```

Anschließend im Backend unter System → Datenbank-Aktualisierung den Vorschlag **prüfen**:
Es dürfen keine Änderungen an `tl_module`, `tl_calendar`, `tl_calendar_events`,
`tl_member` oder `tl_article` nötig sein, da alle Feldnamen und -typen unverändert sind.
Werden dort `DROP`-Anweisungen vorgeschlagen, nicht ausführen und erst der Ursache nachgehen.

## Migration von `src/redmind/`

Bisher lagen die Dateien direkt im Projekt und wurden über `autoload.psr-4` der
`composer.json` des Servers eingebunden. Nach der Umstellung sind folgende Schritte nötig:

1. **Alte psr-4-Einträge entfernen.** Diese Blöcke aus der `composer.json` des Servers löschen:

   ```json
   "Redmind\\Helper\\": "src/redmind/Helper/",
   "Redmind\\Top10Bundle\\": "src/redmind/Top10Bundle/",
   "Redmind\\MapCalendar\\": "src/redmind/MapCalendar/",
   "Redmind\\MemberCalendarBundle\\": "src/redmind/MemberCalendarBundle/"
   ```

   Der Eintrag `"classmap": ["app/ContaoManagerPlugin.php"]` bleibt bestehen, sofern dort
   noch andere Bundles registriert werden. Falls `app/ContaoManagerPlugin.php` ausschließlich
   die vier Redmind-Bundles registriert hat, können diese Zeilen entfallen – das Bundle
   registriert sich über sein eigenes Contao-Manager-Plugin.

2. **Ordner `src/redmind/` löschen.**

3. **Asset-Pfade prüfen.** Die öffentlichen Dateien liegen jetzt gesammelt unter
   `web/bundles/schachbulledsb/` statt unter `bundles/redmindmapcalendar/`,
   `bundles/redmindtop10/` und `bundles/redmindmembercalendar/`. Die mitgelieferten
   Templates sind bereits angepasst. Falls im Theme eigene Kopien der Templates liegen
   (`templates/mod_mapcalendar.html5` usw.), müssen dort die Pfade nachgezogen werden.

4. **Theme-Templates mit Helper-Aufruf.** Aufrufe wie

   ```php
   <?= \Redmind\Helper\Helper\Helper::generateCssString($this->picture, 'newsteaser_'.$this->id) ?>
   ```

   funktionieren weiterhin: Das Bundle registriert einen Klassen-Alias auf den alten Namen.
   Empfohlen ist trotzdem die Umstellung auf

   ```php
   <?= \Schachbulle\DsbBundle\Helper\Helper::generateCssString($this->picture, 'newsteaser_'.$this->id) ?>
   ```

5. **Cache leeren** (`vendor/bin/contao-console cache:clear --env=prod`).

Modultypen, Templatenamen und Datenbankfelder bleiben unverändert – **die im Backend
angelegten Frontend-Module müssen nicht angefasst werden.** `tl_module.type` speichert
weiterhin `mapcalendar`, `top10player`, `topDSBPlayer`, `calendar_list` und `calendar_form`;
diese Schlüssel registriert das Bundle unverändert, nur die dahinterliegenden Klassen sind neu.

### Eigene Template-Kopien im Theme finden

Das ist der einzige Punkt, an dem etwas still kaputtgehen kann: Liegt im Projekt eine
eigene Kopie eines der acht Templates, zeigt sie noch auf die alten Asset-Pfade, und
JavaScript (Karte, Slider, Datumsauswahl) lädt nicht mehr.

```bash
grep -rl "bundles/redmind" templates/ src/ 2>/dev/null
```

In allen Treffern `bundles/redmindmapcalendar/`, `bundles/redmindtop10/` und
`bundles/redmindmembercalendar/` durch `bundles/schachbulledsb/` ersetzen.

## Hinweis zu Contao 4.13

Contao 4.13 LTS wird von Packagist inzwischen mit offenen Security-Advisories geführt.
`composer require` bricht deshalb je nach Composer-Version mit einer Advisory-Meldung ab.
Mittelfristig ist ein Umstieg auf Contao 5 einzuplanen; das Bundle vermeidet bereits
weitgehend die in Contao 5 entfernten Legacy-APIs.

## Tests

```bash
composer install
vendor/bin/phpunit
```

## Lizenz

Proprietär. Der ursprüngliche Code stammt von der redmind GmbH und wurde für den
Deutschen Schachbund e.V. entwickelt; die Urheberrechtsvermerke sind in allen Dateien
erhalten geblieben.
