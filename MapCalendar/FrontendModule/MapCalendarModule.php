<?php

declare(strict_types=1);

/*
 * Deutscher Schachbund e.V.
 *
 * @copyright  Copyright (c) 2020, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

namespace Redmind\MapCalendar\FrontendModule;

use Contao\BackendTemplate;
use Contao\Calendar;
use Contao\CalendarEventsModel;
use Contao\CoreBundle\Exception\ResponseException;
use Contao\Events;
use Contao\Frontend;
use Contao\FrontendTemplate;
use Contao\Module;
use Patchwork\Utf8;
use Symfony\Component\HttpFoundation\Response;
use Redmind\Helper\Model;


class MapCalendarModule extends Module
{
    /**
     * Template.
     *
     * @var string
     */
    protected $strTemplate = 'mod_mapcalendar';
    protected $maxEvents = 15;

    /**
     * Display a wildcard in the back end.
     *
     * @return string
     */
    public function generate()
    {
        if (TL_MODE === 'BE') {
            $template = new BackendTemplate('be_wildcard');

            $template->wildcard = '### ' . strtoupper($GLOBALS['TL_LANG']['FMD']['mapcalendar'][0]) . ' ###';
            $template->title = $this->headline;
            $template->id = $this->id;
            $template->link = $this->name;
            $template->href = 'contao/main.php?do=themes&amp;table=tl_module&amp;act=edit&amp;id=' . $this->id;

            return $template->parse();
        }

        $request = \System::getContainer()->get('request_stack')->getCurrentRequest();

        $id = $request->request->get('cid');
        $filter = $request->request->get('filter');
        $this->innerTpl = new FrontendTemplate('mod_mapcalendar_inner');

        if ($request->isXmlHttpRequest()) {
            if ($request->request->get('module_id') != $this->id) return;
            $this->loadEvents($id,$filter);
            if ($request->request->has('cid')) {
                throw new ResponseException(new Response($this->innerTpl->parse()));
            }
        }

        return parent::generate();
    }


    /**
     * Generate the module.
     */
    protected function compile()
    {
	    
        $this->loadEvents("dsb");
        $lvs = \Contao\StringUtil::deserialize($this->verbandCalendars);
        array_unshift($lvs, ["selectTitle" => "Bundesland oder Verband"]);

        $this->Template->inner = $this->innerTpl->parse();

        $this->Template->lvs = $lvs;
        
        $this->Template->filters = \Redmind\Helper\Model\EventTypeModel::findBy('published', '1');
        
    }

    protected function loadEvents($id = 0, $filter=false)
    {
        $cals = \Contao\StringUtil::deserialize($this->verbandCalendars);
        array_unshift($cals, ["selectTitle" => "Bundesland oder Verband"]);
        $thisIds = [];
        if ($id == 0 || !isset($id) || !isset($cals[$id])) {
            //all!
            foreach ($cals as $c) 
            {
            	if(isset($c["calendar1"])) $thisIds[] = $c["calendar1"];
                if(isset($c["calendar2"])) $thisIds[] = $c["calendar2"];
            }
            $this->innerTpl->activeStr = false;
        } else {
            $thisIds[] = $cals[$id]["calendar1"];
            if ($cals[$id]["calendar2"]) $thisIds[] = $cals[$id]["calendar2"];
            $this->innerTpl->activeStr = $cals[$id]["selectTitle"];
            $this->innerTpl->activeText = $cals[$id]["activeText"];
        }
        if ($id === "dsb") {
            $dsbCals = \Contao\StringUtil::deserialize($this->dsbCal);
            $thisIds = [];
            foreach ($dsbCals as $c) {
                $thisIds[] = $c["calendar1"];
            }            
            $this->innerTpl->activeStr = "Deutschen Schachbundes";
            $this->innerTpl->activeText = "Alle Termine des";
        }

        $this->innerTpl->events = $this->getEvents($thisIds,$filter);
    }

    protected function getEvents($calids,$filter=false)
    {
	    
	    return \Redmind\Helper\Model\CalendarEventsRMModel::findUpcomingByPidsFilteredByType($calids, $this->maxEvents,[],$filter);

    }

}
