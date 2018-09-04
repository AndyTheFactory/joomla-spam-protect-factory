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

class PlgUserSpamProtect extends JPlugin
{
    public function __construct(& $subject, $config)
    {
        parent::__construct($subject, $config);
        
        $this->loadLanguage();
        
        $app = JFactory::getApplication();
        
        // no known need for this in the admin.
        if ($app->isAdmin())
        {
            return;
        }
        
        $cfg = $app->getParams("com_spamprotect");
        
        $component = JPATH_ADMINISTRATOR."/components/com_spamprotect/spamprotect.php";
        
        if (!$component)
        {
            exit(JApplication::enqueueMessage("Spam Library Missing"));
        }
        
        if (!$cfg)
        {
            exit(JApplication::enqueueMessage("no component/config"));
        }
        
        //$param = $cfg->get('paramName', defaultValue);
    }
    
    public function onUserBeforeSave($user, $isNew)
    {

        $app = JFactory::getApplication();

        if ($app->isAdmin())
        {
            return;
        }
        
        $jinput = JFactory::getApplication()->input;
        
        $cfg = $app->getParams("com_spamprotect");
        $this->cfg =& $cfg;
        $requestData = $jinput->post->get('jform', array(), 'array');
        
        JLoader::import('spamprotect', JPATH_ADMINISTRATOR .'/components/com_spamprotect/models');
        //$model = JModelLegacy::getInstance('SpamProtect', 'SpamProtectModel');
        //$controller = JControllerLegacy::getInstance('SpamProtect', 'SpamProtect');
        
        $form = array();
        $form = array(
            "ip" => $_SERVER['REMOTE_ADDR'],
            "jform" => $requestData
        );
        //var_dump($form); exit;
        $country = ""; //TODO

        // TODO whitelist would go here, exit the event if on whitelist.
        
        // Begin building spammer array, will only store elements deemed as spam
        $this->spammer = array();
        $this->form =& $form;
        $model = new SpamProtectModelSpamProtect($form);
        $this->model =& $model;
        // Frequency array for the user(ip, username, email))
        if ($cfg->get('stopforumspam') == 1)
        {
            $frequency = $model->stopForumSpam($form);
            
            if ($frequency)
            {
                $frequent = false;
                $frequencyParam = $cfg->get('frequency');
            
                foreach($frequency as $f)
                {
                    if ($f >= $frequencyParam)
                    {
                        $frequent = true;
                    }
                }
            
                if ($frequent)
                {
                    $this->spammer['frequency'] = json_encode($frequency);
                }
            }
        }
        
        if ($cfg->get('filter_keyword') == 1)
        {
            $keywords = $model->keyword($form);
            
            if ($keywords)
            {
                $this->spammer['keywords'] = $keywords;
            }
        }
        
        if ($cfg->get('filter_ip') == 1)
        {
            $ip = $model->ip($form);

            if ($ip)
            {
                $this->spammer['ip'] = $ip;
            }
        }
        
        if ($cfg->get('filter_domain') == 1)
        {
            $domain = $model->domain($form);
            
            if ($domain)
            {
                $this->spammer['domain'] = $domain;
            }
        }
        
        if ($cfg->get('filter_country') == 1)
        {
            $country = $model->country($form);
            
            if ($country)
            {
                $this->spammer['country'] = $country;
            }
        }
        
        // return action to be taken
        if (!empty($this->spammer))
        {
            $this->action = $model->action($form, $this->spammer);
        }
        
        if ($this->action == 'reject')
        {
            if (in_array('reject', $cfg->get('log_when')))
            {
                $this->model->log($form, $this->spammer, $this->action);
            }
            
            $spammerRedirectURLParam = JComponentHelper::getParams('com_spamprotect')->get('spam_redirect_url');

			if (is_numeric($spammerRedirectURLParam))
			{
				$spammerRedirectURLParam = 'index.php?option=com_content&view=article&id=' . $spammerRedirectURLParam;
			}

			$this->url = ($spammerRedirectURLParam != null) ? $spammerRedirectURLParam : 'index.php';

			$app->redirect($this->url, JText::_('COM_SPAMPROTECT_SPAMMER_REJECT'), 'error');
        }
        
    }
    
    function onUserAfterSave($user, $isnew, $success, $msg)
    {
        //var_dump($this->log, $this->spammer); exit;
        $app = JFactory::getApplication();

        if ($app->isAdmin())
        {
            return;
        }

        if ($this->action == 'block')
        {

            $this->model->block($user); // block or delete activation token.
            
            if (in_array('block', $this->cfg->get('log_when')))
            {   
                $this->model->log($this->form, $this->spammer, $this->action, $user['id']);
            }
            // TODO allow the admin to hide messages from spammers and seem normal.
            $app->enqueueMessage(JText::_('COM_SPAMPROTECT_SPAMMER_BLOCK'), 'warning');
            
        }
		
		// Spammers get logged
        if ($this->action == 'allow')
        {
            $this->model->log($this->form, $this->spammer, $this->action, $user['id']);
        }
    }
}