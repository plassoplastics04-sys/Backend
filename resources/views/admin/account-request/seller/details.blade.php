@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{route('account.request.seller.new')}}"> New Seller Request </a>/ Details </h3>
            </div>
            <div class="wrapper wrapper-content">
                <div class="row animated fadeInRight">
                    <div class="col-12">
                        <div class="ibox">
                            <div class="ibox-title">
                                <h5>Profile Detail</h5>
                            </div>
                            <div class="ibox-content">
                                <div class=" row">
                                    <div class=" col-3">

                                        <img alt="image" class="img-fluid" src=" {{$sellerData->image}}" width="150"
                                            height="400">
                                    </div>

                                    <div class=" col-9">
                                        <ul class="list-group  mb-3">
                                            <li class="list-group-item ">
                                                <b>Name </b> <strong
                                                    class="float-right ">{{$sellerData->name}}</strong>
                                            </li>
                                            <li class="list-group-item ">
                                                <b>Company Name </b> <strong
                                                    class="float-right ">{{$sellerData->company_name}}</strong>
                                            </li>
                                            <li class="list-group-item ">
                                                <b>Email </b> <strong
                                                    class="float-right ">{{$sellerData->email}}</strong>
                                            </li>
                                            <li class="list-group-item ">
                                                <b>Contact No. </b> <strong
                                                    class="float-right ">{{$sellerData->mobile_no}}</strong>
                                            </li>
                                            <li class="list-group-item ">
                                                <b>PAN No. </b> <strong
                                                    class="float-right ">{{$sellerData->pan_no}}</strong>
                                            </li>
                                            <li class="list-group-item ">
                                                <b>GST No. </b> <strong
                                                    class="float-right ">{{$sellerData->gst_no}}</strong>
                                            </li>
                                            <li class="list-group-item ">
                                                <b>City </b> <strong
                                                    class="float-right ">{{$sellerData->city??''}}</strong>
                                            </li>
                                            <li class="list-group-item ">
                                                <b>State </b> <strong
                                                    class="float-right ">{{$sellerData->state??''}}</strong>
                                            </li>
                                            <li class="list-group-item ">
                                                <b>Pincode </b> <strong
                                                    class="float-right ">{{$sellerData->pincode??''}}</strong>
                                            </li>
                                            <li class="list-group-item ">
                                                <b>Address  </b> <strong
                                                    class="float-right ">{{$sellerData->address}}</strong>                                            
                                            </li>
                                            <li class="list-group-item ">
                                                <b>Request On </b> <strong
                                                    class="float-right ">{{dateTimeFormat($sellerData->created_at)}}</strong>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
