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

jimport('joomla.application.component.controller');

class JSpamProtectController extends JControllerLegacy
{
	protected $default_view = "about";

    public function display($cachable = false, $urlparams = Array())
    {
        parent::display($cachable = false, $urlparams = Array());
    }
}