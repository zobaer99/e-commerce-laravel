<!DOCTYPE html>
<html class="no-js" lang="en">
    
<!-- Mirrored from www.supermercadosprime.com/index-5.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 14 Aug 2022 07:38:58 GMT -->
<head>
        <meta charset="utf-8" />
        <title>Nest - Multipurpose eCommerce HTML Template</title>
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        <meta name="description" content="" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta property="og:title" content="" />
        <meta property="og:type" content="" />
        <meta property="og:url" content="" />
        <meta property="og:image" content="" />
        <!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="" />

        <!-- Template CSS -->

        
        
       
        <link rel="stylesheet" href="<?php echo e(asset('public/frontend/template/assets/css/plugins/animate.min.css')); ?>" />
        <link rel="stylesheet" href="<?php echo e(asset('public/frontend/template/assets/css/mainf3ee.css?v=3.2')); ?>" />
        <link rel="stylesheet" href="<?php echo e(asset('public/frontend/template/assets/css/nice-select.css')); ?>" />
        <link rel="stylesheet" href="<?php echo e(asset_path('frontend/default/css/page_css/listing.css')); ?>" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/fontawesome.min.css" integrity="sha512-R+xPS2VPCAFvLRy+I4PgbwkWjw1z5B5gNDYgJN5LfzV4gGNeRQyVrY7Uk59rX+c8tzz63j8DeZPLqmXvBxj8pA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
        <link href="<?php echo e(asset('public/frontend/template/assets/css/owl.carousel.min.css')); ?>" rel="stylesheet">
        <?php $__env->startSection('styles'); ?>
        <?php echo $__env->yieldSection(); ?>
        
        <style>
            .review-1 {
            background-color: #fff;
            border: 1px solid #e2e3e4;
            padding: 40px 30px;
            margin: 0 15px 20px;
            overflow: visible;
            -webkit-border-radius: 4px;
            -moz-border-radius: 4px;
            -o-border-radius: 4px;
            border-radius: 4px;
        }
        
        .review-1 p {
            color: #757575;
            line-height: 1.4;
            margin-bottom: 25px;
        }
        .author-avatar img {
            width: 45px;
            height: 50px;
            display: inline-block;
            margin: 0 15px 0 0;
            -webkit-border-radius: 100%;
            -moz-border-radius: 100%;
            -o-border-radius: 100%;
            border-radius: 100%;
        }
/* 
        body {
    margin: 0 auto;
    box-sizing: border-box;
    font-size: 15px;
} */

#sec1 {
    background-repeat: no-repeat, repeat;
    background-position: center;
    background-size: cover;
}

@media  only screen and (max-width: 600px) {
    .box {
        margin-top: 50px;
    }
}
            </style>
      
    </head>

    <body>
        <!-- Quick view -->
        
<?php

    $adminColor = Modules\Appearance\Entities\AdminColor::where('is_active',1)->first();

    $popupContent = \Modules\FrontendCMS\Entities\SubscribeContent::findOrFail(2);

    $modal = false;
    if(Session::get('ip') == NULL){
    Session::put('ip',request()->ip());
    $modal = true;
    }
    $langs = app('langs');
    $currencies = app('currencies');

    $locale = app('general_setting')->language_code;
    $currency_code = app('general_setting')->currency_code;
    $ship = app('general_setting')->country_name;
    if(\Session::has('locale')){
        $locale = \Session::get('locale');
    }
    if(\Session::has('currency')){
        $currency = \Modules\GeneralSetting\Entities\Currency::where('id', session()->get('currency'))->first();
        $currency_code = $currency->code;
    }

    if(auth()->check()){
        $currency_code = auth()->user()->currency_code;
        $locale = auth()->user()->lang_code;
    }

    $carts = collect();
    $compares = 0;
    $wishlists = 0;
    if(auth()->check()){
        
        $carts = \App\Models\Cart::with('product.product.product','giftCard','product.product_variations.attribute', 'product.product_variations.attribute_value.color')->where('user_id',auth()->user()->id)->where('product_type', 'product')->whereHas('product',function($query){
            return $query->where('status', 1)->whereHas('product', function($q){
                return $q->activeSeller();
            });
        })->orWhere('product_type', 'gift_card')->where('user_id',auth()->user()->id)->whereHas('giftCard', function($query){
            return $query->where('status', 1);
        })->get();
        $compares = count(\App\Models\Compare::with('sellerProductSKU.product')->where('customer_id', auth()->user()->id)->whereHas('sellerProductSKU', function($query){
            return $query->where('status',1)->whereHas('product', function($q){
                return $q->activeSeller();
            });
        })->pluck('id'));
        $wishlists = count(\App\Models\Wishlist::where('user_id', auth()->user()->id)->pluck('id'));
    }else {
        $carts = \App\Models\Cart::with('product.product.product','giftCard','product.product_variations.attribute', 'product.product_variations.attribute_value.color')->where('session_id',session()->getId())->where('product_type', 'product')->whereHas('product',function($query){
            return $query->where('status', 1)->whereHas('product', function($q){
                return $q->activeSeller();
            });
        })->orWhere('product_type', 'gift_card')->where('session_id', session()->getId())->whereHas('giftCard', function($query){
            return $query->where('status', 1);
        })->get();

        if(\Session::has('compare')){
            $dataList = Session::get('compare');
            $collcets =  collect($dataList);

            $collcets =  $collcets->sortByDesc('product_type');
            $products = [];
            foreach($collcets as $collcet){
                $product = \Modules\Seller\Entities\SellerProductSKU::with('product')->where('id',$collcet['product_sku_id'])->whereHas('product', function($query){
                    return $query->activeSeller();
                })->pluck('id');
                if($product){
                    $products[] = $product;
                }
            }
            $compares = count($products);
        }

    }
    // dd($carts);

    $regular_menus = Modules\Menu\Entities\Menu::with('elements.page','elements.childs','elements.childs.page')->where('menu_type', 'normal_menu')->where('menu_position','top_navbar')->whereIn('id',[1,2])->orderBy('id')->where('status', 1)->get();
    $topnavbar_right_menu = $regular_menus[1];
    $topnavbar_left_menu = $regular_menus[0];

    $top_bar = Modules\FrontendCMS\Entities\HomePageSection::where('section_name','top_bar')->first();
?>



        
        

            <?php echo $__env->make('frontend.template.layout.partials.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            
        


        <!--End header-->
        <main class="main">
            <?php echo $__env->yieldContent('content'); ?>
            <?php echo $__env->yieldSection(); ?>
            
           
            
            <!--End hero slider-->



          

           
            <!--End 4 columns-->
        </main>
        <input type="hidden" id="base_url" data-value="<?php echo e(route('frontend.welcome')); ?>">

        
        <?php echo $__env->make('frontend.template.layout.partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
     
        
        <!-- Preloader Start -->
        
        <!-- Vendor JS-->
        <script src="<?php echo e(asset('public/frontend/default/compile_js/app.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/vendor/modernizr-3.6.0.min.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/vendor/jquery-3.6.0.min.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/vendor/jquery-migrate-3.3.0.min.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/vendor/bootstrap.bundle.min.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/slick.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/jquery.syotimer.min.js')); ?>"></script>


      
   

        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/waypoints.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/wow.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/jquery-ui.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/perfect-scrollbar.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/magnific-popup.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/select2.min.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/counterup.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/jquery.countdown.min.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/images-loaded.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/isotope.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/scrollup.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/jquery.vticker-min.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/jquery.theia.sticky.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/plugins/jquery.elevatezoom.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/jquery.nice-select.min.js')); ?>"></script>
        <!-- Template  JS -->
        <script src="<?php echo e(asset('public/frontend/template/assets/js/mainf3ee.js?v=3.2')); ?>"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/shopf3ee.js?v=3.2')); ?>"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/js/all.min.js" integrity="sha512-8pHNiqTlsrRjVD4A/3va++W1sMbUHwWxxRPWNyVlql3T+Hgfd81Qc6FC5WMXDC+tSauxxzp1tgiAvSKFu1qIlA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="<?php echo e(asset('public/frontend/template/assets/js/owl.carousel.min.js')); ?>"></script>
        <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    
       
        <?php echo $__env->yieldPushContent('custom-scripts'); ?>
       
        
        <script>
            jQuery(document).ready(function($) {
            $(window).scroll(function(){
                document.getElementById("counter1").innerHTML = "30";
                document.getElementById("counter2").innerHTML = "34";
                document.getElementById("counter3").innerHTML = "100";
            $('.counter1').counterUp({
                    delay: 10,
                    time: 1000
            });
              
            
  
});
});

var owl = $('.reviews-holder');
    owl.owlCarousel({
        items: 2,
        loop: true,
        autoplay: true,
        navBy: 1,
        autoplayTimeout: 4500,
        autoplayHoverPause: true,
        smartSpeed: 1500,
        responsive: {
            0: {
                items: 1
            },
            767: {
                items: 1
            },
            768: {
                items: 2
            },
            991: {
                items: 2
            },
            1000: {
                items: 2
            }
        }
    });






              
        </script>

       
       

    </body>

<!-- Mirrored from www.supermercadosprime.com/index-5.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 14 Aug 2022 07:43:12 GMT -->
</html>
<?php /**PATH C:\xampp\htdocs\bengalic\resources\views/frontend/template/layout/app.blade.php ENDPATH**/ ?>