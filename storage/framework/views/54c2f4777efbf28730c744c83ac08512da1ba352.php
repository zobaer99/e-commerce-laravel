<?php
    $shipping= false;

    if(request()->is('shipping/*') || request()->is('shipping-rate/*')  || request()->is('shipping-rate') )
    {
        $shipping = true;
    }
?>
<?php if(permissionCheck('shipping_methods')): ?>
<li class="<?php echo e($shipping ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,41)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,41)->status); ?>">
    <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($shipping ? 'true' : 'false'); ?>">
        <div class="nav_icon_small">
            <span class="fas fa-money-bill"></span>
        </div>
        <div class="nav_title">
            <span><?php echo e(__('shipping.shipping')); ?></span>
        </div>
    </a>
    <ul>
       <?php if(permissionCheck('shipping.carriers.index') && menuManagerCheck(2,41,'shipping.carriers.index')->status == 1): ?>
           <li data-position="<?php echo e(menuManagerCheck(2,41,'shipping.carriers.index')->position); ?>">
               <a href="<?php echo e(route('shipping.carriers.index')); ?>" <?php if(request()->routeIs('shipping.carriers.*')): ?> class="active" <?php endif; ?>><?php echo e(__('shipping.carriers')); ?></a>
           </li>
       <?php endif; ?>
        <?php if(permissionCheck('shipping_methods.index') && menuManagerCheck(2,41,'shipping_methods.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,41,'shipping_methods.index')->position); ?>">
                <a href="<?php echo e(route('shipping_methods.index')); ?>" <?php if(request()->routeIs('shipping_methods.*')): ?> class="active" <?php endif; ?>><?php echo e(__('shipping.shipping_rates')); ?></a>
            </li>
        <?php endif; ?>

        <?php if(permissionCheck('shipping.pickup_locations.index') && menuManagerCheck(2,41,'shipping.pickup_locations.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,41,'shipping.pickup_locations.index')->position); ?>">
                <a href="<?php echo e(route('shipping.pickup_locations.index')); ?>" <?php if(request()->routeIs('shipping.pickup_locations.*')): ?> class="active" <?php endif; ?>><?php echo e(__('shipping.pickup_locations')); ?></a>
            </li>
        <?php endif; ?>
        <?php if(permissionCheck('shipping.pending_orders.index') && menuManagerCheck(2,41,'shipping.pending_orders.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,41,'shipping.pending_orders.index')->position); ?>">
                <a href="<?php echo e(route('shipping.pending_orders.index')); ?>" <?php if(request()->routeIs('shipping.pending_orders.index')): ?> class="active" <?php endif; ?>><?php echo e(__('shipping.shipping_orders')); ?></a>
            </li>
        <?php endif; ?>
        <?php if(permissionCheck('shipping.configuration.index') && menuManagerCheck(2,41,'shipping.configuration.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,41,'shipping.configuration.index')->position); ?>">
                <a href="<?php echo e(route('shipping.configuration.index')); ?>" <?php if(request()->routeIs('shipping.configuration.index')): ?> class="active" <?php endif; ?>><?php echo e(__('shipping.configuration')); ?></a>
            </li>
        <?php endif; ?>
    </ul>
</li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Shipping\Resources/views/menu.blade.php ENDPATH**/ ?>