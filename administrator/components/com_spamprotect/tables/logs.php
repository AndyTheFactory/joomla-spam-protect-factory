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

class JTableLogs extends JTable
{
    var $id = null;
    var $timestamp = null;
    var $flag = null;
    var $action = null;
    var $ip = null;
    var $location = null;
    var $email = null;
    var $username =null;
    var $user_id = null;
    
    public function __construct(&$db)
	{
		parent::__construct('#__spamprotect_logs', 'id', $db);
	}
}