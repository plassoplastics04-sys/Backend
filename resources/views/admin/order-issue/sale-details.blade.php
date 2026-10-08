@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{route('admin-response.sale')}}"> Ongoing sale Order </a>/ Details </h3>
            </div>
            <div class="wrapper wrapper-content">
                <div class="row animated fadeInRight">
                    <div class="col-md-4">
                        <div class="ibox">
                            <div class="ibox-title">
                                <h5>Profile Detail</h5>
                            </div>
                            <div class="ibox-content border-left-right">
                                <img alt="image" class="img-fluid" src=" {{$productDetails->seller->image}}" width="150"
                                    height="150">
                            </div>
                            <div class="ibox-content profile-content">
                                <h4>Name : <strong>{{$productDetails->seller->name}}</strong></h4>
                                <h4>Mobile No. : <strong>{{$productDetails->seller->mobile_no}}</strong></h4>
                                <h4>Email : <strong>{{$productDetails->seller->email}}</strong></h4>
                                <h4>Company Name : <strong>{{$productDetails->seller->company_name}}</strong></h4>
                                <h4>GST No. <strong>{{$productDetails->seller->gst_no}}</strong></h4>
                                <h4>PAN No. <strong>{{$productDetails->seller->pan_no}}</strong></h4>
                                <h4><i class="fa fa-map-marker mr-1"></i>{{$productDetails->seller->address}}</h4>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="ibox ">
                            <div class="ibox-title">
                                <h5>Product Details</h5>
                                <div class="ibox-tools">
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="ibox-content">
                                <div class=" row">
                                    <div class=" col-5">
                                        <h4>Scrap Type :
                                            <strong>{{$productDetails->scrapType->scrap_type_name}}</strong></h4>
                                        <h4>Condition Of Scrap :
                                            <strong>{{$productDetails ? $productDetails->condition_of_scrap:$productDetails->condition_of_scrap}}</strong>
                                        </h4>
                                        <h4>Scrap Color :
                                            <strong>{{$productDetails->scrap_color}}</strong></h4>
                                        <h4>Application :
                                            <strong>{{$productDetails->application}}</strong></h4>
                                        <h4>Supply Type :
                                            <strong>{{$productDetails ? $productDetails->supply_type:$productDetails->supply_type}}</strong>
                                        </h4>
                                        <h4>Wash Status :
                                            <strong>{{$productDetails->wash_type==1?'Washed':'Unwashed'}}</strong>
                                        </h4>
                                        @if($productDetails->wash_type==1) <h4>Moisture :
                                            <strong>{{$productDetails->moisture}} %</strong></h4>@endif
                                        @if($productDetails->wash_type==0)<h4>Shortage :
                                            <strong>{{$productDetails->shortage}} %</strong></h4>@endif
                                        <h4>Quantity : <strong>{{$productDetails->quantity}}
                                                {{$productDetails->quantityUnit->unit_name}}</strong></h4>
                                        <h4>Price : <strong>{{$productDetails->price}}</strong></h4>
                                        <h4>Validity :
                                            <strong>{{ $productDetails->validity?dateFormat($productDetails->validity):''}}</strong>
                                        </h4>

                                        

                                    </div>
                                    <div class="col-7">
                                        <div class=" row">
                                            <h3><b> Status</b></h3>
                                            <div class=" col-12">
                                                <h4>Request Placed :
                                                    <strong>{{dateTimeFormat($productDetails->created_at)}}</strong>
                                                </h4>

                                            </div>
                                            <div class=" col-12">
                                                @if($productDetails->accepted_at) <h4>Order is in process :
                                                    <strong>{{dateTimeFormat($productDetails->accepted_at)}}</strong>
                                                </h4>
                                                @endif
                                            </div>
                                            <div class=" col-12">
                                                @if($productDetails->picked_on) <h4>Order Picked :
                                                    <strong>{{dateTimeFormat($productDetails->picked_on)}}</strong>
                                                </h4>
                                                @endif
                                            </div>
                                            <div class=" col-12">
                                                @if($productDetails->completed_on) <h4>Order Completed :
                                                    <strong>{{dateTimeFormat($productDetails->completed_on)}}</strong>
                                                </h4>
                                                @endif
                                            </div>
                                            <div class=" col-12">
                                                @if($productDetails->rejected_at) <h4>Order Completed :
                                                    <strong>{{dateTimeFormat($productDetails->rejected_at)}}</strong>
                                                </h4>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class=" row">
                                    @if($productDetails->sellerProductImages)
                                    @foreach($productDetails->sellerProductImages as $key => $image)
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

