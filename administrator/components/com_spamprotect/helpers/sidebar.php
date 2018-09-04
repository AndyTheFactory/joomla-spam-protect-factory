<?php

class JSpamProtectSidebar extends JHtmlSidebar
{
    /**
     * build sidebar
     *
     * @param   string $view Name of the view
     *
     * @return SpamProtectSidebar
     */
    public function sidebar($view)
    {
        $sidebar[] = parent::addEntry(JText::_("COM_SPAMPROTECT_DASHBOARD"), "index.php?option=com_spamprotect&view=dashboard", $view == 'dashboard');
        $sidebar[] = parent::addEntry(JText::_("COM_SPAMPROTECT_LOGS"), "index.php?option=com_spamprotect&view=logs", $view == 'logs');
        $sidebar[] = parent::addEntry(JText::_("COM_SPAMPROTECT_ABOUT"), "index.php?option=com_spamprotect&view=about", $view == 'about');

        $sidebar = parent::render();

        return $sidebar;
    }

}
