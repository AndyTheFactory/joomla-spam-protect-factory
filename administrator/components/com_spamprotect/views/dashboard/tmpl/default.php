<?php

JHtml::_('bootstrap.tooltip');

$red = "badge-important";
$green = "badge-success";
$orange = "badge-warning";

$stopforumspam = $this->stopforumspam ? $green : "";
$passinemail = $this->sendpassword ? $red : $green;
$block = $this->action == 'block' ? $green : "";
$allow = $this->action == 'allow' ? $green : "";
$reject = $this->action == 'reject' ? $green : "";
$keyword = $this->keyword ? $green : "";
$domain = $this->domain ? $green : "";
$country = $this->country ? $green : "";
$ip = $this->ip ? $green : "";
$captcha = $this->captcha ? $green : $red;

switch ($this->useractivation) {
    case 0:
        $activation = $red;
        break;
    case 1:
        $activation = $orange;
        break;
    case 2:
        $activation = $green;
        break;
}

?>
<div class="row row-fluid">
    <?php if ($this->sidebar): ?>
        <div id="j-sidebar-container" class="span2 col-2">
            <?php echo $this->sidebar; ?>
        </div>
    <?php endif; ?>

    <div id="j-main-container" class="span5 col-5">
        <div>
            <div class="row-fluid">
                <h3><?php echo JTEXT::_('COM_SPAMPROTECT_QUICK_CONFIG'); ?></h3>
                <table class="table">
                    <thead>
                    <tr>
                        <th width="33%" class="center">
                            <?php echo JTEXT::_('COM_SPAMPROTECT_FILTERS'); ?>
                        </th>
                        <th width="33%" class="nowrap center hidden-phone">
                            <?php echo JTEXT::_('COM_SPAMPROTECT_ACTION'); ?>
                        </th>
                        <th width="33%" class="nowrap center hidden-phone">
                            <?php echo JTEXT::_('COM_SPAMPROTECT_JOOMLA_SETTINGS'); ?>
                        </th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="center">
                            <span class="badge <?php echo $stopforumspam; ?>"><?php echo "StopForumSpam"; ?></span>
                        </td>
                        <td class="center">
                            <span class="badge <?php echo $block; ?>"><?php echo JTEXT::_('COM_SPAMPROTECT_CONFIG_BLOCK'); ?></span>
                        </td>
                        <td class="center">
                            <span class="badge <?php echo $passinemail; ?>"><?php echo JTEXT::_('COM_SPAMPROTECT_PASS_IN_EMAIL'); ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="center">
                            <span class="badge <?php echo $keyword; ?>"><?php echo JTEXT::_('COM_SPAMPROTECT_CONFIG_KEYWORD'); ?></span>
                        </td>
                        <td class="center">
                            <span class="badge <?php echo $allow; ?>"><?php echo JTEXT::_('COM_SPAMPROTECT_CONFIG_ALLOW'); ?></span>
                        </td>
                        <td class="center">
                            <span class="badge <?php echo $activation; ?>"><?php echo JTEXT::_('COM_SPAMPROTECT_USERACTIVATION'); ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="center">
                            <span class="badge <?php echo $country; ?>"><?php echo JTEXT::_('COM_SPAMPROTECT_CONFIG_COUNTRY'); ?></span>
                        </td>
                        <td class="center">
                            <span class="badge <?php echo $reject; ?>"><?php echo JTEXT::_('COM_SPAMPROTECT_CONFIG_REJECT'); ?></span>
                        </td>
                        <td class="center">
                            <span class="badge <?php echo $captcha; ?>"><?php echo JTEXT::_('COM_SPAMPROTECT_CATPCHA'); ?></span>
                        </td>
                    </tr>
                    <tr>
                        <td class="center">
                            <span class="badge <?php echo $domain; ?>"><?php echo JTEXT::_('COM_SPAMPROTECT_CONFIG_DOMAIN'); ?></span>
                        </td>
                        <td>
                        </td>
                        <td>
                        </td>
                    </tr>
                    <tr>
                        <td class="center">
                            <span class="badge <?php echo $ip; ?>"><?php echo JTEXT::_('COM_SPAMPROTECT_CONFIG_IP'); ?></span>
                        </td>
                        <td>
                        </td>
                        <td>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="alert">
                <?php echo JTEXT::_('COM_SPAMPROTECT_NOTES'); ?>
            </div>
        </div>
    </div>

    <div class="span5 col-5">
        <h3><?php echo JTEXT::_('COM_SPAMPROTECT_RECENT_SPAMMERS'); ?></h3>
        <table class="table">
            <thead>
            <tr>
                <th width="25%" class="center">
                    <?php echo JTEXT::_('COM_SPAMPROTECT_IP'); ?>
                </th>
                <th width="25%" class="nowrap center hidden-phone">
                    <?php echo JTEXT::_('COM_SPAMPROTECT_EMAIL'); ?>
                </th>
                <th width="25%" class="nowrap center hidden-phone">
                    <?php echo JTEXT::_('COM_SPAMPROTECT_USERNAME'); ?>
                </th>
                <th width="25%" class="nowrap center hidden-phone">
                    <?php echo JTEXT::_('COM_SPAMPROTECT_TIMESTAMP'); ?>
                </th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($this->users as $user): ?>
                <tr>
                    <td class="center">
                        <?php echo $user->ip; ?>
                    </td>
                    <td class="center">
                        <?php echo $user->email; ?>
                    </td>
                    <td class="center">
                        <?php if ($user->id): ?> <a
                                href="index.php?option=com_users&task=user.edit&id=<?php echo $user->id; ?> "> <?php endif; ?><?php echo $user->username; ?></a>
                    </td>
                    <td class="center">
                        <?php echo JHTML::_('date', $user->timestamp, 'Y-m-d H:i:s'); ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
