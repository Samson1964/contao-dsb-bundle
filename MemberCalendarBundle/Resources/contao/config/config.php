<?php

declare(strict_types=1);

/*
 * Deutscher Schachbund e.V.
 *
 * @copyright  Copyright (c) 2020, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

$GLOBALS['FE_MOD']['redmind']['calendar_list'] = \Redmind\MemberCalendarBundle\FrontendModule\CalendarListModule::class;
$GLOBALS['FE_MOD']['redmind']['calendar_form'] = \Redmind\MemberCalendarBundle\FrontendModule\CalenderFormModule::class;

$GLOBALS['NOTIFICATION_CENTER']['NOTIFICATION_TYPE']['member_calendar'] = [
    'event_form' => [
        'recipients' => ['admin_email', 'form_*', 'member_*'],
        'email_subject' => ['form_*', 'member_*'],
        'email_text' => ['form_*', 'member_*'],
        'email_html' => ['form_*', 'member_*'],
    ],
];
