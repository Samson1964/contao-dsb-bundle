<?php

declare(strict_types=1);

/*
 * Deutscher Schachbund e.V.
 *
 * @copyright  Copyright (c) 2020, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

namespace Redmind\Top10Bundle\FrontendModule;

use Contao\BackendTemplate;
use Contao\CoreBundle\Exception\ResponseException;
use Contao\FrontendTemplate;
use Contao\InsertTags;
use Contao\Module;
use Patchwork\Utf8;
use Symfony\Component\HttpFoundation\Response;

class TopModuleDSB extends Module
{

    /**
     * Template.
     *
     * @var string
     */
    protected $strTemplate = 'mod_topDSBPlayer';
    protected $areas = ['senioren50', 'seniorinnen50', 'senioren65', 'seniorinnen65', 'senioren75', 'seniorinnen75'];
    protected $rating = ['elo', 'dwz'];
    protected $innerTpl;

    /**
     * Display a wildcard in the back end.
     *
     * @return string
     */
    public function generate()
    {
        if (TL_MODE === 'BE') {
            $template = new BackendTemplate('be_wildcard');

            //$template->wildcard = '### '.Utf8::strtoupper($GLOBALS['TL_LANG']['FMD']['top10player'][0]).' ###';
            $template->wildcard = '### '.strtoupper($GLOBALS['TL_LANG']['FMD']['top10player'][0]).' ###';
            $template->title = $this->headline;
            $template->id = $this->id;
            $template->link = $this->name;
            $template->href = 'contao/main.php?do=themes&amp;table=tl_module&amp;act=edit&amp;id='.$this->id;

            return $template->parse();
        }

        $request = \System::getContainer()->get('request_stack')->getCurrentRequest();

        $feedType=$request->request->get('rating')?:"dwz";
        $area=$request->request->get('area')?:"senioren50";

        $this->innerTpl=new FrontendTemplate('mod_topDSBPlayer_inner');
        $this->innerTpl->imgSize=$this->imgSize;

        $this->parseFeed($feedType,$area);



        if ($request->isXmlHttpRequest()) {
            if($request->request->get('module_id')!=$this->id) return;
            if ($request->request->has('area') && in_array($request->request->get('area'), $this->areas)) {
                throw new ResponseException(new Response($this->innerTpl->parse()));
            }
        }
        return parent::generate();
    }

    protected function parseFeed($feedType, $area){
        if($feedType=="elo"){
            $feed=$this->eloFeed;
        }else{
            $feedType="dwz";
            $feed=$this->dwzFeed;
        }
        if(file_exists($feed)){
            $ratings=file_get_contents($feed);
            $ratings=json_decode($ratings,true);
            switch ($area){
                case "senioren50":
                    $key=$feedType."_50+";
                    break;
                case "seniorinnen50":
                    $key=$feedType."_50w+";
                    break;
                case "senioren65":
                    $key=$feedType."_65+";
                    break;
                case "seniorinnen65":
                    $key=$feedType."_65w+";
                    break;
                case "senioren75":
                    $key=$feedType."_75+";
                    break;
                case "seniorinnen75":
                    $key=$feedType."_75w+";
                    break;
                default:
                    $key=$feedType."_50+";
            }
            $ratings=$ratings[$key];
            $this->innerTpl->area=strtoupper($feedType);
            $temp=deserialize($this->verbandLinks);
            $lvlinks=[];
            if(is_array($temp)){
                foreach ($temp as $t){
                    $lvlinks[$t["abbr"]]=$t["linkid"];
                }
            }
            foreach ($ratings as $key => $r){
                if($lvlinks[$r["verband"]]){
                  $ratings[$key]["verband"]='<a href="'.$lvlinks[$r["verband"]].'">'.$r["verband"].'</a>';

                  }

            }
        }

        $this->innerTpl->players=$ratings;

    }

    /**
     * Generate the module.
     */
    protected function compile()
    {
        $this->Template->inner=$this->innerTpl->parse();
    }
}
