<?php if(permissionCheck('cusotmer.list_active')): ?>
    <?php
        $customer = false;

        if(request()->is('customer/*') || request()->is('admin/customer/*'))
        {
            $customer = true;
        }
    ?>
    <li class="<?php echo e($customer ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,5)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,5)->status); ?>">
        <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($customer ? 'true' : 'false'); ?>">
            <div class="nav_icon_small">
                <span class="fas fa-users"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('common.customer')); ?></span>
            </div>
        </a>
        <ul>
            <?php if(menuManagerCheck(2,5,'customer.show_details')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,5,'customer.show_details')->position); ?>">
                <a href="<?php echo e(route('cusotmer.list_active')); ?>" <?php if(request()->is('customer/active-customer-list') || request()->is('customer/profile/details')): ?> class="active" <?php endif; ?>><?php echo e(__('common.all_customer')); ?></a>
            </li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Customer\Resources/views/menu.blade.php ENDPATH**/ ?>