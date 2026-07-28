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

namespace Schachbulle\DsbBundle\Model;

use Contao\Model;

/**
 * Schlankes Termin-Modell zum Anlegen und Bearbeiten von Mitglieder-Terminen.
 *
 * Bewusst ohne die Suchmethoden von Contao\CalendarEventsModel.
 */
class CalendarEventsHasteModel extends Model
{
    /**
     * Tabellenname.
     *
     * @var string
     */
    protected static $strTable = 'tl_calendar_events';
}
