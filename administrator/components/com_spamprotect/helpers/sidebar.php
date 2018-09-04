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

class JSpamProtectSidebar extends JHtmlSidebar
{
	/**
	 * build sidebar
	 *
	 * @param   string  $view  Name of the view
	 *
	 * @return SpamProtectSidebar
	 */
	public function sidebar($view)
	{
		$sidebar[] = parent::addEntry(JText::_("COM_SPAMPROTECT_DASHBOARD"), "index.php?option=com_spamprotect&view=dashboard", $view == 'dashboard');
		$sidebar[] = parent::addEntry(JText::_("COM_SPAMPROTECT_LOGS"), "index.php?option=com_spamprotect&view=logs", $view == 'logs');
		$sidebar[] = parent::addEntry(JText::_("COM_SPAMPROTECT_ABOUT"), "index.php?option=com_spamprotect&view=about", $view == 'about');

		$sidebar = parent::render();

		return $sidebar;
	}

}
