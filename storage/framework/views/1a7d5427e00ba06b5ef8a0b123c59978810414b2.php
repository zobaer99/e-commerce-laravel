<?php
    $items = 0;
  
    foreach($carts as $cart){
        if(auth()->check()){
            $items += $cart->qty;
        }else{
            $items += $cart['qty'];
        }
    }

    $base_url = url('/');
    $current_url = url()->current();
    $just_path = trim(str_replace($base_url,'',$current_url));

?>
<a href="javascript:void(0);" class="cart_menu_item">
    <i class="ti-bag"><span><?php echo e($items); ?></span></i> <?php echo e(__('common.cart')); ?></a>
<div class="cart_iner cart_for_inner">
    
    <div class="all_product_cart_submenu">
    <?php
    $subtotal = 0;
    
    
    ?>

    <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
   
        <?php
            $subtotal += $cart->price * $cart->qty;
        ?>
       <ul>
        <li>
            <div class="shopping-cart-img">
                <a href="shop-product-right.html"><img alt="Nest" src=" <?php if(@$cart->product->product->product->product_type == 1): ?>
                    <?php echo e(asset_path(@$cart->product->product->product->thumbnail_image_source)); ?>

                <?php else: ?>
                    <?php echo e(asset_path(@$cart->product->sku->variant_image?@$cart->product->sku->variant_image:@$cart->product->product->product->thumbnail_image_source)); ?>

                <?php endif; ?>" /></a>
            </div>
            <?php if($cart->product->product->product->product_type == 2): ?>
            <p>
                <?php
                    $countCombinatiion = count(@$cart->product->product_variations);
                ?>
                <?php $__currentLoopData = $cart->product->product_variations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $combination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($combination->attribute->name == 'Color'): ?>
                    <?php echo e($combination->attribute->name); ?>: <?php echo e($combination->attribute_value->color->name); ?>

                    <?php else: ?>
                    <?php echo e($combination->attribute->name); ?>: <?php echo e($combination->attribute_value->value); ?>

                    <?php endif; ?>

                    <?php if($countCombinatiion > $key +1): ?>
                    ,
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


            </p>
        <?php endif; ?>
            <div class="shopping-cart-title">
                <h4><a href="shop-product-right.html"><?php echo e($cart->product->product->product_name); ?></a></h4>
                <h4><span><?php echo e($cart->qty); ?> × </span><?php echo e(single_price($cart->price)); ?></h4>
            </div>
            <div class="shopping-cart-delete">
                <a href="#"><i class="fi-rs-cross-small"></i></a>
            </div>
        </li>
       
    </ul>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</div>



<div class="shopping-cart-footer">
    <div class="shopping-cart-total">
        <h4>Total <span><?php echo e(single_price($subtotal)); ?></span></h4>
    </div>
    <div class="shopping-cart-button">
        <a href="<?php echo e(route('frontend.cart')); ?>" class="outline">View cart</a>
        <a href="shop-checkout.html">Continue shopping</a>
    </div>
</div>


    

</div>






  <?php /**PATH C:\xampp\htdocs\bengalic\resources\views/frontend/default/partials/_cart_details_submenu.blade.php ENDPATH**/ ?>