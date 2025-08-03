<?php if(permissionCheck('account_module')): ?>
<?php
$chart_of_accounts = ['account.chart-of-accounts.index'];
$incomes = ['account.incomes.index'];
$expenses = ['account.expenses.index'];
$bank_accounts = ['account.bank-accounts.index','account.bank.statement'];
$nav = array_merge($chart_of_accounts, $incomes, $expenses, $bank_accounts, ['account.profit'], ['account.transaction'],
['account.statement']);
?>

<li class="<?php echo e(spn_nav_item_open($nav, 'mm-active')); ?> sortable_li"
    data-position="<?php echo e(menuManagerCheck(1,20)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,20)->status); ?>">
    <a href="javascript:void(0);" class="has-arrow" aria-expanded="<?php echo e(spn_nav_item_open($nav, 'true')); ?>">
        <div class="nav_icon_small">
            <span class="fas fa-comment-dollar"></span>
        </div>
        <div class="nav_title">
            <span><?php echo e(trans('account.Account')); ?></span>
        </div>
    </a>
    <ul id="account-menu">
        <?php if(permissionCheck('account.chart-of-accounts.index') &&
        menuManagerCheck(2,20,'account.chart-of-accounts.index')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,20,'account.chart-of-accounts.index')->position); ?>">
            <a href="<?php echo e(route('account.chart-of-accounts.index')); ?>" class="<?php echo e(spn_active_link($chart_of_accounts)); ?>"
                class="">
                <?php echo e(__('account.Chart Of Accounts')); ?>

            </a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('account.bank-accounts.index') &&
        menuManagerCheck(2,20,'account.bank-accounts.index')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,20,'account.bank-accounts.index')->position); ?>">
            <a href="<?php echo e(route('account.bank-accounts.index')); ?>" class="<?php echo e(spn_active_link($bank_accounts)); ?>" class="">
                <?php echo e(__('account.Bank Accounts')); ?>

            </a>
        </li>
        <?php endif; ?>

        <?php if(permissionCheck('account.incomes.index') && menuManagerCheck(2,20,'account.incomes.index')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,20,'account.incomes.index')->position); ?>">
            <a href="<?php echo e(route('account.incomes.index')); ?>" class="<?php echo e(spn_active_link($incomes)); ?>" class="">
                <?php echo e(__('list.Income')); ?>

            </a>
        </li>
        <?php endif; ?>

        <?php if(permissionCheck('account.expenses.index') && menuManagerCheck(2,20,'account.expenses.index')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,20,'account.expenses.index')->position); ?>">
            <a href="<?php echo e(route('account.expenses.index')); ?>" class="<?php echo e(spn_active_link($expenses)); ?>" class="">
                <?php echo e(__('account.Expenses')); ?>

            </a>
        </li>
        <?php endif; ?>

        <?php if(permissionCheck('account.profit') && menuManagerCheck(2,20,'account.profit')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,20,'account.profit')->position); ?>">
            <a href="<?php echo e(route('account.profit')); ?>" class="<?php echo e(spn_active_link('account.profit')); ?>" class="">
                <?php echo e(__('account.Profit')); ?>

            </a>
        </li>
        <?php endif; ?>

        <?php if(permissionCheck('account.transaction_dtbl') && menuManagerCheck(2,20,'account.transaction')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,20,'account.transaction')->position); ?>">
            <a href="<?php echo e(route('account.transaction')); ?>" class="<?php echo e(spn_active_link('account.transaction')); ?>" class="">
                <?php echo e(__('transaction.Transaction')); ?>

            </a>
        </li>
        <?php endif; ?>

        <?php if(permissionCheck('account.statement') && menuManagerCheck(2,20,'account.statement')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,20,'account.statement')->position); ?>">
            <a href="<?php echo e(route('account.statement')); ?>" class="<?php echo e(spn_active_link('account.statement')); ?>" class="">
                <?php echo e(__('transaction.Statement')); ?>

            </a>
        </li>
        <?php endif; ?>
    </ul>
</li>

<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Account\Resources/views/menu.blade.php ENDPATH**/ ?>