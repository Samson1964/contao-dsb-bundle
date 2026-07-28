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

/*
 * Paletten
 */
$GLOBALS['TL_DCA']['tl_module']['palettes']['mapcalendar'] = '{title_legend},name,type;{cal_legend},dsbCal,verbandCalendars;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';
$GLOBALS['TL_DCA']['tl_module']['palettes']['top10player'] = '{title_legend},name,type;{top10_legend},dwzFeed,eloFeed,imgSize,verbandLinks;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';
$GLOBALS['TL_DCA']['tl_module']['palettes']['topDSBPlayer'] = '{title_legend},name,type;{top10_legend},dwzFeed,eloFeed,imgSize,verbandLinks;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';
$GLOBALS['TL_DCA']['tl_module']['palettes']['calendar_list'] = '{title_legend},name,type,headline;{config_legend},jumpTo;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';
$GLOBALS['TL_DCA']['tl_module']['palettes']['calendar_form'] = '{title_legend},name,type;{config_legend},calendarUploadDir,jumpTo,nc_notification;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';

/*
 * Felder: Kalenderuebersicht mit Deutschlandkarte
 */
$GLOBALS['TL_DCA']['tl_module']['fields']['dsbCal'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['dsbCal'],
    'exclude' => true,
    'inputType' => 'multiColumnWizard',
    'eval' => [
        'columnFields' => [
            'calendar1' => [
                'label' => &$GLOBALS['TL_LANG']['tl_module']['calendar1'],
                'exclude' => true,
                'inputType' => 'select',
                'foreignKey' => 'tl_calendar.title',
                'eval' => ['style' => 'width:220px'],
            ],
        ],
        'tl_class' => 'clr',
        'dragAndDrop' => false,
    ],
    'sql' => 'blob NULL',
];

$GLOBALS['TL_DCA']['tl_module']['fields']['verbandCalendars'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['verbandCalendars'],
    'exclude' => true,
    'inputType' => 'multiColumnWizard',
    'eval' => [
        'columnFields' => [
            'mapid' => [
                'label' => &$GLOBALS['TL_LANG']['tl_module']['mapid'],
                'exclude' => true,
                'inputType' => 'text',
                'eval' => ['style' => 'width:100px'],
            ],
            'selectTitle' => [
                'label' => &$GLOBALS['TL_LANG']['tl_module']['selectTitle'],
                'exclude' => true,
                'inputType' => 'text',
                'eval' => ['style' => 'width:220px'],
            ],
            'activeText' => [
                'label' => &$GLOBALS['TL_LANG']['tl_module']['activeText'],
                'exclude' => true,
                'inputType' => 'text',
                'eval' => ['style' => 'width:140px'],
            ],
            'calendar1' => [
                'label' => &$GLOBALS['TL_LANG']['tl_module']['calendar1'],
                'exclude' => true,
                'inputType' => 'select',
                'foreignKey' => 'tl_calendar.title',
                'eval' => ['style' => 'width:220px'],
            ],
            'calendar2' => [
                'label' => &$GLOBALS['TL_LANG']['tl_module']['calendar2'],
                'exclude' => true,
                'inputType' => 'select',
                'foreignKey' => 'tl_calendar.title',
                'eval' => ['includeBlankOption' => true, 'blankOptionLabel' => '-', 'tl_class' => 'clr', 'style' => 'width:220px'],
            ],
        ],
        'tl_class' => 'clr',
        'dragAndDrop' => true,
    ],
    'sql' => 'blob NULL',
];

/*
 * Felder: Top-Spieler
 */
$GLOBALS['TL_DCA']['tl_module']['fields']['dwzFeed'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['dwzFeed'],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['tl_class' => 'clr'],
    'sql' => 'varchar(255) NULL',
];

$GLOBALS['TL_DCA']['tl_module']['fields']['eloFeed'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['eloFeed'],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['tl_class' => 'clr'],
    'sql' => 'varchar(255) NULL',
];

$GLOBALS['TL_DCA']['tl_module']['fields']['verbandLinks'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['verbandLinks'],
    'exclude' => true,
    'inputType' => 'multiColumnWizard',
    'eval' => [
        'columnFields' => [
            'abbr' => [
                'label' => &$GLOBALS['TL_LANG']['tl_module']['abbr'],
                'exclude' => true,
                'inputType' => 'text',
                'eval' => ['style' => 'width:180px'],
            ],
            'linkid' => [
                'label' => &$GLOBALS['TL_LANG']['tl_module']['linkid'],
                'exclude' => true,
                'inputType' => 'text',
                'eval' => ['tl_class' => 'clr', 'style' => 'width:680px'],
            ],
        ],
        'tl_class' => 'clr',
        'disableSorting' => true,
    ],
    'sql' => 'blob NULL',
];

/*
 * Felder: Mitglieder-Terminverwaltung
 */
$GLOBALS['TL_DCA']['tl_module']['fields']['calendarUploadDir'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['calendarUploadDir'],
    'exclude' => true,
    'inputType' => 'fileTree',
    'eval' => ['mandatory' => true, 'fieldType' => 'radio', 'tl_class' => 'clr'],
    'sql' => 'binary(16) NULL',
];
