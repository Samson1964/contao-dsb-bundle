<?php

declare(strict_types=1);

/*
 * redmind Contao Project
 *
 * @copyright  Copyright (c) 2019, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

use Contao\CoreBundle\DataContainer\PaletteManipulator;
use Contao\System;

/*
 * Adjust palettes
 */
PaletteManipulator::create()
    ->addLegend('dsb_legend', 'title_legend', PaletteManipulator::POSITION_AFTER)
    ->addField('backgroundMedia', 'dsb_legend', PaletteManipulator::POSITION_APPEND)
    ->addField('size', 'dsb_legend', PaletteManipulator::POSITION_APPEND)
    ->addField('backgroundColor', 'dsb_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('default', 'tl_article');

$GLOBALS['TL_DCA']['tl_article']['fields']['backgroundMedia'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_article']['backgroundMedia'],
    'inputType' => 'fileTree',
    'exclude' => true,
    'eval' => [
        'fieldType' => 'radio',
        'multiple' => false,
        'files' => true,
        'filesOnly' => true,
        'extensions' => 'jpg,jpeg,gif,png,mp4,mov,mpg,mpeg,svg',
        'isGallery' => false,
        'tl_class' => 'w100',
    ],
    'sql' => ['type' => 'blob', 'notnull' => false],
];
$GLOBALS['TL_DCA']['tl_article']['fields']['size'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_article']['size'],
    'inputType' => 'imageSize',
    'exclude' => true,
    'options_callback' => static function () {
        return System::getContainer()->get('contao.image.sizes')->getAllOptions();
    },
    'reference' => &$GLOBALS['TL_LANG']['MSC'],
    'eval' => ['rgxp' => 'natural', 'includeBlankOption' => true, 'nospace' => true, 'helpwizard' => true, 'tl_class' => 'w50'],
    'sql' => "varchar(64) NOT NULL default ''",
];
$GLOBALS['TL_DCA']['tl_article']['fields']['backgroundColor'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_article']['backgroundColor'],
    'exclude' => true,
    'inputType' => 'select',
    'eval' => ['includeBlankOption' => false, 'tl_class' => 'clr w50'],
    'options' => [''=>'hell', 'gray'=>'grau'],
    'reference' => &$GLOBALS['TL_LANG']['tl_article']['backgroundColor.options'],
    'sql' => ['type' => 'string', 'notnull' => false],
];
