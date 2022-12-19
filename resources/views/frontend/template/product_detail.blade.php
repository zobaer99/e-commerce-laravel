@extends('frontend.template.layout.app')


@section('content')

<div class="container mb-30">
    <div class="row">
        {{-- {{dd($product)}} --}}
        <div class="col-xl-11 col-lg-12 m-auto">
            <div class="row">
                <div class="col-xl-9">
                    <div class="product-detail accordion-detail">
                        <div class="row mb-50 mt-30">
                            <div class="col-md-6 col-sm-12 col-xs-12 mb-md-0 mb-sm-5">
                                <div class="detail-gallery">
                                   
                                
                                    <span class="zoom-icon"><i class="fi-rs-search"></i></span>
                                    <!-- MAIN SLIDES -->
                                    <div class="product-image-slider">
                                        @if(count($product->product->gallary_images) > 0)
                                        @foreach($product->product->gallary_images as $image)
                                        <figure class="border-radius-10">
                                            <img src="{{showImage($image->images_source)}}" alt="product image" class="" />
                                        </figure>
                                        @endforeach
                                        @else
                                        <figure class="border-radius-10">
                                            <img  @if ($product->thum_img != null) src="{{showImage($product->thum_img)}}" @else src="{{showImage($product->product->thumbnail_image_source)}}" @endif alt="product image" class="" />
                                        </figure>
                                        @endif

                                     
                                    </div>
                                    <!-- THUMBNAILS -->
                                    <div class="slider-nav-thumbnails">
                                        @if(count($product->product->gallary_images) > 0)
                                        @foreach($product->product->gallary_images as $image)
                                        <div>  <img src="{{showImage($image->images_source)}}" alt="product image" class="" /></div>
                                        @endforeach
                                        @else
                                        <div>   <img  @if ($product->thum_img != null) src="{{showImage($product->thum_img)}}" @else src="{{showImage($product->product->thumbnail_image_source)}}" @endif alt="product image" class="" /> </div>
                                        @endif
                                    </div>
                                </div>
                                <!-- End Gallery -->
                            </div>
                            <div class="col-md-6 col-sm-12 col-xs-12">
                                <div class="detail-info pr-30 pl-30">
                                    <span class="stock-status out-stock"> Sale Off </span>
                                    <h2 class="title-detail">{{$product->product_name}}</h2>
                                    <div class="product-detail-rating">
                                        <div class="review_star_icon">
                                            @if($rating == 0)
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    @elseif($rating < 1 && $rating > 0)
                                        <i class="fi-rs-star-half-alt"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    @elseif($rating <= 1 && $rating > 0)
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    @elseif($rating < 2 && $rating > 1)
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star-half-alt"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    @elseif($rating <= 2 && $rating > 1)
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    @elseif($rating < 3 && $rating > 2)
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star-half-alt"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    @elseif($rating <= 3 && $rating > 2)
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    @elseif($rating < 4 && $rating > 3)
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star-half-alt"></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    @elseif($rating <= 4 && $rating > 3)
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star non_rated "></i>
                                    @elseif($rating < 5 && $rating > 4)
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star-half-alt"></i>
                                    @else
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star"></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star "></i>
                                        <i class="fi-rs-star "></i>
                                    @endif 
                
                                          </div>
                                        <p>{{sprintf("%.2f",$rating)}}/5 ({{$total_review<10?'0':''}}{{$total_review}} {{__('defaultTheme.review')}})</p>
                                    </div>
                                    {{-- <div class="product-detail-rating">
                                        <div class="product-rate-cover text-end">
                                            <div class="product-rate d-inline-block">
                                                <div class="product-rating" style="width: 90%"></div>
                                            </div>
                                            <span class="font-small ml-5 text-muted"> (32 reviews)</span>
                                        </div>
                                    </div> --}}
                                    <div class="clearfix product-price-cover">
                                        <div class="product-price primary-color float-left">
                                            <span class="current-price text-brand">
                                               
                                                    @if($product->hasDeal)
                                                        @if ($product->product->product_type == 1)
                                                            {{single_price(selling_price($product->skus->first()->selling_price,$product->hasDeal->discount_type,$product->hasDeal->discount))}}
                                                        @else
                                                            @if (selling_price($product->skus->min('selling_price'),$product->hasDeal->discount_type,$product->hasDeal->discount) === selling_price($product->skus->max('selling_price'),$product->hasDeal->discount_type,$product->hasDeal->discount))
                                                                {{single_price(selling_price($product->skus->min('selling_price'),$product->hasDeal->discount_type,$product->hasDeal->discount))}}
                                                            @else
                                                                {{single_price(selling_price($product->skus->min('selling_price'),$product->hasDeal->discount_type,$product->hasDeal->discount))}} - {{single_price(selling_price($product->skus->max('selling_price'),$product->hasDeal->discount_type,$product->hasDeal->discount))}}
                                                            @endif
                                                        @endif
                                                    @else
                        
                                                        @if ($product->product->product_type == 1)
                                                            @if($product->hasDiscount == 'yes')
                                                                {{single_price(selling_price(@$product->skus->first()->selling_price,@$product->discount_type,@$product->discount))}}
                        
                                                            @else
                                                                {{single_price(@$product->skus->first()->selling_price)}}
                                                            @endif
                                                        @else
                                                            @if (selling_price($product->skus->min('selling_price'),$product->discount_type,$product->discount) == selling_price($product->skus->max('selling_price'),$product->discount_type,$product->discount))
                                                                {{single_price(selling_price($product->skus->min('selling_price'),$product->discount_type,$product->discount))}}
                                                                
                                                            @else
                                                                @if($product->hasDiscount == 'yes')
                                                                {{single_price(selling_price($product->skus->min('selling_price'),$product->discount_type,$product->discount))}}
                        
                                                                @else
                                                                    {{single_price(@$product->skus->min('selling_price'),$product->discount_type,$product->discount)}}
                                                                @endif -
                        
                                                                @if($product->hasDiscount == 'yes')
                                                                {{single_price(selling_price(@$product->skus->max('selling_price'),$product->discount_type,$product->discount))}}
                        
                                                                @else
                                                                    {{single_price(@$product->skus->max('selling_price'),$product->discount_type,$product->discount)}}
                                                                @endif
                        
                                                            @endif
                                                        @endif
                                                    @endif
                                                
                                            </span>
                                            <span>
                                                    {{-- <span class="save-price font-md color3 ml-15">26% Off</span>
                                            <span class="old-price font-md ml-15">$52</span> --}}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="short-desc mb-30">
                                        <p class="font-lg">
                                            Tags:
                                            <span>
                                                @php
                                                    $total_tag = count($product->product->tags);
                                                @endphp
                                                @foreach($product->product->tags as $key => $tag)
                                                    <a class="tag_link" target="_blank" href="{{route('frontend.category-product',['slug' => $tag->name, 'item' =>'tag'])}}">{{$tag->name}}</a>
                                                    @if($key + 1 < $total_tag), @endif
                                                @endforeach
                                            </span>
                                        </p>
                                    </div>
                                    <div class="attr-detail attr-size mb-30">
                                        <strong class="mr-10">Attributes </strong>
                                        @if($product->product->product_type == 2)
                                        @foreach (session()->get('item_details') as $key => $item)
                
                                            @if ($item['name'] != "Color")
                                                <div class="single_details_content d-md-flex">
                                                    <h5>{{$item['name']}}:</h5>
                                                    <input type="hidden" class="attr_value_name" name="attr_val_name[]" value="{{$item['value'][0]}}">
                                                    <input type="hidden" class="attr_value_id" name="attr_val_id[]" value="{{$item['id'][0]}}-{{$item['attr_id']}}">
                                                    <div class="size_btn">
                                                        @foreach ($item['value'] as $m => $value_name)
                                                            <a class="attr_val_name not_111 @if ($m === 0) selected_btn @endif" color="not" data-value-key="{{$item['attr_id']}}" data-value="{{ $item['id'][$m] }}">{{ $value_name }}</a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endif
                                    @if ($product->product->product_type == 2)
                                        <div class="single_details_content variant_image d-md-flex">
                                            <h5>{{__('common.image')}}:</h5>
                                            <div class="img_div_width">
                                                @foreach($product->skus as $sku)
                                                    @if ($sku->sku->variant_image)
                                                        <div class="sku_img_div">
                                                            <img src="{{showImage($sku->sku->variant_image)}}" alt="#" class="img-fluid p-1 var_img_source" title="{{ $sku->sku->sku }}"/>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                              
                                    </div>
                                    <div class="detail-extralink mb-50">
                                        <div class="detail-qty border radius">
                                            <a href="#" class="qty-down"><i class="fi-rs-angle-small-down"></i></a>
                                            <span class="qty-val">1</span>
                                            <a href="#" class="qty-up"><i class="fi-rs-angle-small-up"></i></a>
                                        </div>
                                        <div class="product-extra-link2">
                                            <a class="addToCartFromThumnail button button-add-to-cart" data-producttype="{{ @$product->product->product_type }}" data-seller={{ $product->user_id }} data-product-sku={{ @$product->skus->first()->id }}
                                                @if(@$product->hasDeal)
                                                data-base-price={{ selling_price(@$product->skus->first()->selling_price,@$product->hasDeal->discount_type,@$product->hasDeal->discount) }}
                                                @else
                                                  @if($product->hasDiscount == 'yes')
                                                  data-base-price={{ selling_price(@$product->skus->first()->selling_price,@$product->discount_type,@$product->discount) }}
                                                  @else
                                                  data-base-price={{ @$product->skus->first()->selling_price }}
                                                  @endif
                
                                                @endif
                                                data-shipping-method=0
                                                data-product-id={{ $product->id }}
                                                data-stock_manage="{{$product->stock_manage}}"
                                                data-stock="{{@$product->skus->first()->product_stock}}"
                                                data-min_qty="{{$product->product->minimum_order_qty}}"> <i class="fi-rs-shopping-cart"></i> </a>
                                           

                                                <a  class="add_to_wishlist {{$product->is_wishlist() == 1?'is_wishlist':''}}" id="wishlistbtn_{{$product->id}}" data-product_id="{{$product->id}}" data-seller_id="{{$product->user_id}}"> <i class="fi-rs-heart"></i> </a>
                                          
                                                <a href="" class="addToCompareFromThumnail action-btn small hover-up" data-producttype="{{ @$product->product->product_type }}" data-seller={{ $product->user_id }} data-product-sku={{ @$product->skus->first()->id }} data-product-id={{ $product->id }}> <i class="fi-rs-shuffle"></i> </a> 
                                           
                                        </div>
                                    </div>
                                    <div class="font-xs">
                                        <ul class="mr-50 float-start">
                                            <li class="mb-5">Type: <span class="text-brand">Organic</span></li>
                                            <li class="mb-5">Sku<span class="text-brand"> {{$product->skus->first()->sku->sku}}</span></li>
                                        </ul>
                                        <ul class="float-start">
                                            <li class="mb-5">Tags: <a href="#" rel="tag"></a>
                                                {{$product->skus->first()->sku->sku}}
                                            </li>
                                            <li>Categories:<span class="in-stock text-brand ml-5">
                                                @php
                                                $cates = count($product->product->categories);
                                            @endphp
                                            @foreach($product->product->categories as $key => $category)
                                                <span>{{$category->name}}</span>
                                                @if($key + 1 < $cates), @endif
                                            @endforeach    
                                            
                                            </span></li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- Detail Info -->
                            </div>
                        </div>
                        {{-- <div class="product-info">
                            <div class="tab-style3">
                                <ul class="nav nav-tabs text-uppercase">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="Description-tab" data-bs-toggle="tab" href="#Description">Description</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="Additional-info-tab" data-bs-toggle="tab" href="#Additional-info">Additional info</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="Vendor-info-tab" data-bs-toggle="tab" href="#Vendor-info">Vendor</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="Reviews-tab" data-bs-toggle="tab" href="#Reviews">Reviews (3)</a>
                                    </li>
                                </ul>
                                <div class="tab-content shop_info_tab entry-main-content">
                                    <div class="tab-pane fade show active" id="Description">
                                        <div class="">
                                            <p>Uninhibited carnally hired played in whimpered dear gorilla koala depending and much yikes off far quetzal goodness and from for grimaced goodness unaccountably and meadowlark near unblushingly crucial
                                                scallop tightly neurotic hungrily some and dear furiously this apart.</p>
                                            <p>Spluttered narrowly yikes left moth in yikes bowed this that grizzly much hello on spoon-fed that alas rethought much decently richly and wow against the frequent fluidly at formidable acceptably flapped
                                                besides and much circa far over the bucolically hey precarious goldfinch mastodon goodness gnashed a jellyfish and one however because.</p>
                                            <ul class="product-more-infor mt-30">
                                                <li><span>Type Of Packing</span> Bottle</li>
                                                <li><span>Color</span> Green, Pink, Powder Blue, Purple</li>
                                                <li><span>Quantity Per Case</span> 100ml</li>
                                                <li><span>Ethyl Alcohol</span> 70%</li>
                                                <li><span>Piece In One</span> Carton</li>
                                            </ul>
                                            <hr class="wp-block-separator is-style-dots" />
                                            <p>Laconic overheard dear woodchuck wow this outrageously taut beaver hey hello far meadowlark imitatively egregiously hugged that yikes minimally unanimous pouted flirtatiously as beaver beheld above forward
                                                energetic across this jeepers beneficently cockily less a the raucously that magic upheld far so the this where crud then below after jeez enchanting drunkenly more much wow callously irrespective
                                                limpet.</p>
                                            <h4 class="mt-30">Packaging & Delivery</h4>
                                            <hr class="wp-block-separator is-style-wide" />
                                            <p>Less lion goodness that euphemistically robin expeditiously bluebird smugly scratched far while thus cackled sheepishly rigid after due one assenting regarding censorious while occasional or this more
                                                crane went more as this less much amid overhung anathematic because much held one exuberantly sheep goodness so where rat wry well concomitantly.</p>
                                            <p>Scallop or far crud plain remarkably far by thus far iguana lewd precociously and and less rattlesnake contrary caustic wow this near alas and next and pled the yikes articulate about as less cackled
                                                dalmatian in much less well jeering for the thanks blindly sentimental whimpered less across objectively fanciful grimaced wildly some wow and rose jeepers outgrew lugubrious luridly irrationally
                                                attractively dachshund.</p>
                                            <h4 class="mt-30">Suggested Use</h4>
                                            <ul class="product-more-infor mt-30">
                                                <li>Refrigeration not necessary.</li>
                                                <li>Stir before serving</li>
                                            </ul>
                                            <h4 class="mt-30">Other Ingredients</h4>
                                            <ul class="product-more-infor mt-30">
                                                <li>Organic raw pecans, organic raw cashews.</li>
                                                <li>This butter was produced using a LTG (Low Temperature Grinding) process</li>
                                                <li>Made in machinery that processes tree nuts but does not process peanuts, gluten, dairy or soy</li>
                                            </ul>
                                            <h4 class="mt-30">Warnings</h4>
                                            <ul class="product-more-infor mt-30">
                                                <li>Oil separation occurs naturally. May contain pieces of shell.</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="Additional-info">
                                        <table class="font-md">
                                            <tbody>
                                                <tr class="stand-up">
                                                    <th>Stand Up</th>
                                                    <td>
                                                        <p>35″L x 24″W x 37-45″H(front to back wheel)</p>
                                                    </td>
                                                </tr>
                                                <tr class="folded-wo-wheels">
                                                    <th>Folded (w/o wheels)</th>
                                                    <td>
                                                        <p>32.5″L x 18.5″W x 16.5″H</p>
                                                    </td>
                                                </tr>
                                                <tr class="folded-w-wheels">
                                                    <th>Folded (w/ wheels)</th>
                                                    <td>
                                                        <p>32.5″L x 24″W x 18.5″H</p>
                                                    </td>
                                                </tr>
                                                <tr class="door-pass-through">
                                                    <th>Door Pass Through</th>
                                                    <td>
                                                        <p>24</p>
                                                    </td>
                                                </tr>
                                                <tr class="frame">
                                                    <th>Frame</th>
                                                    <td>
                                                        <p>Aluminum</p>
                                                    </td>
                                                </tr>
                                                <tr class="weight-wo-wheels">
                                                    <th>Weight (w/o wheels)</th>
                                                    <td>
                                                        <p>20 LBS</p>
                                                    </td>
                                                </tr>
                                                <tr class="weight-capacity">
                                                    <th>Weight Capacity</th>
                                                    <td>
                                                        <p>60 LBS</p>
                                                    </td>
                                                </tr>
                                                <tr class="width">
                                                    <th>Width</th>
                                                    <td>
                                                        <p>24″</p>
                                                    </td>
                                                </tr>
                                                <tr class="handle-height-ground-to-handle">
                                                    <th>Handle height (ground to handle)</th>
                                                    <td>
                                                        <p>37-45″</p>
                                                    </td>
                                                </tr>
                                                <tr class="wheels">
                                                    <th>Wheels</th>
                                                    <td>
                                                        <p>12″ air / wide track slick tread</p>
                                                    </td>
                                                </tr>
                                                <tr class="seat-back-height">
                                                    <th>Seat back height</th>
                                                    <td>
                                                        <p>21.5″</p>
                                                    </td>
                                                </tr>
                                                <tr class="head-room-inside-canopy">
                                                    <th>Head room (inside canopy)</th>
                                                    <td>
                                                        <p>25″</p>
                                                    </td>
                                                </tr>
                                                <tr class="pa_color">
                                                    <th>Color</th>
                                                    <td>
                                                        <p>Black, Blue, Red, White</p>
                                                    </td>
                                                </tr>
                                                <tr class="pa_size">
                                                    <th>Size</th>
                                                    <td>
                                                        <p>M, S</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="tab-pane fade" id="Vendor-info">
                                        <div class="vendor-logo d-flex mb-30">
                                            <img src="assets/imgs/vendor/vendor-18.svg" alt="" />
                                            <div class="vendor-name ml-15">
                                                <h6>
                                                    <a href="vendor-details-2.html">Noodles Co.</a>
                                                </h6>
                                                <div class="product-rate-cover text-end">
                                                    <div class="product-rate d-inline-block">
                                                        <div class="product-rating" style="width: 90%"></div>
                                                    </div>
                                                    <span class="font-small ml-5 text-muted"> (32 reviews)</span>
                                                </div>
                                            </div>
                                        </div>
                                        <ul class="contact-infor mb-50">
                                            <li><img src="assets/imgs/theme/icons/icon-location.svg" alt="" /><strong>Address: </strong> <span>5171 W Campbell Ave undefined Kent, Utah 53127 United States</span></li>
                                            <li><img src="assets/imgs/theme/icons/icon-contact.svg" alt="" /><strong>Contact Seller:</strong><span>(+91) - 540-025-553</span></li>
                                        </ul>
                                        <div class="d-flex mb-55">
                                            <div class="mr-30">
                                                <p class="text-brand font-xs">Rating</p>
                                                <h4 class="mb-0">92%</h4>
                                            </div>
                                            <div class="mr-30">
                                                <p class="text-brand font-xs">Ship on time</p>
                                                <h4 class="mb-0">100%</h4>
                                            </div>
                                            <div>
                                                <p class="text-brand font-xs">Chat response</p>
                                                <h4 class="mb-0">89%</h4>
                                            </div>
                                        </div>
                                        <p>
                                            Noodles & Company is an American fast-casual restaurant that offers international and American noodle dishes and pasta in addition to soups and salads. Noodles & Company was founded in 1995 by Aaron Kennedy and is headquartered in Broomfield, Colorado.
                                            The company went public in 2013 and recorded a $457 million revenue in 2017.In late 2018, there were 460 Noodles & Company locations across 29 states and Washington, D.C.
                                        </p>
                                    </div>
                                    <div class="tab-pane fade" id="Reviews">
                                        <!--Comments-->
                                        <div class="comments-area">
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <h4 class="mb-30">Customer questions & answers</h4>
                                                    <div class="comment-list">
                                                        <div class="single-comment justify-content-between d-flex mb-30">
                                                            <div class="user justify-content-between d-flex">
                                                                <div class="thumb text-center">
                                                                    <img src="assets/imgs/blog/author-2.png" alt="" />
                                                                    <a href="#" class="font-heading text-brand">Sienna</a>
                                                                </div>
                                                                <div class="desc">
                                                                    <div class="d-flex justify-content-between mb-10">
                                                                        <div class="d-flex align-items-center">
                                                                            <span class="font-xs text-muted">December 4, 2021 at 3:12 pm </span>
                                                                        </div>
                                                                        <div class="product-rate d-inline-block">
                                                                            <div class="product-rating" style="width: 100%"></div>
                                                                        </div>
                                                                    </div>
                                                                    <p class="mb-10">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus, suscipit exercitationem accusantium obcaecati quos voluptate nesciunt facilis itaque modi commodi dignissimos
                                                                        sequi repudiandae minus ab deleniti totam officia id incidunt? <a href="#" class="reply">Reply</a></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="single-comment justify-content-between d-flex mb-30 ml-30">
                                                            <div class="user justify-content-between d-flex">
                                                                <div class="thumb text-center">
                                                                    <img src="assets/imgs/blog/author-3.png" alt="" />
                                                                    <a href="#" class="font-heading text-brand">Brenna</a>
                                                                </div>
                                                                <div class="desc">
                                                                    <div class="d-flex justify-content-between mb-10">
                                                                        <div class="d-flex align-items-center">
                                                                            <span class="font-xs text-muted">December 4, 2021 at 3:12 pm </span>
                                                                        </div>
                                                                        <div class="product-rate d-inline-block">
                                                                            <div class="product-rating" style="width: 80%"></div>
                                                                        </div>
                                                                    </div>
                                                                    <p class="mb-10">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus, suscipit exercitationem accusantium obcaecati quos voluptate nesciunt facilis itaque modi commodi dignissimos
                                                                        sequi repudiandae minus ab deleniti totam officia id incidunt? <a href="#" class="reply">Reply</a></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="single-comment justify-content-between d-flex">
                                                            <div class="user justify-content-between d-flex">
                                                                <div class="thumb text-center">
                                                                    <img src="assets/imgs/blog/author-4.png" alt="" />
                                                                    <a href="#" class="font-heading text-brand">Gemma</a>
                                                                </div>
                                                                <div class="desc">
                                                                    <div class="d-flex justify-content-between mb-10">
                                                                        <div class="d-flex align-items-center">
                                                                            <span class="font-xs text-muted">December 4, 2021 at 3:12 pm </span>
                                                                        </div>
                                                                        <div class="product-rate d-inline-block">
                                                                            <div class="product-rating" style="width: 80%"></div>
                                                                        </div>
                                                                    </div>
                                                                    <p class="mb-10">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus, suscipit exercitationem accusantium obcaecati quos voluptate nesciunt facilis itaque modi commodi dignissimos
                                                                        sequi repudiandae minus ab deleniti totam officia id incidunt? <a href="#" class="reply">Reply</a></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <h4 class="mb-30">Customer reviews</h4>
                                                    <div class="d-flex mb-30">
                                                        <div class="product-rate d-inline-block mr-15">
                                                            <div class="product-rating" style="width: 90%"></div>
                                                        </div>
                                                        <h6>4.8 out of 5</h6>
                                                    </div>
                                                    <div class="progress">
                                                        <span>5 star</span>
                                                        <div class="progress-bar" role="progressbar" style="width: 50%" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">50%</div>
                                                    </div>
                                                    <div class="progress">
                                                        <span>4 star</span>
                                                        <div class="progress-bar" role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%</div>
                                                    </div>
                                                    <div class="progress">
                                                        <span>3 star</span>
                                                        <div class="progress-bar" role="progressbar" style="width: 45%" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">45%</div>
                                                    </div>
                                                    <div class="progress">
                                                        <span>2 star</span>
                                                        <div class="progress-bar" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100">65%</div>
                                                    </div>
                                                    <div class="progress mb-30">
                                                        <span>1 star</span>
                                                        <div class="progress-bar" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">85%</div>
                                                    </div>
                                                    <a href="#" class="font-xs text-muted">How are ratings calculated?</a>
                                                </div>
                                            </div>
                                        </div>
                                        <!--comment form-->
                                        <div class="comment-form">
                                            <h4 class="mb-15">Add a review</h4>
                                            <div class="product-rate d-inline-block mb-30"></div>
                                            <div class="row">
                                                <div class="col-lg-8 col-md-12">
                                                    <form class="form-contact comment_form" action="#" id="commentForm">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <textarea class="form-control w-100" name="comment" id="comment" cols="30" rows="9" placeholder="Write Comment"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <input class="form-control" name="name" id="name" type="text" placeholder="Name" />
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <input class="form-control" name="email" id="email" type="email" placeholder="Email" />
                                                                </div>
                                                            </div>
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <input class="form-control" name="website" id="website" type="text" placeholder="Website" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group">
                                                            <button type="submit" class="button button-contactForm">Submit Review</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="product-info">
                            <div class="tab-style3">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="Description-tab" data-toggle="tab" href="#Description" role="tab" aria-controls="Description" aria-selected="true">
                                        {{__('common.description')}}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="Specifications-tab" data-toggle="tab" href="#specifications" role="tab" aria-controls="Specifications" aria-selected="false">
                                        {{__('product.specifications')}}
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="Refund-tab" data-toggle="tab" href="#refund" role="tab" aria-controls="Refund" aria-selected="false">
                                       Refunds
                                    </a>
                                </li>
                                @if(isModuleActive('MultiVendor') && $product->seller->role->type == 'seller')
                                <li class="nav-item">
                                    <a class="nav-link" id="Seller-tab" data-toggle="tab" href="#Seller" role="tab" aria-controls="Seller" aria-selected="false">
                                        {{__('defaultTheme.seller_info')}}
                                    </a>
                                </li>
                                @endif
                                <li class="nav-item">
                                    <a class="nav-link" id="Reviews-tab" data-toggle="tab" href="#Reviews" role="tab" aria-controls="Reviews" aria-selected="false">
                                        {{__('defaultTheme.reviews')}}
                                    </a>
                                </li>
                                @if ($product->product->video_link)
        
                                <li class="nav-item">
                                    <a class="nav-link" id="Video-tab" data-toggle="tab" href="#Video" role="tab" aria-controls="Video" aria-selected="false">
                                        {{__('defaultTheme.video')}}
                                    </a>
                                </li>
                                @endif
                            </ul>
                            <div class="tab-content" style="padding: 20px!important">
                                <div class="tab-pane fade show active" id="Description" role="tabpanel" aria-labelledby="Description-tab">
        
                                  <div class="item_description">
                                        <h4>{{__('defaultTheme.product_description')}}</h4>
                                        @php
                                            echo $product->product->description;
                                        @endphp
                                    </div>
        
                                </div>
                                <div class="tab-pane fade" id="specifications" role="tabpanel" aria-labelledby="Specifications-tab">
                                    <div class="product_details">
        
                                        <h4>{{__('defaultTheme.product_specifications')}}</h4>
                                        <br>
                                        <div class="">
        
                                            <table class="table table-striped">
                                                <tr>
                                                    <td>{{ __('common.brand') }}</td>
                                                    <td>{{$product->product->brand->name}}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('common.model_number') }}</td>
                                                    <td>{{$product->product->model_number}}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('common.availability') }}</td>
                                                    <td>  @if ($product->stock_manage == 1 && $product->skus->first()->product_stock >= $product->product->minimum_order_qty)
                                                       {{ __('common.in_stock') }}
                                                    @elseif($product->stock_manage == 0)
                                                       {{ __('common.in_stock') }}
                                                    @else
                                                        <button type="button" disabled class="btn_1">{{__('defaultTheme.out_of_stock')}}</button>
                                                    @endif</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('common.product') }} {{ __('product.sku') }}</td>
                                                    <td>
                                                        @foreach ($product->product->skus as $sku)
                                                        {{$sku->sku}} &nbsp; &nbsp;
                                                        @endforeach
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('common.minimum_order_quantity') }}</td>
                                                    <td>{{$product->product->minimum_order_qty}}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('common.maximum_order_quantity') }}</td>
                                                    <td>{{$product->product->max_order_qty}}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('common.listed_date') }}</td>
                                                    <td>{{date(app('general_setting')->dateFormat->format, strtotime($product->product->created_at))}}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        @php
                                            echo $product->product->specification;
                                        @endphp
                                    </div>
        
                                </div>
                                @if(isModuleActive('MultiVendor') && $product->seller->role->type == 'seller')
                                <div class="tab-pane fade" id="Seller" role="tabpanel" aria-labelledby="Seller-tab">
                                    <div class="product_details">
                                        @php echo $product->seller->sellerAccount->about_seller; @endphp
        
                                    </div>
                                </div>
                                @endif
        
                                <div class="tab-pane fade" id="refund"  role="tabpanel" aria-labelledby="Refund-tab">
                                    <div class="product_details">
                                         <h4>Refunds</h4>
                                        <br>
                                        <div class="">
        
                                            <table class="table table-striped">
                                                <tr>
                                                    <td>Is it refundable?</td>
                                                    <td>Yes</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
        
                                <div class="tab-pane fade" id="Reviews" role="tabpanel" aria-labelledby="Reviews-tab">
                                    @include(theme('partials._product_review_with_paginate'),['reviews' => @$product->ActiveReviewsWithPaginate])
        
                                </div>
                                @if ($product->product->video_link)
                                <div class="tab-pane fade" id="Video" role="tabpanel" aria-labelledby="Video-tab">
                                    <div class="product_details">
                                        @if ($product->product->video_provider == 'youtube')
                                        @php
                                            $link = str_replace('watch?v=','embed/',$product->product->video_link);
                                        @endphp
                                        <iframe width="560" height="315" src="{{ $link }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                      @endif
                                      @if ($product->product->video_provider == 'daily_motion')
                                      @php
                                            $link = str_replace('https://dai.ly/','https://www.dailymotion.com/embed/video/',$product->product->video_link);
                                        @endphp
        
                                      <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;"> <iframe style="width:100%;height:100%;position:absolute;left:0px;top:0px;overflow:hidden" frameborder="0" type="text/html"
                                        src="{{$link}}" width="100%" height="100%" allowfullscreen allow="autoplay"> </iframe> </div>
        
                                      @endif
                                    </div>
                                </div>
                                @endif
                            </div>
                            </div>
                        </div>
                        <div class="row mt-60">
                            <div class="col-12">
                                <h2 class="section-title style-1 mb-30">Related products</h2>
                            </div>
                            <div class="col-12">
                                <div class="row related-products">

                                    {{-- related products starts --}}


                                    {{-- ends --}}
                                    @if ($product->related_sales->count() > 0)
                                    @foreach ($product->related_sales as $key => $related_sale)
                                    @foreach ($related_sale->related_seller_products->take(2) as $key => $related_seller_product)
                                    <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                        <div class="product-cart-wrap hover-up">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <a href="shop-product-right.html" tabindex="0">
                                                        <img src="
                                                        @if($related_seller_product->thum_img)
                                                            {{showImage(@$related_seller_product->thum_img)}}
                                                        @else
                                                            {{showImage(@$related_seller_product->product->thumbnail_image_source)}}
                                                        @endif
                                                    " alt="#" class="img-fluid var_img_show" />
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn small hover-up" data-bs-toggle="modal" data-bs-target="#quickViewModal"><i class="fi-rs-search"></i></a>
                                                    <a aria-label="Add To Wishlist" class="action-btn small hover-up" href="shop-wishlist.html" tabindex="0"><i class="fi-rs-heart"></i></a>
                                                    <a aria-label="Compare" class="action-btn small hover-up" href="shop-compare.html" tabindex="0"><i class="fi-rs-shuffle"></i></a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <span class="hot">Hot</span>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                               
                                                <h2> <a href="{{singleProductURL($related_seller_product->seller->slug, $related_seller_product->slug)}}" target="_blank">{{ @$related_seller_product->product_name?@$related_seller_product->product_name:@$related_seller_product->product->product_name }}</a></h2>
                                                <div class="rating-result" title="90%">
                                                    <span> </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>
                                                        @if(@$related_seller_product->hasDeal)
                                                        @if (@$related_seller_product->product->product_type == 1)
                                                            {{single_price(selling_price(@$related_seller_product->skus->first()->selling_price,@$related_seller_product->hasDeal->discount_type,@$related_seller_product->hasDeal->discount))}}
                                                        @else
                                                            @if (selling_price(@$related_seller_product->skus->min('selling_price'),@$related_seller_product->hasDeal->discount_type,@$related_seller_product->hasDeal->discount) === selling_price(@$related_seller_product->skus->max('selling_price'),@$related_seller_product->hasDeal->discount_type,@$related_seller_product->hasDeal->discount))
                                                                {{single_price(selling_price(@$related_seller_product->skus->min('selling_price'),@$related_seller_product->hasDeal->discount_type,@$related_seller_product->hasDeal->discount))}}
                                                            @else
                                                                {{single_price(selling_price(@$related_seller_product->skus->min('selling_price'),@$related_seller_product->hasDeal->discount_type,@$related_seller_product->hasDeal->discount))}} - {{single_price(selling_price(@$related_seller_product->skus->max('selling_price'),@$related_seller_product->hasDeal->discount_type,@$related_seller_product->hasDeal->discount))}}
                                                            @endif
                                                        @endif
                                                    @else
        
                                                        @if ($related_seller_product->product->product_type == 1)
                                                            @if(@$related_seller_product->hasDiscount == 'yes')
                                                                {{single_price(selling_price(@$related_seller_product->skus->first()->selling_price,@$related_seller_product->discount_type,@$related_seller_product->discount))}}
                                                            @else
                                                                {{single_price(@$related_seller_product->skus->first()->selling_price)}}
                                                            @endif
                                                        @else
                                                            @if(@$related_seller_product->hasDiscount == 'yes')
                                                                @if (selling_price(@$related_seller_product->skus->min('selling_price'),$related_seller_product->discount_type,$related_seller_product->discount) === selling_price(@$related_seller_product->skus->max('selling_price'),$related_seller_product->discount_type,$related_seller_product->discount))
                                                                    {{single_price(selling_price(@$up_seller_product->skus->min('selling_price'),$up_seller_product->discount_type,$up_seller_product->discount))}}
                                                                @else
                                                                    {{single_price(selling_price(@$related_seller_product->skus->min('selling_price'),$related_seller_product->discount_type,$related_seller_product->discount))}} - {{single_price(selling_price(@$related_seller_product->skus->max('selling_price'),$related_seller_product->discount_type,$related_seller_product->discount))}}
                                                                @endif
                                                            @else
                                                                @if(@$related_seller_product->skus->min('selling_price') === @$related_seller_product->skus->max('selling_price'))
                                                                    {{single_price(@$related_seller_product->skus->min('selling_price'))}}
                                                                @else
                                                                    {{single_price(@$related_seller_product->skus->min('selling_price'))}} - {{single_price(@$related_seller_product->skus->max('selling_price'))}}
                                                                @endif
                                                            @endif
                                                        @endif
                                                    @endif    
                                                    
                                                    </span>
                                                   
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @endforeach
                                    @endif
                               
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 primary-sidebar sticky-sidebar mt-30">
                    <div class="sidebar-widget widget-category-2 mb-30">
                        <h5 class="section-title style-1 mb-30">Category</h5>
                        <ul>
                            @php
                            $feature_categories = $widgets->where('section_name','feature_categories')->first();
                           
                            // dd($feature_categories);
                            @endphp
                             

                              
                             @foreach($feature_categories->getCategoryByQuery() as $key => $category)
                             <li>
                             
                                <a href="{{route('frontend.category-product',['slug' => $category->slug, 'item' =>'category'])}}"><i class="{{$category->icon}}" style="    max-width: 30px;
                                    margin-right: 15px;"></i>{{$category->name}}</a>
                            </li>
                            @endforeach

                           
                          
                        </ul>
                    </div>
                    <!-- Fillter By Price -->
                    <div class="sidebar-widget price_range range mb-30">
                        <h5 class="section-title style-1 mb-30">Fill by price</h5>
                        <div class="price-filter">
                            <div class="price-filter-inner">
                                <div id="slider-range"></div>
                                <div class="price_slider_amount">
                                    <div class="label-input"><span>Range:</span><input type="text" id="amount" name="price" placeholder="Add Your Price" /></div>
                                </div>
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
                        <a href="shop-grid-right.html" class="btn btn-sm btn-default"><i class="fi-rs-filter mr-5"></i> Fillter</a>
                    </div>
                    <!-- Product sidebar Widget -->
                    <div class="sidebar-widget product-sidebar mb-30 p-30 bg-grey border-radius-10">
                        <h5 class="section-title style-1 mb-30">New products</h5>
                        @foreach ($latest_products as $product)
                        <div class="single-post clearfix">
                            <div class="image">
                                <img class="default-img"  @if ($product->thum_img != null) src="{{showImage($product->thum_img)}}" @else src="{{showImage($product->thumbnail_image_source)}}" @endif alt="" />
                            </div>
                            <div class="content pt-10">
                                <h5>
                                    <a href="{{singleProductURL($product->slug)}}">@if ($product->product_name) {{ \Illuminate\Support\Str::limit(@$product->product_name, 22, $end='...') }} @else {{ \Illuminate\Support\Str::limit(@$product->product->product_name, 22, $end='...') }} @endif</a>
                                </h5>
                                <p class="price mb-0 mt-5"> {{$product->min_sell_price}}</p>
                                <div class="product-rate">
                                    <div class="product-rating" style="width: 90%"></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                      
                    </div>
                    <div class="banner-img wow fadeIn mb-lg-0 animated d-lg-block d-none">
                        <img src="assets/imgs/banner/banner-11.png" alt="" />
                        <div class="banner-text">
                            <span>Oganic</span>
                            <h4>
                                Save 17% <br /> on <span class="text-brand">Oganic</span><br /> Juice
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


@push('custom-scripts')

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
                        toastr.warning("{{__('defaultTheme.out_of_stock')}}");
                        $("."+className).prop("disabled", false);
                    }
                    
                }
                else {
                    $('#pre-loader').show();
                    $.post('{{ route('frontend.item.show_in_modal') }}', {_token:'{{ csrf_token() }}', product_id:$(this).attr('data-product-id')}, function(data){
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
                    toastr.warning("{{__('defaultTheme.please_login_first')}}","{{__('common.warning')}}");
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
        $('#add_to_cart_btn').html("{{__('defaultTheme.adding')}}");
        var formData = new FormData();
        formData.append('_token', "{{ csrf_token() }}");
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
                    $('#add_to_cart_btn').html("{{__('defaultTheme.add_to_cart')}}");
                }else{
                    console.log(response);
                    toastr.success("{{__('defaultTheme.product_successfully_added_to_cart')}}", "{{__('common.success')}}");
                    if (window.location.pathname.split( '/' ) == ",my-wishlist") {
                        location.reload();
                    }
                    $('#add_to_cart_btn').prop('disabled',false);
                    $('#add_to_cart_btn').html("{{__('defaultTheme.add_to_cart')}}");

                    $('#cart_inner').empty();
                    $('#cart_inner').html(response);
                    if ($(".add-product-to-cart-using-modal").length){
                        $('.add_to_cart_modal').modal('hide');
                    }
                    $('#pre-loader').hide();
                }
            },
            error: function (response) {
                toastr.error("{{__('defaultTheme.product_not_added')}}","{{__('common.error')}}");
                $('#add_to_cart_btn').prop('disabled',false);
                $('#add_to_cart_btn').html("{{__('defaultTheme.add_to_cart')}}");
                $('#pre-loader').hide();
            }
        });
    }

    function cartProductDelete(id,p_id,btn_id){
        $('#pre-loader').show();
        $(btn_id).prop("disabled", true);
        var formData = new FormData();
        formData.append('_token', "{{ csrf_token() }}");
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
                toastr.success("{{__('defaultTheme.product_successfully_deleted_from_cart')}}", "{{__('common.success')}}");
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
        formData.append('_token', "{{ csrf_token() }}");
        $.ajax({
            url: base_url + "/cart/delete-all",
            type: "POST",
            cache: false,
            contentType: false,
            processData: false,
            data: formData,
            success: function (response) {
                toastr.success("{{__('defaultTheme.product_successfully_deleted_from_cart')}}", "{{__('common.success')}}");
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
                                    toastr.warning('{{__("defaultTheme.maximum_quantity_limit_is")}}'+maximum_order_qty+'.', '{{__("common.warning")}}');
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
                                    toastr.warning('{{__("defaultTheme.minimum_quantity_Limit_is")}}'+minimum_order_qty+'.', '{{__("common.warning")}}')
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
                        toastr.error("{{__('defaultTheme.no_more_stock')}}", "{{__('common.error')}}");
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
                                toastr.warning('{{__("defaultTheme.maximum_quantity_limit_is")}}'+maximum_order_qty+'.', '{{__("common.warning")}}')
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
                                toastr.warning('{{__("defaultTheme.minimum_quantity_Limit_is")}}'+minimum_order_qty+'.', '{{__("common.warning")}}')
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
                $.post('{{ route('seller.get_seller_product_sku_wise_price') }}', {_token:'{{ csrf_token() }}', id:id, product_id:product_id, user_id:user_id}, function(data){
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
                                <button type="button" id="add_to_cart_btn" class="btn_1">{{__('defaultTheme.add_to_cart')}}</button>
                            `);
                        }
                        else if(data.data.product.stock_manage == 0){
                            $('#add_to_cart_div').html(`
                                <button type="button" id="add_to_cart_btn" class="btn_1">{{__('defaultTheme.add_to_cart')}}</button>
                            `);
                        }
                        else{
                            $('#add_to_cart_div').html(`
                                <button type="button" disabled class="btn_1">{{__('defaultTheme.out_of_stock')}}</button>
                            `);
                            toastr.warning("{{__('defaultTheme.out_of_stock')}}");
                        }
                    }else {
                        toastr.error("{{__('defaultTheme.no_stock_found_for_this_seller')}}", "{{__('common.error')}}");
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
                    $.post('{{ route('frontend.item.show_in_modal') }}', {_token:'{{ csrf_token() }}', product_id:$(this).attr('data-product-id')}, function(data){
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
                    toastr.warning("{{__('defaultTheme.please_login_first')}}","{{__('common.warning')}}");
                }
            });

               
        function addToCompare(product_sku_id, product_type, type){
        if(product_sku_id && type){
            $('#pre-loader').show();
            let data = {
                '_token' : '{{ csrf_token() }}',
                'product_sku_id' : product_sku_id,
                'data_type' : type,
                'product_type' : product_type
            }

            $.post("{{route('frontend.compare.store')}}", data, function(response){
                if(response.msg == 'done'){
                    toastr.success("{{__('defaultTheme.product_added_to_compare_list_successfully')}}","{{__('common.success')}}")
                    $("#theme_modal").modal('hide');
                    $('.compare_count').text(response.totalItems);
                }else{
                    toastr.error("{{__('defaultTheme.not_added')}}","{{__('common.error')}}")

                }
                $('#pre-loader').hide();
            });
        }
         }

           // add to wishlist
    function addToWishlist(seller_product_id, seller_id, type) {
        $('#wishlist_btn').addClass('wishlist_disabled');
        $('#wishlist_btn').html("{{__('defaultTheme.adding')}}");
        $('#pre-loader').show();

        $.post('{{ route('frontend.wishlist.store') }}', {_token:'{{ csrf_token() }}', seller_product_id:seller_product_id, seller_id:seller_id, type: type}, function(data){
            if(data == 1){
                toastr.success("{{__('defaultTheme.successfully_added_to_wishlist')}}","{{__('common.success')}}");
                $('#wishlist_btn').removeClass('wishlist_disabled');
                $('#wishlist_btn').html("{{__('defaultTheme.add_to_wishlist')}}");
            }else if(data == 3){
                toastr.warning("{{__('defaultTheme.product_already_in_wishList')}}","{{__('defaultTheme.thanks')}}");
                $('#wishlist_btn').removeClass('wishlist_disabled');
                $('#wishlist_btn').html("{{__('defaultTheme.add_to_wishlist')}}");
            }
            else{
                toastr.error("{{__('common.error_message')}}","{{__('common.error')}}");
                $('#wishlist_btn').removeClass('wishlist_disabled');
                $('#wishlist_btn').html("{{__('defaultTheme.add_to_wishlist')}}");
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






@endpush