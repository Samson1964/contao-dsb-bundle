<?php

declare(strict_types=1);

/*
 * redmind Contao Project
 *
 * @copyright  Copyright (c) 2019, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */

namespace Redmind\Helper\EventListener;

use Contao\FilesModel;
use Contao\FrontendTemplate;
use PageRegular;
use Contao\CoreBundle\ServiceAnnotation\Hook;
use Contao\ContentElement;
use Contao\ContentModel;


class FrontendListener
{
    public function onGetContentElement(ContentModel $contentModel, $buffer, $element)
    {
      


  		if(!$contentModel->simple_columns 
  		    && !preg_match("/(col\-)/", $contentModel->cssID) 
  		    && !preg_match("/nocols/", $contentModel->cssID) 
  		    && "tabcontrol"!=$contentModel->type 
  		    && "tributeslist"!=$contentModel->type 
  		    && "timelineSliderElement"!=$contentModel->type){

    		//special: html-element (if has class "nocols" inline, do nothing
    		if("html"==$contentModel->type && (preg_match("/nocols/", $buffer)>0 || preg_match("/(col\-)/", $buffer)>0)){
          return $buffer;
    		}
  			//check if parent has row
  			switch($contentModel->ptable){
  				case "tl_article":
    					$buffer='<div class="col-12">' . $buffer . '</div>';    				
  				break;
  			}
  			
  		}
  		

  		
  		
  		try{
  			if($contentModel->type=="headline"){
  				$hl=deserialize($contentModel->headline);
  				if($hl["unit"]=="h1"){
    				if(strpos($buffer, "//")>0){
      				//centered!
              if(strpos($buffer, 'class="')>0){	
                $buffer=str_replace('class="','class="centered ', $buffer);
              }else{
                $buffer=str_replace('<h1>','<h1 class="centered">', $buffer);  
              }
    				}
  					if(strpos($buffer, "//")>0 && false===strpos($buffer, "<span>")){
  						return str_replace("//","//<span>", str_replace("</h1>","</span></h1>", $buffer));
  					}
  				}
  			}
  		}catch(Exception $err){}
        
      return $buffer;
    }	
    
    
    public function onCompileArticle(FrontendTemplate $objTemplate, $arrData, $objModule)
    {
        if ($arrData['backgroundMedia']) {
            $backgroundContent = '';

            $file = FilesModel::findByPk($arrData['backgroundMedia']);
            $cssstring = '';
            if ($file->path) {
                    if ($arrData['size']) {
                        // we do have a image size
                        $file = FilesModel::findByPk($arrData['backgroundMedia']);

                        if (null !== $file && is_file(TL_ROOT.'/'.$file->path)) {
                            $image = \Picture::create($file->path, deserialize($arrData['size']))->getTemplateData();

                            $cssstring .= '#'.$arrData['cssID'][0].'{';
                            $cssstring .= 'background-image: url(\''.$image['img']['src'].'\');';
                            $cssstring .= '} ';

                            if (\is_array($image['sources'])) {
                                $image['sources'] = array_reverse($image['sources']);
                                foreach ($image['sources'] as $s) {
                                    $densities = explode(', ', $s['srcset']);
                                    if($densities) {
                                        foreach ($densities as $d) {
                                            $matches = [];
                                            $pattern = '/(.*)\s(\d*\.\d*|\d*)/';
                                            preg_match($pattern, $d, $matches);
                                            if($matches) {
                                                $cssstring .= '@media '.$s['media']. ' and (-webkit-min-device-pixel-ratio: ' . $matches[2] .') {';
                                                $cssstring .= '#'.$arrData['cssID'][0].'{';
                                                $cssstring .= 'background-image: url(\''.$matches[1].'\');';
                                                $cssstring .= '}} ';
                                            } else {
                                                $cssstring .= '@media '.$s['media'].'{';
                                                $cssstring .= '#'.$arrData['cssID'][0].'{';
                                                $cssstring .= 'background-image: url(\''.$s['src'].'\');';
                                                $cssstring .= '}} ';
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    } else {
                        // no size selected
                        $backgroundContent = 'background-image: url('.$file->path.');';
                    }
                
            }

            if ($cssstring) {
                $objTemplate->cssstuff = '<style>'.$cssstring.'</style>';
            }
            $objTemplate->style2 = $arrData['style'].' '.$backgroundContent;
        }
    }
}
