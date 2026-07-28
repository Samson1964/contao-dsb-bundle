# Contao DSB Bundle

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

```bash
composer require schachbulle/contao-dsb-bundle
```

Anschließend im Contao-Backend die Datenbank aktualisieren (System → Datenbank-Aktualisierung).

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

Modultypen, Templatenamen und Datenbankfelder bleiben unverändert – bestehende Module und
Inhalte müssen nicht angefasst werden.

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
