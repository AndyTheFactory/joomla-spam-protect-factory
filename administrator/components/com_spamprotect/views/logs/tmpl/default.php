<?php

JHtml::_('bootstrap.tooltip');
JHtml::_('behavior.multiselect');
JHtml::_('dropdown.init');
JHtml::_('formbehavior.chosen', 'select');

$app = JFactory::getApplication();
$user = JFactory::getUser();
$userId = $user->get('id');
$sortFields = $this->getSortFields();
$listOrder = $this->escape($this->state->get('list.ordering'));
$listDirn = $this->escape($this->state->get('list.direction'));
?>

<script type="text/javascript">
    Joomla.orderTable = function () {
        table = document.getElementById("sortTable");
        direction = document.getElementById("directionTable");
        order = table.options[table.selectedIndex].value;
        if (order != '<?php echo $listOrder; ?>') {
            dirn = 'asc';
        }
        else {
            dirn = direction.options[direction.selectedIndex].value;
        }
        Joomla.tableOrdering(order, dirn, '');
    }
</script>
<form action="<?php echo JRoute::_('index.php?option=com_spamprotect&view=logs'); ?>" method="post" name="adminForm"
      id="adminForm">
    <?php if (!empty($this->sidebar)) : ?>
    <div id="j-sidebar-container" class="span2">
        <?php echo $this->sidebar; ?>
    </div>
    <div id="j-main-container" class="span10">
        <?php else : ?>
        <div id="j-main-container">
            <?php endif; ?>
            <div id="filter-bar" class="btn-toolbar">
                <div class="filter-search btn-group pull-left">
                    <label for="filter_search"
                           class="element-invisible"><?php echo JText::_('COM_SPAMPROTECT_FILTER_SEARCH_DESC'); ?></label>
                    <input type="text" name="filter_search"
                           placeholder="<?php echo JText::_('COM_SPAMPROTECT_FILTER_SEARCH_DESC'); ?>"
                           id="filter_search" value="<?php echo $this->escape($this->state->get('filter.search')); ?>"
                           title="<?php echo JText::_('COM_SPAMPROTECT_FILTER_SEARCH_DESC'); ?>"/>
                </div>
                <div class="btn-group pull-left hidden-phone">
                    <button class="btn tip hasTooltip" type="submit"
                            title="<?php echo JText::_('JSEARCH_FILTER_SUBMIT'); ?>"><i class="icon-search"></i>
                    </button>
                    <button class="btn tip hasTooltip" type="button"
                            onclick="document.id('filter_search').value='';this.form.submit();"
                            title="<?php echo JText::_('JSEARCH_FILTER_CLEAR'); ?>"><i class="icon-remove"></i></button>
                </div>
                <div class="btn-group pull-right hidden-phone">
                    <label for="limit"
                           class="element-invisible"><?php echo JText::_('JFIELD_PLG_SEARCH_SEARCHLIMIT_DESC'); ?></label>
                    <?php echo $this->pagination->getLimitBox(); ?>
                </div>
                <div class="btn-group pull-right hidden-phone">
                    <label for="directionTable"
                           class="element-invisible"><?php echo JText::_('JFIELD_ORDERING_DESC'); ?></label>
                    <select name="directionTable" id="directionTable" class="input-medium"
                            onchange="Joomla.orderTable()">
                        <option value=""><?php echo JText::_('JFIELD_ORDERING_DESC'); ?></option>
                        <option value="asc" <?php if ($listDirn == 'asc') echo 'selected="selected"'; ?>><?php echo JText::_('JGLOBAL_ORDER_ASCENDING'); ?></option>
                        <option value="desc" <?php if ($listDirn == 'desc') echo 'selected="selected"'; ?>><?php echo JText::_('JGLOBAL_ORDER_DESCENDING'); ?></option>
                    </select>
                </div>
                <div class="btn-group pull-right">
                    <label for="sortTable" class="element-invisible"><?php echo JText::_('JGLOBAL_SORT_BY'); ?></label>
                    <select name="sortTable" id="sortTable" class="input-medium" onchange="Joomla.orderTable()">
                        <option value=""><?php echo JText::_('JGLOBAL_SORT_BY'); ?></option>
                        <?php echo JHtml::_('select.options', $sortFields, 'value', 'text', $listOrder); ?>
                    </select>
                </div>
            </div>
            <div class="clearfix"></div>

            <table class="table table-striped" id="articleList">
                <thead>
                <tr>
                    <th width="1%" style="min-width:55px" class="nowrap center">
                        <?php echo JHtml::_('grid.sort', 'COM_SPAMPROTECT_ID', 'a.id', $listDirn, $listOrder); ?>
                    </th>
                    <th width="10%" class="center">
                        <?php echo JHtml::_('grid.sort', 'COM_SPAMPROTECT_TIMESTAMP', 'a.timestamp', $listDirn, $listOrder); ?>
                    </th>
                    <th width="10%" class="center">
                        <?php echo JHtml::_('grid.sort', 'COM_SPAMPROTECT_FLAG', 'a.flag', $listDirn, $listOrder); ?>
                    </th>
                    <th width="10%" class="center">
                        <?php echo JHtml::_('grid.sort', 'COM_SPAMPROTECT_ACTION', 'a.action', $listDirn, $listOrder); ?>
                    </th>
                    <th width="5%" class="center">
                        <?php echo JHtml::_('grid.sort', 'COM_SPAMPROTECT_IP', 'a.ip', $listDirn, $listOrder); ?>
                    </th>
                    <th width="5%" class="center">
                        <?php echo JHtml::_('grid.sort', 'COM_SPAMPROTECT_EMAIL', 'a.email', $listDirn, $listOrder); ?>
                    </th>
                    <th width="5%" class="center">
                        <?php echo JHtml::_('grid.sort', 'COM_SPAMPROTECT_USERNAME', 'a.username', $listDirn, $listOrder); ?>
                    </th>
                    <th width="1%" class="nowrap">
                        <?php echo JHtml::_('grid.sort', 'COM_SPAMPROTECT_USER_ID', 'a.user_id', $listDirn, $listOrder); ?>
                    </th>
                </tr>
                </thead>
                <tfoot>
                <tr>
                    <td colspan="15">
                        <?php echo $this->pagination->getListFooter(); ?>
                    </td>
                </tr>
                </tfoot>
                <tbody>
                <?php foreach ($this->items as $i => $item) :
                    ?>
                    <tr class="row<?php echo $i % 2; ?>">
                        <td class="center">
                            <?php echo $item->id; ?>
                        </td>
                        <td class="center">
                            <?php echo JHTML::_('date', $item->timestamp, 'Y-m-d H:i:s'); ?>
                        </td>
                        <td class="center">
                            <?php echo $item->flag; ?>
                        </td>
                        <td class="center">
                            <?php echo $item->action; ?>
                        </td>
                        <td class="center">
                            <span class='hasTooltip'
                                  data-original-title="<?php echo JText::_('COM_SPAMPROTECT_FILTER_BY_IP'); ?>"><?php echo '<a href="index.php?option=com_spamprotect&view=logs&filter_search=' . $item->ip . '"' . '>' . $item->ip . '</a>'; ?></span>
                        </td>
                        <td class="center">
                            <?php echo $item->email; ?>
                        </td>
                        <td class="center">
                            <?php if ($this->userExists($item->user_id)): ?> <a
                                    href="index.php?option=com_users&task=user.edit&id=<?php echo $item->user_id; ?> "> <?php endif; ?><?php echo $item->username; ?></a>
                        </td>
                        <td class="center">
                            <?php echo $item->user_id; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <input type="hidden" name="task" value=""/>
            <input type="hidden" name="filter_order" value="<?php echo $listOrder; ?>"/>
            <input type="hidden" name="filter_order_Dir" value="<?php echo $listDirn; ?>"/>
            <?php echo JHtml::_('form.token'); ?>
</form>