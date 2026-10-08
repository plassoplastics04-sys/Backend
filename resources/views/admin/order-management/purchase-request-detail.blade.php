@extends('admin.layout.app')
@section('content')
<style>
    .rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center
    }

    .rating>input {
        display: none
    }

    .rating>label {
        position: relative;
        width: 1em;
        font-size: 3vw;
        color: #FFD600;
        cursor: pointer
    }

    .rating>label::before {
        content: "\2605";
        position: absolute;
        opacity: 0
    }

    .rating>label:hover:before,
    .rating>label:hover~label:before {
        opacity: 1 !important
    }

    .rating>input:checked~label:before {
        opacity: 1
    }

    .rating:hover>input:checked~label:before {
        opacity: 0.4
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{ route('custom.ordermanagement.purchase') }}"> Buyer Request </a>/ Details @if ($orderDetails->request_status == 4)
                    <a href="{{ route('buyer.request.negotiation', $orderDetails->id) }}">/ Negotiation</a>
                    @endif
                </h3>
            </div>
            <div class="wrapper wrapper-content">
                <div class="row animated fadeInRight">
                    <div class="col-md-4">
                        <div class="ibox">
                            <div class="ibox-title">
                                <h5>Profile Detail</h5>
                            </div>

                            <div class="ibox-content border-left-right">
                                <img alt="image" class="img-fluid" src=" {{ $orderDetails->user->image }}" width="150" height="150">
                            </div>
                            <div class="ibox-content profile-content">
                                <h4>Name : <strong>{{ $orderDetails->user->name }}</strong></h4>
                                <h4>Mobile No. : <strong>{{ $orderDetails->user->mobile_no }}</strong></h4>
                                <h4>Email : <strong>{{ $orderDetails->user->email }}</strong></h4>
                                <h4>Company Name : <strong>{{ $orderDetails->user->company_name }}</strong></h4>
                                <h4>GST No. <strong>{{ $orderDetails->user->gst_no }}</strong></h4>
                                <h4>PAN No. <strong>{{ $orderDetails->user->pan_no }}</strong></h4>
                                <h4><i class="fa fa-map-marker mr-1"></i>{{ $orderDetails->user->address }}</h4>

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
                                            <h4>Request Id :
                                                <strong>{{ $orderDetails->id }}</strong>
                                            </h4>
                                            <h4>Request Type :
                                                <strong>{{ $orderDetails->order_type == 1 ? 'Product' : 'Custom' }}</strong>
                                            </h4>
                                            <h4>Scrap Type :
                                                <strong>{{ $orderDetails->details->scrapType->scrap_type_name }}</strong>
                                            </h4>

                                            <h4>Scrap Color :
                                                <strong>{{ $orderDetails->details->scrap_color }}</strong>
                                            </h4>
                                            <h4>Application :
                                                <strong>{{ $orderDetails->details->application }}</strong>
                                            </h4>
                                            <h4>Supply Type :
                                                <strong>{{ $orderDetails ? $orderDetails->details->supply_type : $orderDetails->supply_type }}</strong>
                                            </h4>
                                            <!-- <h4>Wash Status :
                                                    <strong>{{ $orderDetails->wash_type == 0 ? 'Washed' : 'Unwashed' }}</strong>
                                                </h4>
                                                @if ($orderDetails->wash_type == 1)
                                                    <h4>Moisture :
                                                        <strong>{{ $orderDetails->moisture }} %</strong>
                                                    </h4>
                                                @endif -->
                                            <h4>Wash Status :
                                                <strong>{{ $orderDetails->details->wash_type == 1 ? 'Washed' : 'Unwashed' }}</strong>
                                            </h4>
                                            @if ($orderDetails->details->wash_type == 1)
                                            <h4>Moisture :
                                                <strong>{{ $orderDetails->details->moisture }} %</strong>
                                            </h4>
                                            @endif
                                            @if ($orderDetails->details->wash_type == 0)
                                            <h4>Shortage :
                                                <strong>{{ $orderDetails->details->shortage }} %</strong>
                                            </h4>
                                            @endif
                                            <!-- @if ($orderDetails->wash_type == 0)
                                            <h4>Shortage :
                                                <strong>{{ $orderDetails->details->shortage }} %</strong>
                                            </h4>
                                            @endif -->
                                            @if ($orderDetails->product && $orderDetails->product->quantity)
                                            <h4>Requested Quantity :
                                                <strong>{{ $orderDetails->product ? $orderDetails->product->quantity : '' }}
                                                    {{ $orderDetails->product->quantityUnit->unit_name }}</strong>
                                            </h4>
                                            @endif

                                            <h4>Requested Quantity : <strong>{{ $orderDetails->quantity }}
                                                    {{ $orderDetails->quantityUnit->unit_name }}</strong>
                                            </h4>
                                            @if ($orderDetails->price)
                                            <h4>Price : <strong>{{ $orderDetails->price }}</strong>
                                            </h4>
                                            @endif
                                            @if ($orderDetails->product && $orderDetails->product->validity)
                                            <h4>Validity :
                                                <strong>{{ $orderDetails->product && $orderDetails->product->validity ? dateFormat($orderDetails->product->validity) : '' }}</strong>
                                            </h4>
                                            @else<div>
                                                {{-- <h4>Validity : --}}
                                                {{-- <!-- <input type="text" value="{{ $orderDetails->validity ?? '' }}">
                                                </h4> --> --}}
                                                {{-- <div>
                                                                <form action="{{ route('purchase.changevalidity') }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="orderId" value="{{ $orderDetails->id }}">
                                                <div class="form-group" id="data_1">
                                                    <div class="input-group date validity">
                                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                        <input type="text" name="validity" class="form-control" value="{{ $orderDetails->validity ? simpleDate($orderDetails->validity) : '' }}" placeholder="Validity">
                                                    </div>
                                                </div>
                                                @error('validity')
                                                <p class="text-danger" role="alert">
                                                    <strong id="error">{{ $message }}</strong>
                                                </p>
                                                @enderror
                                                <div class="form-group  row"><label class="col-sm-5 col-form-label">
                                                        <h3>Reason</h3>
                                                    </label>

                                                    <div class="col-sm-12">
                                                        <textarea name="reason" class="form-control" placeholder="Enter reason here"> {{ old('reason') }}</textarea>
                                                        @error('reason')
                                                        <p class="text-danger" role="alert">
                                                            <strong id="error">{{ $message }}</strong>
                                                        </p>
                                                        @enderror
                                                    </div>
                                                </div>


                                                <input type="submit" class=" btn btn-primary" value="Submit">
                                                </form>

                                            </div> --}}
                                        </div>
                                        @endif

                                        <!-- <hr>
                                                <h3><b>Delivery Address</b></h3>
                                                <h4>City : <strong>{{ $orderDetails->city ?? '' }}</strong></h4>
                                                <h4>State : <strong>{{ $orderDetails->state ?? '' }}</strong></h4>
                                                <h4>Address : <strong>{{ $orderDetails->address ?? '' }}</strong></h4>
                                                <h4>Pincode : <strong>{{ $orderDetails->pincode ?? '' }}</strong></h4> -->
                                        <!-- <h4>Validity :
                                                    <strong>{{ $orderDetails->validity ? dateFormat($orderDetails->validity) : '' }}</strong>
                                                </h4> -->


                                        @if (!$orderDetails->price && $orderDetails->order_type == 2)
                                        <form action="{{ route('purchase.request.price') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="orderId" value="{{ $orderDetails->id }}">
                                            <div class="form-group">
                                                <h4> <label for="price">Price :</label></h4>
                                                <input type="number" name="price" class=" form-control" min="0" required placeholder="Enter price for custom order">
                                            </div>
                                            @error('price')
                                            <p class="text-danger" role="alert">
                                                <strong id="error">{{ $message }}</strong>
                                            </p>
                                            @enderror
                                            <div class="form-group  row"><label class="col-sm-3 col-form-label">
                                                    <h3>Reason</h3>
                                                </label>

                                                <div class="col-sm-9">
                                                    <textarea name="reason" class="form-control" placeholder="Enter reason here"> {{ old('reason') }}</textarea>
                                                    @error('reason')
                                                    <p class="text-danger" role="alert">
                                                        <strong id="error">{{ $message }}</strong>
                                                    </p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <input type="submit" class=" btn btn-primary" value="Save">
                                        </form>
                                        @endif

                                    </div>
                                    <div class=" col-7">
                                        <div class=" row">
                                            <h3>Status</h3>
                                            <div class=" col-12">
                                                <h4>Request Placed :
                                                    <strong>{{ dateTimeFormat($orderDetails->created_at) }}</strong>
                                                </h4>

                                            </div>
                                            <div class=" col-12">
                                                @if ($orderDetails->accepted_at)
                                                <h4>Order is in process :
                                                    <strong>{{ dateTimeFormat($orderDetails->accepted_at) }}</strong>
                                                </h4>
                                                @endif
                                            </div>
                                            <div class=" col-12">
                                                @if ($orderDetails->dispatched_on)
                                                <h4>Order Dispatched :
                                                    <strong>{{ dateTimeFormat($orderDetails->dispatched_on) }}</strong>
                                                </h4>
                                                @endif
                                            </div>
                                            <div class=" col-12">
                                                @if ($orderDetails->completed_on)
                                                <h4>Order Completed :
                                                    <strong>{{ dateTimeFormat($orderDetails->completed_on) }}</strong>
                                                </h4>
                                                @endif
                                            </div>
                                            <div class=" col-12">
                                                @if ($orderDetails->rejected_at)
                                                <h4>Order Completed :
                                                    <strong>{{ dateTimeFormat($orderDetails->rejected_at) }}</strong>
                                                </h4>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    @if ($orderDetails->requestImages)
                                    @foreach ($orderDetails->requestImages as $key => $image)
                                    <div class=" col-6 mt-3">
                                        <img src="{{ $image->image }}" alt="" height="100%" width="100%">
                                    </div>
                                    @endforeach
                                    @endif
                                </div>

                                <div class="row">
                                    @if ($orderDetails->orderImage && count($orderDetails->orderImage))
                                    @foreach ($orderDetails->orderImage as $key => $image)
                                    <div class=" col-6 mt-3">
                                        <img src="{{ $image->image }}" alt="" height="100%" width="100%">
                                    </div>
                                    @endforeach
                                    @endif
                                </div>
                                <hr>
                                @if ($orderDetails->adminbuyerRating == 'null' || ($orderDetails->adminbuyerRating == null && $orderDetails->completed_on))
                                <div>
                                    <form action="{{ route('purchase-request.rating') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $orderDetails->user->id }}">
                                        <input type="hidden" name="order_id" value="{{ $orderDetails->id }}">
                                        <!-- <div class=" row">
                                            <div class=" col-4 mt-3">
                                                <h3>Good Price : </h3>
                                            </div>
                                            <div class=" col-3" style="height: 20px">
                                                <div class="rating">
                                                    <input type="radio" name="good_price" value="5" id="5"><label for="5">☆</label>
                                                    <input type="radio" name="good_price" value="4" id="4"><label for="4">☆</label>
                                                    <input type="radio" name="good_price" value="3" id="3"><label for="3">☆</label>
                                                    <input type="radio" name="good_price" value="2" id="2"><label for="2">☆</label>
                                                    <input type="radio" name="good_price" value="1" id="1"><label for="1">☆</label>
                                                </div>
                                            </div>
                                            @error('good_price')
                                            <small class="text-danger" role="alert">
                                                <strong id="error">{{ $message }}</strong>
                                            </small>
                                            @enderror
                                        </div> -->
                                        <div class=" row">
                                            <div class=" col-4 mt-3">
                                                <h3>Payment : </h3>
                                                <!-- <h3>Business Transaction : </h3> -->
                                            </div>
                                            <div class=" col-3" style="height: 20px">
                                                <div class="rating">
                                                    <input type="radio" name="payment" value="5" id="5"><label for="5">☆</label>
                                                    <input type="radio" name="payment" value="4" id="4"><label for="4">☆</label>
                                                    <input type="radio" name="payment" value="3" id="3"><label for="3">☆</label>
                                                    <input type="radio" name="payment" value="2" id="2"><label for="2">☆</label>
                                                    <input type="radio" name="payment" value="1" id="1"><label for="1">☆</label>
                                                </div>
                                            </div>
                                            @error('payment')
                                            <small class="text-danger" role="alert">
                                                <strong id="error">{{ $message }}</strong>
                                            </small>
                                            @enderror
                                        </div>
                                        <div class=" row">
                                            <div class=" col-4 mt-3">
                                                <!-- <h3>Rejection Level : </h3> -->
                                                <h3>Attitude :</h3>
                                            </div>
                                            <div class=" col-3" style="height: 20px">
                                                <div class="rating">
                                                    <input type="radio" name="attitude" value="5" id="10"><label for="10">☆</label>
                                                    <input type="radio" name="attitude" value="4" id="9"><label for="9">☆</label>
                                                    <input type="radio" name="attitude" value="3" id="8"><label for="8">☆</label>
                                                    <input type="radio" name="attitude" value="2" id="7"><label for="7">☆</label>
                                                    <input type="radio" name="attitude" value="1" id="6"><label for="6">☆</label>
                                                </div>

                                            </div>
                                            @error('attitude')
                                            <small class="text-danger" role="alert">
                                                <strong id="error">{{ $message }}</strong>
                                            </small>
                                            @enderror
                                        </div>
                                        <div class=" row">
                                            <div class=" col-4 mt-3">
                                                <!-- <h3>Ontime Delivery : </h3> -->
                                                <h3>Professionalism : </h3>
                                            </div>
                                            <div class=" col-3" style="height: 20px">
                                                <div class="rating">
                                                    <input type="radio" name="professionalism" value="5" id="15"><label for="15">☆</label>
                                                    <input type="radio" name="professionalism" value="4" id="14"><label for="14">☆</label>
                                                    <input type="radio" name="professionalism" value="3" id="13"><label for="13">☆</label>
                                                    <input type="radio" name="professionalism" value="2" id="12"><label for="12">☆</label>
                                                    <input type="radio" name="professionalism" value="1" id="11"><label for="11">☆</label>
                                                </div>

                                            </div>
                                            @error('professionalism')
                                            <small class="text-danger" role="alert">
                                                <strong id="error">{{ $message }}</strong>
                                            </small>
                                            @enderror
                                        </div>
                                        <div class=" row">
                                            <div class=" col-4 mt-3">
                                                <!-- <h3>Shortage % : </h3> -->
                                                <h3>Other : </h3>
                                            </div>
                                            <div class=" col-3" style="height: 20px">
                                                <div class="rating">
                                                    <input type="radio" name="others" value="5" id="20"><label for="20">☆</label>
                                                    <input type="radio" name="others" value="4" id="19"><label for="19">☆</label>
                                                    <input type="radio" name="others" value="3" id="18"><label for="18">☆</label>
                                                    <input type="radio" name="others" value="2" id="17"><label for="17">☆</label>
                                                    <input type="radio" name="others" value="1" id="16"><label for="16">☆</label>
                                                </div>

                                            </div>
                                            @error('others')
                                            <small class="text-danger" role="alert">
                                                <strong id="error">{{ $message }}</strong>
                                            </small>
                                            @enderror
                                        </div>
                                        <div class=" row">
                                            <div class=" col-4 mt-3">
                                                <h3>Comment : </h3>
                                            </div>
                                            <div class=" col-8 mt-2">
                                                <textarea name="review" class=" form-control" cols="30" rows="5"></textarea>
                                            </div>
                                        </div>
                                        <div class=" row">
                                            <div class=" col-4 mt-3">

                                            </div>
                                            <div class=" col-8 mt-2">
                                                <input type="submit" value=" Save" class=" btn btn-primary float-right">

                                            </div>
                                        </div>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection