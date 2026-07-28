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
 * Top-10-Spieler nach DWZ bzw. ELO (offen, Frauen, Junioren, Juniorinnen).
 */
class Top10Module extends AbstractTopPlayerModule
{
    /**
     * Template.
     *
     * @var string
     */
    protected $strTemplate = 'mod_top10player';

    /**
     * {@inheritdoc}
     */
    protected $innerTemplateName = 'mod_top10player_inner';

    /**
     * {@inheritdoc}
     */
    protected $moduleType = 'top10player';

    /**
     * {@inheritdoc}
     */
    protected $defaultArea = 'offen';

    /**
     * {@inheritdoc}
     */
    protected $areas = ['offen', 'damen', 'junioren', 'juniorinnen'];

    /**
     * {@inheritdoc}
     */
    protected function getFeedKey(string $feedType, string $area): string
    {
        switch ($area) {
            case 'damen':
                return $feedType.'_w';

            case 'junioren':
                return $feedType.'_u20';

            case 'juniorinnen':
                return $feedType.'_u20w';

            default:
                return $feedType.'_alle';
        }
    }
}
