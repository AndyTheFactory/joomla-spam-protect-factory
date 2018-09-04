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

JLoader::register('JSpamProtectSidebar', JPATH_COMPONENT_ADMINISTRATOR.'/helpers/sidebar.php');
JLoader::register('JSpamProtectHelper', JPATH_COMPONENT_ADMINISTRATOR.'/helpers/helper.php');
//var_dump(JLoader::register('JSpamProtectSidebar', JPATH_COMPONENT_ADMINISTRATOR.'/helpers/sidebar.php'));