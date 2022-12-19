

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
if($current_page == $products->lastPage()){
$show_end = $total_number_of_items;
}else{
$show_end = $total_number_of_item_per_page * $current_page;
}


$show_start = 0;
if($total_number_of_items > 0){
  $show_start = ($total_number_of_item_per_page * $previous_page) + 1;
}
@endphp

{{-- main starts --}}
<div class="category_product_page">
    @if(count($products) > 0)
<main class="main">
    <input type="hidden" name="filterCatCol" class="filterCatCol" value="0">
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                <span></span> Shop <span></span> Fillter
            </div>
        </div>
    </div>
    <div class="container mb-30 mt-50">
        <div class="row">
            <div class="col-xl-10 col-lg-12 m-auto">
                <div class="mb-50">
                    <h1 class="heading-2 mb-10">Your Wishlist</h1>
                    <h6 class="text-body">There are <span class="text-brand">{{$total_number_of_items}}</span> products in this list</h6>
                </div>
                <div class="table-responsive shopping-summery">
                    <table class="table table-wishlist">
                        <thead>
                            <tr class="main-heading">
                                <th class="custome-checkbox start pl-30">
                                    <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox11" value="" />
                                    <label class="form-check-label" for="exampleCheckbox11"></label>
                                </th>
                                <th scope="col" colspan="2">Product</th>
                                <th scope="col">Price</th>
                                <th scope="col">Stock Status</th>
                                <th scope="col">Action</th>
                                <th scope="col" class="end">Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            @if($product->type =='product')

                            <tr class="pt-30">
                                <td class="custome-checkbox pl-30">
                                    <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox1" value="" />
                                    <label class="form-check-label" for="exampleCheckbox1"></label>
                                </td>
                                <td class="image product-thumbnail pt-40">
                                    <a href="{{singleProductURL(@$product->product->seller->slug, @$product->product->slug)}}" target="_blank" class="product_img_iner">
                                        <img @if (@$product->product->thum_img != null) src="{{showImage(@$product->product->thum_img)}}" @else src="{{showImage(@$product->product->product->thumbnail_image_source)}}" @endif alt="{{@$product->product->product->product_name}}" class="img-fluid" />
                                      </a>
                                </td>
                                <td class="product-des product-name">
                                  
                                    <h6><a class="product-name mb-10" href="{{singleProductURL(@$product->product->seller->slug, @$product->product->slug)}}" target="_blank">@if (@$product->product->product_name) {{substr(@$product->product->product_name,0,28)}} @if(strlen(@$product->product->product_name) > 28)... @endif @else {{substr(@$product->product->product->product_name,0,28)}} @if(strlen(@$product->product->product->product_name) > 28)... @endif @endif</a></h6>
                                    <div class="product-rate-cover">
                                        <div class="product-rate d-inline-block">
                                            <div class="product-rating" style="width: 90%"></div>
                                        </div>
                                        <span class="font-small ml-5 text-muted"> (4.0)</span>
                                    </div>
                                </td>
                                <td class="price" data-title="Price">
                                    <h3 class="text-brand">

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
                                    </h3>
                                </td>
                                <td class="text-center detail-info" data-title="Stock">
                                    <span class="stock-status in-stock mb-0"> In Stock </span>
                                </td>
                               
                               
                                <td class="text-right" data-title="Cart">
                                    <a  class="addToCartFromThumnail" data-producttype="{{ @$product->product->product->product_type }}" data-seller={{ @$product->product->user_id }} data-product-sku={{ @$product->product->skus->first()->id }}
                                        @if(@$product->product->hasDeal)
                                            data-base-price={{ selling_price(@$product->product->skus->first()->selling_price,@$product->product->hasDeal->discount_type,@$product->product->hasDeal->discount) }}
                                        @else
                                          @if(@$product->product->hasDiscount == 'yes')
                                            data-base-price={{ selling_price(@$product->product->skus->first()->selling_price,@$product->product->discount_type,@$product->product->discount) }}
                                          @else
                                            data-base-price={{ @$product->product->skus->first()->selling_price }}
                                          @endif
                                        @endif
                                        data-shipping-method=0
                                        data-product-id={{ $product->product->id }}
                                        data-stock_manage="{{$product->product->stock_manage}}"
                                        data-stock="{{@$product->product->skus->first()->product_stock}}"
                                        data-min_qty="{{$product->product->product->minimum_order_qty}}"
                                        > <i class="ti-bag"></i> Add to cart </a>
                                </td>
                                <td class="action text-center" data-title="Remove">
                                    <a href="" class="removeWishlist" data-id="{{ $product->id }}"> <i class="fi-rs-trash"></i> </a>
                                    {{-- <a href="#" class="text-body"><i class="fi-rs-trash"></i></a> --}}
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
</div>
{{-- main ends --}}

@else
<div class="row mt-20">
  <div class="col-lg-12 text-center">
    <p class="mt-200">{{__('defaultTheme.no_product_in_wishlist')}}</p>
  </div>
</div>
@endif

</div>




@push('custom-scripts')

<script type="text/javascript">
           
    (function($){
        "use strict";

        $(document).ready(function() {
            $(document).on('click', ".addToCartFromThumnail", function() {
                console.log("ssssssss")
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
            url: $("#base_url").data('value') + "/cart/store",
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
