<?php if(permissionCheck('appearance')): ?>
    <?php
        $appearance = false;

        if(request()->is('appearance/*') || request()->is('menu/*'))
        {
            $appearance = true;
        }
    ?>
    <li class="<?php echo e($appearance ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,3)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,3)->status); ?>">
        <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($appearance ? 'true' : 'false'); ?>">
            <div class="nav_icon_small">
                <span class="fas fa-user"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('appearance.appearance')); ?></span>
            </div>
        </a>
        <ul id="appeanrance_1">
            <?php if(permissionCheck('appearance.themes.index') && menuManagerCheck(2,3,'appearance.themes.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,3,'appearance.themes.index')->position); ?>">
                    <a href="<?php echo e(route('appearance.themes.index')); ?>" class="<?php echo e(request()->is('appearance/themes/*') ? 'active' : ''); ?>"><?php echo e(__('appearance.themes')); ?></a>
                </li>
            <?php endif; ?>


            <?php if(permissionCheck('appearance.color.index') && menuManagerCheck(2,3,'appearance.color.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,3,'appearance.color.index')->position); ?>">
                    <a href="<?php echo e(route('appearance.themeColor.index')); ?>" class="<?php echo e(request()->is('appearance/theme-color') ? 'active' : ''); ?>"> <?php echo e(__('appearance.color')); ?> <?php echo e(__('appearance.scheme')); ?></a>
                </li>
            <?php endif; ?>

            <?php if(permissionCheck('menu.manage') && menuManagerCheck(2,3,'menu.manage')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,3,'menu.manage')->position); ?>">
                    <a href="<?php echo e(route('menu.manage')); ?>" class="<?php if(request()->is('menu/manage') || request()->is('menu/setup/*')): ?> active <?php endif; ?>"><?php echo e(__('appearance.menu')); ?></a>
            <?php endif; ?>

            <?php if(permissionCheck('appearance.header.index') && menuManagerCheck(2,3,'appearance.header.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,3,'appearance.header.index')->position); ?>">
                    <a href="<?php echo e(route('appearance.header.index')); ?>" class="<?php echo e(request()->is('appearance/headers*') ? 'active' : ''); ?>"><?php echo e(__('appearance.header')); ?></a>
                </li>
            <?php endif; ?>

            <?php if(permissionCheck('setup.dashoboard.index') && menuManagerCheck(2,3,'appearance.dashoboard.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,3,'appearance.dashoboard.index')->position); ?>">
                    <a href="<?php echo e(route('appearance.dashoboard.index')); ?>" <?php if(request()->is('appearance/dashboard')): ?> class="active" <?php endif; ?>><?php echo e(__('setup.dashboard_setup')); ?></a>
            <?php endif; ?>

            <?php if(permissionCheck('appearance.color.index') && menuManagerCheck(2,3,'appearance.color.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,3,'appearance.color.index')->position); ?>">
                    <a href="<?php echo e(route('appearance.color.index')); ?>" class="<?php echo e(request()->is('appearance/color') ? 'active' : ''); ?>"><?php echo e(__('common.dashboard')); ?> <?php echo e(__('appearance.color')); ?></a>
                </li>
            <?php endif; ?>

            <?php if(permissionCheck('appearance.pre-loader') && menuManagerCheck(2,3,'appearance.pre-loader')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,3,'appearance.pre-loader')->position); ?>">
                    <a href="<?php echo e(route('appearance.pre-loader')); ?>" class="<?php echo e(request()->is('appearance/pre-loader') ? 'active' : ''); ?>"><?php echo e(__('general_settings.preloader_setting')); ?></a>
                </li>
            <?php endif; ?>
        </ul>
    </li>


<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Appearance\Resources/views/menu.blade.php ENDPATH**/ ?>