
@extends('frontend.template.layout.app')

{{-- @section('styles')
<link rel="stylesheet" href="{{asset(asset_path('frontend/default/css/page_css/listing.css'))}}" />

    
@endsection --}}
@section('breadcrumb')
    @isset($filter_name)
        {{ $filter_name->name ?? $filter_name }}
    @else
        {{ $tag }}
    @endisset
@endsection
@section('title')
    @isset($filter_name)
        {{ $filter_name->name ?? $filter_name }}
    @else
        {{ $tag }}
    @endisset
@endsection

@section('content')

{{-- @include('frontend.default.partials._breadcrumb') --}}

    <!-- catrgory part here -->
<section class="category_part single_page_category">
    <div class="container">
        <div class="row">

            {{-- @include('frontend.default.partials._listing_sidebar') --}}


            <div id="dataWithPaginate"class="col-lg-12">
                @include('frontend.default.partials.listing_paginate_data')
            </div>
        </div>
    </div>
    <div class="add-product-to-cart-using-modal">

    </div>
    <input type="hidden" id="login_check" value="@if(auth()->check()) 1 @else 0 @endif">
</section>



<!-- catrgory part end -->
@endsection
@include(theme('partials.add_to_cart_script'))
@include(theme('partials.add_to_compare_script'))
@push('custom-scripts')


    <script>
  $(document).ready(function() {
        $("#submitData").click(function(e) {
            e.preventDefault();
           

            var base_url = $('#base_url').data('value');
            console.log(base_url);
            let AddForm = document.querySelector('#filterForm');

            var data = new FormData(AddForm);
            console.log(data.entries());
            axios.post(base_url + '/pricerange/products', data)
            .then(response => {
               
                $("#product-grid").empty();
                $("appendData").append(
                
                `<div class="row product-grid">
                    <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                        <div class="product-cart-wrap mb-30">
                            <div class="product-img-action-wrap">
                                <div class="product-img product-img-zoom">
             
                                </div>
                                <div class="product-action-1">
                                   
                                    
                                </div>
                                <div class="product-badges product-badges-position product-badges-mrg">
                                    <span class="hot">Hot</span>
                                </div>
                            </div>
                            <div class="product-content-wrap">
                                <div class="product-category">
                                    <a href="shop-grid-right.html">Snack</a>
                                </div>
                                <h2>kkkk</h2>
                               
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
                                       
                                    </div>
                                    <div class="add-cart">
                                       
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end product card-->
                    <!--end product card-->
                </div>`
                );

            })

               
        });
        $('.getFilterUpdate').on('change',function(event){

console.log("hello");
var paginate = $('.getFilterUpdate').val();
var requestItem = $('#item_request').val();
var requestItemType = $('#item_request_type').val();
console.log(paginate,requestItem,requestItemType);
$('#pre-loader').show();
$.get("{{ route('frontend.sort_product_filter_by_type') }}", {paginate:paginate,requestItem:requestItem, requestItemType:requestItemType}, function(data){

    console.log("sss");
});
});

$('.getFilterUpdateByIndex').on('change',function(event){

console.log("hello2");
var sort = $('.getFilterUpdateByIndex').val();
var requestItem = $('#item_request').val();
var requestItemType = $('#item_request_type').val();
console.log(sort,requestItem,requestItemType);

$.get("{{ route('frontend.sort_product_filter_by_type') }}", {sort:sort,requestItem:requestItem, requestItemType:requestItemType}, function(data){

    console.log("sss");
});
});
    });
    </script>


@endpush     

               
          
    



