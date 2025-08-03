<?php if(permissionCheck('frontendcms.widget.index') || permissionCheck('frontendcms.features.index') || permissionCheck('frontendcms.merchant-content.index') || permissionCheck('frontendcms.pricing.index') ||permissionCheck('frontendcms.return-exchange.index') || permissionCheck('frontendcms.contact-content.index') || permissionCheck('frontendcms.static-page.index')|| permissionCheck('footerSetting.footer.index') || permissionCheck('frontendcms.subscribe-content.index') || permissionCheck('frontendcms.about-us.index') || permissionCheck('frontendcms.title_index')): ?>
    <?php
        $frontend_cms = false;

        if(request()->is('frontendcms/*') || request()->is('footer/footer-setting'))
        {
            $frontend_cms = true;
        }
    ?>
<li class="<?php echo e($frontend_cms ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,2)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,2)->status); ?>">
    <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($frontend_cms ? 'true' : 'false'); ?>">
        <div class="nav_icon_small">
            <span class="fas fa-user"></span>
        </div>
        <div class="nav_title">
            <span><?php echo e(__('frontendCms.frontend_cms')); ?></span>
        </div>
    </a>
    <ul id="frontend_cms">
        <?php if(permissionCheck('frontendcms.widget.index') && menuManagerCheck(2,2,'frontendcms.widget.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'frontendcms.widget.index')->position); ?>">
                <a href="<?php echo e(route('frontendcms.widget.index')); ?>" class="<?php echo e(request()->is('frontendcms/homepage') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.home_page')); ?></a>
            </li>
        <?php endif; ?>
        <?php if(permissionCheck('frontendcms.features.index') && menuManagerCheck(2,2,'frontendcms.features.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'frontendcms.features.index')->position); ?>">
                <a href="<?php echo e(route('frontendcms.features.index')); ?>" class="<?php echo e(request()->is('frontendcms/features') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.features')); ?></a>
            </li>
        <?php endif; ?>
        
        <?php if(permissionCheck('frontendcms.merchant-content.index') && menuManagerCheck(2,2,'frontendcms.merchant-content.index')->status == 1 && isModuleActive('MultiVendor')): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'frontendcms.merchant-content.index')->position); ?>">
                <a href="<?php echo e(route('frontendcms.merchant-content.index')); ?>" class="<?php echo e(request()->is('frontendcms/merchant-content') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.merchant_content')); ?></a>
            </li>
        <?php endif; ?>

        <?php if(permissionCheck('frontendcms.return-exchange.index') && menuManagerCheck(2,2,'frontendcms.return-exchange.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'frontendcms.return-exchange.index')->position); ?>">
                <a href="<?php echo e(route('frontendcms.return-exchange.index')); ?>" class="<?php echo e(request()->is('frontendcms/return-exchange') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.return_exchange')); ?></a>
            </li>
        <?php endif; ?>
        <?php if(permissionCheck('frontendcms.contact-content.index') && menuManagerCheck(2,2,'frontendcms.contact-content.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'frontendcms.contact-content.index')->position); ?>">
                <a href="<?php echo e(route('frontendcms.contact-content.index')); ?>" class="<?php echo e(request()->is('frontendcms/contact-content') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.contact_content')); ?></a>
            </li>
        <?php endif; ?>
        <?php if(permissionCheck('frontendcms.dynamic-page.index') && menuManagerCheck(2,2,'frontendcms.dynamic-page.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'frontendcms.dynamic-page.index')->position); ?>">
                <a href="<?php echo e(route('frontendcms.dynamic-page.index')); ?>" class="<?php echo e(request()->is('frontendcms/dynamic-page') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.dynamic_pages')); ?></a>
            </li>
        <?php endif; ?>
        <?php if(permissionCheck('footerSetting.footer.index') && menuManagerCheck(2,2,'footerSetting.footer.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'footerSetting.footer.index')->position); ?>">
                <a href="<?php echo e(route('footerSetting.footer.index')); ?>" class="<?php echo e(request()->is('footer/footer-setting') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.footer_setting')); ?></a>
            </li>
        <?php endif; ?>
        <?php if(permissionCheck('frontendcms.subscribe-content.index') && menuManagerCheck(2,2,'frontendcms.subscribe-content.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'frontendcms.subscribe-content.index')->position); ?>">
                <a href="<?php echo e(route('frontendcms.subscribe-content.index')); ?>" class="<?php echo e(request()->is('frontendcms/subscribe-content') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.subscription')); ?></a>
            </li>
        <?php endif; ?>

        <?php if(permissionCheck('frontendcms.popup-content.index') && menuManagerCheck(2,2,'frontendcms.popup-content.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'frontendcms.subscribe-content.index')->position); ?>">
                <a href="<?php echo e(route('frontendcms.popup-content.index')); ?>" class="<?php echo e(request()->is('frontendcms/popup-content') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.popup_content')); ?></a>
            </li>
        <?php endif; ?>

        <?php if(permissionCheck('frontendcms.about-us.index') && menuManagerCheck(2,2,'frontendcms.about-us.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'frontendcms.about-us.index')->position); ?>">
                <a href="<?php echo e(route('frontendcms.about-us.index')); ?>" class="<?php echo e(request()->is('frontendcms/about-us') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.about_us')); ?></a>
            </li>
        <?php endif; ?>
        <?php if(permissionCheck('frontendcms.title_index') && menuManagerCheck(2,2,'frontendcms.title_index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,2,'frontendcms.title_index')->position); ?>">
                <a href="<?php echo e(route('frontendcms.title_index')); ?>" class="<?php echo e(request()->is('frontendcms/title-setting') ? 'active' : ''); ?>"><?php echo e(__('frontendCms.related_sale_setting')); ?></a>
            </li>
        <?php endif; ?>
    </ul>
</li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/FrontendCMS\Resources/views/menu.blade.php ENDPATH**/ ?>