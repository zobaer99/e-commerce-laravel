@php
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

@endphp
<a href="javascript:void(0);" class="cart_menu_item">
    <i class="ti-bag"><span>{{$items}}</span></i> {{ __('common.cart') }}</a>
<div class="cart_iner cart_for_inner">
    {{-- {{dump($carts)}} --}}
    <div class="all_product_cart_submenu">
    @php
    $subtotal = 0;
    
    
    @endphp

    @foreach ($carts as $key => $cart)
   
        @php
            $subtotal += $cart->price * $cart->qty;
        @endphp
       <ul>
        <li>
            <div class="shopping-cart-img">
                <a href="shop-product-right.html"><img alt="Nest" src=" @if(@$cart->product->product->product->product_type == 1)
                    {{asset(asset_path(@$cart->product->product->product->thumbnail_image_source))}}
                @else
                    {{asset(asset_path(@$cart->product->sku->variant_image?@$cart->product->sku->variant_image:@$cart->product->product->product->thumbnail_image_source))}}
                @endif" /></a>
            </div>
            @if($cart->product->product->product->product_type == 2)
            <p>
                @php
                    $countCombinatiion = count(@$cart->product->product_variations);
                @endphp
                @foreach($cart->product->product_variations as $key => $combination)
                    @if($combination->attribute->name == 'Color')
                    {{$combination->attribute->name}}: {{$combination->attribute_value->color->name}}
                    @else
                    {{$combination->attribute->name}}: {{$combination->attribute_value->value}}
                    @endif

                    @if($countCombinatiion > $key +1)
                    ,
                    @endif
                @endforeach


            </p>
        @endif
            <div class="shopping-cart-title">
                <h4><a href="shop-product-right.html">{{$cart->product->product->product_name}}</a></h4>
                <h4><span>{{$cart->qty}} × </span>{{single_price($cart->price)}}</h4>
            </div>
            <div class="shopping-cart-delete">
                <a href="#"><i class="fi-rs-cross-small"></i></a>
            </div>
        </li>
       
    </ul>
    @endforeach

</div>



<div class="shopping-cart-footer">
    <div class="shopping-cart-total">
        <h4>Total <span>{{ single_price($subtotal) }}</span></h4>
    </div>
    <div class="shopping-cart-button">
        <a href="{{ route('frontend.cart') }}" class="outline">View cart</a>
        <a href="shop-checkout.html">Continue shopping</a>
    </div>
</div>


    {{-- <div class="total_price d-flex align-items-center justify-content-between">
        <p>{{ __('common.subtotal') }}</p>
        <span>{{ single_price($subtotal) }}</span>
    </div>
    <a href="{{ route('frontend.shopping_from_recent_viewed') }}" class="btn_2">{{ __('defaultTheme.continue_shopping') }}</a>
    <a href="{{ route('frontend.cart') }}" class="btn_1">{{ __('defaultTheme.view_shopping_cart') }}</a> --}}

</div>






  {{-- <ul>
                                        <li>
                                            <div class="shopping-cart-img">
                                                <a href="shop-product-right.html"><img alt="Nest" src="{{asset(asset_path(@$cart->giftCard->thumbnail_image))}}" /></a>
                                            </div>
                                            <div class="shopping-cart-title">
                                                <h4><a href="shop-product-right.html">Daisy Casual Bag</a></h4>
                                                <h4><span>{{$cart->qty}} × </span>{{single_price($cart->price)}}</h4>
                                            </div>
                                            <div class="shopping-cart-delete">
                                                <a href="#"><i class="fi-rs-cross-small"></i></a>
                                            </div>
                                        </li>
                                       
                                    </ul>
                                    <div class="shopping-cart-footer">
                                        <div class="shopping-cart-total">
                                            <h4>Total <span>$4000.00</span></h4>
                                        </div>
                                        <div class="shopping-cart-button">
                                            <a href="shop-cart.html" class="outline">View cart</a>
                                            <a href="shop-checkout.html">Checkout</a>
                                        </div>
                                    </div> --}}