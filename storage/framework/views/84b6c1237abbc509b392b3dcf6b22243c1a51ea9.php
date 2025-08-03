<?php if(permissionCheck('utilities.index')): ?>
    <li class="<?php echo e(request()->is('utilities') ? 'mm-active' :''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,35)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,35)->status); ?>">
        <a href="<?php echo e(route('utilities.index')); ?>" aria-expanded="false">
            <div class="nav_icon_small">
                <span class="ti-lock"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('utilities.utilities')); ?></span>
            </div>
        </a>
    </li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Utilities\Resources/views/menu.blade.php ENDPATH**/ ?>