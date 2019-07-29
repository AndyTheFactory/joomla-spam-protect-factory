<?php

use Email\Parse;
use Joomla\CMS\Component\ComponentHelper;

class SpamProtectModelSpamProtect extends JModelLegacy
{
    protected $form;

    public function __construct($form)
    {
        require_once(JPATH_SITE . '/administrator/components/com_spamprotect/helpers/helper.php');
    }

    public function stopForumSpam($form = array(), $get = null)
    {
        // Begin taking data from the form
        $ip = $form["ip"];
        $username = $form["jform"]['username'];
        $email = $form["jform"]['email1'];

        // Build URL
        $url = 'http://www.stopforumspam.com/api?email=' . $email . '&username=' . $username . '&ip=' . $ip . '&f=json';

        if (!$get) {
            $get = JSpamProtectHelper::remote_read_url($url);
        }

        // You should contact your host if this triggers.
        if (!$get) {
            return "Your environement does not support any standard get methods. Please contact your host regarding: http_get, file_get_contents or cURL.";
        }

        // Decode
        $response = json_decode($get);


        $cfg = JComponentHelper::getParams('com_spamprotect');

        if ($cfg->get('filter_stopforumspam_username')) {
            $frequency['username'] = $response->username->frequency;
        }

        $frequency['email'] = $response->email->frequency;
        $frequency['ip'] = $response->ip->frequency;

        // mockups for testing
        /*      $frequency['username'] = 3;
                $frequency['email'] = 5;
                $frequency['ip'] = 5;
        */
        return $frequency;
    }

    public function keyword($form = array())
    {
        // Begin taking data from the form
        $username = $form["jform"]['username'];
        $email = $form["jform"]['email1'];
        $name = $form["jform"]['name'];

        $cfg = JComponentHelper::getParams('com_spamprotect');

        $checkMethod = $cfg->get('filter_keyword_check_method', 'exact');

        // Get custom keyword filter
        $keywords = JComponentHelper::getParams('com_spamprotect')->get('keyword');
        $keywords = explode(',', $keywords);

        array_walk($keywords, function (&$keyword) {
            $keyword = strtolower(trim($keyword));
        });

        // return at first occurance of spam
        if ($this->keywordIsSpam($email, $keywords, $checkMethod)) {
            return $email;
        }

        if ($cfg->get('filter_keyword_username') && $this->keywordIsSpam($username, $keywords, $checkMethod)) {
            return $username;
        }

        // Explode the name so we can check when "Stan Salah al-Din Smith"
        $name = explode(' ', $name);

        array_walk($name, function (&$name) {
            $name = strtolower(trim($name));
        });

        foreach ($name as $namePart) {
            if ($this->keywordIsSpam($namePart, $keywords, $checkMethod)) {
                return $namePart;
            }
        }

        return false;
    }

    public function ip($form = array())
    {
        $ip = $form["ip"];

        $params = JComponentHelper::getParams('com_spamprotect')->get('ip');
        $params = explode(',', $params);

        if (in_array($ip, $params)) {
            return $ip;
        }

        return false;
    }

    public function domain($email)
    {
        $params = ComponentHelper::getParams('com_spamprotect')->get('domain');
        $blacklist = explode(',', $params);

        array_walk($blacklist, function (&$element) {
            $element = trim($element);
        });

        $parsed = Parse::getInstance()->parse($email);

        if (!$parsed['success']) {
            throw new Exception('Could not parse email address.');
        }

        $address = $parsed['email_addresses'][0];

        if (true === $address['invalid']) {
            throw new Exception(sprintf('Email address %s does not look like an email address (%s).', $email, $address['invalid_reason']));
        }

        $domain = $address['domain'];

        $explode = explode('.', $domain);
        $extension = end($explode);
        $wildcardDomain = '*.' . $extension;

        if (in_array($domain, $blacklist)) {
            return $domain;
        }

        if (in_array($wildcardDomain, $blacklist)) {
            return $domain;
        }

        return false;
    }

    public function country($form)
    {
        $ip = $form['ip'];

        if (!$ip) {
            return false;
        }

        $helper = new JSpamProtectHelper;

        $url = 'http://www.freegeoip.net/json/' . $ip;
        $get = $helper->remote_read_url($url);

        $response = json_decode($get);
        $country = $response->country_code;

        $params = JComponentHelper::getParams('com_spamprotect')->get('country');
        $params = explode(',', $params);

        if (in_array($country, $params)) {
            return $country;
        }

        return false;
    }

    public function log($form, $spammer, $action, $userid = null)
    {
        // some null entries made it into the db somehow
        //remove before going live
        if ($action == null) {
            echo "something went terribly wrong" . $form . $spammer . $action;
            exit;
        }

        // Load the Table
        JTable::addIncludePath(JPATH_ROOT . '/administrator/components/com_spamprotect/tables');

        /*
  		public 'id' => null
  		public 'timestamp' => null
  		public 'flag' => null
  		public 'action' => null
  		public 'ip' => null
  		public 'location' => null
  		public 'email' => null
  		public 'username' => null
  		public 'userid' => null
  		*/
        // Begin building log
        //var_dump($form, $spammer, $action, $userid); exit;
        $row =& JTable::getInstance('logs', 'JTable');
        $timestamp = new JDate;
        $flag = implode(',', $spammer);

        $row->timestamp = $timestamp->toSql(true);
        $row->flag = $flag;
        $row->action = $action;
        $row->ip = $form['ip'];
        $row->location = null;
        $row->email = $form["jform"]['email1'];
        $row->username = $form['jform']['username'];
        $row->user_id = $userid;

        $row->store();

        return true;
    }

    public function logUpdate($log, $userid)
    {
        return true;
    }

    public function action($form, $spammer)
    {
        //var_dump($spammer, $form, JComponentHelper::getParams('com_spamprotect')->get('log_when')); exit;
        $action = null;
        $frequency = JComponentHelper::getParams('com_spamprotect')->get('frequency');
        $action = JComponentHelper::getParams('com_spamprotect')->get('action_against_spam');

        // TODO check frequency and return if not spam

        if (empty($spammer)) {
            return null;
        }

        if ($action == 'allow') {
            return $action;
        }

        if ($action == 'reject') {
            return $action;
        }

        if ($action == 'block') {
            return $action;
        }

        return $action;
    }

    public function block($user)
    {
        // Get com_users config
        $app = JFactory::getApplication();
        $cfg = $app->getParams("com_users");
        $activation = $cfg->get('useractivation');

        // If admin activated, return
        if ($activation == 2) {
            return;
        }

        // As is, Block can be bypassed by the activation email, we will delete the activation token when Self activation
        JTable::addIncludePath(JPATH_LIBRARIES . '/joomla/table/user.php');
        $row =& JTable::getInstance('user', 'JTable');

        $row->id = $user['id'];

        // Self Activation
        if ($activation == 1) {
            $row->activation = 0;

        }
        elseif ($activation == 0) // No activation required, so we block him
        {
            $row->block = 1;
        }

        $row->store();

        return true;
    }

    private function r_implode($glue, $pieces)
    {
        foreach ($pieces as $r_pieces) {
            if (is_array($r_pieces)) {
                $retVal[] = r_implode($glue, $r_pieces);
            }
            else {
                $retVal[] = $r_pieces;
            }
        }
        return implode($glue, $retVal);
    }

    private function keywordIsSpam($keyword, $spamList, $method = 'exact')
    {
        $keyword = strtolower($keyword);

        if ('exact' === $method) {
            return in_array($keyword, $spamList);
        }

        if ('containing' === $method) {
            foreach ($spamList as $spamKeyword) {
                if (substr_count($keyword, $spamKeyword)) {
                    return true;
                }
            }
        }

        return false;
    }
} 
