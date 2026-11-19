# Changelog

**Stillgelegt am 19.11.2026.** Aufgeteilt auf contao-mapcalendar-bundle,
contao-top10-bundle, contao-membercalendar-bundle und contao-dsblayout-bundle.

## 1.0.0 – 28.07.2026

Zusammenführung der vier Erweiterungen aus `src/redmind/` zu einem installierbaren
Contao-Bundle (`schachbulle/contao-dsb-bundle`, Namespace `Schachbulle\DsbBundle`)
sowie vollständige PHP-8-Kompatibilität.

### Behobene Fehler (fatal)

* `Patchwork\Utf8` wird nicht mehr verwendet. Die Klasse existiert in aktuellen
  Contao-Installationen nicht mehr; `CalendarListModule` und `CalenderFormModule`
  brachen dadurch beim Aufruf im Backend mit einem Fatal Error ab.
* `prepareCalendarEventForm($data = [], $objMember)` hatte einen optionalen Parameter
  vor einem erforderlichen (Deprecated seit PHP 8.0). Reihenfolge getauscht.
* `contao.slug`-Aufruf im Alias-Generator konnte mit `null` als Seiten-ID einen
  TypeError auslösen, wenn der Kalender nicht gefunden wurde.
* Der SQL-Join in `findUpcomingByPidsFilteredByType()` selektierte ein nicht
  qualifiziertes `id` – jetzt `tl_calendar_events.id`.

### Behobene PHP-8-Warnungen

* `Helper::generateCssString()`: Zugriffe auf `img.src`, `img.srcset`, `sources`,
  `media` und `src` sind abgesichert; `explode()` wird nicht mehr auf `null` angewendet.
* `MapCalendarModule`: `dsbCal`, `calendar1`, `calendar2`, `selectTitle` und `activeText`
  werden geprüft, bevor sie gelesen werden. `foreach` über einen leeren `dsbCal`-Wert
  ist nicht mehr möglich.
* `Top10Module` / `TopDsbModule`: `$ratings` war undefiniert, wenn die Feed-Datei fehlte;
  `$lvlinks[...]` und `$ratings[$key]` werden jetzt geprüft.
* `CalendarFormModule`: sämtliche Zugriffe auf `$data[...]` und `$arrData[...]` abgesichert,
  `$arrTokens` wird initialisiert, `$_SESSION['FILES']` wird mit `isset` geprüft.
  Array-Werte in Notification-Tokens werden zu Strings zusammengefasst, statt eine
  „Array to string conversion" auszulösen.
* `CalendarListModule`: Rückgabewerte von `MemberModel::findByPk()` und
  `PageModel::findByPk()` werden auf `null` geprüft.
* `FrontendListener`: `preg_match()` wird nicht mehr mit `null` aufgerufen,
  `FilesModel::findByPk()` wird auf `null` geprüft, `$hl['unit']` ist abgesichert.
* Templates: `$count` wird initialisiert (`mod_mapcalendar_inner`, `mod_calendar_list`),
  Array-Zugriffe auf `$player[...]` und `$l[...]` sind abgesichert.

### Ersetzte veraltete APIs

* `strftime()` (deprecated ab PHP 8.1, entfällt in PHP 9) → `date()` bzw. `Contao\Date::parse('F', …)`
  für den Monatsnamen. Damit entfällt auch `setlocale(LC_TIME, 'de_DE')`, das auf den
  meisten Servern ohnehin wirkungslos war.
* `deserialize()` → `Contao\StringUtil::deserialize()`
* `TL_MODE` → `contao.routing.scope_matcher`
* `TL_ROOT` und `\Picture::create()` → `contao.image.studio` (FigureBuilder)
* `System::getImageSizes()` → `options_callback` mit dem Service `contao.image.sizes`
* `Haste\Dca\PaletteManipulator` → `Contao\CoreBundle\DataContainer\PaletteManipulator`
* `Haste\Model\Model` → `Contao\Model`
* Root-Namespace-Aliase (`\Model`, `\CalendarEventsModel`, `\Input`, `\System`, `\Template`)
  → vollqualifizierte `Contao\…`-Klassen
* `catch (Exception …)` innerhalb eines Namespace fing nie etwas ab → entfernt bzw. ersetzt

### Struktur

* Ein Bundle statt vier: `Schachbulle\DsbBundle` mit Contao-Manager-Plugin,
  DI-Extension und `services.yaml`.
* Die Hooks `getContentElement` und `compileArticle` werden über Service-Tags
  registriert statt über `$GLOBALS['TL_HOOKS']`.
* `Top10Module` und `TopModuleDSB` teilen sich jetzt die Basisklasse
  `AbstractTopPlayerModule`; die Backend-Erkennung liegt in `AbstractDsbModule`.
* `TopModuleDSB` heißt jetzt `TopDsbModule`, `CalenderFormModule` heißt `CalendarFormModule`
  (Modultypen in der Datenbank bleiben unverändert).
* Alle Assets liegen gesammelt unter `web/bundles/schachbulledsb/`.
* Verwaiste Kopie `src/redmind/CalendarEventsRMModel.php` entfernt (war über keinen
  psr-4-Eintrag erreichbar).
* Für Theme-Templates bleibt `\Redmind\Helper\Helper\Helper` als Klassen-Alias erhalten.

### Verhaltensänderungen

* Spielerfotos werden über den Contao-ImageStudio aufgelöst statt über `file_exists()`
  relativ zum aktuellen Arbeitsverzeichnis. Fotos, die bisher wegen des falschen
  Basisverzeichnisses nie gefunden wurden, können dadurch jetzt erscheinen.
* In `Helper::generateCssString()` wird die `-webkit-min-device-pixel-ratio`-Query für
  `<source>`-Einträge nur noch erzeugt, wenn tatsächlich eine Dichteangabe vorhanden ist
  (so war es im Quelltext kommentiert, die alte Prüfung traf jedoch immer zu).

---

# Historie vor der Bundle-Umstellung

## 23.09.2025

* Fix: Kalendereditor zeigt kein Beschreibungsfeld -> skin vom TinyMCE hat sich geändert von contao auf oxide

## 09.09.2025

* Anpassung PHP 8
* Fix: Non-static method Redmind\Helper\Helper\Helper::generateCssString() cannot be called statically in `<?=\Redmind\Helper\Helper\Helper::generateCssString($this->picture,"newsteaser_".$this->id);?>`
* Fix: Warning: Undefined array key 2 in src/redmind/Helper/Helper/Helper.php (line 54)
* Fix: Warning: Undefined array key "dsb" in src/redmind/MapCalendar/FrontendModule/MapCalendarModule.php (line 98)
* Fix: Warning: Undefined array key "calendar1" in src/redmind/MapCalendar/FrontendModule/MapCalendarModule.php (line 101)
* Fix: Warning: Undefined array key "mapid" in src/redmind/MapCalendar/Resources/contao/templates/mod_mapcalendar.html5 (line 10)

## 24.06.2025

* Fix: Attempted to load class "Utf8" from namespace "Patchwork" in MapCalendar/FrontendModule/MapCalendarModule.php (line 48) -> Utf8::strtoupper ersetzt durch strtoupper

## 19.12.2024

* Fix: Attempted to load class "Utf8" from namespace "Patchwork" in Top10Bundle/FrontendModule/Top10Module.php (line 46) -> Utf8::strtoupper ersetzt durch strtoupper
* Fix: Attempted to load class "Utf8" from namespace "Patchwork" in Top10Bundle/FrontendModule/TopModuleDSB.php (line 46) -> Utf8::strtoupper ersetzt durch strtoupper

## 23.06.2022

* Terminbearbeitung mod_calendar_form.html5: Das optionale Bild wurde in voller Größe angezeigt -> beschränkt auf 600px Breite und picture-Tag durch image-Tag ersetzt
* CalendarListModule.php: Termin wurde nach Löschung in Liste weiter aufgeführt. Schuld war der Seitencache. Also kein Fehler im Modul.

## 27.04.2022

* Top10Bundle - Template mod_top10player: DAMEN geändert auf FRAUEN (Wunsch Arne)
* MapCalendar - Template mod_mapcalendar_inner: Verlinkung des Kalenders "Alle Termine anzeigen" geändert -> Name "Alle DSB-Termine anzeigen" (Wunsch Arne)
