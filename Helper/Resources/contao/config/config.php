<?php
/**
 * Back end modules
 */



$GLOBALS['TL_MODELS']['tl_event_type'] = 'Redmind\Helper\Model\EventTypeModel'; 

$GLOBALS['TL_HOOKS']['getContentElement'][] = array('Redmind\Helper\EventListener\FrontendListener', 'onGetContentElement');
$GLOBALS['TL_HOOKS']['compileArticle'][] = array('Redmind\Helper\EventListener\FrontendListener', 'onCompileArticle');