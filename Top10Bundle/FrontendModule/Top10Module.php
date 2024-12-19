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

class Top10Module extends Module
{

    /**
     * Template.
     *
     * @var string
     */
    protected $strTemplate = 'mod_top10player';
    protected $areas = ['offen', 'damen', 'junioren', 'juniorinnen'];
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
        $area=$request->request->get('area')?:"offen";

        $this->innerTpl=new FrontendTemplate('mod_top10player_inner');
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
                case "damen":
                    $key=$feedType."_w";
                    break;
                case "junioren":
                    $key=$feedType."_u20";
                    break;
                case "juniorinnen":
                    $key=$feedType."_u20w";
                    break;
                default:
                    $key=$feedType."_alle";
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
