<?php if(permissionCheck('product_module')): ?>
    <?php
        $product_admin = false;
        if(request()->is('products/*') || request()->is('products') || request()->is('seller/product') || request()->is('seller/products/create') || request()->is('admin/inhouse/product') || request()->is('admin/inhouse/products/create'))
        {
            $product_admin = true;
        }
    ?>
    <li class="<?php echo e($product_admin ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,12)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,12)->status); ?>">
        <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($product_admin ? 'true' : 'false'); ?>">
            <div class="nav_icon_small">
                <span class="fa fa-product-hunt"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('product.products')); ?></span>
            </div>
        </a>
        <ul id="product_ul">
            <?php if(auth()->check() && auth()->user()->role->type == "superadmin" || auth()->check() && auth()->user()->role->type == "admin" || auth()->check() && auth()->user()->role->type == "staff"): ?>
                <?php if(permissionCheck('product.category.index') && menuManagerCheck(2,12,'product.category.index')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,12,'product.category.index')->position); ?>">
                        <a href="<?php echo e(route('product.category.index')); ?>" <?php if(strpos(request()->getUri(),'category') != false): ?> class="active" <?php endif; ?>><?php echo e(__('product.category')); ?></a>
                    </li>
                <?php endif; ?>
                <?php if(permissionCheck('product.brands.index') && menuManagerCheck(2,12,'product.brands.index')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,12,'product.brands.index')->position); ?>">
                        <a href="<?php echo e(route('product.brands.index')); ?>" <?php if(strpos(request()->getUri(),'brands-list') != false || strpos(request()->getUri(),'bulk-brand-upload') != false): ?> class="active" <?php endif; ?>><?php echo e(__('product.brand')); ?></a>
                    </li>
                <?php endif; ?>
                <?php if(permissionCheck('product.attribute.index') && menuManagerCheck(2,12,'product.attribute.index')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,12,'product.attribute.index')->position); ?>">
                        <a href="<?php echo e(route('product.attribute.index')); ?>" <?php if(strpos(request()->getUri(),'attribute-list') != false): ?> class="active" <?php endif; ?>><?php echo e(__('product.attribute')); ?></a>
                    </li>
                <?php endif; ?>
                <?php if(permissionCheck('product.units.index') && menuManagerCheck(2,12,'product.units.index')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,12,'product.units.index')->position); ?>">
                        <a href="<?php echo e(route('product.units.index')); ?>" <?php if(strpos(request()->getUri(),'units') != false): ?> class="active" <?php endif; ?>><?php echo e(__('product.units')); ?></a>
                    </li>
                <?php endif; ?>
                <?php if(permissionCheck('product.create') && menuManagerCheck(2,12,'product.create')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,12,'product.create')->position); ?>">
                        <a href="<?php echo e(route('product.create')); ?>" <?php if(request()->is('product/create')): ?> class="active" <?php endif; ?>><?php echo e(__('product.add_new_product')); ?></a>
                    </li>
                <?php endif; ?>
                <?php if(permissionCheck('product.bulk_product_upload_page') && menuManagerCheck(2,12,'product.bulk_product_upload_page')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,12,'product.bulk_product_upload_page')->position); ?>">
                        <a href="<?php echo e(route('product.bulk_product_upload_page')); ?>" <?php if(strpos(request()->getUri(),'bulk-product-upload') != false): ?> class="active" <?php endif; ?>><?php echo e(__('product.bulk_product_upload')); ?></a>
                    </li>
                <?php endif; ?>
                <?php if(permissionCheck('product.index') && menuManagerCheck(2,12,'product.index')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,12,'product.index')->position); ?>">
                        <a href="<?php echo e(route('product.index')); ?>" <?php if(request()->is('product')): ?> class="active" <?php endif; ?>><?php echo e(__('product.product_list')); ?></a>
                    </li>
                <?php endif; ?>
                
                <?php if(isModuleActive('MultiVendor')): ?>
                    <?php if(permissionCheck('admin.my-product.index') && menuManagerCheck(2,12,'admin.my-product.index')->status == 1): ?>
                        <li data-position="<?php echo e(menuManagerCheck(2,12,'admin.my-product.index')->position); ?>">
                            <a href="<?php echo e(route('admin.my-product.index')); ?>" <?php if(request()->is('admin/inhouse/product') || request()->is('admin/inhouse/products/create')): ?> class="active" <?php endif; ?>><?php echo e(__('product.inhouse_product_list')); ?></a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if(permissionCheck('product.recent_view_product_config') && menuManagerCheck(2,12,'product.recent_view_product_config')->status == 1): ?>
                    <li data-position="<?php echo e(menuManagerCheck(2,12,'product.recent_view_product_config')->position); ?>">
                        <a href="<?php echo e(route('product.recent_view_product_config')); ?>" <?php if(strpos(request()->getUri(),'recently-view-product-config') != false): ?> class="active" <?php endif; ?>><?php echo e(__('product.recent_view_config')); ?></a>
                    </li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Product\Resources/views/menu.blade.php ENDPATH**/ ?>