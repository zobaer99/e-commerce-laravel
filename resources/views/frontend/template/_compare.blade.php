<div class="col-xl-10 col-lg-12 m-auto">
               
    <h1 class="heading-2 mb-10">Products Compare</h1>
    <h6 class="text-body mb-40">There are <span class="text-brand">3</span> products to compare</h6>
    @if(count($products) > 0)

    @php


    $data = $products[0];
    $total_key = 2;
    $attribute_list = [];
@endphp

@if(@$data->product->product->product_type == 2)

    @foreach(@$data->product_variations as $key => $combination)
    @php
        $total_key += 1;
        $attribute_list[] = @$combination->attribute->name;
    @endphp

        <li>{{@$combination->attribute->name}}</li>

    @endforeach

@endif

    <div class="table-responsive">
      
        <table class="table text-center table-compare">
           
            <tbody>
              
               
              
                <tr class="pr_image">

                    <td class="text-muted font-sm fw-600 font-heading mw-200">Preview</td>
                    @foreach($products as $key => $sellerProductSKU)
                    <td class="row_img">
                        <a href="{{singleProductURL(@$sellerProductSKU->product->seller->slug, @$sellerProductSKU->product->slug)}}" class="product_img_iner">
                            <img
                                src="
                                @if(@$sellerProductSKU->product->product->product_type == 1)
                                    {{showImage(@$sellerProductSKU->product->product->thumbnail_image_source)}}
                                @else
                                    {{showImage(@$sellerProductSKU->sku->variant_image?@$sellerProductSKU->sku->variant_image:@$sellerProductSKU->product->product->thumbnail_image_source)}}
                                @endif
                                " alt="#" class="img-fluid"
                            />
                        </a>
                    </td>
                    @endforeach
                   
                </tr>
                <tr class="pr_title">
                    <td class="text-muted font-sm fw-600 font-heading">Name</td>
                    @foreach($products as $key => $sellerProductSKU)
                    <td class="product_name">
                      
                        <h6>
                            <a class="text-heading" href="{{singleProductURL(@$sellerProductSKU->product->seller->slug, @$sellerProductSKU->product->slug)}}">@if(@$sellerProductSKU->product->product_name) {{substr(@$sellerProductSKU->product->product_name,0,35)}} @if(strlen(@$sellerProductSKU->product->product_name) > 35)... @endif @else {{substr(@$sellerProductSKU->product->product->product_name,0,28)}} @if(strlen(@$sellerProductSKU->product->product->product_name) > 28)... @endif @endif</a>

                        </h6>
                    </td>
                    @endforeach
                   
                </tr>
                <tr class="pr_price">
                    <td class="text-muted font-sm fw-600 font-heading">Price</td>
                    @foreach($products as $key => $sellerProductSKU)
                    <td class="product_price">
                        <h4 class="price text-brand">
                        @if(@$sellerProductSKU->product->hasDeal)
                        {{single_price(selling_price(@$sellerProductSKU->selling_price,@$sellerProductSKU->product->hasDeal->discount_type,@$sellerProductSKU->product->hasDeal->discount))}}

                         @else
                        @if(@$sellerProductSKU->product->hasDiscount == 'yes')
                            {{single_price(selling_price(@$sellerProductSKU->selling_price,@$sellerProductSKU->product->discount_type,@$sellerProductSKU->product->discount))}}
                        @else
                            {{single_price(@$sellerProductSKU->selling_price)}}
                        @endif
                    </h4>
                      @endif
                        
                    </td>
                    @endforeach
               
                </tr>
                <tr class="pr_rating">
                    <td class="text-muted font-sm fw-600 font-heading">Rating</td>
                    @foreach($products as $key => $sellerProductSKU)
                    <td>
                        <div class="rating_wrap">
                            <div class="product-rate d-inline-block">
                                <div class="product-rating" style="width: 90%"></div>
                            </div>
                            <span class="rating_num">(121)</span>
                        </div>
                    </td>
                    @endforeach
           
                </tr>
                <tr class="description">
                    <td class="text-muted font-sm fw-600 font-heading">Description</td>
                    @foreach($products as $key => $sellerProductSKU)
                    <td class="row_text font-xs">
                       
                        <p class="font-sm text-muted">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and</p>
                    </td>
                    @endforeach
              
                </tr>
                <tr class="pr_stock">
                    <td class="text-muted font-sm fw-600 font-heading">Stock status</td>
                    @foreach($products as $key => $sellerProductSKU)
                    <td class="row_stock"><span class="stock-status in-stock mb-0">In Stock</span></td>
                    @endforeach
                   
                </tr>
                <tr class="pr_weight">
                    <td class="text-muted font-sm fw-600 font-heading">Weight</td>
                    @foreach($products as $key => $sellerProductSKU)
                    <td class="row_weight">320 gram</td>
                    @endforeach
                   
                </tr>
            
                <tr class="pr_add_to_cart">
                    <td class="text-muted font-sm fw-600 font-heading">Buy now</td>
                    @foreach($products as $key => $sellerProductSKU)
                    <td class="row_btn">
                         @php
                    $price = 0;
                    $shipping_method = 0;

                    if(@$sellerProductSKU->product->hasDeal){
                        $price = selling_price(@$sellerProductSKU->selling_price,@$sellerProductSKU->product->hasDeal->discount_type,@$sellerProductSKU->product->hasDeal->discount);
                    }
                    else{
                        if($sellerProductSKU->product->hasDiscount == 'yes'){
                            $price = selling_price(@$sellerProductSKU->selling_price,@$sellerProductSKU->product->discount_type,@$sellerProductSKU->product->discount);
                        }else{
                            $price = @$sellerProductSKU->selling_price;
                        }
                    }

                        @endphp
                        <a data-product_sku_id="{{$sellerProductSKU->id}}" data-seller_id="{{@$sellerProductSKU->product->user_id}}" data-shipping_method="{{$shipping_method}}" data-price="{{$price}}"  class="addToCart btn btn-sm" >Add to Cart</a>
                        {{-- <button class="btn btn-sm"><i class="fi-rs-shopping-bag mr-5"></i>Add to cart</button> --}}
                    </td>
                    @endforeach
                   
                </tr>
                <tr class="pr_remove text-muted">
                    <td class="text-muted font-md fw-600"></td>
                    @foreach($products as $key => $sellerProductSKU)
                    <td class="row_remove">
                        <a href="" class="text-muted remove_from_compare" data-id="{{$sellerProductSKU->id}}"> <i class="fi-rs-trash mr-5"></i> </a>
                        
                    </td>
                    @endforeach
                   
                </tr>
               
            </tbody>
           
        </table>
    </div>
    @endif
</div>