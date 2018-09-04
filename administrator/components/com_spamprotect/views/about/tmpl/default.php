<div id="j-sidebar-container" class="span2">
    <?php echo $this->sidebar; ?>
</div>

<?php

$document = JFactory::getDocument();
$js = '(function(d, s, id) {
          var js, fjs = d.getElementsByTagName(s)[0];
          if (d.getElementById(id)) return;
          js = d.createElement(s); js.id = id;
          js.src = "//connect.facebook.net/en_US/all.js#xfbml=1";
          fjs.parentNode.insertBefore(js, fjs);
        }(document, \'script\', \'facebook - jssdk\'));';
$document->addScriptDeclaration($js);

?>
<div id="j-main-container" class="span10">
    <!--
	<h3><?php /*echo JText::_('COM_SPAMPROTECT_CURRENT_VERSION');?><?php echo $this->current; ?></h3>
	<h3><?php echo JText::_('COM_SPAMPROTECT_LATEST_VERSION');?><?php echo $this->latest; ?></h3>
	<?php if ($this->new) : ?>
	<p><?php echo JText::_('COM_SPAMPROTECT_GO_UPDATE') ; ?></p>
	<?php endif; ?>
	<?php if (!$this->new) : ?>
		<p><?php echo JText::_('COM_SPAMPROTECT_UPTODATE') ; ?></p>
	<?php endif;*/ ?>
	-->
    <table class="adminlist" style="border: none;">
        <tr style="background-color: #FFFFFF; border: none;">
            <td style="padding-left: 20px; background-color: #FFFFFF; border: none;">
                <h2><a href="#" style="text-decoration: none;">Welcome!</a></h2>
                <p>Welcome and thank you for using <b>Spam Protect Factory</b> for Joomla 3.x, we hope your installation
                    went smoothly and no issues were enountered. Remember, this extension
                    requires the <b>Spam Protect - User <a
                                href="index.php?option=com_plugins&view=plugins&filter_search=spam" target="_blank">plugin</a></b>
                    be enabled,
                    and some minor configuration after the first install, to ensure everything is working to your
                    benefit. Just click the Options button on the Joomla Toolbar.</p>
                <h2><a href="#" style="text-decoration: none;">Latest Release Notes</a></h2>

                <div>
                    <?php if ($this->new): ?>
                        <div>
                            <h2><span style="color:red"><?php echo JText::_("COM_SPAMPROTECT_GO_UPDATE"); ?></span></h2>
                        </div>
                    <?php endif; ?>
                    <div style="float: left; width: 260px;">
                        <?php echo JText::_('COM_SPAMPROTECT_CURRENT_VERSION'); ?>
                        <strong><?php echo $this->current; ?></strong><br/>
                        <?php echo JText::_('COM_SPAMPROTECT_LATEST_VERSION'); ?>
                        <strong><?php echo $this->latest; ?></strong><br/><br/>
                        <?php echo $this->history; ?>
                    </div>
                    <div style="float: left">
                        <div class="fb-like" data-href="https://www.facebook.com/theFactoryJoomla" data-send="false"
                             data-layout="box_count" data-width="450" data-show-faces="false"></div>
                    </div>
                    <div style="clear: both; line-height: 1px;">&nbsp;</div>

                </div>

                <h2><a href="#" style="text-decoration: none;">Support and Updates</a></h2>
                <?php if ($this->dlink): ?>
                    <div>
                        <?php echo $this->dlink; ?>
                    </div>
                <?php endif; ?>
                <h2><a href="#" style="text-decoration: none;">Other Products</a></h2>
                <?php if ($this->other): ?>
                    <div>
                        <?php echo $this->other; ?>
                    </div>
                <?php endif; ?>

                <h2><a href="#" style="text-decoration: none;">About theFactory</a></h2>
                <?php if ($this->aboutfactory): ?>
                    <div>
                        <?php echo $this->aboutfactory; ?>
                    </div>
                <?php endif; ?>
            </td>
        </tr>
    </table>
</div>