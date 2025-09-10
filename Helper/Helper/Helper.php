<?php

declare(strict_types=1);

/*
 * Deutscher Schachbund e.V.
 *
 * @copyright  Copyright (c) 2020, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

namespace Redmind\Helper\Helper;



use Contao\Image;

class Helper
{

    public static function generateCssString($image , $idname)
    {
        $cssstring="";
        if(!$image['img']['src']) return;
        $cssstring = '#' . $idname . '::before{';
        $cssstring .= 'background-image: url(\'' . $image['img']['src'] . '\');';
        $cssstring .= '} ';

        //Create media queries with density for main image
        $srcset = explode(', ', $image['img']['srcset']);
        if ($srcset) {
            foreach ($srcset as $scr) {
                $matches = [];
                $pattern = '/(.*)\s(\d*\.\d*|\d*)/';
                preg_match($pattern, $scr, $matches);
                if ($matches) {
                    $cssstring .= '@media (-webkit-min-device-pixel-ratio: ' . $matches[2] . ') {';
                    $cssstring .= '.' . $idname . '::before{';
                    $cssstring .= 'background-image: url(\'' . $matches[1] . '\');';
                    $cssstring .= '}} ';
                }
            }
        }
        if (\is_array($image['sources'])) {
            foreach ($image['sources'] as $s) {
                $srcset = explode(', ', $s['srcset']);
                if ($srcset) {
                    foreach ($srcset as $scr) {
                        $matches = [];
                        $pattern = '/(.*)\s(\d*\.\d*|\d*)/';
                        preg_match($pattern, $scr, $matches);
                        //Only if there is density information (1x, 1.334, ...) create media query with device-picel-ratio else create media query only with width
                        if (isset($matches[2])) {
                            $cssstring .= '@media ' . $s['media'] . ' and (-webkit-min-device-pixel-ratio: ' . round($matches[2],2) . ') {';
                            $cssstring .= '.' . $idname . '::before{';
                            $cssstring .= 'background-image: url(\'' . $matches[1] . '\');';
                            $cssstring .= '}} ';
                        } else {
                            $cssstring .= '@media ' . $s['media'] . '{';
                            $cssstring .= '.' . $idname . '::before{';
                            $cssstring .= 'background-image: url(\'' . $s['src'] . '\');';
                            $cssstring .= '}} ';
                        }
                    }
                }
            }
        }

        return $cssstring;
    }

}
