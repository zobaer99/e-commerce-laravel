<?php if(permissionCheck('blog_module')): ?>
    <?php
        $blog = false;

        if(request()->is('blog/*'))
        {
            $blog = true;
        }
    ?>
    <li class="<?php echo e($blog ?'mm-active' : ''); ?> sortable_li" data-position="<?php echo e(menuManagerCheck(1,4)->position); ?>" data-status="<?php echo e(menuManagerCheck(1,4)->status); ?>">
        <a href="javascript:;" class="has-arrow" aria-expanded="<?php echo e($blog ? 'true' : 'false'); ?>">
            <div class="nav_icon_small">
                <span class="fas fa-users"></span>
            </div>
            <div class="nav_title">
                <span><?php echo e(__('blog.blog')); ?></span>
            </div>
        </a>
        <ul>
            <?php if(permissionCheck('blog.post.get-data') && menuManagerCheck(2,4,'blog.post.get-data')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,4,'blog.post.get-data')->position); ?>">
                    <a href="<?php echo e(route('blog.posts.index')); ?>" class="<?php if(request()->is('blog/posts/*') || request()->is('blog/posts')): ?> active <?php endif; ?>"><?php echo e(__('blog.blog')); ?></a>
                </li>
            <?php endif; ?>
            <?php if(permissionCheck('blog.categories.index') && menuManagerCheck(2,4,'blog.categories.index')->status == 1): ?>
                <li data-position="<?php echo e(menuManagerCheck(2,4,'blog.categories.index')->position); ?>">
                    <a href="<?php echo e(route('blog.categories.index')); ?>" class="<?php echo e(request()->is('blog/categories') ? 'active' : ''); ?>"><?php echo e(__('blog.blog_category')); ?></a>
                </li>
            <?php endif; ?>
        </ul>
    </li>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\bengalic\Modules/Blog\Resources/views/menu.blade.php ENDPATH**/ ?>