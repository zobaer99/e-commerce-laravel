<?php if(permissionCheck('activity_logs')): ?>
<?php
    $activity_log_admin = false;
    if(strpos(request()->getUri(),'useractivitylog') != false)
    {
        $activity_log_admin = true;
    }
?>
<li class="<?php echo e($activity_log_admin ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,22)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,22)->status); ?>">
    <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($activity_log_admin ? 'true' : 'false'); ?>">
        <div class="nav_icon_small">
            <span class="fas fa-clock-o"></span>
        </div>
        <div class="nav_title">
            <span><?php echo e(__('common.all_activity_logs')); ?></span>
        </div>
    </a>
    <ul id="all_activity_ul">
        <?php if(permissionCheck('activity_log') && menuManagerCheck(2,22,'activity_log')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,22,'activity_log')->position); ?>">
            <a href="<?php echo e(route('activity_log')); ?>" <?php if(request()->is('useractivitylog')): ?> class="active" <?php endif; ?>><?php echo e(__('common.activity_logs')); ?></a>
        </li>
        <?php endif; ?>
        <?php if(permissionCheck('activity_log.login') && menuManagerCheck(2,22,'activity_log.login')->status == 1): ?>
        <li data-position="<?php echo e(menuManagerCheck(2,22,'activity_log.login')->position); ?>">
            <a href="<?php echo e(route('activity_log.login')); ?>" <?php if(request()->is('useractivitylog/user-login')): ?> class="active" <?php endif; ?>><?php echo e(__('common.login_activity')); ?></a>
        </li>
        <?php endif; ?>
    </ul>
</li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/UserActivityLog\Resources/views/menu.blade.php ENDPATH**/ ?>