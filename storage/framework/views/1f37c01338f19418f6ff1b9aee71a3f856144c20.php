
<?php if(permissionCheck('admin_report')): ?>
    <?php
    $report_admin = false;
    if(request()->is('admin-report/*')){
        $report_admin = true;
    }
    ?>
<li class="<?php echo e($report_admin ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,31)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,31)->status); ?>">
    <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($report_admin ? 'true' : 'false'); ?>">
        <div class="nav_icon_small">
            <span class="ti-agenda"></span>
        </div>
        <div class="nav_title">
            <span><?php echo e(__('report.admin_reports')); ?></span>
        </div>
    </a>
    <ul id="admin_report_ul">
        <?php if(permissionCheck('report.seller_wise_sales') && menuManagerCheck(2,31, 'report.seller_wise_sales')->status == 1 && isModuleActive('MultiVendor')): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.seller_wise_sales')->position); ?>">
            <a href="<?php echo e(route('report.seller_wise_sales')); ?>" <?php if(strpos(request()->getUri(),'seller-wise-sale-report') != false): ?> class="active" <?php endif; ?>><?php echo e(__('report.seller_wise_sales')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.user_searches') && menuManagerCheck(2,31, 'report.user_searches')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.user_searches')->position); ?>">
            <a href="<?php echo e(route('report.user_searches')); ?>" <?php if(strpos(request()->getUri(),'user-searches-keyword') != false): ?> class="active" <?php endif; ?>><?php echo e(__('report.keywords')); ?> <?php echo e(__('report.search')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.visitor_report') && menuManagerCheck(2,31, 'report.visitor_report')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.visitor_report')->position); ?>">
            <a href="<?php echo e(route('report.visitor_report')); ?>" <?php if(strpos(request()->getUri(),'visitor-report') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('report.visitor')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.inhouse_product_sale') && menuManagerCheck(2,31, 'report.inhouse_product_sale')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.inhouse_product_sale')->position); ?>">
            <a href="<?php echo e(route('report.inhouse_product_sale')); ?>" <?php if(strpos(request()->getUri(),'inhouse-product-sale') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('report.inhouse_product_sale')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.product_stock') && menuManagerCheck(2,31, 'report.product_stock')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.product_stock')->position); ?>">
            <a href="<?php echo e(route('report.product_stock')); ?>" <?php if(strpos(request()->getUri(),'product-stock') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('report.product_stock')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.wishlist') && menuManagerCheck(2,31, 'report.wishlist')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.wishlist')->position); ?>">
            <a href="<?php echo e(route('report.wishlist')); ?>" <?php if(strpos(request()->getUri(),'wishlist') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('defaultTheme.wishlist')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.wallet_recharge_history') && menuManagerCheck(2,31, 'report.wallet_recharge_history')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.wallet_recharge_history')->position); ?>">
            <a href="<?php echo e(route('report.wallet_recharge_history')); ?>" <?php if(strpos(request()->getUri(),'/wallet-recharge-history') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('report.wallet_recharge_history')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.top_seller') && menuManagerCheck(2,31, 'report.top_seller')->status == 1 && isModuleActive('MultiVendor')): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.top_seller')->position); ?>">
            <a href="<?php echo e(route('report.top_seller')); ?>" <?php if(strpos(request()->getUri(),'top-seller') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('dashboard.top_sellers')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.top_customer') && menuManagerCheck(2,31, 'report.top_customer')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.top_customer')->position); ?>">
            <a href="<?php echo e(route('report.top_customer')); ?>" <?php if(strpos(request()->getUri(),'top-customer') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('dashboard.top_customers')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.top_selling_item') && menuManagerCheck(2,31, 'report.top_selling_item')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.top_selling_item')->position); ?>">
            <a href="<?php echo e(route('report.top_selling_item')); ?>" <?php if(strpos(request()->getUri(),'top-selling-item') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('report.top_selling_item')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.order') && menuManagerCheck(2,31, 'report.order')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.order')->position); ?>">
            <a href="<?php echo e(route('report.order')); ?>" <?php if(strpos(request()->getUri(),'order') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('common.order')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.payment') && menuManagerCheck(2,31, 'report.payment')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.payment')->position); ?>">
            <a href="<?php echo e(route('report.payment')); ?>" <?php if(strpos(request()->getUri(),'payment') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('common.payment')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.product_review') && menuManagerCheck(2,31, 'report.product_review')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.product_review')->position); ?>">
            <a href="<?php echo e(route('report.product_review')); ?>" <?php if(strpos(request()->getUri(),'product-review') != false): ?>
                class="active" <?php endif; ?>><?php echo e(__('common.product')); ?> <?php echo e(__('review.review')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('report.seller_review') && menuManagerCheck(2,31, 'report.seller_review')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,31,'report.seller_review')->position); ?>">
            <a href="<?php echo e(route('report.seller_review')); ?>" <?php if(strpos(request()->getUri(),'seller-review') != false): ?>
                class="active" <?php endif; ?>><?php if(isModuleActive('MultiVendor')): ?><?php echo e(__('review.seller_review')); ?><?php else: ?> <?php echo e(__('review.company_review')); ?> <?php endif; ?></a>
        </li>
        <?php endif; ?>
    </ul>
</li>
<?php endif; ?>


<?php /**PATH C:\xampp\htdocs\bengalic\Modules/AdminReport\Resources/views/menu.blade.php ENDPATH**/ ?>