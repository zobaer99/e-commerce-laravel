<?php if(permissionCheck('gift_card_manage')): ?>
    <?php
        $gift_card = false;
        if(strpos(request()->getUri(),'giftcard') != false)
        {
            $gift_card = true;
        }
    ?>
    <li class="<?php echo e($gift_card ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,11)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,11)->status); ?>">
        <a href="javascript:void(0);" class="has-arrow" aria-expanded="<?php echo e($gift_card ? 'true' : 'false'); ?>">
            <div class="nav_icon_small">
                <span class="fas fa-gift"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('common.gift_card')); ?></span>
            </div>
        </a>
        <ul class="mm-collapse">
            <?php if(permissionCheck('admin.giftcard.get-data') && menuManagerCheck(2,11,'admin.giftcard.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,11,'admin.giftcard.index')->position); ?>">
                    <a href="<?php echo e(route('admin.giftcard.index')); ?>" <?php if(strpos(request()->getUri(),'giftcard') != false): ?> class="active" <?php endif; ?>><?php echo e(__('common.gift_card_list')); ?></a>
                </li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/GiftCard\Resources/views/menu.blade.php ENDPATH**/ ?>