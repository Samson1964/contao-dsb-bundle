<?php

declare(strict_types=1);

/*
 * Contao DSB Bundle
 *
 * Urspruenglich entwickelt von der redmind GmbH fuer den Deutschen Schachbund e.V.
 *
 * @copyright  Copyright (c) 2020, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

use Schachbulle\DsbBundle\FrontendModule\CalendarFormModule;
use Schachbulle\DsbBundle\FrontendModule\CalendarListModule;
use Schachbulle\DsbBundle\FrontendModule\MapCalendarModule;
use Schachbulle\DsbBundle\FrontendModule\Top10Module;
use Schachbulle\DsbBundle\FrontendModule\TopDsbModule;
use Schachbulle\DsbBundle\Helper\Helper;
use Schachbulle\DsbBundle\Model\EventTypeModel;

/*
 * Frontend-Module
 *
 * Die Schluessel entsprechen den in tl_module.type gespeicherten Werten
 * und duerfen nicht veraendert werden.
 */
$GLOBALS['FE_MOD']['redmind']['mapcalendar'] = MapCalendarModule::class;
$GLOBALS['FE_MOD']['redmind']['top10player'] = Top10Module::class;
$GLOBALS['FE_MOD']['redmind']['topDSBPlayer'] = TopDsbModule::class;
$GLOBALS['FE_MOD']['redmind']['calendar_list'] = CalendarListModule::class;
$GLOBALS['FE_MOD']['redmind']['calendar_form'] = CalendarFormModule::class;

/*
 * Modelle
 */
$GLOBALS['TL_MODELS']['tl_event_type'] = EventTypeModel::class;

/*
 * Notification Center
 */
$GLOBALS['NOTIFICATION_CENTER']['NOTIFICATION_TYPE']['member_calendar'] = [
    'event_form' => [
        'recipients' => ['admin_email', 'form_*', 'member_*'],
        'email_subject' => ['form_*', 'member_*'],
        'email_text' => ['form_*', 'member_*'],
        'email_html' => ['form_*', 'member_*'],
    ],
];

/*
 * Abwaertskompatibilitaet
 *
 * Theme-Templates rufen den Helper teilweise noch unter dem alten Namespace auf,
 * z. B. <?= \Redmind\Helper\Helper\Helper::generateCssString(...) ?>.
 */
if (!class_exists('Redmind\Helper\Helper\Helper', false)) {
    class_alias(Helper::class, 'Redmind\Helper\Helper\Helper');
}
