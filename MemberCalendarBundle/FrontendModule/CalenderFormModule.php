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
use Contao\CalendarModel;
use Contao\Config;
use Contao\FrontendUser;
use Contao\MemberModel;
use Contao\Module;
use Contao\PageModel;
use Contao\StringUtil;
use Contao\System;
use DateTime;
use Haste\Form\Form;
use NotificationCenter\Model\Notification;
use Patchwork\Utf8;
use Redmind\MemberCalendarBundle\Models\CalendarEventsHasteModel;

class CalenderFormModule extends Module
{
    /**
     * Template.
     *
     * @var string
     */
    protected $strTemplate = 'mod_calendar_form';

    /**
     * Display a wildcard in the back end.
     *
     * @return string
     */
    public function generate()
    {
        if (TL_MODE === 'BE') {
            $template = new BackendTemplate('be_wildcard');

            $template->wildcard = '### ' . Utf8::strtoupper($GLOBALS['TL_LANG']['FMD']['calendar_form'][0]) . ' ###';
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

        $data = [];
        if ($request->query->has('event_id')) {
            $event = CalendarEventsHasteModel::findOneById((int)$request->query->get('event_id'));

            if (null !== $event && $event->memberId == $objMember->id) {

                $data = $event->row();

                if ($eventTypes = $event->getRelated('eventType')) {
                    foreach($eventTypes as $type) {
                        $data['eventTypes'][] = $type->id;
                    }
                }

                if ($event->addEnclosure) {
                    $this->addEnclosuresToTemplate($this->Template, $event->row());
                }
            }
        }

        $form = $this->prepareCalendarEventForm($data, $objMember);

        // Validate register form
        if ($form->validate()) {
            $arrData = $form->fetchAll();

            $addTime=false;
            $startTime = new DateTime($arrData['startDate']);              
            
            $startDate = new DateTime($arrData['startDate']);

            if($arrData['startTime']){
              $addTime=true;
              $startTime = new DateTime($arrData['startDate']." ".$arrData['startTime']);              
            }

            if ($arrData['endDate']){
              $endDate = new DateTime($arrData['endDate']);
            }
            if ($arrData['endTime']) {
              if ($arrData['endDate']){
                $endTime = new DateTime($arrData['endDate']." ".$arrData['endTime']);
              }else{
                $endTime = new DateTime($arrData['startDate']." ".$arrData['endTime']);
              }              
            }else{
              if ($arrData['endDate']){
                $endTime = new DateTime($arrData['endDate']." 23:59:59");
              }else{
                $endTime = new DateTime($arrData['startDate']." 23:59:59");
              }              
            }
            



            if ($arrData['event_id']) {
                $calendar = CalendarEventsModel::findOneById($arrData['event_id']);
            } else {
                $calendar = new CalendarEventsHasteModel();
            }

            $calendar->tstamp = time();
            $calendar->published = 1;
            $calendar->pid = $arrData['calendar_id'];
            $calendar->title = $arrData['title'];

            $calendar->startDate = $startDate->getTimestamp();

            $calendar->addTime = "";
            $calendar->startTime = $startTime->getTimestamp();
            $calendar->endTime = $endTime->getTimestamp();
            $calendar->endDate = null;
            
            if($addTime){
              $calendar->addTime = "1";
            }
            if ($arrData['endDate']){
              $calendar->endDate = $endDate->getTimestamp();
            }

            $calendar->location = $arrData['location'];
            $calendar->teaser = StringUtil::decodeEntities($arrData['teaser']);
            $calendar->eventType = $arrData['eventType'] ?: [];
            $calendar->memberId = $objMember->id;

            if ($_SESSION['FILES']) {
                if (($image = $_SESSION['FILES']['image']) && 0 === $image['error'] && $image['uuid']) {
                    $calendar->addImage = 1;
                    $calendar->singleSRC = StringUtil::uuidToBin($image['uuid']);
                }
                if (($enclosure = $_SESSION['FILES']['enclosure']) && 0 === $enclosure['error'] && $enclosure['uuid']) {
                    $calendar->addEnclosure = 1;
                    $calendar->enclosure = [StringUtil::uuidToBin($enclosure['uuid'])];
                }
                unset($_SESSION['FILES']);
            }

            $calendar->save();

            $calendar->alias = $this->generateAlias($calendar);
            $calendar->save();

            $this->sendNotification($arrData, $objMember);

            $request->getSession()->getFlashBag()->add('member_event_msg', $GLOBALS['TL_LANG']['calendar_form']['success_message']);

            $objRedirect = PageModel::findByPk($this->jumpTo);
            $this->redirect($objRedirect->getFrontendUrl());
        }

        $this->Template->form = $form;
        $this->Template->eventData = $data;
    }

    /**
     * Prepare the form
     *
     * @return Form
     */
    private function prepareCalendarEventForm($data = [], $objMember)
    {
        $calendars = CalendarModel::findByAvailableForMember(1);

        $calendarOptions = [];

        if (null !== $calendars) {
            while ($calendars->next()) {
                $calendarOptions[$calendars->id] = $calendars->title;
            }
        }

        $objForm = new Form('calendar_event', 'POST', function ($objHaste) {
            return \Input::post('FORM_SUBMIT') === $objHaste->getFormId();
        });

        if ($data['id']) {
            $objForm->addFormField('event_id', [
                'inputType' => 'hidden',
                'value' => $data['id'],
            ]);
        }

        if(!$data['addTime']){
          unset($data["startTime"]);
          unset($data["endTime"]);
        }
        if(date("H:i:s",(int)$data["endTime"])=="23:59:59"){
          unset($data["endTime"]);
        }
          

        $objForm->addFormField('calendar_id', [
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['calendar'],
            'inputType' => 'select',
            'options' => $calendarOptions,
            'eval' => ['mandatory' => true, 'includeBlankOption' => true],
            'value' => $data['pid'] ?: $objMember->default_calendar,
        ]);

        $objForm->addFormField('eventType', [
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['eventType'],
            'inputType' => 'checkbox',
            'foreignKey' => 'tl_event_type.name',
            'value' => $data['eventTypes'],
        ]);

        $objForm->addFormField('title', [
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['title'],
            'inputType' => 'text',
            'eval' => ['mandatory' => true],
            'value' => $data['title'],
        ]);

        $objForm->addFormField('startDate', [
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['startDate'],
            'inputType' => 'text',
            'eval' => ['rgxp' => 'date', 'mandatory' => true, 'class' => 'date', 'autocomplete' => 'off'],
            'value' => $data['startDate'],
        ]);

        $objForm->addFormField('startTime', [
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['startTime'],
            'inputType' => 'text',
            'eval' => ['rgxp'=>'time', 'mandatory' => false, 'class' => 'time', 'placeholder' => '00:00', 'autocomplete' => 'off'],
            'value' => $data['startTime'],
        ]);

        $objForm->addFormField('endDate', [
            'default' => '',
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['endDate'],
            'inputType' => 'text',
            'eval' => ['rgxp' => 'date', 'mandatory' => false, 'class' => 'date', 'autocomplete' => 'off'],
            'value' => $data['endDate'],
        ]);

        $objForm->addFormField('endTime', [
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['endTime'],
            'inputType' => 'text',
            'eval' => ['rgxp'=>'time', 'mandatory' => false, 'class' => 'time', 'autocomplete' => 'off'],
            'value' => $data['endTime'],
        ]);

        $objForm->addFormField('location', [
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['location'],
            'inputType' => 'text',
            'eval' => ['mandatory' => true, 'maxlength' => 255],
            'value' => $data['location'],
        ]);

        $objForm->addFormField('teaser', [
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['teaser'],
            'inputType' => 'textarea',
            'eval' => ['mandatory' => true, 'class' => 'tinymce', 'allowHtml' => true],
            'value' => $data['teaser'],
        ]);

        $objForm->addFormField('image', [
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['image'],
            'inputType' => 'upload',
            'eval' => [
                'mandatory' => false,
                'extensions' => 'jpg,jpeg,gif,png',
                'storeFile' => true,
                'doNotOverwrite' => true,
                'uploadFolder' => $this->calendarUploadDir,
                'maxlength' => Config::get('maxFileSize'),
                'fSize' => Config::get('maxFileSize'),
            ],
        ]);

        $objForm->addFormField('enclosure', [
            'label' => &$GLOBALS['TL_LANG']['calendar_form']['enclosure'],
            'inputType' => 'upload',
            'eval' => [
                'mandatory' => false,
                'extensions' => 'jpg,jpeg,gif,png,pdf,doc,docx,zip,odt',
                'storeFile' => true,
                'doNotOverwrite' => true,
                'uploadFolder' => $this->calendarUploadDir,
                'maxlength' => Config::get('maxFileSize'),
                'fSize' => Config::get('maxFileSize'),
            ],
        ]);

        $objForm->addCaptchaFormField('captcha');
        $objForm->addSubmitFormField('submit', $GLOBALS['TL_LANG']['calendar_form']['submit']);

        return $objForm;
    }

    private function generateAlias($data)
    {
        $aliasExists = function (string $alias) use ($data): bool {
            return $this->Database->prepare("SELECT id FROM tl_calendar_events WHERE alias=? AND id!=?")->execute($alias, $data->id)->numRows > 0;
        };

        $varValue = System::getContainer()->get('contao.slug')->generate($data->title, CalendarModel::findByPk($data->pid)->jumpTo, $aliasExists);

        return $varValue;
    }

    /*
     * Confirmation
     */
    private function sendNotification($arrData, $objMember)
    {
        $arrTokens['member_id'] = $objMember->id;
        $arrTokens['member_email'] = $objMember->email;
        $arrTokens['member_firstname'] = $objMember->firstname;
        $arrTokens['member_lastname'] = $objMember->lastname;

        foreach ($arrData as $key => $data) {
            $arrTokens['form_' . $key] = $data;
        }

        $calendar = CalendarModel::findOneById($arrData['calendar_id']);
        $arrTokens['form_calendar_title'] = $calendar->title;

        $objNotification = Notification::findByPk($this->nc_notification);
        if (null !== $objNotification) {
            $objNotification->send($arrTokens);
        }
    }
}