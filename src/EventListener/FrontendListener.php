<?php

declare(strict_types=1);

/*
 * Contao DSB Bundle
 *
 * Urspruenglich entwickelt von der redmind GmbH fuer den Deutschen Schachbund e.V.
 *
 * @copyright  Copyright (c) 2019, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

namespace Schachbulle\DsbBundle\EventListener;

use Contao\ContentModel;
use Contao\FilesModel;
use Contao\FrontendTemplate;
use Contao\Module;
use Contao\StringUtil;
use Schachbulle\DsbBundle\Helper\Helper;

/**
 * Frontend-Anpassungen des DSB-Layouts.
 *
 * Registriert wird der Listener ueber Service-Tags (siehe Resources/config/services.yaml).
 */
class FrontendListener
{
    /**
     * Umschliesst Inhaltselemente mit einer Bootstrap-Spalte und formatiert H1-Ueberschriften.
     *
     * Hook: getContentElement
     *
     * @param ContentModel $contentModel Datensatz des Inhaltselements
     * @param string       $buffer       Bisher erzeugtes HTML
     * @param object       $element      Instanz des Inhaltselements
     */
    public function onGetContentElement(ContentModel $contentModel, string $buffer, $element): string
    {
        $cssID = (string) $contentModel->cssID;

        if (
            !$contentModel->simple_columns
            && !preg_match('/(col\-)/', $cssID)
            && !preg_match('/nocols/', $cssID)
            && 'tabcontrol' !== $contentModel->type
            && 'tributeslist' !== $contentModel->type
            && 'timelineSliderElement' !== $contentModel->type
        ) {
            // Sonderfall HTML-Element: enthaelt es inline bereits "nocols" oder eine Spaltenklasse,
            // wird nichts veraendert
            if ('html' === $contentModel->type && (preg_match('/nocols/', $buffer) > 0 || preg_match('/(col\-)/', $buffer) > 0)) {
                return $buffer;
            }

            // Nur Elemente direkt im Artikel bekommen eine eigene Zeile
            if ('tl_article' === $contentModel->ptable) {
                $buffer = '<div class="col-12">'.$buffer.'</div>';
            }
        }

        if ('headline' !== $contentModel->type) {
            return $buffer;
        }

        $hl = StringUtil::deserialize($contentModel->headline, true);

        if ('h1' !== ($hl['unit'] ?? '')) {
            return $buffer;
        }

        if (strpos($buffer, '//') > 0) {
            // Zentrierte Ueberschrift
            if (strpos($buffer, 'class="') > 0) {
                $buffer = str_replace('class="', 'class="centered ', $buffer);
            } else {
                $buffer = str_replace('<h1>', '<h1 class="centered">', $buffer);
            }
        }

        if (strpos($buffer, '//') > 0 && false === strpos($buffer, '<span>')) {
            $buffer = str_replace('//', '//<span>', str_replace('</h1>', '</span></h1>', $buffer));
        }

        return $buffer;
    }

    /**
     * Erzeugt aus dem Hintergrundbild eines Artikels die passenden CSS-Regeln.
     *
     * Hook: compileArticle
     *
     * @param FrontendTemplate     $objTemplate Template des Artikels
     * @param array<string,mixed>  $arrData     Datensatz des Artikels
     * @param Module               $objModule   Artikel-Modul
     */
    public function onCompileArticle(FrontendTemplate $objTemplate, array $arrData, Module $objModule): void
    {
        if (empty($arrData['backgroundMedia'])) {
            return;
        }

        $backgroundContent = '';
        $cssstring = '';
        $file = FilesModel::findByPk($arrData['backgroundMedia']);

        if (null !== $file && $file->path) {
            if (!empty($arrData['size'])) {
                // Bildgroesse gewaehlt: responsive Hintergrundbilder erzeugen
                $cssstring = $this->buildBackgroundCss(
                    (string) $file->path,
                    StringUtil::deserialize($arrData['size']),
                    $this->extractCssId($arrData)
                );
            } else {
                // Keine Bildgroesse gewaehlt: Originaldatei als Hintergrund verwenden
                $backgroundContent = 'background-image: url('.$file->path.');';
            }
        }

        if ('' !== $cssstring) {
            $objTemplate->cssstuff = '<style>'.$cssstring.'</style>';
        }

        $objTemplate->style2 = ($arrData['style'] ?? '').' '.$backgroundContent;
    }

    /**
     * Baut die CSS-Regeln fuer ein skaliertes Hintergrundbild inkl. Media-Queries.
     *
     * @param mixed $size Bildgroesse als Contao-Array oder ID
     */
    private function buildBackgroundCss(string $path, $size, string $cssId): string
    {
        $image = Helper::getPictureData($path, $size);

        if (null === $image || empty($image['img']['src'])) {
            return '';
        }

        $cssstring = '#'.$cssId.'{';
        $cssstring .= 'background-image: url(\''.$image['img']['src'].'\');';
        $cssstring .= '} ';

        $sources = \is_array($image['sources'] ?? null) ? array_reverse($image['sources']) : [];

        foreach ($sources as $s) {
            if (!\is_array($s)) {
                continue;
            }

            $media = (string) ($s['media'] ?? '');
            $srcset = (string) ($s['srcset'] ?? '');

            foreach ('' === $srcset ? [] : explode(', ', $srcset) as $d) {
                $matches = [];

                if (preg_match('/(.*)\s(\d*\.\d*|\d*)/', $d, $matches) && '' !== $matches[2]) {
                    $cssstring .= '@media '.$media.' and (-webkit-min-device-pixel-ratio: '.$matches[2].') {';
                    $cssstring .= '#'.$cssId.'{';
                    $cssstring .= 'background-image: url(\''.$matches[1].'\');';
                    $cssstring .= '}} ';
                } else {
                    $cssstring .= '@media '.$media.'{';
                    $cssstring .= '#'.$cssId.'{';
                    $cssstring .= 'background-image: url(\''.($s['src'] ?? '').'\');';
                    $cssstring .= '}} ';
                }
            }
        }

        return $cssstring;
    }

    /**
     * Liest die erste CSS-ID aus dem Artikel-Datensatz.
     *
     * @param array<string,mixed> $arrData
     */
    private function extractCssId(array $arrData): string
    {
        $cssID = $arrData['cssID'] ?? null;

        if (!\is_array($cssID)) {
            $cssID = StringUtil::deserialize($cssID, true);
        }

        return (string) ($cssID[0] ?? '');
    }
}
