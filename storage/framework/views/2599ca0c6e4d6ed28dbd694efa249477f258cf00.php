<?php if(permissionCheck('sidebar-manager.index')): ?>
    <li class="<?php echo e(request()->is('menumanager/index') ? 'mm-active' :''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,25)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,25)->status); ?>">
        <a href="<?php echo e(route('sidebar-manager.index')); ?>" aria-expanded="false">
            <div class="nav_icon_small">
                <span class="fas fa-bars"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('common.sidebar_manager')); ?></span>
            </div>
        </a>
    </li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/SidebarManager\Resources/views/menu.blade.php ENDPATH**/ ?>