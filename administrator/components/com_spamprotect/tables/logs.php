<?php

class JTableLogs extends JTable
{
    var $id = null;
    var $timestamp = null;
    var $flag = null;
    var $action = null;
    var $ip = null;
    var $location = null;
    var $email = null;
    var $username = null;
    var $user_id = null;

    public function __construct(&$db)
    {
        parent::__construct('#__spamprotect_logs', 'id', $db);
    }
}
