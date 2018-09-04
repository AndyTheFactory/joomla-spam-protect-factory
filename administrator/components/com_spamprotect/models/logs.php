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

class JSpamProtectModelLogs extends JModelList
{
	public function __construct($config = array())
	{
		if (empty($config['filter_fields']))
		{
			$config['filter_fields'] = array(
				'id', 'a.id',
				'timestamp', 'a.timestamp',
				'flag', 'a.flag',
				'action', 'a.action',
				'ip', 'a.ip',
				'email', 'a.email',
				'username', 'a.username',
				'user_id', 'a.user_id',
				'search', 'a.username',
			);

			$app = JFactory::getApplication();
			$assoc = isset($app->item_associations) ? $app->item_associations : 0;
			if ($assoc)
			{
				$config['filter_fields'][] = 'association';
			}
		}

		parent::__construct($config);
	}

	protected function populateState($ordering = 'a.id', $direction = 'asc')
	{
		$app = JFactory::getApplication();

		$search = $this->getUserStateFromRequest($this->context . '.filter.search', 'filter_search');
		$this->setState('filter.search', $search);

		$id = $this->getUserStateFromRequest($this->context . '.filter.id', 'filter.id', 0, 'int');
		$this->setState('filter.id', $id);

		$timestamp = $app->getUserStateFromRequest($this->context . '.filter.timestamp', 'filter.timestamp');
		$this->setState('filter.timestamp', $timestamp);

		$flag = $this->getUserStateFromRequest($this->context . '.filter.flag', 'filter.flag', '');
		$this->setState('filter.flag', $flag);

		$action = $this->getUserStateFromRequest($this->context . '.filter.action', 'filter.action');
		$this->setState('filter.action', $action);

		$ip = $this->getUserStateFromRequest($this->context . '.filter.ip', 'filter.ip', 0, 'int');
		$this->setState('filter.ip', $ip);

		$email = $this->getUserStateFromRequest($this->context . '.filter.email', 'filter.email', '');
		$this->setState('filter.email', $email);

		$username = $this->getUserStateFromRequest($this->context . '.filter.username', 'filter.username', '');
		$this->setState('filter.username', $username);

		$user_id = $this->getUserStateFromRequest($this->context . '.filter.user_id', 'filter.user_id', '');
		$this->setState('filter.user_id', $user_id);

		// List state information.
		parent::populateState($ordering, $direction);
	}

	public function getListQuery()
	{

		$db = $this->getDbo();
		$query = $db->getQuery(true);

		$query->select(
				$this->getState('list.select', 'a.id, a.timestamp, a.flag, a.action, a.ip, a.location, a.email, a.username, a.user_id')
		);
		$query->from('#__spamprotect_logs AS a');

		// Filter by search in name and email.
		$search = $this->getState('filter.search');
		if (!empty($search))
		{

			$search = $db->quote('%' . $db->escape($search, true) . '%');
			$query->where('(a.username LIKE ' . $search . ' OR a.email LIKE ' . $search . ' OR a.ip LIKE ' . $search . ')');
			//$query->where(' OR a.ip LIKE ' . $search);
		}

		// Add the list ordering clause.
		$orderCol = $this->state->get('list.ordering', 'a.id');
		$orderDirn = $this->state->get('list.direction', 'asc');
		$query->order($db->escape($orderCol . ' ' . $orderDirn));

		//echo nl2br(str_replace('#__','m2obf_',$query));

		return $query;
	}

	public function getLogs()
	{
		return parent::getItems();
	}
}