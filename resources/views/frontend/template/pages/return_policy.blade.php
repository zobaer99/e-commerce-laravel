@extends('frontend.template.layout.app')
@section('content')

<style>
    .single_return_part ul li {
    color: #8f8f8f;
    font-size: 14px;
    font-weight: 300;
    margin: 20px 0;
    padding-left: 25px;
    position: relative;
    z-index: 1;
}

.exchange_part ul li {
    color: #8f8f8f;
    font-size: 14px;
    font-weight: 300;
    margin: 20px 0;
    padding-left: 25px;
    position: relative;
    z-index: 1;
}

.demo-btn{
    font-size: 16px;
    font-weight: 500;
    padding: 15px 40px;
    color: #ffffff;
    border: none;
    background-color: #3BB77E;
    border: 1px solid #29A56C;
    border-radius: 10px;
}

.exchange_part ul li:after {
    position: absolute;
    content: "";
    left: 0;
    top: 5px;
    width: 5px;
    height: 5px;
    background-color: #29A56C;
}

.single_return_part ul li:after {
    position: absolute;
    content: "";
    left: 0;
    top: 5px;
    width: 5px;
    height: 5px;
    background-color:#29A56C;
}
</style>

<section class="return_part padding_top bg-white">

    <div class="container">
        <div class="page-content pt-50">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="single_return_part">
                    <h5 class="font_18 f_w_700">Returns Policy</h5>
                    <p>We strive to make our customers satisfied with the product they have purchased from us. If you are having trouble with a premium JoomShaper product or believe it is defective, and/or you’re feeling frustrated, then please submit a ticket to our Helpdesk to report your defective product and our team will assist you as soon as possible. For a damaged extension or template, we will request from you a link and/or a screenshot of the issue to be sent to our support service.</p>
                    <p><br></p><ul><li>You may cancel your account at any time, however, there are no refunds for cancellation.</li>
                        <li>If you get a refund you cannot use the downloaded premium products any more.</li>
                        <li>f the product (after update) is still damaged, we may offset the amount of your refund by the diminished value of the product.</li>
                      
                        <a href="#" class="demo-btn style2 mb_20  add_to_cart flex-fill text-center">Contact us</a>
                        <br>
                        <br>
                       
                </div>
                        
                
                <div class="exchange_part">
                    <h5 class="font_18 f_w_700 m-0">Exchange Policy</h5>
                    <p>We strive to make our customers satisfied with the product they have purchased from us. If you are having trouble with a premium JoomShaper product or believe it is defective, and/or you’re feeling frustrated, then please submit a ticket to our Helpdesk to report your defective product and our team will assist you as soon as possible. For a damaged extension or template, we will request from you a link and/or a screenshot of the issue to be sent to our support service.</p><p><br></p><ul>
                        <li>You may cancel your account at any time, however, there are no refunds for cancellation.</li>
                        <li>If you get a refund you cannot use the downloaded premium products any more.</li>
                        <li>f the product (after update) is still damaged, we may offset the amount of your refund by the diminished value of the product.</li>
                        <li>Refunds can take up to 14 days to reflect in your account.</li></ul>                    
                        <a href="#" class="demo-btn mb_20 text-center justify-content-center">Contact us</a>
                        <br>
                        <br>
                </div>
            </div>
        </div>
        </div>
    </div>
</section>
@endsection