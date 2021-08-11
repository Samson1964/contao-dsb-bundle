<?php

declare(strict_types=1);

/*
 * Deutscher Schachbund e.V.
 *
 * @copyright  Copyright (c) 2020, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

$GLOBALS['TL_DCA']['tl_module']['palettes']['top10player'] = '{title_legend},name,type;{top10_legend},dwzFeed,eloFeed,imgSize,verbandLinks;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';
$GLOBALS['TL_DCA']['tl_module']['palettes']['topDSBPlayer'] = '{title_legend},name,type;{top10_legend},dwzFeed,eloFeed,imgSize,verbandLinks;{protected_legend:hide},protected;{expert_legend:hide},guests,cssID';

$GLOBALS['TL_DCA']['tl_module']['fields']['dwzFeed'] = array
(
    'label' => &$GLOBALS['TL_LANG']['tl_module']['dwzFeed'],
    'exclude' => true,
    'inputType' => 'text',
    'eval'      => ['tl_class' => 'clr'],
    'sql'       => 'varchar (255) NULL',
);
$GLOBALS['TL_DCA']['tl_module']['fields']['eloFeed'] = array
(
    'label' => &$GLOBALS['TL_LANG']['tl_module']['eloFeed'],
    'exclude' => true,
    'inputType' => 'text',
    'eval'      => ['tl_class' => 'clr'],
    'sql'       => 'varchar (255) NULL',
);
$GLOBALS['TL_DCA']['tl_module']['fields']['verbandLinks'] = array
(
    'label'			=> &$GLOBALS['TL_LANG']['tl_module']['verbandLinks'],
    'exclude' 		=> true,
    'inputType' 		=> 'multiColumnWizard',
    'eval' 			=> array
    (
        'columnFields' => array
        (
            'abbr' => array
            (
                'label'                 => &$GLOBALS['TL_LANG']['tl_module']['abbr'],
                'exclude'               => true,
                'inputType'             => 'text',
                'eval' 			=> array('style'=>'width:180px')
            ),
            'linkid' => array
            (
                'label'                 => &$GLOBALS['TL_LANG']['tl_module']['linkid'],
                'exclude'               => true,
                'inputType'             => 'text',
                'eval'                  => ['tl_class'=>'clr','style'=>'width:680px'],
            )
        ),
        'tl_class' => "clr",
        'disableSorting' => true
    ),
    'sql' => "blob NULL"
);
