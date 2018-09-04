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

jimport('joomla.application.component.view');

class JSpamProtectViewLogs extends JViewLegacy
{
	protected $items;

	protected $pagination;

	protected $state;

	public function display($tpl = null)
	{
		$this->items = $this->get('Logs');
		$this->pagination = $this->get('Pagination');
		$this->state		= $this->get('State');

		$this->addBars();


		parent::display($tpl);
	}

	protected function addBars()
	{

		JToolbarHelper::title(JTEXT::_('COM_SPAMPROTECT_TITLE_LOGS'));
		JLoader::register('JSpamProtectSidebar', JPATH_COMPONENT_ADMINISTRATOR.'/helpers/sidebar.php');

		$class = new JSpamProtectSidebar();
		$this->sidebar = $class->sidebar($this->_name);

		// Options button.
		if (JFactory::getUser()->authorise('core.admin', 'com_spamprotect'))
		{
			JToolBarHelper::preferences('com_spamprotect');
		}
	}

	protected function getSortFields()
	{
		return array(
			'a.id' => JText::_('COM_SPAMPROTECT_ID'),
			'a.timestamp' => JText::_('COM_SPAMPROTECT_TIMESTAMP'),
			'a.flag' => JText::_('COM_SPAMPROTECT_FLAG'),
			'a.action' => JText::_('COM_SPAMPROTECT_ACTION'),
			'a.ip' => JText::_('COM_SPAMPROTECT_IP'),
			'a.location' => JText::_('COM_SPAMPROTECT_LOCATION'),
			'a.email' => JText::_('COM_SPAMPROTECT_EMAIL'),
			'a.username' => JText::_('COM_SPAMPROTECT_USERNAME'),
			'a.user_id' => JText::_('COM_SPAMPROTECT_USER_ID'),
		);
	}

	protected function userExists($id)
	{
		$row = JTable::getInstance('user');

		if($row->load($id))
		{
			return true;
		}
		return false;

	}
}