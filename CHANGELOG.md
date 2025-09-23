23.09.2025

* Fix: Kalendereditor zeigt kein Beschreibungsfeld -> skin vom TinyMCE hat sich geändert von contao auf oxide

09.09.2025

* Anpassung PHP 8
* Fix: Non-static method Redmind\Helper\Helper\Helper::generateCssString() cannot be called statically in <?=\Redmind\Helper\Helper\Helper::generateCssString($this->picture,"newsteaser_".$this->id);?>
* Fix: Warning: Undefined array key 2 in src/redmind/Helper/Helper/Helper.php (line 54) 
* Fix: Warning: Undefined array key "dsb" in src/redmind/MapCalendar/FrontendModule/MapCalendarModule.php (line 98) 
* Fix: Warning: Undefined array key "calendar1" in src/redmind/MapCalendar/FrontendModule/MapCalendarModule.php (line 101) 
* Fix: Warning: Undefined array key "mapid" in src/redmind/MapCalendar/Resources/contao/templates/mod_mapcalendar.html5 (line 10) 

24.06.2025

* Fix: Attempted to load class "Utf8" from namespace "Patchwork". Did you forget a "use" statement for another namespace? in MapCalendar/FrontendModule/MapCalendarModule.php (line 48) -> Utf8::strtoupper ersetzt durch strtoupper

19.12.2024

* Fix: Attempted to load class "Utf8" from namespace "Patchwork". Did you forget a "use" statement for another namespace? in Top10Bundle/FrontendModule/Top10Module.php (line 46) -> Utf8::strtoupper ersetzt durch strtoupper
* Fix: Attempted to load class "Utf8" from namespace "Patchwork". Did you forget a "use" statement for another namespace? in Top10Bundle/FrontendModule/TopModuleDSB.php (line 46) -> Utf8::strtoupper ersetzt durch strtoupper

23.06.2022

* Terminbearbeitung mod_calendar_form.html5: Das optionale Bild wurde in voller Größe angezeigt -> beschränkt auf 600px Breite und picture-Tag durch image-Tag ersetzt
* CalendarListModule.php: Termin wurde nach Löschung in Liste weiter aufgeführt. Schuld war der Seitencache. Also kein Fehler im Modul.

27.04.2022

* Top10Bundle - Template mod_top10player: DAMEN geändert auf FRAUEN (Wunsch Arne)
* MapCalendar - Template mod_mapcalendar_inner: Verlinkung des Kalenders "Alle Termine anzeigen" geändert -> Name "Alle DSB-Termine anzeigen" (Wunsch Arne)
