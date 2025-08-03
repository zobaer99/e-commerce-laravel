

<section class="home-slider position-relative mb-30">
    <div class="container">
        <div class="row">
            <div class="col-lg-2 d-none d-lg-flex">
                <div class="categories-dropdown-wrap style-2 font-heading mt-30">
                    <div class="d-flex categori-dropdown-inner">
                        <ul>
                            <?php
                            $feature_categories = $widgets->where('section_name','feature_categories')->first();
                           
                            // dd($feature_categories);
                            ?>
                             

                              
                             <?php $__currentLoopData = $feature_categories->getCategoryByQuery(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                             <li>
                             
                                <a href="<?php echo e(route('frontend.category-product',['slug' => $category->slug, 'item' =>'category'])); ?>"><i class="<?php echo e($category->icon); ?>" style="    max-width: 30px;
                                    margin-right: 15px;"></i><?php echo e($category->name); ?></a>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                           
                          
                        </ul>
                    </div>
                    <div class="more_slide_open" style="display: none">
                        <div class="d-flex categori-dropdown-inner">
                            <ul>
                                <li>
                                    <a href="shop-grid-right.html"> <img src="" alt="" />Milks and Dairies</a>
                                </li>
                                <li>
                                    <a href="shop-grid-right.html"> <img src="" alt="" />Clothing & beauty</a>
                                </li>
                                <li>
                                    <a href="shop-grid-right.html"> <img src="" alt="" />Wines & Drinks</a>
                                </li>
                                <li>
                                    <a href="shop-grid-right.html"> <img src="" alt="" />Fresh Seafood</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="more_categories"><span class="icon"></span> <span class="heading-sm-1">Show more...</span></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="home-slide-cover mt-30">
                    <div class="hero-slider-1 style-5 dot-style-1 dot-style-1-position-2">
                        <div class="single-hero-slider single-animation-wrap" style="background-image: url(public/frontend/template/assets/imgs/slider/slide3desktop-min.jpg)">
                            <div class="slider-content">
                                <h1 class="display-2 mb-40">
                                    Don’t miss amazing<br />
                                    grocery deals
                                </h1>
                                <p class="mb-65">Sign up for the daily newsletter</p>
                                <form class="form-subcriber d-flex">
                                    <input type="email" placeholder="Your emaill address" />
                                    <button class="btn" type="submit">Subscribe</button>
                                </form>
                            </div>
                        </div>
                        <div class="single-hero-slider single-animation-wrap" style="background-image: url(public/frontend/template/assets/imgs/slider/slide2desktop-min.jpg)">
                            <div class="slider-content">
                                <h1 class="display-2 mb-40">
                                    Fresh Vegetables<br />
                                    Big discount
                                </h1>
                                <p class="mb-65">Save up to 50% off on your first order</p>
                                <form class="form-subcriber d-flex">
                                    <input type="email" placeholder="Your emaill address" />
                                    <button class="btn" type="submit">Subscribe</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="slider-arrow hero-slider-1-arrow"></div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="row">
                    <div class="col-md-6 col-lg-12">
                        <div class="banner-img style-4 mt-30">
                            <img src="public/frontend/template/assets/imgs/banner/banner-14.png" alt="" />
                            <div class="banner-text">
                                <h4 class="mb-30">
                                    Everyday Fresh &amp; <br />Clean with Our<br />
                                    Products
                                </h4>
                                <a href="shop-grid-right.html" class="btn btn-xs mb-50">Shop Now <i class="fi-rs-arrow-small-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-12">
                        <div class="banner-img style-5 mt-5 mt-md-30">
                            <img src="public/frontend/template/assets/imgs/banner/banner-14.png" alt="" />
                            <div class="banner-text">
                                <h5 class="mb-20">
                                    The best Organic <br />
                                    Products Online
                                </h5>
                                <a href="shop-grid-right.html" class="btn btn-xs">Shop Now <i class="fi-rs-arrow-small-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><?php /**PATH C:\xampp\htdocs\bengalic\resources\views/frontend/template/layout/partials/slider.blade.php ENDPATH**/ ?>