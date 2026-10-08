@extends('admin.layout.app')
@section('content')

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><a href="{{ route('usermanagement.buyer') }}"> Buyer </a> / <a href="{{ $profileUrl }}"> Profile</a>
                        / Order details </h3>

                </div>
                <div class="wrapper wrapper-content">
                    <div class="row animated fadeInRight">
                        <div class="col-md-12">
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
                                                <h4>Scrap Type :
                                                    <strong>{{ $productDetails->details->scrapType->scrap_type_name }}</strong>
                                                </h4>
                                                <h4>Condition of Scrap :
                                                    <strong>{{ $productDetails->condition_of_scrap }}</strong>
                                                </h4>

                                                <h4>Scrap Color :
                                                    <strong>{{ $productDetails->details->scrap_color }}</strong>
                                                </h4>

                                                <h4>Application :
                                                    <strong>{{ $productDetails->details->application ?? '' }}</strong>
                                                </h4>
                                                <h4>Supply Type :
                                                    <strong>{{ $productDetails->details->supply_type ?? '' }}</strong>
                                                </h4>
                                                <h4>Wash Status :
                                                    <strong>{{ $productDetails->details->wash_type == 1 ? 'Washed' : 'Unwashed' }}</strong>
                                                </h4>
                                                @if ($productDetails->details->wash_type == 1)
                                                    <h4>Moisture :
                                                        <strong>{{ $productDetails->details->moisture }} %</strong>
                                                    </h4>
                                                @endif
                                                @if ($productDetails->details->wash_type == 0)
                                                    <h4>Shortage :
                                                        <strong>{{ $productDetails->details->shortage }} %</strong>
                                                    </h4>
                                                @endif
                                                <h4>Quantity : <strong>{{ $productDetails->quantity }}
                                                        {{ $productDetails->quantityUnit->unit_name }}</strong></h4>

                                                <h4>Price : <strong>{{ $productDetails->price }}</strong></h4>
                                                <h4>Validity :
                                                    <strong>{{ $productDetails->validity ? dateFormat($productDetails->validity) : '' }}</strong>
                                                </h4>

                                            </div>
                                            <div class=" col-7">
                                                <div class=" row">
                                                    <h3>Status</h3>
                                                    <div class=" col-12">
                                                        <h4>Request Placed :
                                                            <strong>{{ dateTimeFormat($productDetails->created_at) }}</strong>
                                                        </h4>

                                                    </div>
                                                    <div class=" col-12">
                                                        @if ($productDetails->accepted_at)
                                                            <h4>Order is in process :
                                                                <strong>{{ dateTimeFormat($productDetails->accepted_at) }}</strong>
                                                            </h4>
                                                        @endif
                                                    </div>
                                                    <div class=" col-12">
                                                        @if ($productDetails->dispatched_on)
                                                            <h4>Order Dispatched :
                                                                <strong>{{ dateTimeFormat($productDetails->dispatched_on) }}</strong>
                                                            </h4>
                                                        @endif
                                                    </div>
                                                    <div class=" col-12">
                                                        @if ($productDetails->completed_on)
                                                            <h4>Order Completed :
                                                                <strong>{{ dateTimeFormat($productDetails->completed_on) }}</strong>
                                                            </h4>
                                                        @endif
                                                    </div>
                                                    <div class=" col-12">
                                                        @if ($productDetails->rejected_at)
                                                            <h4>Order Completed :
                                                                <strong>{{ dateTimeFormat($productDetails->rejected_at) }}</strong>
                                                            </h4>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            @if ($productDetails->requestImages)
                                                @foreach ($productDetails->requestImages as $key => $image)
                                                    <div class=" col-6 mt-3">
                                                        <img src="{{ $image->image }}" alt="" height="100%"
                                                            width="100%">
                                                    </div>
                                                @endforeach
                                            @endif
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
