<?php

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

class PlgUserSpamProtect extends JPlugin
{
    /**
     * @var SpamProtectModelSpamProtect
     */
    private $model;

    private $action;

    private $spammer;

    private $form;

    /**
     * @var \Joomla\Registry\Registry
     */
    private $cfg;

    public function __construct(& $subject, $config)
    {
        parent::__construct($subject, $config);

        $this->loadLanguage();

        $app = Factory::getApplication();

        // no known need for this in the admin.
        if ($app->isClient('administrator')) {
            return;
        }

        $config = \Joomla\CMS\Component\ComponentHelper::getParams('com_spamprotect');

        $component = JPATH_ADMINISTRATOR . "/components/com_spamprotect/spamprotect.php";

        if (!file_exists($component)) {
            Factory::getApplication()->enqueueMessage("Spam Library Missing");
            exit();
        }

        if (!$config->count()) {
            Factory::getApplication()->enqueueMessage("no component/config");
            exit();
        }
    }

    public function onUserBeforeSave($user, $isNew)
    {
        require_once JPATH_ADMINISTRATOR . '/components/com_spamprotect/vendor/autoload.php';

        $app = Factory::getApplication();

        if ($app->isClient('administrator')) {
            return;
        }

        if (!$isNew) {
            return;
        }

        $jinput = $app->input;

        $cfg = \Joomla\CMS\Component\ComponentHelper::getParams('com_spamprotect');
        $this->cfg =& $cfg;
        $requestData = $jinput->post->get('jform', array(), 'array');

        JLoader::import('spamprotect', JPATH_ADMINISTRATOR . '/components/com_spamprotect/models');
        //$model = JModelLegacy::getInstance('SpamProtect', 'SpamProtectModel');
        //$controller = JControllerLegacy::getInstance('SpamProtect', 'SpamProtect');

        $form = array(
            "ip"    => $_SERVER['REMOTE_ADDR'],
            "jform" => $requestData,
        );

        // TODO whitelist would go here, exit the event if on whitelist.

        // Begin building spammer array, will only store elements deemed as spam
        $this->spammer = array();
        $this->form =& $form;
        $model = new SpamProtectModelSpamProtect($form);
        $this->model =& $model;

        // Frequency array for the user(ip, username, email))
        if ($cfg->get('stopforumspam') == 1) {
            $frequency = $model->stopForumSpam($form);

            if ($frequency) {
                $frequent = false;
                $frequencyParam = $cfg->get('frequency');

                foreach ($frequency as $f) {
                    if ($f >= $frequencyParam) {
                        $frequent = true;
                    }
                }

                if ($frequent) {
                    $this->spammer['frequency'] = json_encode($frequency);
                }
            }
        }

        if ($cfg->get('filter_keyword') == 1) {
            $keywords = $model->keyword($form);

            if ($keywords) {
                $this->spammer['keywords'] = $keywords;
            }
        }

        if ($cfg->get('filter_ip') == 1) {
            $ip = $model->ip($form);

            if ($ip) {
                $this->spammer['ip'] = $ip;
            }
        }

        if ($cfg->get('filter_domain') == 1) {
            $email = $form["jform"]['email1'];
            $domain = $model->domain($email);

            if ($domain) {
                $this->spammer['domain'] = $domain;
            }
        }

        if ($cfg->get('filter_country') == 1) {
            $ip = $form['ip'];
            $country = $model->country($ip);

            if ($country) {
                $this->spammer['country'] = $country;
            }
        }

        // return action to be taken
        if (!empty($this->spammer)) {
            $this->action = $model->action($form, $this->spammer);
        }

        if ($this->action == 'reject') {
            if (in_array('reject', $cfg->get('log_when'))) {
                $this->model->log($form, $this->spammer, $this->action);
            }

            $spammerRedirectURLParam = $this->cfg->get('spam_redirect_url');

            if (is_numeric($spammerRedirectURLParam)) {
                $spammerRedirectURLParam = 'index.php?option=com_content&view=article&id=' . $spammerRedirectURLParam;
            }

            $url = ($spammerRedirectURLParam != null) ? $spammerRedirectURLParam : 'index.php';

            $app->redirect($url, Text::_('COM_SPAMPROTECT_SPAMMER_REJECT'), 'error');
        }
    }

    public function onUserAfterSave($user, $isnew, $success, $msg)
    {
        $app = Factory::getApplication();

        if ($app->isClient('administrator')) {
            return;
        }

        if ($this->action == 'block') {
            $this->model->block($user); // block or delete activation token.

            if (in_array('block', $this->cfg->get('log_when'))) {
                $this->model->log($this->form, $this->spammer, $this->action, $user['id']);
            }

            // TODO allow the admin to hide messages from spammers and seem normal.
            $app->enqueueMessage(Text::_('COM_SPAMPROTECT_SPAMMER_BLOCK'), 'warning');
        }

        // Spammers get logged
        if ($this->action == 'allow') {
            $this->model->log($this->form, $this->spammer, $this->action, $user['id']);
        }
    }
}
