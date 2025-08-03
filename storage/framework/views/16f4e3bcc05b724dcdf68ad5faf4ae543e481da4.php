<?php if(permissionCheck('review_module')): ?>
<?php
    $review_backend = false;
    if(request()->is('review/*') || request()->is('seller/product-reviews') || request()->is('seller/my-reviews') || request()->is('review/review_configuration'))
    {
        $review_backend = true;
    }
?>
<li class="<?php echo e($review_backend ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,13)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,13)->status); ?>">
    <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($review_backend ? 'true' : 'false'); ?>">
        <div class="nav_icon_small">
            <span class="fas fa-user"></span>
        </div>
        <div class="nav_title">
            <span><?php echo e(__('review.review')); ?></span>
        </div>
    </a>
    <ul id="review_ul">
        <?php if(auth()->check() && auth()->user()->role->type == "superadmin" ||  auth()->check() && auth()->user()->role->type == "admin" || auth()->check() && auth()->user()->role->type == "staff"): ?>
            <?php if(permissionCheck('review.product.index') && menuManagerCheck(2,13,'review.product.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,13,'review.product.index')->position); ?>">
                    <a href="<?php echo e(route('review.product.index')); ?>" <?php if(request()->is('review/product-list')): ?> class="active"
                        <?php endif; ?>><?php echo e(__('review.product_review')); ?></a>
                </li>
            <?php endif; ?>
            <?php if(permissionCheck('review.seller.index') && menuManagerCheck(2,13,'review.seller.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,13,'review.seller.index')->position); ?>">
                    <a href="<?php echo e(route('review.seller.index')); ?>" <?php if(request()->is('review/seller-list')): ?> class="active"
                        <?php endif; ?>><?php if(isModuleActive('MultiVendor')): ?><?php echo e(__('review.seller_review')); ?><?php else: ?> <?php echo e(__('review.company_review')); ?> <?php endif; ?></a>
                </li>
            <?php endif; ?>

            <?php if(permissionCheck('review.review_configuration') && menuManagerCheck(2,13,'review.review_configuration')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,13,'review.review_configuration')->position); ?>">
                    <a href="<?php echo e(route('review.review_configuration')); ?>" <?php if(request()->is('review/review_configuration')): ?> class="active"
                        <?php endif; ?>><?php echo e(__('review.review')); ?> <?php echo e(__('common.configuration')); ?></a>
                </li>
            <?php endif; ?>

        <?php endif; ?>

        <?php if(auth()->user()->role->type == "seller" && isModuleActive('MultiVendor')): ?>
            <?php if(permissionCheck('seller.product-reviews.index') && menuManagerCheck(2,13,'seller.product-reviews.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,13,'seller.product-reviews.index')->position); ?>">
                    <a href="<?php echo e(route('seller.product-reviews.index')); ?>" <?php if(request()->is('seller/product-reviews')): ?>
                        class="active" <?php endif; ?>><?php echo e(__('review.my_product_review')); ?></a>
                </li>
            <?php endif; ?>

            <?php if(permissionCheck('my-reviews.index') && menuManagerCheck(2,13,'my-reviews.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,13,'my-reviews.index')->position); ?>">
                    <a href="<?php echo e(route('seller.my-reviews.index')); ?>" <?php if(request()->is('seller/my-reviews')): ?> class="active"
                        <?php endif; ?>><?php echo e(__('review.my_review')); ?></a>
                </li>
            <?php endif; ?>
        <?php endif; ?>
        
    </ul>
</li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Review\Resources/views/menu.blade.php ENDPATH**/ ?>