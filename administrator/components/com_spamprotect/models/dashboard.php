<?php
/**------------------------------------------------------------------------
com_spamprotect -  Spam Protect 1.0.0
------------------------------------------------------------------------
 * @author thePHPfactory
 * @copyright Copyright (C) 2014 SKEPSIS Consult SRL. All Rights Reserved.
 * @license - http://www.gnu.org/licenses/gpl-2.0.html GNU/GPL
 * Websites: http://www.thephpfactory.com
 * Technical Support: Forum - http://www.thephpfactory.com/forum/
-------------------------------------------------------------------------*/

defined('_JEXEC') or die('Restricted access.');

jimport('joomla.application.component.model');

class JSpamProtectModelDashboard extends JModelLegacy
{
	public function stoppedIn($count = 5, $longAgo = null)
	{

		$db = $this->getDbo();
		$query = $db->getQuery(true);

		$query->select('b.ip, b.email, b.username, b.timestamp, a.id');
		$query->from('#__users AS a');
		$query->join('RIGHT', '#__spamprotect_logs AS b ON (a.id = b.user_id)');
		$query->order('UNIX_TIMESTAMP(b.timestamp) DESC');

		//echo nl2br(str_replace('#__','m2obf_',$query));

		$db->setQuery($query, 0, $count);

		$users = $db->loadObjectList();

		return $users;
	}

	public function countAPI()
	{

	}

	public function getParam($param, $option = 'com_spamprotect')
	{
		$cfg = JComponentHelper::getParams($option);
		$settings = $cfg->get($param);
		return $settings;
	}
}