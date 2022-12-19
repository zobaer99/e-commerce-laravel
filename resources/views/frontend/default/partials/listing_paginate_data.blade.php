<main class="main">
    @php
    $total_number_of_item_per_page = $products->perPage();
    $total_number_of_items = ($products->total() > 0) ? $products->total() : 0;
    $total_number_of_pages = $total_number_of_items / $total_number_of_item_per_page;
    $reminder = $total_number_of_items % $total_number_of_item_per_page;
    if ($reminder > 0) {
        $total_number_of_pages += 1;
    }
    $current_page = $products->currentPage();
    $previous_page = $products->currentPage() - 1;
    if($current_page ==1){

        $prev= $products->currentPage();
    }
    else{
        $prev= $products->currentPage() - 1;
    }
    $next= $products->currentPage() + 1;
    if($current_page == $products->lastPage()){
      $show_end = $total_number_of_items;
      $next= $products->currentPage();
    }else{
      $show_end = $total_number_of_item_per_page * $current_page;
    }


    $show_start = 0;
    if($total_number_of_items > 0){
      $show_start = ($total_number_of_item_per_page * $previous_page) + 1;
    }


@endphp

@isset($category_id)
<input type="hidden" name="category_id" id="category_id" value="{{ $category_id }}">
@endisset
<div class="product_page_tittle d-flex justify-content-between grid_Title_page">
<p class="flex-fill">Showing @if($show_start == $show_end) {{$show_end}} @else {{$show_start}} - {{$show_end}} @endif out of total {{$total_number_of_items}} products</p>

{{-- <div class="short_by">
  <select name="sort_by" class="getFilterUpdateByIndex">
      <option disabled >Sorting by</option>
      <option value="new" selected>{{ __('common.new') }}</option>
      <option value="old">{{ __('common.old') }}</option>
      <option value="low_to_high" >{{ __('defaultTheme.price_low_to_high') }}</option>
      <option value="high_to_low" >{{ __('defaultTheme.price_high_to_low') }}</option>
  </select>
</div> --}}
</div>

@if (app('request')->input('item') == "brand" || (isset($item) && $item == "brand"))
<input type="hidden" id="item_request" name="item_request" value="{{ $brand_id }}">
<input type="hidden" id="item_request_type" name="item_request_type" value="brand">
@endif
{{-- @if (app('request')->input('item') == "tag" || (isset($item) && $item == "tag"))
<input type="hidden" id="item_request" name="item_request" value="{{ $tag_id }}">
<input type="hidden" id="item_request_type" name="item_request_type" value="tag">
@endif --}}

@if (app('request')->input('item') == "product" || (isset($item) && $item == "product"))
<input type="hidden" id="item_request" name="item_request" value="{{$section_name}}">
<input type="hidden" id="item_request_type" name="item_request_type" value="product">
@endif
@if (app('request')->input('item') == "search" || (isset($item) && $item == "search"))
<input type="hidden" id="item_request" name="item_request" value="{{$keyword}}">
<input type="hidden" id="item_request_type" name="item_request_type" value="search">
@endif
    <div class="page-header mt-30 mb-50">
        <div class="container">
            <div class="archive-header">
                <div class="row align-items-center">
                    <div class="col-xl-3">
                        <h1 class="mb-15">Snack</h1>
                        <div class="breadcrumb">
                            <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                            <span></span> Shop <span></span> Snack
                        </div>
                    </div>
                    <div class="col-xl-9 text-end d-none d-xl-block">
                        <ul class="tags-list">
                            <li class="hover-up">
                                <a href="blog-category-grid.html"><i class="fi-rs-cross mr-10"></i>Cabbage</a>
                            </li>
                            <li class="hover-up active">
                                <a href="blog-category-grid.html"><i class="fi-rs-cross mr-10"></i>Broccoli</a>
                            </li>
                            <li class="hover-up">
                                <a href="blog-category-grid.html"><i class="fi-rs-cross mr-10"></i>Artichoke</a>
                            </li>
                            <li class="hover-up">
                                <a href="blog-category-grid.html"><i class="fi-rs-cross mr-10"></i>Celery</a>
                            </li>
                            <li class="hover-up mr-0">
                                <a href="blog-category-grid.html"><i class="fi-rs-cross mr-10"></i>Spinach</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container mb-30">
        <div class="row">
            <div class="col-lg-4-5">
                

                <div class="shop-product-fillter">
                    <div class="totall-product">
                        <p>We found <strong class="text-brand">29</strong> items for you!</p>
                    </div>
                    <div class="sort-by-product-area">
                        <div class="sort-by-cover mr-10">
                            <div class="sort-by-product-wrap">
                                <div class="sort-by">
                                    <span><i class="fi-rs-apps"></i>Show:</span>
                                </div>
                                <div class="sort-by-dropdown-wrap">
                                    <select name="paginate_by" class="getFilterUpdate">
                                        <option value="9" selected>9</option>
                                        <option value="12">12</option>
                                        <option value="16" >16</option>
                                        <option value="25">25</option>    
                                        <option value="30">30</option>
                                    </select>
                                </div>
                            </div>
                         
                        </div>
                        <div class="sort-by-cover">
                            <div class="sort-by-product-wrap">
                                <div class="sort-by">
                                    <span><i class="fi-rs-apps-sort"></i>Sort by:</span>
                                </div>
                                <div class="sort-by-dropdown-wrap">
                                    <span> Featured <i class="fi-rs-angle-small-down"></i></span>
                                </div>
                            </div>
                            <div class="sort-by-dropdown">
                                <ul>
                                    <li><a class="active" href="#">Featured</a></li>
                                    <li><a href="#">Price: Low to High</a></li>
                                    <li><a href="#">Price: High to Low</a></li>
                                    <li><a href="#">Release Date</a></li>
                                    <li><a href="#">Avg. Rating</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="appendData">
                <div class="row product-grid" id="product-grid">
                    @if(count($products)>0)

                    @foreach($products as $product)
                    @if(get_class($product) == \Modules\Seller\Entities\SellerProduct::class)
                   
                    
                    <div class="col-lg-1-5 col-md-4 col-12 col-sm-6">
                        <div class="product-cart-wrap mb-30">
                            <div class="product-img-action-wrap">
                                <div class="product-img product-img-zoom">
                                    <a href="shop-product-right.html">
                                        <a href="{{singleProductURL(@$product->product->seller->slug, @$product->product->slug)}}" target="_blank" class="product_img_iner">
                                            <img src="{{showImage(@$product->product->thumbnail_image_source)}}" alt="{{@$product->product->product->product_name}}" class="img-fluid" />
                                          </a>
                                          
                                    </a>
                                </div>
                                <div class="product-action-1">
                                    <a href="" class="add_to_wishlist {{@$product->is_wishlist() == 1?'is_wishlist':''}}" id="wishlistbtn_{{$product->id}}" data-product_id="{{$product->id}}" data-seller_id="{{$product->user_id}}"> <i class="fi-rs-heart"></i> </a>
                                    <a href="" class="addToCompareFromThumnail" data-producttype="{{ @$product->product->product_type }}" data-seller={{ $product->user_id }} data-product-sku={{ @$product->skus->first()->id }} data-product-id={{ $product->id }}> <i class="fi-rs-shuffle"></i> </a>
                                    
                                </div>
                                <div class="product-badges product-badges-position product-badges-mrg">
                                    <span class="hot">Hot</span>
                                </div>
                            </div>
                            <div class="product-content-wrap">
                                <div class="product-category">
                                    <a href="shop-grid-right.html">Snack</a>
                                </div>
                                <h2><a class="" href="{{singleProductURL(@$product->product->seller->slug, @$product->product->slug)}}" target="_blank">@if (@$product->product->product_name) {{substr(@$product->product->product_name,0,28)}} @if(strlen(@$product->product->product_name) > 28)... @endif @else {{substr(@$product->product->product->product_name,0,28)}} @if(strlen(@$product->product->product->product_name) > 28)... @endif @endif</a></h2>
                               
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
                                        @if(@$product->product->hasDeal)
                                        @if (@$product->product->product->product_type == 1)
                                          {{single_price(selling_price(@$product->product->skus->first()->selling_price,@$product->product->hasDeal->discount_type,@$product->product->hasDeal->discount))}}
                                        @else
                                            @if (selling_price(@$product->product->skus->min('selling_price'),@$product->product->hasDeal->discount_type,@$product->product->hasDeal->discount) === selling_price(@$product->product->skus->max('selling_price'),@$product->product->hasDeal->discount_type,@$product->product->hasDeal->discount))
                                                {{single_price(selling_price(@$product->product->skus->min('selling_price'),@$product->product->hasDeal->discount_type,@$product->product->hasDeal->discount))}}
                                            @else
                                                {{single_price(selling_price(@$product->product->skus->min('selling_price'),@$product->product->hasDeal->discount_type,@$product->product->hasDeal->discount))}} - {{single_price(selling_price($product->product->skus->max('selling_price'),@$product->product->hasDeal->discount_type,@$product->product->hasDeal->discount))}}
                                            @endif
                                        @endif
                                      @else
                                        @if (@$product->product->product->product_type == 1)
                                          @if(@$product->product->hasDiscount == 'yes')
                                            {{single_price(selling_price(@$product->product->skus->first()->selling_price,@$product->product->discount_type,@$product->product->discount))}}
                                          @else
                                            {{single_price(@$product->product->skus->first()->selling_price)}}
                                          @endif
                                        @else
                                          @if(@$product->product->hasDiscount == 'yes')
                                            @if (selling_price(@$product->product->skus->min('selling_price'),@$product->product->discount_type,@$product->product->discount) === selling_price(@$product->product->skus->max('selling_price'),@$product->product->discount_type,@$product->product->discount))
                                                {{single_price(selling_price(@$product->product->skus->min('selling_price'),@$product->product->discount_type,$product->product->discount))}}
                                            @else
                                                {{single_price(selling_price(@$product->product->skus->min('selling_price'),@$product->product->discount_type,$product->product->discount))}} - {{single_price(selling_price(@$product->product->skus->max('selling_price'),@$product->product->discount_type,@$product->product->discount))}}
                                            @endif
                                          @else
                                            @if (@$product->product->skus->min('selling_price') === @$product->product->skus->max('selling_price'))
                                                {{single_price(@$product->product->skus->min('selling_price'))}}
                                            @else
                                                {{single_price(@$product->product->skus->min('selling_price'))}} - {{single_price(@$product->product->skus->max('selling_price'))}}
                                            @endif
                                          @endif
                                        @endif
                                      @endif
                                    </div>
                                    <div class="add-cart">
                                        <a class="addToCartFromThumnail" data-producttype="{{ @$product->product->product_type }}" data-seller={{ $product->user_id }} data-product-sku={{ @$product->skus->first()->id }}
                                            @if(@$product->hasDeal)
                                            data-base-price={{ selling_price(@$product->skus->first()->selling_price,@$product->hasDeal->discount_type,@$product->hasDeal->discount) }}
                                            @else
                                                @if(@$product->hasDiscount)
                                                    data-base-price={{ selling_price(@$product->skus->first()->selling_price,$product->discount_type,$product->discount) }}
                                                @else
                                                    data-base-price={{ $product->skus->first()->selling_price }}
                                                @endif
                                            @endif
                                            data-shipping-method=0
                                            data-product-id={{ $product->id }}
                                            data-stock_manage="{{$product->stock_manage}}"
                                            data-stock="{{@$product->skus->first()->product_stock}}"
                                            data-min_qty="{{$product->product->minimum_order_qty}}"> <i class="ti-bag"></i> 
                                        </a>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                     @else
                    <div class="text-center no_product_found">
                      <span class="product_not_found">{{ __('defaultTheme.no_product_found') }}</span>
                        </div>
             
                  @endif
                    @endforeach
                 @endif
                    <!--end product card-->
                   
                    <!--end product card-->
                </div>
                </div>


                {{-- <input type="hidden" name="filterCatCol" class="filterCatCol" value="0"> --}}
                <!--product grid-->
                <div class="pagination-area mt-20 mb-20">
                    {{-- {{url()->current().'/item=category'.'/page'.'='.$i}} --}}
                    {{-- <nav aria-label="Page navigation example"> --}}
                    <nav aria-label="Page navigation example">

                        <ul class="pagination justify-content-start">
                            <li class="page-item"><a class="page-link" href="{{  url()->current().'?item=category'.'&page'.'='. $prev}}"> <i class="ti-arrow-left"></i> </a></li>
                  @for ($i=1; $i <= $total_number_of_pages; $i++)
                      @if (($products->currentPage() + 2) == $i)
                          <li class="page-item"><a class="page-link" href="{{ url()->current().'?item=category'.'&page'.'='.$i }}">{{ $i }}</a></li>
                      @endif
                      @if (($products->currentPage() + 1) == $i)
                          <li class="page-item"><a class="page-link" href="{{url()->current().'?item=category'.'&page'.'='.$i }}">{{ $i }}</a></li>
                      @endif
                      @if ($products->currentPage() == $i)
                          <li class="page-item @if (request()->toRecievedList == $i || request()->toRecievedList == null) active @endif"><a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a></li>
                      @endif
                      @if (($products->currentPage() - 1) == $i)
                          <li class="page-item"><a class="page-link" href="{{ url()->current().'?item=category'.'&page'.'='.$i }}">{{ $i }}</a></li>
                      @endif
                      @if (($products->currentPage() - 2) == $i)
                          <li class="page-item"><a class="page-link" href="{{url()->current().'?item=category'.'&page'.'='.$i }}">{{ $i }}</a></li>
                      @endif
                  @endfor
                  <li class="page-item"><a class="page-link" href="{{  url()->current().'?item=category'.'&page'.'='. $next }}"> <i class="ti-arrow-right"></i> </a></li>
                        </ul>
                    </nav>
                </div>


                <section class="section-padding pb-5">
                    <div class="section-title">
                        <h3 class="">Deals Of The Day</h3>
                        <a class="show-all" href="shop-grid-right.html">
                            All Deals
                            <i class="fi-rs-angle-right"></i>
                        </a>
                    </div>
                    
                    <div class="row">
                        @foreach ($flash_deals as $product)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="product-cart-wrap style-2">
                                <div class="product-img-action-wrap">
                                    <div class="product-img">
                                        <a href="shop-product-right.html">
                                            <img class="default-img" src="{{showImage($product->thumbnail_image_source)}}"     alt="" />
                                        </a>
                                    </div>
                                </div>
                                <div class="product-content-wrap">
                                    <div class="deals-countdown-wrap">
                                        <div class="deals-countdown" data-countdown="2025/03/25 00:00:00"></div>
                                    </div>
                                    <div class="deals-content">
                                        <h2> <a href="{{singleProductURL($product->slug)}}">@if ($product->product_name) {{ \Illuminate\Support\Str::limit(@$product->product_name, 22, $end='...') }} @else {{ \Illuminate\Support\Str::limit(@$product->product->product_name, 22, $end='...') }} @endif</a></h2>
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
                                                <span>{{$product->selling_price}} </span>
                                            </div>
                                            <div class="add-cart">
                                                <a class="addToCartFromThumnail btn w-100 hover-up" data-producttype="{{ @$product->product_type }}" data-seller={{ $product->user_id }} data-product-sku={{ @$product->product_sku_id }}
                                                    @if(@$product->discount!='0')
                                                    data-base-price={{ $product->selling_price-  $product->discount}}
                                                    @else
                                                      data-base-price={{ $product->selling_price }}
                                                     @endif
                                                    data-shipping-method=0
                                                    data-product-id={{ $product->id }}
                                                    data-stock_manage="{{$product->stock_manage}}"
                                                    data-stock="{{$product->product_stock}}"
                                                    data-min_qty="{{$product->minimum_order_qty}}"> <i class="fi-rs-shopping-cart mr-5"></i>Add To Cart </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach




                       
                    </div>
                </section>

                <!--End Deals-->
            </div>
            <div class="col-lg-1-5 primary-sidebar sticky-sidebar">
                <div class="sidebar-widget widget-category-2 mb-30">
                    <h5 class="section-title style-1 mb-30">Category</h5>
                    <ul>
                        <li>
                            <a href="shop-grid-right.html"> <img src="assets/imgs/theme/icons/category-1.svg" alt="" />Milks & Dairies</a><span class="count">30</span>
                        </li>
                        <li>
                            <a href="shop-grid-right.html"> <img src="assets/imgs/theme/icons/category-2.svg" alt="" />Clothing</a><span class="count">35</span>
                        </li>
                        <li>
                            <a href="shop-grid-right.html"> <img src="assets/imgs/theme/icons/category-3.svg" alt="" />Pet Foods </a><span class="count">42</span>
                        </li>
                        <li>
                            <a href="shop-grid-right.html"> <img src="assets/imgs/theme/icons/category-4.svg" alt="" />Baking material</a><span class="count">68</span>
                        </li>
                        <li>
                            <a href="shop-grid-right.html"> <img src="assets/imgs/theme/icons/category-5.svg" alt="" />Fresh Fruit</a><span class="count">87</span>
                        </li>
                    </ul>
                </div>
                <!-- Fillter By Price -->
               
                
                <form class="form" id="filterForm" enctype="multipart/form-data">
                    @csrf
                  
                    <div class="price-filter">
                        <div class="price-filter-inner">
                            <div id="slider-range"></div>
                            <div class="price_slider_amount">
                                <div class="label-input"><span>Range:</span><input type="text" id="amount" name="price" placeholder="Add Your Price" /></div>
                            </div>

                            <input type="text" name="priceStart" id="price-start">
                            <input type="text" name="priceEnd" id="price-end">
                            <input type="text" name="slug" id="slug" value="{{$slug}}">
                        </div>
                    </div>
                    <div class="list-group">
                        <div class="list-group-item mb-10 mt-10">
                            <label class="fw-900">Color</label>
                            <div class="custome-checkbox">
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox1" value="" />
                                <label class="form-check-label" for="exampleCheckbox1"><span>Red (56)</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox2" value="" />
                                <label class="form-check-label" for="exampleCheckbox2"><span>Green (78)</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox3" value="" />
                                <label class="form-check-label" for="exampleCheckbox3"><span>Blue (54)</span></label>
                            </div>
                            <label class="fw-900 mt-15">Item Condition</label>
                            <div class="custome-checkbox">
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox11" value="" />
                                <label class="form-check-label" for="exampleCheckbox11"><span>New (1506)</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox21" value="" />
                                <label class="form-check-label" for="exampleCheckbox21"><span>Refurbished (27)</span></label>
                                <br />
                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox31" value="" />
                                <label class="form-check-label" for="exampleCheckbox31"><span>Used (45)</span></label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" id="submitData" class="btn btn-primary mr-1">Filter</button>
                </form>
                </div>

                <!-- Product sidebar Widget -->
            
        
            </div>
    </div>
  

   
</main>













    



  
{{-- 
    @if(count($products)>0)
    <div class="col-lg-12">

      <div class="pagination_part">
          <nav aria-label="Page navigation example">
              <ul class="pagination">
                  <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}"> <i class="ti-arrow-left"></i> </a></li>
                  @for ($i=1; $i <= $total_number_of_pages; $i++)
                      @if (($products->currentPage() + 2) == $i)
                          <li class="page-item"><a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a></li>
                      @endif
                      @if (($products->currentPage() + 1) == $i)
                          <li class="page-item"><a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a></li>
                      @endif
                      @if ($products->currentPage() == $i)
                          <li class="page-item @if (request()->toRecievedList == $i || request()->toRecievedList == null) active @endif"><a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a></li>
                      @endif
                      @if (($products->currentPage() - 1) == $i)
                          <li class="page-item"><a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a></li>
                      @endif
                      @if (($products->currentPage() - 2) == $i)
                          <li class="page-item"><a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a></li>
                      @endif
                  @endfor
                  <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}"> <i class="ti-arrow-right"></i> </a></li>
              </ul>
          </nav>
      </div>
    </div>
    @endif --}}


