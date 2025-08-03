
<?php if(isModuleActive('MultiVendor')): ?>
<?php
    $my_wallet_route_backend = false;
    if(request()->is('wallet/seller/my-wallet-index') || request()->is('wallet/admin/my-wallet-index') || request()->is('wallet/my-withdraw-requests') || request()->is('wallet/my-wallet-create'))
    {
        $my_wallet_route_backend = true;
    }
?>
<?php if(permissionCheck('my_wallet')): ?>
<li class="<?php echo e($my_wallet_route_backend ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,7)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,7)->status); ?>">
    <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($my_wallet_route_backend ? 'true' : 'false'); ?>">
        <div class="nav_icon_small">
            <span class="fas fa-wallet"></span>
        </div>
        <div class="nav_title">
            <span><?php echo e(__('wallet.my_wallet')); ?></span>
        </div>
    </a>
    <ul>
        <?php if(permissionCheck('my-wallet.index') && menuManagerCheck(2,7,'my-wallet.index')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,7,'my-wallet.index')->position); ?>">
            <a href="<?php if(auth()->user()->role->type == 'superadmin' || auth()->user()->role->type == 'admin' || auth()->user()->role->type == 'staff'): ?> <?php echo e(route('my-wallet.index', 'admin')); ?> <?php else: ?> <?php echo e(route('my-wallet.index', 'seller')); ?> <?php endif; ?>" <?php if(request()->is('wallet/seller/my-wallet-index') || request()->is('wallet/admin/my-wallet-index') || request()->is('wallet/my-wallet-create')): ?> class="active" <?php endif; ?>><?php echo e(__('common.transactions')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('my-wallet.withdraw_index') && menuManagerCheck(2,7,'my-wallet.withdraw_index')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,7,'my-wallet.withdraw_index')->position); ?>">
            <a href="<?php echo e(route('my-wallet.withdraw_index')); ?>" <?php if(request()->is('wallet/my-withdraw-requests')): ?> class="active" <?php endif; ?>><?php echo e(__('wallet.withdraw')); ?></a>
        </li>
        <?php endif; ?>
    </ul>
</li>
<?php endif; ?>
<?php endif; ?>

<?php if(permissionCheck('seller_staff_manage') && isModuleActive('MultiVendor')): ?>
<?php if(auth()->user()->role->type == 'seller'): ?>
    <li class="<?php echo e(request()->is('seller/my-staff-create') || request()->is('seller/my-staff') ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,28)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,28)->status); ?>">
        <a href="<?php echo e(route('seller.sub_seller.index')); ?>" aria-expanded="false">
            <div class="nav_icon_small">
                <span class="fas fa-cog"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('seller.my_staff')); ?></span>
            </div>
        </a>
    </li>
<?php endif; ?>
<?php endif; ?>


<?php if(auth()->user()->role->type == 'seller' && isModuleActive('MultiVendor')): ?>
<?php if(permissionCheck('seller_product_module')): ?>
<?php
    $seller_products = false;
    if(request()->is('seller/product') || request()->is('seller/products/create'))
    {
        $seller_products = true;
    }
?>

<li class="<?php echo e($seller_products ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,27)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,27)->status); ?>">
    <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($seller_products ? 'true' : 'false'); ?>">
        <div class="nav_icon_small">
            <span class="fa fa-product-hunt"></span>
        </div>
        <div class="nav_title">
            <span><?php echo e(__('product.products')); ?></span>
        </div>
    </a>
    <ul>
        <?php if(menuManagerCheck(2,27,'seller.product.index')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,27,'seller.product.index')->position); ?>">
            <a href="<?php echo e(route('seller.product.index', 'seller')); ?>" <?php if(request()->is('seller/product') || request()->is('seller/products/create')): ?> class="active" <?php endif; ?>><?php echo e(__('product.my_product_list')); ?></a>
        </li>
        <?php endif; ?>
    </ul>
</li>
<?php endif; ?>

<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Seller\Resources/views/menu.blade.php ENDPATH**/ ?>