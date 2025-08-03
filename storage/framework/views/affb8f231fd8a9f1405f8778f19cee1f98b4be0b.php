
<?php if(permissionCheck('backup.index')): ?>
<li class="<?php echo e(request()->is('backup') ? 'mm-active' :''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,33)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,33)->status); ?>">
    <a href="<?php echo e(route('backup.index')); ?>" class="" aria-expanded="false">
        <div class="nav_icon_small">
            <span class="fas fa-file-download"></span>
        </div>
        <div class="nav_title">
            <span><?php echo e(__('general_settings.backup')); ?></span>
        </div>
    </a>
</li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Backup\Resources/views/menu.blade.php ENDPATH**/ ?>