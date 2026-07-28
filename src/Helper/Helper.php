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

namespace Schachbulle\DsbBundle\Helper;

use Contao\System;

/**
 * Hilfsfunktionen zur Ausgabe eines Contao-Bildes als CSS-Hintergrundbild.
 *
 * Wird aus Templates heraus statisch aufgerufen, z. B.:
 * <?= \Schachbulle\DsbBundle\Helper\Helper::generateCssString($this->picture, 'newsteaser_'.$this->id) ?>
 */
class Helper
{
    /**
     * Erzeugt CSS-Regeln, die ein Bild als background-image eines ::before-Elements setzen.
     *
     * @param mixed  $image  Template-Daten eines Bildes mit den Schluesseln "img" und "sources"
     * @param string $idname ID des Zielelements
     *
     * @return string CSS-Regeln oder ein leerer String, wenn kein Bild vorliegt
     */
    public static function generateCssString($image, string $idname): string
    {
        // Ohne Bildquelle gibt es nichts auszugeben
        if (!\is_array($image) || empty($image['img']['src'])) {
            return '';
        }

        $cssstring = '#'.$idname.'::before{';
        $cssstring .= 'background-image: url(\''.$image['img']['src'].'\');';
        $cssstring .= '} ';

        // Media-Queries mit Pixeldichte fuer das Hauptbild erzeugen
        foreach (self::splitSrcset($image['img']['srcset'] ?? null) as $scr) {
            $matches = [];

            if (!preg_match('/(.*)\s(\d*\.\d*|\d*)/', $scr, $matches)) {
                continue;
            }

            $cssstring .= '@media (-webkit-min-device-pixel-ratio: '.$matches[2].') {';
            $cssstring .= '.'.$idname.'::before{';
            $cssstring .= 'background-image: url(\''.$matches[1].'\');';
            $cssstring .= '}} ';
        }

        foreach (self::toArray($image['sources'] ?? null) as $s) {
            if (!\is_array($s)) {
                continue;
            }

            $media = (string) ($s['media'] ?? '');

            foreach (self::splitSrcset($s['srcset'] ?? null) as $scr) {
                $matches = [];
                preg_match('/(.*)\s(\d*\.\d*|\d*)/', $scr, $matches);

                // Nur bei vorhandener Dichteangabe (1x, 1.334, ...) eine device-pixel-ratio-Query
                // erzeugen, sonst greift allein die Breiten-Query des <source>-Elements
                if (isset($matches[2]) && '' !== $matches[2]) {
                    $cssstring .= '@media '.$media.' and (-webkit-min-device-pixel-ratio: '.round((float) $matches[2], 2).') {';
                    $cssstring .= '.'.$idname.'::before{';
                    $cssstring .= 'background-image: url(\''.$matches[1].'\');';
                    $cssstring .= '}} ';
                } else {
                    $cssstring .= '@media '.$media.'{';
                    $cssstring .= '.'.$idname.'::before{';
                    $cssstring .= 'background-image: url(\''.($s['src'] ?? '').'\');';
                    $cssstring .= '}} ';
                }
            }
        }

        return $cssstring;
    }

    /**
     * Liefert die Template-Daten (img/sources) eines skalierten Bildes.
     *
     * Ersatz fuer das in Contao 5 entfernte \Picture::create()->getTemplateData().
     * Existiert die Datei nicht, wird null zurueckgegeben.
     *
     * @param string|null $path Pfad relativ zum Projektverzeichnis
     * @param mixed       $size Bildgroesse als Array, ID oder serialisierter Wert
     *
     * @return array<string,mixed>|null
     */
    public static function getPictureData(?string $path, $size = null): ?array
    {
        if (null === $path || '' === $path) {
            return null;
        }

        $figure = System::getContainer()
            ->get('contao.image.studio')
            ->createFigureBuilder()
            ->fromPath($path)
            ->setSize($size)
            ->buildIfResourceExists()
        ;

        if (null === $figure) {
            return null;
        }

        $data = $figure->getLegacyTemplateData();

        return \is_array($data['picture'] ?? null) ? $data['picture'] : null;
    }

    /**
     * Zerlegt ein srcset-Attribut in seine Einzelquellen.
     *
     * @param mixed $srcset
     *
     * @return array<int,string>
     */
    private static function splitSrcset($srcset): array
    {
        if (!\is_string($srcset) || '' === $srcset) {
            return [];
        }

        return explode(', ', $srcset);
    }

    /**
     * Liefert immer ein Array zurueck, auch wenn der Wert null oder skalar ist.
     *
     * @param mixed $value
     */
    private static function toArray($value): array
    {
        return \is_array($value) ? $value : [];
    }
}
