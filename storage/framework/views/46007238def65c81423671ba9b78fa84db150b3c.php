<?php
    $formBuilder= false;

    if(request()->is('form-builder/*'))
    {
        $formBuilder = true;
    }
?>
<?php if(permissionCheck('form_builder')): ?>
    <li class="<?php echo e($formBuilder ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,39)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,39)->status); ?>">
        <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($formBuilder ? 'true' : 'false'); ?>">
            <div class="nav_icon_small">
                <span class="fas fa-cogs"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('formBuilder.form_builder')); ?></span>
            </div>
        </a>
        <ul>
            <?php if(permissionCheck('form_builder.forms.index') && menuManagerCheck(2,39,'form_builder.forms.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,39,'form_builder.forms.index')->position); ?>">
                    <a href="<?php echo e(route('form_builder.forms.index')); ?>" class="<?php echo e(request()->routeIs('form_builder.forms.*') ? 'active' : ''); ?>"><?php echo e(__('formBuilder.forms')); ?></a>
                </li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>

<?php /**PATH C:\xampp\htdocs\bengalic\Modules/FormBuilder\Resources/views/menu.blade.php ENDPATH**/ ?>