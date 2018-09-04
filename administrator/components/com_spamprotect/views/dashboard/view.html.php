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

class JSpamProtectViewDashboard extends JViewLegacy
{
	public function display($tpl = null)
	{
		$this->addBars();

		JLoader::import('spamprotect', JPATH_ADMINISTRATOR .'/components/com_spamprotect/models');
		$model = new JSpamProtectModelDashboard();

		// Filters
		$this->stopforumspam  		  = $model->getParam('stopforumspam');
		$this->stopforumspamFrequency = $model->getParam('frequency');
		$this->ip 					  = $model->getParam('filter_ip');
		$this->domain 				  = $model->getParam('filter_domain');
		$this->keyword 				  = $model->getParam('filter_keyword');
		$this->country 				  = $model->getParam('filter_country');

		// Action
		$this->action 				  = $model->getParam('action_against_spam');

		// Joomla Config
		$this->sendpassword			  = $model->getParam('sendpassword', 'com_users');
		$this->useractivation 		  = $model->getParam('useractivation', 'com_users');
		$this->captcha 		  		  = $model->getParam('captcha', 'com_users');

		$this->users = $model->stoppedIn(10);

		parent::display($tpl);
	}

	protected function addBars()
	{

		JToolbarHelper::title(JTEXT::_('COM_SPAMPROTECT_TITLE_DASHBOARD'));
		JLoader::register('JSpamProtectSidebar', JPATH_COMPONENT_ADMINISTRATOR.'/helpers/sidebar.php');

		$class = new JSpamProtectSidebar();
		$this->sidebar = $class->sidebar($this->_name);

		// Options button.
		if (JFactory::getUser()->authorise('core.admin', 'com_spamprotect'))
		{
			JToolBarHelper::preferences('com_spamprotect');
		}
	}
}