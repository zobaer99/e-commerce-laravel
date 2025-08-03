

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('frontend.template.layout.partials.slider', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<section class="popular-categories section-padding">
    <div class="container">
        <div class="section-title style-2 wow animate__animated animate__fadeIn">
            <h3>Featured Product Category</h3>
            <ul class="nav nav-tabs links" id="myTab" role="tablist">
                <?php
                use Modules\FrontendCMS\Entities\HomePageSection;
                $widgets = HomePageSection::all();
                $feature_categories = $widgets->where('section_name','feature_categories')->first();
                // dd($feature_categories);
                ?>
               
                <li class="nav-item" role="presentation">
                    <?php $__currentLoopData = $feature_categories->getCategoryByQuery(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="list-inline-item nav-item"><a class="nav-link" href="<?php echo e(route('frontend.category-product',['slug' => $category->slug, 'item' =>'category'])); ?>"><?php echo e(($category->name)); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </li>
               

              
               
                
            </ul>
        </div>



        <div class="carausel-10-columns-cover position-relative">
            <div class="carausel-10-columns" id="carausel-10-columns">
                <?php
                $feature_categories = $widgets->where('section_name','feature_categories')->first();
                // dd($feature_categories);
                ?>
                 <?php $__currentLoopData = $feature_categories->getCategoryByQuery(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                 
                   

                  <?php
                   
                    $category_products = $category->sellerProducts();
                    $product =   $category_products[0];
                    
                  ?>


                

                <div class="card-2 bg-9 wow animate__animated animate__fadeInUp" data-wow-delay=".1s">
                    <figure class="img-hover-scale overflow-hidden">
                        <a href="#"><img  <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" /></a>
                    </figure>
                   
                    <h6><a href="<?php echo e(route('frontend.category-product',['slug' => $category->slug, 'item' =>'category'])); ?>">
                        <?php echo e($category->name); ?>

                    </a></h6>
                    <span>26 items</span>
                </div>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

              
                
            </div>
        </div>


        <div class="row">
        <div class="col-lg-4 col-md-4">
        <a href="<?php echo e(route('frontend.category')); ?>" class="btn w-100 hover-up">Shop Now</a>
        </div>
        <div class="col-lg-4 col-spmd-4">
            <a href="<?php echo e(route('frontend.category')); ?>" class="btn w-100 hover-up">Shop Now</a>
            </div>
        <div class="col-lg-4 col-md-4">
            <a href="<?php echo e(route('frontend.category')); ?>" class="btn w-100 hover-up">Shop Now</a>
        </div>
        </div>


    </div>
</section>


<section class="section-padding pb-5">
    <div class="container">
        <div class="section-title wow animate__animated animate__fadeIn">
            <h3 class="">Popular Products</h3>
            
        </div>
        <div class="row">
           
            <div class="col-lg-12 col-md-12 wow animate__animated animate__fadeIn" data-wow-delay=".4s">
                <div class="tab-content" id="myTabContent-1">
                    <?php
                        $best_deal = $widgets->where('section_name','best_deals')->first();
                    ?>

                    <div class="tab-pane fade show active" id="tab-one-1" role="tabpanel" aria-labelledby="tab-one-1">
                        <div class="carausel-4-columns-cover arrow-center position-relative">
                            <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow" id="carausel-4-columns-arrows"></div>
                            <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns">
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">Save 15%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Seeds of Change Organic Quinoa, Brown</a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                                
                                <?php $__currentLoopData = $best_deal->getProductByQuery(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="<?php echo e(singleProductURL($product->slug)); ?>">
                                                <img class="default-img" <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" />
                                                <img class="hover-img" <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">

                                          
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            
                                            <a  class="add_to_wishlist <?php echo e($product->is_wishlist() == 1?'is_wishlist':''); ?>" id="wishlistbtn_<?php echo e($product->id); ?>" data-product_id="<?php echo e($product->id); ?>" data-seller_id="<?php echo e($product->user_id); ?>"> <i class="fi-rs-heart"></i> </a>
                                          
                                            <a href="" class="addToCompareFromThumnail action-btn small hover-up" data-producttype="<?php echo e(@$product->product->product_type); ?>" data-seller=<?php echo e($product->user_id); ?> data-product-sku=<?php echo e(@$product->skus->first()->id); ?> data-product-id=<?php echo e($product->id); ?>> <i class="fi-rs-shuffle"></i> </a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                           
                                                <?php if($product->hasDeal): ?>
                                                <?php if($product->hasDeal->discount >0): ?>
                                                <span class="new">
                                                        <?php if($product->hasDeal->discount >0): ?>
                                                            <?php if($product->hasDeal->discount_type ==0): ?>
                                                                <?php echo e($product->hasDeal->discount); ?> % off
                                                            <?php else: ?>
                                                                <?php echo e(single_price($product->hasDeal->discount)); ?> off
                                                            <?php endif; ?>
                        
                                                        <?php endif; ?>
                                                    </span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <?php if($product->hasDiscount == 'yes'): ?>
                                                  <?php if($product->discount > 0): ?>
                                                  <span class="new">
                                                        <?php if($product->discount >0): ?>
                                                            <?php if($product->discount_type ==0): ?>
                                                                <?php echo e($product->discount); ?> % off
                                                            <?php else: ?>
                                                                <?php echo e(single_price($product->discount)); ?> off
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </span>
                                                  <?php endif; ?>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            </span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">
                                                    <?php
                                                    $cates = count($product->product->categories);
                                                ?>
                                                <?php $__currentLoopData = $product->product->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <span><?php echo e($category->name); ?></span>
                                                    <?php if($key + 1 < $cates): ?>, <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </a>
                                        </div>
                                        <h2>
                                            <a href="<?php echo e(singleProductURL($product->slug)); ?>"><?php if($product->product_name): ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product_name, 22, $end='...')); ?> <?php else: ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product->product_name, 22, $end='...')); ?> <?php endif; ?></a>
                                        </h2>
                                        <div class="product_review_star d-flex justify-content-between align-items-center flex-wrap">
                                            <div class="review_star_icon">
                                                <?php
                                                $reviews = $product->reviews->where('status',1)->pluck('rating');
            
                                                if(count($reviews)>0){
                                                    $value = 0;
                                                    $rating = 0;
                                                    foreach($reviews as $review){
                                                        $value += $review;
                                                    }
                                                    $rating = $value/count($reviews);
                                                    $total_review = count($reviews);
                                                }else{
                                                    $rating = 0;
                                                    $total_review = 0;
                                                }
                                            ?>
                                            <?php if($rating == 0): ?>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                            <?php elseif($rating < 1 && $rating > 0): ?>
                                                <i class="fi-rs-star-half-alt"></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                            <?php elseif($rating <= 1 && $rating > 0): ?>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                            <?php elseif($rating < 2 && $rating > 1): ?>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star-half-alt"></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                            <?php elseif($rating <= 2 && $rating > 1): ?>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                            <?php elseif($rating < 3 && $rating > 2): ?>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star-half-alt"></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                            <?php elseif($rating <= 3 && $rating > 2): ?>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                            <?php elseif($rating < 4 && $rating > 3): ?>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star "></i>
                                                <i class="fi-rs-star-half-alt"></i>
                                                <i class="fi-rs-star non_rated "></i>
                                            <?php elseif($rating <= 4 && $rating > 3): ?>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star "></i>
                                                <i class="fi-rs-star "></i>
                                                <i class="fi-rs-star non_rated "></i>
                                            <?php elseif($rating < 5 && $rating > 4): ?>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star "></i>
                                                <i class="fi-rs-star "></i>
                                                <i class="fi-rs-star-half-alt"></i>
                                            <?php else: ?>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star"></i>
                                                <i class="fi-rs-star "></i>
                                                <i class="fi-rs-star "></i>
                                                <i class="fi-rs-star "></i>
                                            <?php endif; ?> 
                                            </div>
                                        </div>
                                        <div class="product-price mt-10">
                                            
                                            <span>
                                                <?php if($product->hasDeal): ?>
                                            <?php echo e(single_price(selling_price(@$product->skus->first()->selling_price,$product->hasDeal->discount_type,$product->hasDeal->discount))); ?>

                                          <?php else: ?>
                                            <?php if($product->hasDiscount == 'yes'): ?>
                                            <?php echo e(single_price(selling_price(@$product->skus->first()->selling_price,$product->discount_type,$product->discount))); ?>

                                            <?php else: ?>
                                            <?php echo e(single_price(@$product->skus->first()->selling_price)); ?>

                                            <?php endif; ?>
                    
                                          <?php endif; ?>
                                            </span>
                                            
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading">
                                                <?php if($product->stock_manage == 1): ?>
                                                <?php
                                                    $stock = 0;
                                                ?>
                                                <?php $__currentLoopData = $product->skus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php
                                                        $stock += $sku->product_stock;
                                                    ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php else: ?>
                                                <?php
                                                    $stock = '';
                                                ?>
                                            <?php endif; ?>
                                            
                                            <?php echo e("In Stock:". $stock); ?>

                                            <?php if($product->unit_type_id != null): ?>
                                                (<?php echo e(@$product->unit_type->name); ?>)
                                            <?php endif; ?>
                                            
                                            </span>
                                        </div>
                                        

                                        
                                        <a class="addToCartFromThumnail btn w-100 hover-up" data-producttype="<?php echo e(@$product->product->product_type); ?>" data-seller=<?php echo e($product->user_id); ?> data-product-sku=<?php echo e(@$product->skus->first()->id); ?>

                                            <?php if(@$product->hasDeal): ?>
                                            data-base-price=<?php echo e(selling_price(@$product->skus->first()->selling_price,@$product->hasDeal->discount_type,@$product->hasDeal->discount)); ?>

                                            <?php else: ?>
                                              <?php if($product->hasDiscount == 'yes'): ?>
                                              data-base-price=<?php echo e(selling_price(@$product->skus->first()->selling_price,@$product->discount_type,@$product->discount)); ?>

                                              <?php else: ?>
                                              data-base-price=<?php echo e(@$product->skus->first()->selling_price); ?>

                                              <?php endif; ?>
            
                                            <?php endif; ?>
                                            data-shipping-method=0
                                            data-product-id=<?php echo e($product->id); ?>

                                            data-stock_manage="<?php echo e($product->stock_manage); ?>"
                                            data-stock="<?php echo e(@$product->skus->first()->product_stock); ?>"
                                            data-min_qty="<?php echo e($product->product->minimum_order_qty); ?>"> <i class="fi-rs-shopping-cart mr-5"></i>Add To Cart </a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                              
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                

                                <!--End product Wrap-->
                            </div>
                        </div>
                    </div>

                    <!--End tab-pane-->
                    <div class="tab-pane fade" id="tab-two-1" role="tabpanel" aria-labelledby="tab-two-1">
                        <div class="carausel-4-columns-cover arrow-center position-relative">
                            <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow" id="carausel-4-columns-2-arrows"></div>
                            <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns-2">
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">Save 15%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Canada Dry Ginger Ale – 2 L Bottle</a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="new">Save 35%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Encore Seafoods Stuffed Alaskan</a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="sale">Sale</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Gorton’s Beer Battered Fish </a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="best">Best sale</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Haagen-Dazs Caramel Cone Ice</a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">Save 15%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Italian-Style Chicken Meatball</a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab-three-1" role="tabpanel" aria-labelledby="tab-three-1">
                        <div class="carausel-4-columns-cover arrow-center position-relative">
                            <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow" id="carausel-4-columns-3-arrows"></div>
                            <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns-3">
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">Save 15%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Perdue Simply Smart Organics Gluten Free</a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="new">Save 35%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Seeds of Change Organic Quinoa</a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="sale">Sale</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Signature Wood-Fired Mushroom</a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="best">Best sale</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Simply Lemonade with Raspberry Juice</a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                                <div class="product-cart-wrap">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html">
                                                <img class="default-img" src="" alt="" />
                                                <img class="hover-img" src="" alt="" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                            <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html"><i class="fi-rs-heart"></i></a>
                                            <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html"><i class="fi-rs-shuffle"></i></a>
                                        </div>
                                        <div class="product-badges product-badges-position product-badges-mrg">
                                            <span class="hot">Save 15%</span>
                                        </div>
                                    </div>
                                    <div class="product-content-wrap">
                                        <div class="product-category">
                                            <a href="shop-grid-right.html">Hodo Foods</a>
                                        </div>
                                        <h2><a href="shop-product-right.html">Organic Quinoa, Brown, & Red Rice</a></h2>
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 80%"></div>
                                        </div>
                                        <div class="product-price mt-10">
                                            <span>$238.85 </span>
                                            <span class="old-price">$245.8</span>
                                        </div>
                                        <div class="sold mt-15 mb-15">
                                            <div class="progress mb-5">
                                                <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="font-xs text-heading"> Sold: 90/120</span>
                                        </div>
                                        <a href="shop-cart.html" class="btn w-100 hover-up"><i class="fi-rs-shopping-cart mr-5"></i>Add To Cart</a>
                                    </div>
                                </div>
                                <!--End product Wrap-->
                            </div>
                        </div>
                    </div>
                </div>
                <!--End tab-content-->
            </div>
            <!--End Col-lg-9-->
        </div>

       
    </div>
</section>


<!--End category slider-->

<!--End banners-->
<section class="product-tabs section-padding position-relative">
    <div class="container">
        <div class="section-title style-2 wow animate__animated animate__fadeIn">
            <h3>Focused Product Category</h3>
            <ul class="nav nav-tabs links" id="myTab" role="tablist">
                <?php
                $feature_categories = $widgets->where('section_name','feature_categories')->first();
                $more_products = $widgets->where('section_name','more_products')->first();
                ?>
                <?php $__currentLoopData = $feature_categories->getCategoryByQuery(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
           

                

                <?php if($loop->first): ?>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="nav-tab-one" data-bs-toggle="tab" data-bs-target="#tab-one" type="button" role="tab" aria-controls="tab-one" aria-selected="true">All</button>
                        </li>
                <?php endif; ?>
                
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="nav-tab-<?php echo e($loop->index+2); ?>" data-bs-toggle="tab" data-bs-target="#tab-<?php echo e($loop->index+2); ?>" type="button" role="tab" aria-controls="tab-<?php echo e($loop->index+2); ?>" aria-selected="false"><?php echo e($category->name); ?></button>
                </li>
               

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
                
            </ul>
        </div>
        <!--End nav-tabs-->
        <div class="tab-content" id="myTabContent">


            <?php $__currentLoopData = $feature_categories->getCategoryByQuery(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>



            <?php
                $category_products = @$category->sellerProducts();
                // dd($category_products);
            ?>



                <?php if($loop->first): ?>
              
                <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                    <div class="row product-grid-4">
                        <?php $__currentLoopData = $more_products->getHomePageProductByQuery(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    
                        <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                            <div class="product-cart-wrap mb-30">
                                <div class="product-img-action-wrap">
                                    <div class="product-img product-img-zoom">
                                        <a href="<?php echo e(singleProductURL($product->slug)); ?>">
                                            <img class="default-img"  <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" />
                                            <img class="hover-img" <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" />
                                        </a>
                                    </div>
                                    <div class="product-action-1">
                                        <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                        
                                        <a  class="add_to_wishlist <?php echo e($product->is_wishlist() == 1?'is_wishlist':''); ?>" id="wishlistbtn_<?php echo e($product->id); ?>" data-product_id="<?php echo e($product->id); ?>" data-seller_id="<?php echo e($product->user_id); ?>"> <i class="fi-rs-heart"></i> </a>
                                      
                                        <a href="" class="addToCompareFromThumnail action-btn small hover-up" data-producttype="<?php echo e(@$product->product->product_type); ?>" data-seller=<?php echo e($product->user_id); ?> data-product-sku=<?php echo e(@$product->skus->first()->id); ?> data-product-id=<?php echo e($product->id); ?>> <i class="fi-rs-shuffle"></i> </a>
                                        
                                    </div>
                                    <div class="product-badges product-badges-position product-badges-mrg">
                                               
                                        <?php if($product->hasDeal): ?>
                                        <?php if($product->hasDeal->discount >0): ?>
                                        <span class="new">
                                                <?php if($product->hasDeal->discount >0): ?>
                                                    <?php if($product->hasDeal->discount_type ==0): ?>
                                                        <?php echo e($product->hasDeal->discount); ?> % off
                                                    <?php else: ?>
                                                        <?php echo e(single_price($product->hasDeal->discount)); ?> off
                                                    <?php endif; ?>
                
                                                <?php endif; ?>
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <?php if($product->hasDiscount == 'yes'): ?>
                                          <?php if($product->discount > 0): ?>
                                          <span class="new">
                                                <?php if($product->discount >0): ?>
                                                    <?php if($product->discount_type ==0): ?>
                                                        <?php echo e($product->discount); ?> % off
                                                    <?php else: ?>
                                                        <?php echo e(single_price($product->discount)); ?> off
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </span>
                                          <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endif; ?>
    
                                    </span>
                                </div>
                                </div>
                                <div class="product-content-wrap">
                                    <div class="product-category">
                                        <a href="shop-grid-right.html">
                                                <?php
                                                $cates = count($product->product->categories);
                                            ?>
                                            <?php $__currentLoopData = $product->product->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span><?php echo e($category->name); ?></span>
                                                <?php if($key + 1 < $cates): ?>, <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </a>
                                    </div>
                                    <h2>
                                        <a href="<?php echo e(singleProductURL($product->slug)); ?>"><?php if($product->product_name): ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product_name, 22, $end='...')); ?> <?php else: ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product->product_name, 22, $end='...')); ?> <?php endif; ?></a>
                                    </h2>
                                    <div class="product_review_star d-flex justify-content-between align-items-center flex-wrap">
                                        <div class="review_star_icon">
                                            <?php
                                            $reviews = $product->reviews->where('status',1)->pluck('rating');
        
                                            if(count($reviews)>0){
                                                $value = 0;
                                                $rating = 0;
                                                foreach($reviews as $review){
                                                    $value += $review;
                                                }
                                                $rating = $value/count($reviews);
                                                $total_review = count($reviews);
                                            }else{
                                                $rating = 0;
                                                $total_review = 0;
                                            }
                                        ?>
                                        <?php if($rating == 0): ?>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                        <?php elseif($rating < 1 && $rating > 0): ?>
                                            <i class="fi-rs-star-half-alt"></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                        <?php elseif($rating <= 1 && $rating > 0): ?>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                        <?php elseif($rating < 2 && $rating > 1): ?>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star-half-alt"></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                        <?php elseif($rating <= 2 && $rating > 1): ?>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                        <?php elseif($rating < 3 && $rating > 2): ?>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star-half-alt"></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                        <?php elseif($rating <= 3 && $rating > 2): ?>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                        <?php elseif($rating < 4 && $rating > 3): ?>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star "></i>
                                            <i class="fi-rs-star-half-alt"></i>
                                            <i class="fi-rs-star non_rated "></i>
                                        <?php elseif($rating <= 4 && $rating > 3): ?>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star "></i>
                                            <i class="fi-rs-star "></i>
                                            <i class="fi-rs-star non_rated "></i>
                                        <?php elseif($rating < 5 && $rating > 4): ?>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star "></i>
                                            <i class="fi-rs-star "></i>
                                            <i class="fi-rs-star-half-alt"></i>
                                        <?php else: ?>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star"></i>
                                            <i class="fi-rs-star "></i>
                                            <i class="fi-rs-star "></i>
                                            <i class="fi-rs-star "></i>
                                        <?php endif; ?> 
                                        </div>
                                    </div>
                                    <div class="product-price mt-10">
                                        
                                        <span>
                                            <?php if($product->hasDeal): ?>
                                        <?php echo e(single_price(selling_price(@$product->skus->first()->selling_price,$product->hasDeal->discount_type,$product->hasDeal->discount))); ?>

                                      <?php else: ?>
                                        <?php if($product->hasDiscount == 'yes'): ?>
                                        <?php echo e(single_price(selling_price(@$product->skus->first()->selling_price,$product->discount_type,$product->discount))); ?>

                                        <?php else: ?>
                                        <?php echo e(single_price(@$product->skus->first()->selling_price)); ?>

                                        <?php endif; ?>
                
                                      <?php endif; ?>
                                        </span>
                                        
                                    </div>
                                    <div class="sold mt-15 mb-15">
                                        <div class="progress mb-5">
                                            <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                        <span class="font-xs text-heading">
                                            <?php if($product->stock_manage == 1): ?>
                                            <?php
                                                $stock = 0;
                                            ?>
                                            <?php $__currentLoopData = $product->skus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $stock += $sku->product_stock;
                                                ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <?php
                                                $stock = '';
                                            ?>
                                        <?php endif; ?>
                                        
                                        <?php echo e("In Stock:". $stock); ?>

                                        <?php if($product->unit_type_id != null): ?>
                                            (<?php echo e(@$product->unit_type->name); ?>)
                                        <?php endif; ?>
                                        
                                        </span>
                                    </div>
                                    <a class="addToCartFromThumnail btn w-100 hover-up" data-producttype="<?php echo e(@$product->product->product_type); ?>" data-seller=<?php echo e($product->user_id); ?> data-product-sku=<?php echo e(@$product->skus->first()->id); ?>

                                        <?php if(@$product->hasDeal): ?>
                                        data-base-price=<?php echo e(selling_price(@$product->skus->first()->selling_price,@$product->hasDeal->discount_type,@$product->hasDeal->discount)); ?>

                                        <?php else: ?>
                                          <?php if($product->hasDiscount == 'yes'): ?>
                                          data-base-price=<?php echo e(selling_price(@$product->skus->first()->selling_price,@$product->discount_type,@$product->discount)); ?>

                                          <?php else: ?>
                                          data-base-price=<?php echo e(@$product->skus->first()->selling_price); ?>

                                          <?php endif; ?>
        
                                        <?php endif; ?>
                                        data-shipping-method=0
                                        data-product-id=<?php echo e($product->id); ?>

                                        data-stock_manage="<?php echo e($product->stock_manage); ?>"
                                        data-stock="<?php echo e(@$product->skus->first()->product_stock); ?>"
                                        data-min_qty="<?php echo e($product->product->minimum_order_qty); ?>"> <i class="fi-rs-shopping-cart mr-5"></i>Add To Cart </a>
                                </div>
                            </div>
                        </div>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <!--end product card-->
                       
                        <!--end product card-->
                    </div>
                    <!--End product-grid-4-->
                </div>
                <!--En tab one-->

                <?php endif; ?>




           

         
            
            <div class="tab-pane fade" id="tab-<?php echo e($loop->index+2); ?>" role="tabpanel" aria-labelledby="tab-<?php echo e($loop->index+2); ?>">
                
                
                <div class="row product-grid-4">
                    <?php $__currentLoopData = $category_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                        <div class="product-cart-wrap mb-30">
                            <div class="product-img-action-wrap">
                                <div class="product-img product-img-zoom">
                                    <a href="shop-product-right.html">
                                        <img class="default-img"  <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" />
                                        <img class="hover-img" <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" />
                                    </a>
                                </div>
                                <div class="product-action-1">
                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"> <i class="fi-rs-eye"></i></a>
                                    
                                    <a  class="add_to_wishlist <?php echo e($product->is_wishlist() == 1?'is_wishlist':''); ?>" id="wishlistbtn_<?php echo e($product->id); ?>" data-product_id="<?php echo e($product->id); ?>" data-seller_id="<?php echo e($product->user_id); ?>"> <i class="fi-rs-heart"></i> </a>
                                  
                                    <a href="" class="addToCompareFromThumnail action-btn small hover-up" data-producttype="<?php echo e(@$product->product->product_type); ?>" data-seller=<?php echo e($product->user_id); ?> data-product-sku=<?php echo e(@$product->skus->first()->id); ?> data-product-id=<?php echo e($product->id); ?>> <i class="fi-rs-shuffle"></i> </a>
                                    
                                </div>
                                <div class="product-badges product-badges-position product-badges-mrg">
                                           
                                    <?php if($product->hasDeal): ?>
                                    <?php if($product->hasDeal->discount >0): ?>
                                    <span class="new">
                                            <?php if($product->hasDeal->discount >0): ?>
                                                <?php if($product->hasDeal->discount_type ==0): ?>
                                                    <?php echo e($product->hasDeal->discount); ?> % off
                                                <?php else: ?>
                                                    <?php echo e(single_price($product->hasDeal->discount)); ?> off
                                                <?php endif; ?>
            
                                            <?php endif; ?>
                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php if($product->hasDiscount == 'yes'): ?>
                                      <?php if($product->discount > 0): ?>
                                      <span class="new">
                                            <?php if($product->discount >0): ?>
                                                <?php if($product->discount_type ==0): ?>
                                                    <?php echo e($product->discount); ?> % off
                                                <?php else: ?>
                                                    <?php echo e(single_price($product->discount)); ?> off
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </span>
                                      <?php endif; ?>
                                    <?php endif; ?>
                                <?php endif; ?>

                                </span>
                            </div>
                            </div>
                            <div class="product-content-wrap">
                                <div class="product-category">
                                    <a href="shop-grid-right.html">
                                            <?php
                                            $cates = count($product->product->categories);
                                        ?>
                                        <?php $__currentLoopData = $product->product->categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span><?php echo e($category->name); ?></span>
                                            <?php if($key + 1 < $cates): ?>, <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </a>
                                </div>
                                <h2>
                                    <a href="<?php echo e(singleProductURL($product->slug)); ?>"><?php if($product->product_name): ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product_name, 22, $end='...')); ?> <?php else: ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product->product_name, 22, $end='...')); ?> <?php endif; ?></a>
                                </h2>
                                <div class="product_review_star d-flex justify-content-between align-items-center flex-wrap">
                                    <div class="review_star_icon">
                                        <?php
                                        $reviews = $product->reviews->where('status',1)->pluck('rating');
    
                                        if(count($reviews)>0){
                                            $value = 0;
                                            $rating = 0;
                                            foreach($reviews as $review){
                                                $value += $review;
                                            }
                                            $rating = $value/count($reviews);
                                            $total_review = count($reviews);
                                        }else{
                                            $rating = 0;
                                            $total_review = 0;
                                        }
                                    ?>
                                    <?php if($rating == 0): ?>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    <?php elseif($rating < 1 && $rating > 0): ?>
                                        <i class="fi-rs-star-half-alt"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    <?php elseif($rating <= 1 && $rating > 0): ?>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    <?php elseif($rating < 2 && $rating > 1): ?>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star-half-alt"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    <?php elseif($rating <= 2 && $rating > 1): ?>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    <?php elseif($rating < 3 && $rating > 2): ?>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star-half-alt"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    <?php elseif($rating <= 3 && $rating > 2): ?>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    <?php elseif($rating < 4 && $rating > 3): ?>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star-half-alt"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    <?php elseif($rating <= 4 && $rating > 3): ?>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    <?php elseif($rating < 5 && $rating > 4): ?>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star-half-alt"></i>
                                    <?php else: ?>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star "></i>
                                    <?php endif; ?> 
                                    </div>
                                </div>
                                <div class="product-price mt-10">
                                    
                                    <span>
                                        <?php if($product->hasDeal): ?>
                                    <?php echo e(single_price(selling_price(@$product->skus->first()->selling_price,$product->hasDeal->discount_type,$product->hasDeal->discount))); ?>

                                  <?php else: ?>
                                    <?php if($product->hasDiscount == 'yes'): ?>
                                    <?php echo e(single_price(selling_price(@$product->skus->first()->selling_price,$product->discount_type,$product->discount))); ?>

                                    <?php else: ?>
                                    <?php echo e(single_price(@$product->skus->first()->selling_price)); ?>

                                    <?php endif; ?>
            
                                  <?php endif; ?>
                                    </span>
                                    
                                </div>
                                <div class="sold mt-15 mb-15">
                                    <div class="progress mb-5">
                                        <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="font-xs text-heading">
                                        <?php if($product->stock_manage == 1): ?>
                                        <?php
                                            $stock = 0;
                                        ?>
                                        <?php $__currentLoopData = $product->skus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $stock += $sku->product_stock;
                                            ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <?php
                                            $stock = '';
                                        ?>
                                    <?php endif; ?>
                                    
                                    <?php echo e("In Stock:". $stock); ?>

                                    <?php if($product->unit_type_id != null): ?>
                                        (<?php echo e(@$product->unit_type->name); ?>)
                                    <?php endif; ?>
                                    
                                    </span>
                                </div>
                                <a class="addToCartFromThumnail btn w-100 hover-up" data-producttype="<?php echo e(@$product->product->product_type); ?>" data-seller=<?php echo e($product->user_id); ?> data-product-sku=<?php echo e(@$product->skus->first()->id); ?>

                                    <?php if(@$product->hasDeal): ?>
                                    data-base-price=<?php echo e(selling_price(@$product->skus->first()->selling_price,@$product->hasDeal->discount_type,@$product->hasDeal->discount)); ?>

                                    <?php else: ?>
                                      <?php if($product->hasDiscount == 'yes'): ?>
                                      data-base-price=<?php echo e(selling_price(@$product->skus->first()->selling_price,@$product->discount_type,@$product->discount)); ?>

                                      <?php else: ?>
                                      data-base-price=<?php echo e(@$product->skus->first()->selling_price); ?>

                                      <?php endif; ?>
    
                                    <?php endif; ?>
                                    data-shipping-method=0
                                    data-product-id=<?php echo e($product->id); ?>

                                    data-stock_manage="<?php echo e($product->stock_manage); ?>"
                                    data-stock="<?php echo e(@$product->skus->first()->product_stock); ?>"
                                    data-min_qty="<?php echo e($product->product->minimum_order_qty); ?>"> <i class="fi-rs-shopping-cart mr-5"></i>Add To Cart </a>
                            </div>
                        </div>
                    </div>
                    <!--end product card-->
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <!--end product card-->
                </div>
              
                <!--End product-grid-4-->
            </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <!--En tab two-->
       
            <!--En tab seven-->
        </div>
        <!--End tab-content-->
    </div>
</section>


<!--Products Tabs-->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="banner-img style-6 wow animate__animated animate__fadeInUp" data-wow-delay="0">
                    <img src="<?php echo e(asset('public/frontend/template/assets/imgs/banner/banner-16.png')); ?>" alt="" />
                    <div class="banner-text">
                        <h6 class="mb-10 mt-30">Everyday Fresh with<br />Our Products</h6>
                        <p>Go to supplier</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="banner-img style-6 wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                    <img src="<?php echo e(asset('public/frontend/template/assets/imgs/banner/banner-17.png')); ?>" alt="" />
                    <div class="banner-text">
                        <h6 class="mb-10 mt-30">100% guaranteed all<br />Fresh items</h6>
                        <p>Go to supplier</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="banner-img style-6 wow animate__animated animate__fadeInUp" data-wow-delay="0.4s">
                    <img src="<?php echo e(asset('public/frontend/template/assets/imgs/banner/banner-18.png')); ?>" alt="" />
                    <div class="banner-text">
                        <h6 class="mb-10 mt-30">Special grocery sale<br />off this month</h6>
                        <p>Go to supplier</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="banner-img style-6 wow animate__animated animate__fadeInUp" data-wow-delay="0.6s">
                    <img src="<?php echo e(asset('public/frontend/template/assets/imgs/banner/banner-19.png')); ?>" alt="" />
                    <div class="banner-text">
                        <h6 class="mb-10 mt-30">
                            Enjoy 15% OFF for all<br />
                            vegetable and fruit
                        </h6>
                        <p>Go to supplier</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End 4 banners-->

<!--End Best Sales-->
<section class="section-padding pb-5">
    <div class="container">
        <div class="section-title wow animate__animated animate__fadeIn" data-wow-delay="0">
            <h3 class="">Deals Of The Day</h3>
            <a class="show-all" href="shop-grid-right.html">
                All Deals
                <i class="fi-rs-angle-right"></i>
            </a>
        </div>
        <div class="row">
            <?php $__currentLoopData = $flash_deals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="product-cart-wrap style-2 wow animate__animated animate__fadeInUp" data-wow-delay="0">
                    <div class="product-img-action-wrap">
                        <div class="product-img">
                            <a href="#">
                                <img class="default-img" src="<?php echo e(showImage($product->thumbnail_image_source)); ?>"     alt="" />
                            </a>
                        </div>
                    </div>
                    <div class="product-content-wrap">
                        <div class="deals-countdown-wrap">
                            <div class="deals-countdown" data-countdown="2025/03/25 00:00:00"></div>
                        </div>
                        <div class="deals-content">
                            <h2> <a href="<?php echo e(singleProductURL($product->slug)); ?>"><?php if($product->product_name): ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product_name, 22, $end='...')); ?> <?php else: ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product->product_name, 22, $end='...')); ?> <?php endif; ?></a></h2>
                            <div class="product-rate-cover">
                                <div class="product-rate d-inline-block">
                                    <div class="product-rating" style="width: 90%"></div>
                                </div>
                                <span class="font-small ml-5 text-muted"> (4.0)</span>
                            </div>
                            <div>
                                <span class="font-small text-muted">By <a href="vendor-details-1.html">NestFood</a></span>
                            </div>
                            <div class="product-card-bottom">
                                <div class="product-price">
                                    <span><?php echo e($product->selling_price); ?> </span>
                                  
                                   
                                </div>
                                <div class="add-cart">
                                   
                                    <a class="addToCartFromThumnail btn w-100 hover-up" data-producttype="<?php echo e(@$product->product_type); ?>" data-seller=<?php echo e($product->user_id); ?> data-product-sku=<?php echo e(@$product->product_sku_id); ?>

                                        <?php if(@$product->discount!='0'): ?>
                                        data-base-price=<?php echo e($product->selling_price-  $product->discount); ?>

                                        <?php else: ?>
                                          data-base-price=<?php echo e($product->selling_price); ?>

                                         <?php endif; ?>
                                        data-shipping-method=0
                                        data-product-id=<?php echo e($product->id); ?>

                                        data-stock_manage="<?php echo e($product->stock_manage); ?>"
                                        data-stock="<?php echo e($product->product_stock); ?>"
                                        data-min_qty="<?php echo e($product->minimum_order_qty); ?>"> <i class="fi-rs-shopping-cart mr-5"></i>Add To Cart </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          
        </div>
    </div>
</section>
<!--End Deals-->
<section class="section-padding mb-30">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-4 col-md-6 mb-sm-5 mb-md-0 wow animate__animated animate__fadeInUp" data-wow-delay="0">
                <h4 class="section-title style-1 mb-30 animated animated">Top Selling</h4>
                <div class="product-list-small animated animated">
                    <?php $__currentLoopData = $top_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="row align-items-center hover-up">
                      <figure class="col-md-4 mb-0">
                          
                          <a href="<?php echo e(singleProductURL($product->slug)); ?>"><img class="default-img"  <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" /></a>
                      </figure>
                      <div class="col-md-8 mb-0">
                          <h6>
                              <a href="<?php echo e(singleProductURL($product->slug)); ?>"><?php if($product->product_name): ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product_name, 22, $end='...')); ?> <?php else: ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product->product_name, 22, $end='...')); ?> <?php endif; ?></a>
                          </h6>
                          <div class="product-rate-cover">
                              <div class="product-rate d-inline-block">
                                  <div class="product-rating" style="width: 90%"></div>
                              </div>
                              <span class="font-small ml-5 text-muted"> (4.0)</span>
                          </div>
                          <div class="product-price">
                              <span>
                                 <?php echo e($product->min_sell_price); ?>

                              </span>
                          </div>
                      </div>
                  </article>   
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                 
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 mb-md-0 wow animate__animated animate__fadeInUp" data-wow-delay=".1s">
                <h4 class="section-title style-1 mb-30 animated animated">Trending Products</h4>
                <div class="product-list-small animated animated">
                    <?php $__currentLoopData = $top_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <article class="row align-items-center hover-up">
                    <figure class="col-md-4 mb-0">
                        
                        <a href="<?php echo e(singleProductURL($product->slug)); ?>"><img class="default-img"  <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" /></a>
                    </figure>
                    <div class="col-md-8 mb-0">
                        <h6>
                            <a href="<?php echo e(singleProductURL($product->slug)); ?>"><?php if($product->product_name): ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product_name, 22, $end='...')); ?> <?php else: ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product->product_name, 22, $end='...')); ?> <?php endif; ?></a>
                        </h6>
                        <div class="product-rate-cover">
                            <div class="product-rate d-inline-block">
                                <div class="product-rating" style="width: 90%"></div>
                            </div>
                            <span class="font-small ml-5 text-muted"> (4.0)</span>
                        </div>
                        <div class="product-price">
                            <span>
                               <?php echo e($product->min_sell_price); ?>

                            </span>
                        </div>
                    </div>
                </article>   
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 mb-sm-5 mb-md-0 d-none d-lg-block wow animate__animated animate__fadeInUp" data-wow-delay=".2s">
                <h4 class="section-title style-1 mb-30 animated animated">Recently added</h4>
                <div class="product-list-small animated animated">
                    <?php $__currentLoopData = $latest_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="row align-items-center hover-up">
                      <figure class="col-md-4 mb-0">
                          
                          <a href="<?php echo e(singleProductURL($product->slug)); ?>"><img class="default-img"  <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" /></a>
                      </figure>
                      <div class="col-md-8 mb-0">
                          <h6>
                              <a href="<?php echo e(singleProductURL($product->slug)); ?>"><?php if($product->product_name): ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product_name, 22, $end='...')); ?> <?php else: ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product->product_name, 22, $end='...')); ?> <?php endif; ?></a>
                          </h6>
                          <div class="product-rate-cover">
                              <div class="product-rate d-inline-block">
                                  <div class="product-rating" style="width: 90%"></div>
                              </div>
                              <span class="font-small ml-5 text-muted"> (4.0)</span>
                          </div>
                          <div class="product-price">
                              <span>
                                 <?php echo e($product->min_sell_price); ?>

                              </span>
                          </div>
                      </div>
                  </article>   
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 mb-sm-5 mb-md-0 d-none d-xl-block wow animate__animated animate__fadeInUp" data-wow-delay=".3s">
                <h4 class="section-title style-1 mb-30 animated animated">Top Rated</h4>
                <div class="product-list-small animated animated">
                  <?php $__currentLoopData = $top_rated_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <article class="row align-items-center hover-up">
                    <figure class="col-md-4 mb-0">
                        
                        <a href="<?php echo e(singleProductURL($product->slug)); ?>"><img class="default-img"  <?php if($product->thum_img != null): ?> src="<?php echo e(showImage($product->thum_img)); ?>" <?php else: ?> src="<?php echo e(showImage($product->thumbnail_image_source)); ?>" <?php endif; ?> alt="" /></a>
                    </figure>
                    <div class="col-md-8 mb-0">
                        <h6>
                            <a href="<?php echo e(singleProductURL($product->slug)); ?>"><?php if($product->product_name): ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product_name, 22, $end='...')); ?> <?php else: ?> <?php echo e(\Illuminate\Support\Str::limit(@$product->product->product_name, 22, $end='...')); ?> <?php endif; ?></a>
                        </h6>
                        <div class="product-rate-cover">
                            <div class="product-rate d-inline-block">
                                <div class="product-rating" style="width: 90%"></div>
                            </div>
                            <span class="font-small ml-5 text-muted"> (4.0)</span>
                        </div>
                        <div class="product-price">
                            <span>
                               <?php echo e($product->min_sell_price); ?>

                            </span>
                        </div>
                    </div>
                </article>   
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                   
                  
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="login_check" value="<?php if(auth()->check()): ?> 1 <?php else: ?> 0 <?php endif; ?>">
   
    <div class="add-product-to-cart-using-modal">

    </div>
</section> 

<section class="section-padding mb-30" id="sec1" style="background-image: url(<?php echo e(asset('public/frontend/template/assets/bg.png')); ?>);">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <img src="<?php echo e(asset('public/frontend/template/assets/map.png')); ?>" class="w-100" alt="">
            </div>
            <div class="col-md-6">
                <div class="card" style="background: transparent; border: none;">
                    <div class="card-body">
                        <div class="card-title mb-4">
                            <h1 style="text-shadow: 0px 0px 6px rgb(34 34 34); color: white; font-size: 3.5rem;text-align: center;">Dhaka</h1>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card box" style="border-radius: 45px; height: 240px;">
                                    <div style="text-align: center; display: block;">
                                        <img src="<?php echo e(asset('public/frontend/template/assets/icon.png')); ?>" alt="" style="height: 100px; width: 100px; margin-top: -35px;">
                                    </div>

                                    <div>
                                        <h2 style="color:#ed3483; text-align: center; text-shadow: 0px 0px 6px rgb(161 161 161); font-size: 2rem;">Total Order Places</h2>
                                       
                                        <h2  class="counter1"  id="counter1" style="animation-duration: 1s;
                                        animation-delay: 0s;color: #fbed1d; text-align: center; text-shadow: 0px 0px 6px rgb(195 195 195); font-size: 3rem;">332432</h2>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card box" style="border-radius: 45px; height: 240px;">
                                    <div style="text-align: center; display: block;">
                                        <img src="<?php echo e(asset('public/frontend/template/assets/icon.png')); ?>" alt="" style="height: 100px; width: 100px; margin-top: -35px;">
                                    </div>
                                    <div class="mt-4">
                                        <h2 style="color:#ed3483; text-align: center; text-shadow: 0px 0px 6px rgb(161 161 161); font-size: 2rem;">Total Savings</h2>
                                        <h2  class="counter1"  id="counter2" style="animation-duration: 1s;
                                        animation-delay: 0s; color: #fbed1d; text-align: center; text-shadow: 0px 0px 6px rgb(195 195 195); font-size: 3rem;">332432</h2>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div class="card box" style="border-radius: 45px; height: 240px;">
                                    <div style="text-align: center; display: block;">
                                        <img src="<?php echo e(asset('public/frontend/template/assets/icon.png')); ?>" alt="" style="height: 100px; width: 100px; margin-top: -35px;">
                                    </div>

                                    <div>
                                        <h2 style="color:#ed3483; text-align: center; text-shadow: 0px 0px 6px rgb(161 161 161); font-size: 2rem;">Time Saved</h2>
                                        <h2 class="counter1"  id="counter3" style="animation-duration: 1s;
                                        animation-delay: 0s; color: #fbed1d; text-align: center; text-shadow: 0px 0px 6px rgb(195 195 195); font-size: 3rem;">332432 hrs</h2>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php $__env->stopSection(); ?>





<?php $__env->startPush('custom-scripts'); ?>

<script type="text/javascript">
           
    (function($){
        "use strict";

        $(document).ready(function() {
            $(document).on('click', ".addToCartFromThumnail", function() {
                event.preventDefault();
                var className = this.className;
                $("."+className).prop("disabled", true);
                if ($(this).data('producttype') == 1) {

                    let is_stock_manage = $(this).data('stock_manage');
                    let stock = $(this).data('stock');
                    let min_qty = $(this).data('min_qty');

                    if(is_stock_manage == 1 && stock > min_qty){
                        addToCart($(this).attr('data-product-sku'),$(this).attr('data-seller'),min_qty,$(this).attr('data-base-price'),0,'product')
                        $("."+className).prop("disabled", false);
                    
                    }else if(is_stock_manage == 0){
                        addToCart($(this).attr('data-product-sku'),$(this).attr('data-seller'),min_qty,$(this).attr('data-base-price'),0,'product')
                        $("."+className).prop("disabled", false);
                    }else{
                        toastr.warning("<?php echo e(__('defaultTheme.out_of_stock')); ?>");
                        $("."+className).prop("disabled", false);
                    }
                    
                }
                else {
                    $('#pre-loader').show();
                    $.post('<?php echo e(route('frontend.item.show_in_modal')); ?>', {_token:'<?php echo e(csrf_token()); ?>', product_id:$(this).attr('data-product-id')}, function(data){
                        $(".add-product-to-cart-using-modal").html(data);
                        $("#theme_modal").modal('show');
                        $('.nc_select, .select_address, #product_short_list, #paginate_by').niceSelect();
                        $("."+className).prop("disabled", false);
                        $('#pre-loader').hide();
                    });
                }
            });

            $(document).on('click', '.qtyChangePlus', function(){
                qtyChange(this.value);
                $('.nc_select, .select_address, #product_short_list, #paginate_by').niceSelect('update');
            });

            $(document).on('click', '.qtyChangeMinus', function(){
                qtyChange(this.value);
                $('.nc_select, .select_address, #product_short_list, #paginate_by').niceSelect('update');
            });

            $(document).on('click', '.add_to_wishlist_modal', function(event){
                event.preventDefault();
                let product_id = $(this).data('product_id');
                let seller_id = $(this).data('seller_id');
                let is_login = $('#login_check').val();
                let type = 'product';
                if(is_login == 1){
                    addToWishlist(product_id,seller_id, type);
                    $("#theme_modal").modal('hide');
                }else{
                    toastr.warning("<?php echo e(__('defaultTheme.please_login_first')); ?>","<?php echo e(__('common.warning')); ?>");
                }
            });

            $(document).on('click', '#add_to_cart_btn', function(event){
                event.preventDefault();
                addToCart($('#product_sku_id').val(),$('#seller_id').val(),$('#qty').val(),$('#base_sku_price').val(),$('#shipping_type').val(),'product');
            });

            $(document).on('click', '.attr_val_name', function(){

                $(this).parent().parent().find('.attr_value_name').val($(this).attr('data-value')+'-'+$(this).attr('data-value-key'));
                $(this).parent().parent().find('.attr_value_id').val($(this).attr('data-value')+'-'+$(this).attr('data-value-key'));

                if ($(this).attr('color') == "color") {
                    $('.attr_clr').removeClass('selected_btn');
                }
                if ($(this).attr('color') == "not") {
                    $('.not_111').removeClass('selected_btn');
                }
                $(this).addClass('selected_btn');
                get_price_accordint_to_sku();

            });


            //add to cart 
        function addToCart(product_sku_id, seller_id, qty, price, shipping_type, type) {
        $('#add_to_cart_btn').prop('disabled',true);
        $('#add_to_cart_btn').html("<?php echo e(__('defaultTheme.adding')); ?>");
        var formData = new FormData();
        formData.append('_token', "<?php echo e(csrf_token()); ?>");
        formData.append('price', price);
        formData.append('qty', qty);
        formData.append('product_id', product_sku_id);
        formData.append('seller_id', seller_id);
        formData.append('shipping_method_id', shipping_type);
        formData.append('type', type);
        $('#pre-loader').show();

        // var base_url = <?php echo url('/') ?>;
     
        $.ajax({
            url: $("#base_url").data('value')+"/cart/store",
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            data: formData,
            success: function (response) {


                if(response == 'out_of_stock'){
                    toastr.error('No more product to buy.');
                    $('#pre-loader').hide();
                    $('#add_to_cart_btn').prop('disabled',false);
                    $('#add_to_cart_btn').html("<?php echo e(__('defaultTheme.add_to_cart')); ?>");
                }else{
                    console.log(response);
                    toastr.success("<?php echo e(__('defaultTheme.product_successfully_added_to_cart')); ?>", "<?php echo e(__('common.success')); ?>");
                    if (window.location.pathname.split( '/' ) == ",my-wishlist") {
                        location.reload();
                    }
                    $('#add_to_cart_btn').prop('disabled',false);
                    $('#add_to_cart_btn').html("<?php echo e(__('defaultTheme.add_to_cart')); ?>");

                    $('#cart_inner').empty();
                    $('#cart_inner').html(response);
                    if ($(".add-product-to-cart-using-modal").length){
                        $('.add_to_cart_modal').modal('hide');
                    }
                    $('#pre-loader').hide();
                }
            },
            error: function (response) {
                toastr.error("<?php echo e(__('defaultTheme.product_not_added')); ?>","<?php echo e(__('common.error')); ?>");
                $('#add_to_cart_btn').prop('disabled',false);
                $('#add_to_cart_btn').html("<?php echo e(__('defaultTheme.add_to_cart')); ?>");
                $('#pre-loader').hide();
            }
        });
    }

    function cartProductDelete(id,p_id,btn_id){
        $('#pre-loader').show();
        $(btn_id).prop("disabled", true);
        var formData = new FormData();
        formData.append('_token', "<?php echo e(csrf_token()); ?>");
        formData.append('id', id);
        formData.append('p_id', p_id);

      
        $.ajax({
            url: $("#base_url").data('value') + "/cart/delete",
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            data: formData,
            success: function (response) {
                toastr.success("<?php echo e(__('defaultTheme.product_successfully_deleted_from_cart')); ?>", "<?php echo e(__('common.success')); ?>");
                $('#cart_details_div').empty();
                $('#cart_details_div').html(response.MainCart);
                $(btn_id).prop("disabled", false);

                $('#cart_inner').empty();
                $('#cart_inner').html(response.SubmenuCart);
                $('#pre-loader').hide();

            },
            error: function (response) {
                $(btn_id).prop("disabled", false);
                $('#pre-loader').hide();

            }
        });
    }
    function deleteAlItem(){
        $('#delete_all_btn').prop("disabled", true);
        $('#pre-loader').show();
        var base_url = $('#url').val();
        var formData = new FormData();
        formData.append('_token', "<?php echo e(csrf_token()); ?>");
        $.ajax({
            url: base_url + "/cart/delete-all",
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            data: formData,
            success: function (response) {
                toastr.success("<?php echo e(__('defaultTheme.product_successfully_deleted_from_cart')); ?>", "<?php echo e(__('common.success')); ?>");
                $('#cart_details_div').empty();
                $('#cart_details_div').html(response.MainCart);
                $('#delete_all_btn').prop("disabled", false);
                $('#cart_inner').empty();
                $('#cart_inner').html(response.SubmenuCart);
                $('#pre-loader').hide();

            },
            error: function (response) {
                $('#delete_all_btn').prop("disabled", false);
                $('#pre-loader').hide();
            }
        });
    }

            function qtyChange(val){
                $('.cart-qty-minus').prop('disabled',false);
                let available_stock = $('#availability').html();
                let stock_manage_status = $('#stock_manage_status').val();
                let maximum_order_qty = $('#maximum_order_qty').val();
                let minimum_order_qty = $('#minimum_order_qty').val();
                let qty = $('#qty').val();
                if (stock_manage_status != 0) {
                    if (parseInt(qty) < parseInt(available_stock)) {
                        if(val == '+'){
                            if(maximum_order_qty != ''){
                                if(parseInt(qty) < parseInt(maximum_order_qty)){
                                let qty1 = parseInt(++qty);
                                $('#qty').val(qty1)
                                totalValue(qty1, '#base_price','#total_price');
                                }else{
                                    toastr.warning('<?php echo e(__("defaultTheme.maximum_quantity_limit_is")); ?>'+maximum_order_qty+'.', '<?php echo e(__("common.warning")); ?>');
                                }
                            }else{
                                let qty1 = parseInt(++qty);
                                $('#qty').val(qty1)
                                totalValue(qty1, '#base_price','#total_price');
                            }


                        }
                        if(val == '-'){
                            if(minimum_order_qty != ''){
                                if(parseInt(qty) > parseInt(minimum_order_qty)){
                                    if(qty>1){
                                        let qty1 = parseInt(--qty)
                                        $('#qty').val(qty1)
                                        totalValue(qty1, '#base_price','#total_price')
                                        $('.cart-qty-minus').prop('disabled',false);
                                    }else{
                                        $('.cart-qty-minus').prop('disabled',true);
                                    }
                                }else{
                                    toastr.warning('<?php echo e(__("defaultTheme.minimum_quantity_Limit_is")); ?>'+minimum_order_qty+'.', '<?php echo e(__("common.warning")); ?>')
                                }
                            }else{
                                if(parseInt(qty)>1){
                                    let qty1 = parseInt(--qty)
                                    $('#qty').val(qty1)
                                    totalValue(qty1, '#base_price','#total_price')
                                    $('.cart-qty-minus').prop('disabled',false);
                                }else{
                                    $('.cart-qty-minus').prop('disabled',true);
                                }
                            }
                        }
                    }else {
                        toastr.error("<?php echo e(__('defaultTheme.no_more_stock')); ?>", "<?php echo e(__('common.error')); ?>");
                    }
                }
                else {
                    if(val == '+'){
                        if(maximum_order_qty != ''){
                            if(parseInt(qty) < parseInt(maximum_order_qty)){
                                let qty1 = parseInt(++qty);
                                $('#qty').val(qty1)
                                totalValue(qty1, '#base_price','#total_price');
                            }else{
                                toastr.warning('<?php echo e(__("defaultTheme.maximum_quantity_limit_is")); ?>'+maximum_order_qty+'.', '<?php echo e(__("common.warning")); ?>')
                            }
                        }else{
                            let qty1 = parseInt(++qty);
                            $('#qty').val(qty1)
                            totalValue(qty1, '#base_price','#total_price');
                        }


                    }
                    if(val == '-'){
                        if(minimum_order_qty != ''){
                            if(parseInt(qty) > parseInt(minimum_order_qty)){
                                if(qty>1){
                                    let qty1 = parseInt(--qty)
                                    $('#qty').val(qty1)
                                    totalValue(qty1, '#base_price','#total_price')
                                    $('.cart-qty-minus').prop('disabled',false);
                                }else{
                                    $('.cart-qty-minus').prop('disabled',true);
                                }
                            }else{
                                toastr.warning('<?php echo e(__("defaultTheme.minimum_quantity_Limit_is")); ?>'+minimum_order_qty+'.', '<?php echo e(__("common.warning")); ?>')
                            }
                        }else{
                            if(parseInt(qty)>1){
                                let qty1 = parseInt(--qty)
                                $('#qty').val(qty1)
                                totalValue(qty1, '#base_price','#total_price')
                                $('.cart-qty-minus').prop('disabled',false);
                            }else{
                                $('.cart-qty-minus').prop('disabled',true);
                            }
                        }
                    }
                }
            }

            function totalValue(qty, main_price, total_price){
                let base_sku_price = $('#base_sku_price').val();
                let value = parseInt(qty) * parseFloat(base_sku_price);
                $(total_price).html('$ ' + formatMoney(value));
                $('#final_price').val(value);
            }

            function formatMoney(amount, decimalCount = 2, decimal = ".", thousands = ",") {
                try {
                    decimalCount = Math.abs(decimalCount);
                    decimalCount = isNaN(decimalCount) ? 2 : decimalCount;

                    const negativeSign = amount < 0 ? "-" : "";

                    let i = parseInt(amount = Math.abs(Number(amount) || 0).toFixed(decimalCount)).toString();
                    let j = (i.length > 3) ? i.length % 3 : 0;

                    return negativeSign + (j ? i.substr(0, j) + thousands : '') + i.substr(j).replace(/(\d{3})(?=\d)/g, "$1" + thousands) + (decimalCount ? decimal + Math.abs(amount - i).toFixed(decimalCount).slice(2) : "");
                } catch (e) {
                    
                }
            }

            var old_html = $("#myTabContent").html();
            $('.var_img_source').hover(function() {
            var logo = $(this).attr("src"); alert(logo)// get logo from data-icon parameter
            $('.var_img_show').attr("src", logo); // change logo
            }, function() {
            $("#myTabContent").html(old_html); // remove logo
            });


            function get_price_accordint_to_sku(){
                var value = $("input[name='attr_val_name[]']").map(function(){return $(this).val();}).get();
                var id = $("input[name='attr_val_id[]']").map(function(){return $(this).val();}).get();
                var product_id = $("#product_id").val();
                var user_id = $('#seller_id').val();
                $.post('<?php echo e(route('seller.get_seller_product_sku_wise_price')); ?>', {_token:'<?php echo e(csrf_token()); ?>', id:id, product_id:product_id, user_id:user_id}, function(data){
                    if (data != 0) {
                        let discount_type = $('#discount_type').val();
                        let discount = $('#discount').val();
                        let qty = $('.qty').val();
                        calculatePrice(data.data.selling_price, discount, discount_type, qty);
                        $('#sku_id_li').text(data.data.sku.sku);
                        $('#product_sku_id').val(data.data.id);
                        
                        $('#availability').html(data.data.product_stock);

                        if(parseInt(data.data.product_stock) >= parseInt(data.data.product.product.minimum_order_qty)){
                            $('#add_to_cart_div').html(`
                                <button type="button" id="add_to_cart_btn" class="btn_1"><?php echo e(__('defaultTheme.add_to_cart')); ?></button>
                            `);
                        }
                        else if(data.data.product.stock_manage == 0){
                            $('#add_to_cart_div').html(`
                                <button type="button" id="add_to_cart_btn" class="btn_1"><?php echo e(__('defaultTheme.add_to_cart')); ?></button>
                            `);
                        }
                        else{
                            $('#add_to_cart_div').html(`
                                <button type="button" disabled class="btn_1"><?php echo e(__('defaultTheme.out_of_stock')); ?></button>
                            `);
                            toastr.warning("<?php echo e(__('defaultTheme.out_of_stock')); ?>");
                        }
                    }else {
                        toastr.error("<?php echo e(__('defaultTheme.no_stock_found_for_this_seller')); ?>", "<?php echo e(__('common.error')); ?>");
                    }
                });
            }
            function calculatePrice(main_price, discount, discount_type, qty){
                var main_price = main_price;
                var discount = discount;
                var discount_type = discount_type;
                var total_price = 0;
                if (discount_type == 0) {
                    discount = (main_price * discount) / 100;
                }
                total_price = (main_price - discount);
                let currencySymbol = $('#currency_symbol').val();
                let currency_rate = $('#currency_rate').val();
                $('#total_price').html(currencySymbol + formatMoney((total_price * qty) * currency_rate));
                $('#base_sku_price').val(total_price);
                $('#final_price').val(total_price);
            }

        });
    })(jQuery);

</script>


<script type="text/javascript">
    (function($){
        "use strict";
        $(document).ready(function() {
          


            
            $(document).on('click', ".addToCompareFromThumnail", function(event) {
                event.preventDefault();

                var className = this.className;
                if ($(this).data('producttype') == 1) {

                    addToCompare($(this).attr('data-product-sku'), $(this).data('producttype'), 'product');
                }
                else {
                    $('#pre-loader').show();
                    $.post('<?php echo e(route('frontend.item.show_in_modal')); ?>', {_token:'<?php echo e(csrf_token()); ?>', product_id:$(this).attr('data-product-id')}, function(data){
                        $(".add-product-to-cart-using-modal").html(data);
                        $("#theme_modal").modal('show');
                        $('.nc_select, .select_address, #product_short_list, #paginate_by').niceSelect();
                        $('#pre-loader').hide();
                    });
                }
            });

            $(document).on('click', '#add_to_compare_btn', function(event){
                event.preventDefault();
                let product_sku_class = $(this).data('product_sku_id');
                let product_sku_id = $(product_sku_class).val();
                let product_type = $(this).data('product_type');
                addToCompare(product_sku_id, product_type, 'product');
            });

            $(document).on('click', '.add_to_wishlist', function(event){
                event.preventDefault();
              
                let product_id = $(this).data('product_id');
                let seller_id = $(this).data('seller_id');
                let is_login = $('#login_check').val();
                console.log(product_id,seller_id,is_login);
                let type = 'product';
                if(is_login == 1){
                    addToWishlist(product_id,seller_id, type);
                    $(this).addClass('is_wishlist');
                }else{
                    toastr.warning("<?php echo e(__('defaultTheme.please_login_first')); ?>","<?php echo e(__('common.warning')); ?>");
                }
            });

               
        function addToCompare(product_sku_id, product_type, type){
        if(product_sku_id && type){
            $('#pre-loader').show();
            let data = {
                '_token' : '<?php echo e(csrf_token()); ?>',
                'product_sku_id' : product_sku_id,
                'data_type' : type,
                'product_type' : product_type
            }

            $.post("<?php echo e(route('frontend.compare.store')); ?>", data, function(response){
                if(response.msg == 'done'){
                    toastr.success("<?php echo e(__('defaultTheme.product_added_to_compare_list_successfully')); ?>","<?php echo e(__('common.success')); ?>")
                    $("#theme_modal").modal('hide');
                    $('.compare_count').text(response.totalItems);
                }else{
                    toastr.error("<?php echo e(__('defaultTheme.not_added')); ?>","<?php echo e(__('common.error')); ?>")

                }
                $('#pre-loader').hide();
            });
        }
         }

           // add to wishlist
    function addToWishlist(seller_product_id, seller_id, type) {
        $('#wishlist_btn').addClass('wishlist_disabled');
        $('#wishlist_btn').html("<?php echo e(__('defaultTheme.adding')); ?>");
        $('#pre-loader').show();

        $.post('<?php echo e(route('frontend.wishlist.store')); ?>', {_token:'<?php echo e(csrf_token()); ?>', seller_product_id:seller_product_id, seller_id:seller_id, type: type}, function(data){
            if(data == 1){
                toastr.success("<?php echo e(__('defaultTheme.successfully_added_to_wishlist')); ?>","<?php echo e(__('common.success')); ?>");
                $('#wishlist_btn').removeClass('wishlist_disabled');
                $('#wishlist_btn').html("<?php echo e(__('defaultTheme.add_to_wishlist')); ?>");
            }else if(data == 3){
                toastr.warning("<?php echo e(__('defaultTheme.product_already_in_wishList')); ?>","<?php echo e(__('defaultTheme.thanks')); ?>");
                $('#wishlist_btn').removeClass('wishlist_disabled');
                $('#wishlist_btn').html("<?php echo e(__('defaultTheme.add_to_wishlist')); ?>");
            }
            else{
                toastr.error("<?php echo e(__('common.error_message')); ?>","<?php echo e(__('common.error')); ?>");
                $('#wishlist_btn').removeClass('wishlist_disabled');
                $('#wishlist_btn').html("<?php echo e(__('defaultTheme.add_to_wishlist')); ?>");
            }
            $('#pre-loader').hide();
        });
    }
    function wishlistToggle(id){
        $('#'+id).addClass('is_wishlist');
    }

        });


    })(jQuery);

 


</script>






<?php $__env->stopPush(); ?>




<?php echo $__env->make('frontend.template.layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\bengalic\resources\views/frontend/template/index.blade.php ENDPATH**/ ?>