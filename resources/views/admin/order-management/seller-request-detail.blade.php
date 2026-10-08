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
                <h3><a href="{{ route('custom.ordermanagement.sale') }}"> Sell Request </a>/Sell Request Details
                    @if ($productDetails->request_status == 4)
                    <a href="{{ route('purchase.request.negotiation', $productDetails->id) }}"> /Negotiation</a>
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
                                <img alt="image" class="img-fluid" src=" {{ $productDetails->seller->image }}" width="150" height="150">
                            </div>
                            <div class="ibox-content profile-content">
                                <h4>Name : <strong>{{ $productDetails->seller->name }}</strong></h4>
                                <h4>Mobile No. : <strong>{{ $productDetails->seller->mobile_no }}</strong></h4>
                                <h4>Email : <strong>{{ $productDetails->seller->email }}</strong></h4>
                                <h4>Company Name : <strong>{{ $productDetails->seller->company_name }}</strong></h4>
                                <h4>GST No. <strong>{{ $productDetails->seller->gst_no }}</strong></h4>
                                <h4>PAN No. <strong>{{ $productDetails->seller->pan_no }}</strong></h4>
                                <h4><i class="fa fa-map-marker mr-1"></i>{{ $productDetails->seller->address }}</h4>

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
                                        <h4>Request Id :
                                            <strong>{{ $productDetails->id }}</strong>
                                        </h4>

                                        <h4>Scrap Type :
                                            <strong>{{ $productDetails->details->scrapType->scrap_type_name }}</strong>
                                        </h4>

                                        <h4>Scrap Color :
                                            <strong>{{ $productDetails->details->scrap_color }}</strong>
                                        </h4>
                                        <h4>Application :
                                            <strong>{{ $productDetails->details->application }}</strong>
                                        </h4>
                                        <h4>Supply Type :
                                            <strong>{{ $productDetails ? $productDetails->details->supply_type : $productDetails->supply_type }}</strong>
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
                                        <!-- <h4>Expected Price : <strong>{{ $productDetails->expected_price ?? '' }}</strong></h4> -->
                                        <h4>Price : <strong>{{ $productDetails->price }}</strong></h4>
                                        <h4>Validity :
                                            <strong>{{ $productDetails->validity ? dateFormat($productDetails->validity) : '' }}</strong>
                                        </h4>

                                        {{-- <div>
                                                @if (!$productDetails->rejected_at)
                                                    <form action="{{ route('sale.changevalidity') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="productId" value="{{ $productDetails->id }}">
                                        <div class="form-group" id="data_1">
                                            <div class="input-group date validity">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                <input type="text" name="validity" class="form-control" value="{{ $productDetails->validity ? simpleDate($productDetails->validity) : '' }}" placeholder="Validity">
                                            </div>
                                        </div>
                                        @error('validity')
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


                                        <input type="submit" class=" btn btn-primary" value="Submit">
                                        </form>
                                        @endif
                                    </div> --}}

                                </div>
                                <div class="col-7">
                                    <div class=" row">
                                        <h3><b> Status</b></h3>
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
                                            @if ($productDetails->picked_on)
                                            <h4>Order Picked :
                                                <strong>{{ dateTimeFormat($productDetails->picked_on) }}</strong>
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
                            <div class=" row">
                                @if ($productDetails->requestImages)
                                @foreach ($productDetails->requestImages as $key => $image)
                                <div class=" col-6 mt-3">
                                    <img src="{{ $image->image }}" alt="" height="100%" width="100%">
                                </div>
                                @endforeach
                                @endif
                            </div>
                            <hr>

                            @if ($productDetails->adminRating == 'null' || ($productDetails->adminRating == null && $productDetails->completed_on))
                            <!-- </div> -->
                            <div>
                                <form action="{{ route('sale-request.rating') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="seller_id" value="{{ $productDetails->seller->id }}">
                                    <input type="hidden" name="request_id" value="{{ $productDetails->id }}">
                                    <div class=" row">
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
                                    </div>
                                    <div class=" row">
                                        <div class=" col-4 mt-3">
                                            <h3>Business Transaction : </h3>
                                            <!-- <h3>Payment : </h3> -->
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
                                            <!-- <h3>Attitude : </h3> -->
                                            <h3>Rejection Level : </h3>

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
                                            <h3>Ontime Delivery : </h3>
                                            <!-- <h3>Professionalism : </h3> -->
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
                                            <h3>Shortage % : </h3>
                                            <!-- <h3>Other : </h3> -->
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
                            <!-- </div> -->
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
@section('script')
<script>
    var date = new Date();
    date.setDate(date.getDate());
    $('#data_1 .input-group.date').datepicker({
        todayBtn: "linked",
        keyboardNavigation: false,
        forceParse: false,
        calendarWeeks: true,
        autoclose: true,
        startDate: date
    });
</script>
@endsection