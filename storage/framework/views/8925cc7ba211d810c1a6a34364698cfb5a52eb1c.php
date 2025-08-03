<?php if(permissionCheck('contact_request')): ?>
    <?php
        $contactrequest = false;
        if(request()->is('contactrequest/contact'))
        {
            $contactrequest = true;
        }
    ?>
    <li class="<?php echo e($contactrequest ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,9)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,9)->status); ?>">
        <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($contactrequest ? 'true' : 'false'); ?>">
            <div class="nav_icon_small">
                <span class="fas fa-user"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('contactRequest.contact_request')); ?></span>
            </div>
        </a>
        <ul id="contact_request_ul">
            <?php if(menuManagerCheck(2,9,'contactrequest.contact.index')->status == 1): ?>
            <li data-position="<?php echo e(menuManagerCheck(2,9,'contactrequest.contact.index')->position); ?>">
                <a href="<?php echo e(route('contactrequest.contact.index')); ?>" <?php if(request()->is('contactrequest/contact')): ?> class="active" <?php endif; ?>><?php echo e(__('contactRequest.contact_mail')); ?></a>
            </li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/ContactRequest\Resources/views/menu.blade.php ENDPATH**/ ?>