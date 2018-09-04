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

// import joomla controller library
jimport('joomla.application.component.controller');

require_once(JPATH_COMPONENT_ADMINISTRATOR.'/helpers/loader.php');

$controller = JControllerLegacy::getInstance('JSpamProtect');

$input = JFactory::getApplication()->input;

$controller->execute($input->getCmd('task'));

$controller->redirect();

$params = JComponentHelper::getParams('com_spamprotect');
$app = JFactory::getApplication();

// Redirect to config is no params detected.
if ($params == '{}')
{
	$app->enqueueMessage(JText::_('COM_SPAMPROTECT_NOT_CONFIGURED'), 'notice');
}

$enabled = JPluginHelper::isEnabled('user', 'spamprotect');

// Enable user plugin.
if (!$enabled)
{

	$app->enqueueMessage(JText::_('COM_SPAMPROTECT_USER_PLUGIN_NOT_ON'), 'notice');

	//Uncomment to auto enable the plugin.
	/*$db = JFactory::getDbo();
	$query = "UPDATE `#__extensions` SET `enabled`= '1' WHERE `name` = 'PLG_USER_SPAMPROTECT'";
	$db->setQuery($query);
	$db->execute();*/

}
