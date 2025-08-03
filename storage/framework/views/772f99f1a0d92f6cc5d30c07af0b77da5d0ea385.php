<?php if(permissionCheck('languages.index') && menuManagerCheck(2,18,'languages.index')->status == 1): ?>
    <li data-position="<?php echo e(menuManagerCheck(2,18,'languages.index')->position); ?>">
        <a href="<?php echo e(route('languages.index')); ?>" <?php if(request()->is('setup/language')): ?> class="active" <?php endif; ?>><?php echo e(__('language.Language Settings')); ?></a>
    </li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Language\Resources/views/menu.blade.php ENDPATH**/ ?>