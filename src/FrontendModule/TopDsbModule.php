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

namespace Schachbulle\DsbBundle\FrontendModule;

/**
 * Top-10-Spieler der Senioren-Altersklassen (50+, 65+, 75+).
 */
class TopDsbModule extends AbstractTopPlayerModule
{
    /**
     * Template.
     *
     * @var string
     */
    protected $strTemplate = 'mod_topDSBPlayer';

    /**
     * {@inheritdoc}
     */
    protected $innerTemplateName = 'mod_topDSBPlayer_inner';

    /**
     * {@inheritdoc}
     */
    protected $moduleType = 'topDSBPlayer';

    /**
     * {@inheritdoc}
     */
    protected $defaultArea = 'senioren50';

    /**
     * {@inheritdoc}
     */
    protected $areas = [
        'senioren50',
        'seniorinnen50',
        'senioren65',
        'seniorinnen65',
        'senioren75',
        'seniorinnen75',
    ];

    /**
     * {@inheritdoc}
     */
    protected function getFeedKey(string $feedType, string $area): string
    {
        switch ($area) {
            case 'seniorinnen50':
                return $feedType.'_50w+';

            case 'senioren65':
                return $feedType.'_65+';

            case 'seniorinnen65':
                return $feedType.'_65w+';

            case 'senioren75':
                return $feedType.'_75+';

            case 'seniorinnen75':
                return $feedType.'_75w+';

            case 'senioren50':
            default:
                return $feedType.'_50+';
        }
    }
}
