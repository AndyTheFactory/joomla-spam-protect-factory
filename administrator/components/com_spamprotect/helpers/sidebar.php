<?php

class JSpamProtectSidebar extends JHtmlSidebar
{
    public function sidebar($view)
    {
        if (\Joomla\CMS\Version::MAJOR_VERSION === 4) {
            return null;
        }

        parent::addEntry(JText::_("COM_SPAMPROTECT_DASHBOARD"), "index.php?option=com_spamprotect&view=dashboard", $view == 'dashboard');
        parent::addEntry(JText::_("COM_SPAMPROTECT_LOGS"), "index.php?option=com_spamprotect&view=logs", $view == 'logs');
        parent::addEntry(JText::_("COM_SPAMPROTECT_ABOUT"), "index.php?option=com_spamprotect&view=about", $view == 'about');

        $sidebar = parent::render();

        return $sidebar;
    }
}
