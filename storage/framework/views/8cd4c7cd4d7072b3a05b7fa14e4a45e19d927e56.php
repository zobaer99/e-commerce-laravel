<?php if(permissionCheck('visitors_setup')): ?>
<?php
    $visitor_admin = false;
    if(request()->is('visitor/ignore-ip'))
    {
        $visitor_admin = true;
    }
?>
<li class="<?php echo e($visitor_admin ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,24)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,24)->status); ?>">
    <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($visitor_admin ? 'true' : 'false'); ?>">
        <div class="nav_icon_small">
            <span class="fas fa-wrench"></span>
        </div>
        <div class="nav_title">
            <span><?php echo e(__('common.visitors_setup')); ?> </span>
        </div>
    </a>
    <ul class="mm-collapse">
        <?php if(permissionCheck('ignore_ip_list') && menuManagerCheck(2,24,'ignore_ip_list')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,24,'ignore_ip_list')->position); ?>">
            <a href="<?php echo e(route('ignore_ip_list')); ?>" <?php if(request()->is('visitor/ignore-ip')): ?> class="active" <?php endif; ?>><?php echo e(__('common.ignore_ip')); ?> </a>
        </li>
        <?php endif; ?>
    </ul>
</li>

<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Visitor\Resources/views/menu.blade.php ENDPATH**/ ?>