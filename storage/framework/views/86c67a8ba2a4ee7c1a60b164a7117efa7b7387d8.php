<?php if(permissionCheck('order_manage')): ?>
    <?php
        $order_manage_admin = false;
        if(request()->is('ordermanage/*') || request()->is('admin/in-house-order') || request()->is('admin/in-house-order/create'))
        {
            $order_manage_admin = true;
        }
    ?>
    <li class="<?php echo e($order_manage_admin ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,14)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,14)->status); ?>">
        <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($order_manage_admin ? 'true' : 'false'); ?>">
            <div class="nav_icon_small">
                <span class="fas fa-shopping-cart"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('order.order_manage')); ?></span>
            </div>
        </a>
        <ul id="order_manage_ul">
            <?php if(permissionCheck('seller_order_manage') && menuManagerCheck(2,14,'my_orders')->status == 1 && isModuleActive('MultiVendor')): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,14,'my_orders')->position); ?>">
                    <a href="<?php echo e(route('order_manage.my_sales_index')); ?>" <?php if(strpos(request()->getUri(),'my-sales-list') != false || strpos(request()->getUri(),'my-sales-details') != false): ?> class="active" <?php endif; ?>><?php echo e(__('order.my_order')); ?></a>
                </li>
            <?php endif; ?>
            <?php if(auth()->check() && auth()->user()->role->type == "superadmin" || auth()->check() && auth()->user()->role->type == "admin" || auth()->check() && auth()->user()->role->type == "staff"): ?>
                <?php if(permissionCheck('order_manage.total_sales_get_data') && menuManagerCheck(2,14,'order_manage.total_sales_get_data')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,14,'order_manage.total_sales_get_data')->position); ?>">
                        <a href="<?php echo e(route('order_manage.total_sales_index')); ?>" <?php if(strpos(request()->getUri(),'total-sales-list') != false || strpos(request()->getUri(),'sales-details') != false): ?> class="active" <?php endif; ?>><?php echo e(__('order.total_order')); ?></a>
                    </li>
                <?php endif; ?>
                <?php if(permissionCheck('admin.inhouse-order.get-data') && menuManagerCheck(2,14,'admin.inhouse-order.get-data')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,14,'admin.inhouse-order.get-data')->position); ?>">
                        <a href="<?php echo e(route('admin.inhouse-order.index')); ?>" <?php if(request()->is('admin/in-house-order') || request()->is('admin/in-house-order/create')): ?> class="active" <?php endif; ?>><?php echo e(__('order.inhouse_orders')); ?></a>
                    </li>
                <?php endif; ?>
                <?php if(permissionCheck('order_manage.process_index') && menuManagerCheck(2,14,'order_manage.process_index')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,14,'order_manage.process_index')->position); ?>">
                        <a href="<?php echo e(route('order_manage.process_index')); ?>" <?php if(request()->is('ordermanage/delivery-process')): ?> class="active" <?php endif; ?>><?php echo e(__('order.delivery_process')); ?></a>
                    </li>
                <?php endif; ?>
                <?php if(menuManagerCheck(2,14,'order_manage.cancel_reason_index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,14,'order_manage.cancel_reason_index')->position); ?>">
                    <a href="<?php echo e(route('order_manage.cancel_reason_index')); ?>" <?php if(request()->is('ordermanage/cancel-reason')): ?> class="active" <?php endif; ?>><?php echo e(__('order.cancel_reason')); ?></a>
                </li>
                <?php endif; ?>
                
                <li data-position="<?php echo e(menuManagerCheck(2,14,'order_manage.cancel_reason_index')->position); ?>">
                    <a href="<?php echo e(route('track_order_configuration')); ?>" <?php if(request()->is('ordermanage/track_order_configuration')): ?> class="active"
                        <?php endif; ?>><?php echo e(__('order.track_order')); ?> <?php echo e(__('common.config')); ?></a>
                </li>
                
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>

<?php if(permissionCheck('seller_order_manage') && auth()->user()->role->type == 'seller' && isModuleActive('MultiVendor')): ?>
    <?php
        $order_manage_seller = false;
        if(request()->is('ordermanage/my-sales-list'))
        {
            $order_manage_seller = true;
        }
    ?>
    <li class="<?php echo e($order_manage_seller ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,30)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,30)->status); ?>">
        <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($order_manage_seller ? 'true' : 'false'); ?>">
            <div class="nav_icon_small">
                <span class="fas fa-shopping-cart"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('order.order_manage')); ?></span>
            </div>
        </a>
        <ul id="order_manage_ul">
            <?php if(permissionCheck('order_manage.my_sales_index') && menuManagerCheck(2,30,'order_manage.my_sales_index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,30,'order_manage.my_sales_index')->position); ?>">
                <a href="<?php echo e(route('order_manage.my_sales_index')); ?>" <?php if(strpos(request()->getUri(),'my-sales-list') != false || strpos(request()->getUri(),'my-sales-details') != false): ?> class="active" <?php endif; ?>><?php echo e(__('order.my_order')); ?></a>
            </li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/OrderManage\Resources/views/menu.blade.php ENDPATH**/ ?>