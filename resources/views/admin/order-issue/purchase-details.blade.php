@extends('admin.layout.app')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{route('admin-response.purchase')}}">Ongoing Purchase Order </a>/ Details </h3>
            </div>
            <div class="wrapper wrapper-content">
                <div class="row animated fadeInRight">
                    <div class="col-md-4">
                        <div class="ibox">
                            <div class="ibox-title">
                                <h5>Profile Detail</h5>
                            </div>
                            
                            <div class="ibox-content border-left-right">
                                <img alt="image" class="img-fluid" src=" {{$orderDetails->user->image}}" width="150"
                                    height="150">
                            </div>
                            <div class="ibox-content profile-content">
                                <h4>Name : <strong>{{$orderDetails->user->name}}</strong></h4>
                                <h4>Mobile No. : <strong>{{$orderDetails->user->mobile_no}}</strong></h4>
                                <h4>Email : <strong>{{$orderDetails->user->email}}</strong></h4>
                                <h4>Company Name : <strong>{{$orderDetails->user->company_name}}</strong></h4>
                                <h4>GST No. <strong>{{$orderDetails->user->gst_no}}</strong></h4>
                                <h4>PAN No. <strong>{{$orderDetails->user->pan_no}}</strong></h4>
                                <h4><i class="fa fa-map-marker mr-1"></i>{{$orderDetails->user->address}}</h4>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="ibox ">
                            <div class="ibox-title">
                                <h5>Order Details</h5>
                                <div class="ibox-tools">
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>
                                </div>

                                <div class="ibox-content">
                                    <div class=" row">
                                        <div class=" col-5">
                                            <h4>Order Type :
                                                <strong>{{$orderDetails->order_type==1?'Product':'Custom'}}</strong>
                                            </h4>
                                            <h4>Scrap Type :
                                                <strong>{{$orderDetails->product ? $orderDetails->product->scrapType->scrap_type_name:$orderDetails->scrapType->scrap_type_name}}</strong>
                                            </h4>
                                            <h4>Condition Of Scrap :
                                                <strong>{{$orderDetails->product ? $orderDetails->product->condition_of_scrap:$orderDetails->condition_of_scrap}}</strong>
                                            </h4>
                                            <h4>Scrap Color :
                                                <strong>{{$orderDetails->product ? $orderDetails->product->scrap_color :$orderDetails->scrap_color}}</strong>
                                            </h4>
                                            <h4>Application :
                                                <strong>{{$orderDetails->product && $orderDetails->product->application  ?$orderDetails->product->application:$orderDetails->application}}</strong>
                                            </h4>
                                            <h4>Supply Type :
                                                <strong>{{$orderDetails->product ? $orderDetails->product->supply_type:$orderDetails->supply_type}}</strong>
                                            </h4>
                                            <h4>Wash Status :
                                                @if($orderDetails->product)
                                                <strong>{{$orderDetails->product->wash_type==1?'Washed':'Unwashed'}}</strong>
                                                @else
                                                <strong>{{$orderDetails->wash_type==1?'Washed':'Unwashed'}}</strong>

                                                @endif
                                            </h4>
                                            @if($orderDetails->product && $orderDetails->product->wash_type==1) <h4>
                                                Moisture :
                                                <strong>{{$orderDetails->product->moisture}} %</strong></h4>@endif
                                            @if($orderDetails->product && $orderDetails->product->wash_type==0)<h4>
                                                Shortage :
                                                <strong>{{$orderDetails->product->shortage}} %</strong></h4>@endif
                                            @if($orderDetails->product && $orderDetails->product->quantity)
                                            <h4>Product Quantity :
                                                <strong>{{$orderDetails->product ?$orderDetails->product->quantity:''}}
                                                    {{$orderDetails->product->quantityUnit->unit_name}}</strong></h4>@endif
                                            @if($orderDetails->product && $orderDetails->product->price )
                                            <h4>Price :
                                                <strong>{{$orderDetails->product && $orderDetails->product->price ?$orderDetails->product->price:''}}</strong>
                                            </h4>@endif
                                            <h4>Requested Quantity : <strong>{{$orderDetails->quantity}} {{$orderDetails->quantityUnit->unit_name}}</strong>
                                            </h4>
                                            @if($orderDetails->price)
                                            <h4>Requested Quantity Price : <strong>{{$orderDetails->price}}</strong>
                                            </h4>@endif
                                            @if($orderDetails->product && $orderDetails->product->validity)
                                            <h4>Validity :
                                                <strong>{{$orderDetails->product && $orderDetails->product->validity?dateFormat($orderDetails->product->validity):''}}</strong>
                                            </h4>@endif
                                            
                                            <hr>
                                            <h3><b>Delivery Address</b></h3>
                                            <h4>City : <strong>{{$orderDetails->city??''}}</strong></h4>
                                            <h4>State : <strong>{{$orderDetails->state??''}}</strong></h4>
                                            <h4>Address : <strong>{{$orderDetails->address??''}}</strong></h4>
                                            <h4>Pincode : <strong>{{$orderDetails->pincode??''}}</strong></h4>
                                           

                                           

                                        </div>
                                        <div class=" col-7">
                                            <div class=" row">
                                                <h3>Status</h3>
                                                <div class=" col-12">
                                                    <h4>Request Placed :
                                                        <strong>{{dateTimeFormat($orderDetails->created_at)}}</strong>
                                                    </h4>

                                                </div>
                                                <div class=" col-12">
                                                    @if($orderDetails->accepted_at) <h4>Order is in process :
                                                        <strong>{{dateTimeFormat($orderDetails->accepted_at)}}</strong>
                                                    </h4>
                                                    @endif
                                                </div>
                                                <div class=" col-12">
                                                    @if($orderDetails->dispatched_on) <h4>Order Dispatched :
                                                        <strong>{{dateTimeFormat($orderDetails->dispatched_on)}}</strong>
                                                    </h4>
                                                    @endif
                                                </div>
                                                <div class=" col-12">
                                                    @if($orderDetails->completed_on) <h4>Order Completed :
                                                        <strong>{{dateTimeFormat($orderDetails->completed_on)}}</strong>
                                                    </h4>
                                                    @endif
                                                </div>
                                                <div class=" col-12">
                                                    @if($orderDetails->rejected_at) <h4>Order Completed :
                                                        <strong>{{dateTimeFormat($orderDetails->rejected_at)}}</strong>
                                                    </h4>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        @if($orderDetails->product && $orderDetails->product->productImages)
                                        @foreach( $orderDetails->product->productImages as $key => $image)
                                        <div class=" col-6 mt-3">
                                            <img src="{{$image->image}}" alt="" height="100%" width="100%">
                                        </div>
                                        @endforeach
                                        @endif
                                    </div>
                                    
                                    <div class="row">
                                        @if($orderDetails->orderImage && count($orderDetails->orderImage))
                                        @foreach( $orderDetails->orderImage as $key => $image)
                                        <div class=" col-6 mt-3">
                                            <img src="{{$image->image}}" alt="" height="100%" width="100%">
                                        </div>
                                        @endforeach
                                        @endif
                                    </div>
                                    <hr>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
