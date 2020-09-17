<?php

declare(strict_types=1);

/*
 * Deutscher Schachbund e.V.
 *
 * @copyright  Copyright (c) 2020, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

namespace Redmind\MemberCalendarBundle\FrontendModule;

use Contao\BackendTemplate;
use Contao\CalendarEventsModel;
use Contao\FrontendUser;
use Contao\MemberModel;
use Contao\Module;
use Contao\PageModel;
use Contao\System;
use Patchwork\Utf8;

class CalendarListModule extends Module
{
    /**
     * Template.
     *
     * @var string
     */
    protected $strTemplate = 'mod_calendar_list';

    /**
     * Display a wildcard in the back end.
     *
     * @return string
     */
    public function generate()
    {
        if (TL_MODE === 'BE') {
            $template = new BackendTemplate('be_wildcard');

            $template->wildcard = '### ' . Utf8::strtoupper($GLOBALS['TL_LANG']['FMD']['calendar_list'][0]) . ' ###';
            $template->title = $this->headline;
            $template->id = $this->id;
            $template->link = $this->name;
            $template->href = 'contao/main.php?do=themes&amp;table=tl_module&amp;act=edit&amp;id=' . $this->id;

            return $template->parse();
        }

        return parent::generate();
    }

    /**
     * Generate the module.
     */
    protected function compile()
    {
        $request = System::getContainer()->get('request_stack')->getCurrentRequest();

        $this->import(FrontendUser::class, 'User');
        $objMember = MemberModel::findByPk($this->User->id);

        if ($request->query->has('delete') && $request->query->has('event_id')) {
            $this->deleteCalendarEvent((int)$request->query->get('event_id'), (int)$objMember->id);

            $request->getSession()->getFlashBag()->add('member_event_msg', $GLOBALS['TL_LANG']['calendar_form']['delete_message']);

            $this->redirect(PageModel::findById($request->attributes->get('pageModel')->id)->getFrontendUrl());
        }

        if ($request->getSession()->getFlashBag()->has('member_event_msg')) {
            $this->Template->message = $request->getSession()->getFlashBag()->get('member_event_msg')[0];
        }

        $objPage = PageModel::findByPk($this->jumpTo);
        $this->Template->url = $objPage->getFrontendUrl();

        $calendarEvents = CalendarEventsModel::findByMemberId($objMember->id, ['order' => 'startDate DESC']);

        $events = [];

        if (null !== $calendarEvents) {
            while ($calendarEvents->next()) {
                $events[] = $calendarEvents->row();
            }
        }

        $this->Template->events = $events;
    }

    private function deleteCalendarEvent(int $id, int $memberId)
    {
        $event = CalendarEventsModel::findOneById($id);

        if (null === $event || $event->memberId != $memberId) {
            return;
        }

        $event->delete();
    }
}