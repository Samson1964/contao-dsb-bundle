<?php

/*
 * Deutscher Schachbund e.V.
 *
 * @copyright  Copyright (c) 2020, redmind GmbH
 * @author     redmind GmbH <info@redmind.de>
 * @license    proprietary
 */
 
namespace Redmind\Helper\Model;
use Contao\Database;
use Contao\Date;

class CalendarEventsRMModel extends \CalendarEventsModel
{
    public static function findUpcomingByPidsFilteredByType($arrIds, $intLimit = 0, array $arrOptions = array(),$type=false)
    {
		if (empty($arrIds) || !\is_array($arrIds))
		{
			return null;
		}

		$t = static::$strTable;
		$time = Date::floorToMinute();

		$arrColumns = array("($t.endTime>=$time OR ($t.recurring='1' AND ($t.recurrences=0 OR $t.repeatEnd>=$time))) AND $t.pid IN(" . implode(',', array_map('\intval', $arrIds)) . ") AND ($t.start='' OR $t.start<='$time') AND ($t.stop='' OR $t.stop>'" . ($time + 60) . "') AND $t.published='1'");

		$join="";
		$joinwhere="";
		if($type && is_numeric($type)){
			$join=" LEFT JOIN tl_calendar_events_event_type et ON et.calendar_events_id=$t.id";
			$joinwhere="et.event_type_id=$type AND";
		}

		$db=Database::getInstance();
		$sql="SELECT id FROM $t $join WHERE $joinwhere ($t.endTime>=$time OR ($t.recurring='1' AND ($t.recurrences=0 OR $t.repeatEnd>=$time))) AND $t.pid IN(" . implode(',', array_map('\intval', $arrIds)) . ") AND ($t.start='' OR $t.start<='$time') AND ($t.stop='' OR $t.stop>'" . ($time + 60) . "') AND $t.published='1'";

		if (isset($arrOptions['order']))
		{
			$sql .= " ORDER BY " . $arrOptions['order'];
		}else{
			$sql .= " ORDER BY $t.startTime";		
		}
		if ($intLimit > 0)
		{
			$sql .= " LIMIT {$intLimit}";
		}
		$res=$db->prepare($sql)->execute();
		$ids=[];
		if($res){
			$ids=$res->fetchEach("id");	
		}
		return static::findMultipleByIds($ids);
    }

}
