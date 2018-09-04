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

class JSpamProtectViewAbout extends JViewLegacy
{
	public function display($tpl = null)
	{
		$this->addBars();

		$this->getVersionInfo();

		parent::display($tpl);
	}

	protected function addBars()
	{
		JToolbarHelper::title(JTEXT::_('COM_SPAMPROTECT_TITLE_ABOUT'));
		JLoader::register('JSpamProtectSidebar', JPATH_COMPONENT_ADMINISTRATOR.'/helpers/sidebar.php');

		$class = new JSpamProtectSidebar();
		$this->sidebar = $class->sidebar($this->_name);

		// Options button.
		if (JFactory::getUser()->authorise('core.admin', 'com_spamprotect'))
		{
			JToolBarHelper::preferences('com_spamprotect');
		}
	}

	protected function getVersionInfo()
	{
		$row = new stdClass();
		$row->extension = JTable::getInstance('extension');
		$row->extension->load(array('name' => 'com_spamprotect'));
		$manifest = $row->extension->manifest_cache;
		$this->current = json_decode($manifest)->version;

		// spoof
		//$this->latestV = "1.0.1";



		$filename = 'http://thephpfactory.com/versions/com_spamprotectfactory.xml';
		$doc = JSpamProtectHelper::remote_read_url($filename);
		$file = simplexml_load_string($doc, null, LIBXML_NOCDATA);

		$this->latest = $file->latestversion;
		$this->history = $file->versionhistory;
		$this->dlink = $file->downloadlink;
		$this->other = $file->otherproducts;
		$this->aboutfactory = $file->aboutfactory;

		$this->new = $this->latest > $this->current ? true : false;
	}
}