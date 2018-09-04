<?php

jimport('joomla.application.component.controller');

class JSpamProtectController extends JControllerLegacy
{
    protected $default_view = "about";

    public function display($cachable = false, $urlparams = Array())
    {
        parent::display($cachable = false, $urlparams = Array());
    }
}