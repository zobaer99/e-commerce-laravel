


@php
$all_select_count = 0;
$subtotal = 0;
$discount = 0;
$actual_price = 0;
$shipping_cost = 0;
$sellect_seller = 0;
$selected_product_check  = 0;

foreach ($cartData as $key => $items) {
    $all_select_count += count($items);
    $sellect_seller  = $key;
    $p = 0;
    foreach ($items as $key => $data) {
        if ($data->is_select == 1) {
            $all_select_count = $all_select_count - 1;
            $selected_product_check ++;
            $p = 1;
        }
    }
    if($p == 1){
        $shipping_cost += 20;

    }
}
@endphp

<main class="main">
<div class="row">
@if(count($cartData) > 0)
<div class="col-lg-8">
<form id="cart_form " style="margin: 20px">
    @csrf
    {{-- firstpart --}}
    @if(!isModuleActive('MultiVendor'))
        <div class="table-responsive shopping-summery">
            <table class="table table-wishlist">
                <thead>
                    <tr class="main-heading">
                        <th class="custome-checkbox start pl-30">
                            <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox11" value="">
                            <label class="form-check-label" for="exampleCheckbox11"></label>
                        </th>
                        <th scope="col" colspan="2">Product</th>
                        <th scope="col">Unit Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Subtotal</th>
                        <th scope="col" class="end">Remove</th>
                    </tr>
                </thead>
               
                <tbody>
                    @foreach($cartData as $admin_id => $items)
                    @foreach($items as $key => $cart)
                    {{-- {{dump($cart)}} --}}
                    @if($cart->is_select == 1)
                    <tr class="pt-30">
                        @if($cart->is_select == 1)
                        @php
                            $subtotal += $cart->product->selling_price * $cart->qty;
                        @endphp
                        @endif

                        <td class="custome-checkbox pl-30">
                            <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox1" value="">
                            <label class="form-check-label" for="exampleCheckbox1"></label>
                        </td>
                        <td class="image product-thumbnail pt-40"><img src=" @if(@$cart->product->product->product->product_type == 1)
                            {{asset(asset_path(@$cart->product->product->product->thumbnail_image_source))}}
                            @else
                            {{asset(asset_path(@$cart->product->sku->variant_image?@$cart->product->sku->variant_image:@$cart->product->product->product->thumbnail_image_source))}}
                            @endif" alt="#"></td>
                        <td class="product-des product-name">
                            <h6 class="mb-5">
                                <a class="product-name mb-10 text-heading" href="{{singleProductURL(@$cart->seller->slug, @$cart->product->product->slug)}}">{{ \Illuminate\Support\Str::limit(@$cart->product->product->product_name, 30, $end='...') }}</a>
                                
                            </h6>
                            <div class="product-rate-cover">
                                <div class="product-rate d-inline-block">
                                    <div class="product-rating" style="width:90%">
                                    </div>
                                </div>
                                <span class="font-small ml-5 text-muted"> (4.0)</span>
                            </div>
                        </td>
                        <td class="price" data-title="Price">
                            @if($cart->product->product->hasDeal)
                            @if($cart->product->product->hasDeal->discount > 0)
                                @if($cart->product->product->hasDeal->discount_type == 0)
                                    <span class="prise_offer">-{{$cart->product->product->hasDeal->discount}}%</span>
                                    <span class="prise">{{single_price($cart->product->selling_price)}}</span>
                                @else
                                    <span class="prise_offer">-{{single_price($cart->product->product->hasDeal->discount)}}</span>
                                    <span class="prise">{{single_price($cart->product->selling_price)}}</span>
                                @endif
                            @else
                                <span class="prise_main">{{single_price($cart->product->selling_price)}}</span>
                            @endif
                        @else
                            @if(@$cart->product->product->hasDiscount == 'yes')
                                @if($cart->product->product->discount_type == 0)
                                    <span class="prise_offer">-{{$cart->product->product->discount}}%</span>
                                    <span class="prise">{{single_price($cart->product->selling_price)}}</span>
                                @else
                                    <span class="prise_offer">-{{single_price($cart->product->product->discount)}}</span>
                                    <span class="prise">{{single_price($cart->product->selling_price)}}</span>
                                @endif
                            @else
                                <span class="prise_main">{{single_price($cart->product->selling_price)}}</span>
                            @endif

                        @endif
                        </td>
                        <td class="product_count" data-title="Stock">
                            <div class="text-center detail-info detail-qty" style="text-align: center;">
                                <input type="text" name="qty[]" id="qty_{{$cart->id}}" class="qty" style="border:none;margin: 0 6px 15px 0;
                                background: #fff;
                                font-size: 16px;
                                font-weight: 700;
                                border: 2px solid #3BB77E !important;
                                color: #3BB77E;
                                width:10rem;
                                border-radius: 5px;
                                max-width: 90px;" maxlength="12" value="{{$cart->qty}}" class="input-text qty" readonly/>
                                <input type="hidden" value="{{$cart->id}}" name="cart_id[]">
                                <input type="hidden" id="maximum_qty_{{$cart->id}}" value="{{$cart->product->product->product->max_order_qty}}">
                                <input type="hidden" id="minimum_qty_{{$cart->id}}" value="{{$cart->product->product->product->minimum_order_qty}}">
                                {{-- <div class="button-container"> --}}
                                    <button class="cart-qty-plus change_qty" style="position: absolute;
                                    right: -26px;
                                    top: 14px;
                                    border: none;
                                    background: none" data-qty_id="#qty_{{$cart->id}}" data-change_amount="1" data-maximum_qty="#maximum_qty_{{$cart->id}}"
                                         data-minimum_qty="#minimum_qty_{{$cart->id}}" data-product_stock="{{$cart->product->product_stock}}" data-stock_manage="{{$cart->product->product->stock_manage}}" type="button" value="+"><i class="fi-rs-angle-small-up"></i></button>
                                    <button class="cart-qty-minus change_qty" style="position: absolute;
                                    right: -26px;
                                    top: 42px;
                                    border: none;
                                    background: none"  data-qty_id="#qty_{{$cart->id}}" data-change_amount="1" data-maximum_qty="#maximum_qty_{{$cart->id}}"
                                         data-minimum_qty="#minimum_qty_{{$cart->id}}" data-product_stock="{{$cart->product->product_stock}}" data-stock_manage="{{$cart->product->product->stock_manage}}" type="button" value="-"><i class="fi-rs-angle-small-down"></i></button>
                                {{-- </div> --}}
                            </div>
                            {{-- <input type="hidden" value="{{$cart->id}}" name="cart_id[]">
                            <input type="hidden" id="maximum_qty_{{$cart->id}}" value="{{$cart->product->product->product->max_order_qty}}">
                            <input type="hidden" id="minimum_qty_{{$cart->id}}" value="{{$cart->product->product->product->minimum_order_qty}}">
                            <div class="detail-extralink mr-15">
                                <div class="detail-qty border radius">
                                    <a href="#" class="qty-down change_qty" data-qty_id="#qty_{{$cart->id}}" data-change_amount="1" data-maximum_qty="#maximum_qty_{{$cart->id}}"
                                        data-minimum_qty="#minimum_qty_{{$cart->id}}" data-product_stock="{{$cart->product->product_stock}}" data-stock_manage="{{$cart->product->product->stock_manage}}" value="-"><i class="fi-rs-angle-small-down"></i></a>
                                        <input type="text" name="qty[]" id="qty_{{$cart->id}}" class="qty" maxlength="12" value="{{$cart->qty}}" class="input-text qty" readonly/>
                                  
                                    <a href="#" class="qty-up change_qty" data-qty_id="#qty_{{$cart->id}}" data-change_amount="1" data-maximum_qty="#maximum_qty_{{$cart->id}}"
                                        data-minimum_qty="#minimum_qty_{{$cart->id}}" data-product_stock="{{$cart->product->product_stock}}" data-stock_manage="{{$cart->product->product->stock_manage}}"  value="+"><i class="fi-rs-angle-small-up"></i></a>
                                </div>
                            </div> --}}
                        </td>
                        <td class="price" data-title="Price">
                            
                            <h4 class="text-brand">{{single_price($cart->total_price)}} </h4>
                        </td>
                        
                        <td class="action text-center">
                             <i class="fi-rs-trash cart_item_delete_btn" data-id="{{$cart->id}}" data-product_id="{{$cart->product_id}}" data-unique_id="#delete_item_{{$cart->id}}" id="delete_item_{{$cart->id}}"></i>
                        </td>
                    </tr>

                  
                    @endif
                    @if($cart->is_select == 1)
                    @php
                        $actual_price += $cart->total_price;
                    @endphp
                    @endif
                    @endforeach
                    @endforeach
                </tbody>
                 
            </table>
        </div>
    
        <div class="divider-2 mb-30"></div>
        <div class="cart-action d-flex justify-content-between">
            <a class="btn "><i class="fi-rs-arrow-left mr-10"></i>Continue Shopping</a>
            
            <button type="submit" class="btn  mr-10 mb-sm-15 text-uppercase cursor_pointer">{{__('common.update')}} {{__('common.cart')}}</button>
        </div>
   @endif
    
</form>
</div>
@php
    $grand_total = $actual_price;
    $discount = $subtotal -$actual_price;
@endphp
{{-- <div class="checkout_v3_right d-flex justify-content-start">
    <div class="order_sumery_box flex-fill">
        <h3 class="check_v3_title mb_25">{{__('common.order_summary')}}</h3>
        <div class="subtotal_lists">
            <div class="single_total_list d-flex align-items-center">
                <div class="single_total_left flex-fill">
                    <h4 >{{ __('common.subtotal') }}</h4>
                </div>
                <div class="single_total_right">
                    <span>+ {{single_price($subtotal)}}</span>
                </div>
            </div>
            <div class="single_total_list d-flex align-items-center flex-wrap">
                <div class="single_total_left flex-fill">
                    <h4>{{__('common.shipping_charge')}}</h4>
                </div>
                <div class="single_total_right">
                    <span>{{__('defaultTheme.calculated_at_next_step')}}</span>
                </div>
            </div>
            <div class="single_total_list d-flex align-items-center flex-wrap">
                <div class="single_total_left flex-fill">
                    <h4>{{__('common.discount')}}</h4>
                </div>
                <div class="single_total_right">
                    <span>- {{single_price($discount)}}</span>
                </div>
            </div>
            <div class="single_total_list d-flex align-items-center flex-wrap">
                <div class="single_total_left flex-fill">
                    <h4>{{__('common.tax')}}/{{__('gst.gst')}}</h4>
                </div>
                <div class="single_total_right">
                    <span>{{__('defaultTheme.calculated_at_next_step')}}</span>
                </div>
            </div>
            <div class="total_amount d-flex align-items-center flex-wrap">
                <div class="single_total_left flex-fill">
                    <span class="total_text">{{__('common.total')}}</span>
                </div>
                <div class="single_total_right">
                    <span class="total_text"><span>{{single_price($grand_total)}}</span></span>
                </div>
            </div>
        </div>
    </div>
</div> --}}

<div class="col-lg-4">
    <div class="border p-md-4 cart-totals ml-30">
        <div class="table-responsive">
            <table class="table no-border">
                <tbody>
                    <tr>
                        <td class="cart_total_label">
                            <h6 class="text-muted">Subtotal</h6>
                        </td>
                        <td class="cart_total_amount">
                            <h4 class="text-brand text-end">+ {{single_price($subtotal)}}</h4>
                        </td>
                    </tr>
                    <tr>
                        <td scope="col" colspan="2">
                            <div class="divider-2 mt-10 mb-10"></div>
                        </td>
                    </tr>
                    <tr>
                        <td class="cart_total_label">
                            <h6 class="text-muted">Shipping</h6>
                        </td>
                        <td class="cart_total_amount">
                            <h5 class="text-heading text-end">Free</h4</td> </tr> <tr>
                        <td class="cart_total_label">
                            <h6 class="text-muted">Discounted</h6>
                        </td>
                        <td class="cart_total_amount">
                            <h5 class="text-heading text-end">- {{single_price($discount)}}</h4</td> </tr> <tr>
                        <td scope="col" colspan="2">
                            <div class="divider-2 mt-10 mb-10"></div>
                        </td>
                    </tr>
                    <tr>
                        <td class="cart_total_label">
                            <h6 class="text-muted">Total</h6>
                        </td>
                        <td class="cart_total_amount">
                            <h4 class="text-brand text-end">{{single_price($grand_total)}}</h4>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <a class="btn mb-20 w-100 cursor_pointer @if (count($cartData) > 0) process_to_checkout_check @endif" data-value="{{$selected_product_check}}">{{__('defaultTheme.proceed_to_checkout')}}</a>
        {{-- <a href="#" class="btn mb-20 w-100">Proceed To CheckOut<i class="fi-rs-sign-out ml-15"></i></a> --}}
    </div>
</div>


@include('frontend.default.partials._delete_modal_for_ajax',['item_name' => __('product.cart_product'),'modal_id' => 'deleteProductModalAll',
'form_id' => 'product_delete_form_all','delete_item_id' => 'delete_product_id_all','dataDeleteBtn' =>'productDeleteBtnAll'])
@endif


</div>

</main>