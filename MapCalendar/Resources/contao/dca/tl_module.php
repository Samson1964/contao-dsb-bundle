<?php

declare(strict_types=1);

/*
 * Deutscher Schachbund e.V.
 *
 * @copyright  Copyright (c) 2020, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

$GLOBALS['TL_DCA']['tl_module']['palettes']['mapcalendar'] = '{title_legend},name,type;{cal_legend},dsbCal,verbandCalendars;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';

$GLOBALS['TL_DCA']['tl_module']['fields']['dsbCal'] = array
(
    'label' => &$GLOBALS['TL_LANG']['tl_module']['dsbCal'],
    'exclude' => true,
    'sql'                    => 'int (8) NULL',
'inputType' 		=> 'multiColumnWizard',
    'eval' 			=> array
    (
        'columnFields' => array
        (
            'calendar1' => array
            (
                'label'                 => &$GLOBALS['TL_LANG']['tl_module']['calendar1'],
                'exclude'               => true,
                'inputType'             => 'select',
                'foreignKey'            => 'tl_calendar.title',
                'eval'                  => ['style'=>'width:220px'],
            ),
        ),
        'tl_class' => "clr",
        'dragAndDrop' => false
    ),
    'sql' => "blob NULL"

);
$GLOBALS['TL_DCA']['tl_module']['fields']['verbandCalendars'] = array
(
    'label'			=> &$GLOBALS['TL_LANG']['tl_module']['verbandCalendars'],
    'exclude' 		=> true,
    'inputType' 		=> 'multiColumnWizard',
    'eval' 			=> array
    (
        'columnFields' => array
        (
            'mapid' => array
            (
                'label'                 => &$GLOBALS['TL_LANG']['tl_module']['mapid'],
                'exclude'               => true,
                'inputType'             => 'text',
                'eval' 			=> array('style'=>'width:100px')
            ),
            'selectTitle' => array
            (
                'label'                 => &$GLOBALS['TL_LANG']['tl_module']['selectTitle'],
                'exclude'               => true,
                'inputType'             => 'text',
                'eval' 			=> array('style'=>'width:220px')
            ),
            'activeText' => array
            (
                'label'                 => &$GLOBALS['TL_LANG']['tl_module']['activeText'],
                'exclude'               => true,
                'inputType'             => 'text',
                'eval' 			=> array('style'=>'width:140px')
            ),
            'calendar1' => array
            (
                'label'                 => &$GLOBALS['TL_LANG']['tl_module']['calendar1'],
                'exclude'               => true,
                'inputType'             => 'select',
                'foreignKey'            => 'tl_calendar.title',
                'eval'                  => ['style'=>'width:220px'],
            ),
            'calendar2' => array
            (
                'label'                 => &$GLOBALS['TL_LANG']['tl_module']['calendar2'],
                'exclude'               => true,
                'inputType'             => 'select',
                'foreignKey'            => 'tl_calendar.title',
                'eval'                  => ['includeBlankOption'=>true,'blankOptionLabel'=>'-','tl_class'=>'clr','style'=>'width:220px'],
            )
        ),
        'tl_class' => "clr",
        'dragAndDrop' => true
    ),
    'sql' => "blob NULL"
);