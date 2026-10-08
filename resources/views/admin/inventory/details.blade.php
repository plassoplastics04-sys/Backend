@extends('admin.layout.app')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><a href="{{ route('inventory') }}"> Inventory </a>/Inventory Details </h3>
                </div>
                <div class="wrapper wrapper-content">
                    <div class="row animated fadeInRight">
                        <div class="col-md-4">
                            <div class="ibox">
                                <div class="ibox-title">
                                    <h5>Seller Profile Detail</h5>
                                </div>
                                <div class="ibox-content  border-left-right">
                                    <img alt="image" class="img-fluid"
                                        src=" {{ $productDetails->seller ? $productDetails->seller->image : (Auth::user()->image ? url(Auth::user()->image) : '') }}"
                                        width="150" height="150">
                                </div>
                                {{-- @dd($productDetails->seller) --}}
                                <div class="ibox-content profile-content">
                                    <h4>Name : <strong>{{ $productDetails->admin->name }}</strong></h4>
                                    <h4>Mobile No. : <strong>{{ $productDetails->admin->mobile_no ?? '-' }}</strong></h4>
                                    <h4>Email : <strong>{{ $productDetails->admin->email ?? '-' }}</strong></h4>
                                    <h4>Company Name : <strong>Plasso</strong></h4>
                                    {{-- <h4>GST No. <strong>{{$productDetails->seller?$productDetails->seller->gst_no:'-'}}</strong></h4>
                                <h4>PAN No. <strong>{{$productDetails->seller?$productDetails->seller->pan_no:'-'}}</strong></h4> --}}
                                    {{-- @if ($productDetails->product_type == 1)
                                    <h4>City : <strong>{{$productDetails->seller?$productDetails->seller->city:'-'}}</strong></h4>
                                    <h4>State : <strong>{{$productDetails->seller?$productDetails->seller->state:'-'}}</strong></h4>
                                    <h4>Pincode : <strong>{{$productDetails->seller?$productDetails->seller->pincode:'-'}}</strong></h4>
                                    <h4><i class="fa fa-map-marker mr-1"></i>{{$productDetails->seller?$productDetails->seller->address:'-'}}</h4>
                                @else
                                    <input type="hidden"  id="admin_latitude" value="{{$productDetails->latitude}}">
                                    <input type="hidden"  id="admin_longitude" value="{{$productDetails->longitude}}">
                                    <div id="adminLocation">                                       
                                        
                                    </div>
                                @endif --}}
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
                                        <div class=" col-8">
                                            <h4>Scrap Type :
                                                <strong>{{ $productDetails->details->scrapType->scrap_type_name }}</strong>
                                            </h4>
                                            <h4>Scrap Color :
                                                <strong>{{ $productDetails->details->scrap_color }}</strong>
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
                                            <h4>Quantity : <strong>{{ $productDetails->quantity }}</strong></h4>
                                            <h4>Quantity Unit :
                                                <strong>{{ $productDetails->quantityUnit->unit_name }}</strong></h4>
                                            <h4>Expected Price : <strong>{{ $productDetails->expected_price ?? '' }}</strong>
                                            </h4>
                                            <h4>Price : <strong>{{ $productDetails->price }}</strong></h4>
                                            <h4>Validity :
                                                <strong>{{ $productDetails->validity ? dateFormat($productDetails->validity) : '' }}</strong>
                                            </h4>

                                            <!-- <div>
                                                @if ($productDetails->product_status == config('constants.PRODUCTSTATUS.AVAILABLE'))
                                                    <form action="{{ route('product.changevalidity') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="productId"
                                                            value="{{ $productDetails->id }}">
                                                        <div class="form-group" id="data_1">
                                                            <div class="input-group date validity">
                                                                <span class="input-group-addon"><i
                                                                        class="fa fa-calendar"></i></span>
                                                                <input type="text" name="validity" class="form-control"
                                                                    value="{{ $productDetails->validity ? simpleDate($productDetails->validity) : '' }}"
                                                                    placeholder="Validity">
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



                                                        <input type="submit" class=" btn btn-primary"
                                                            value="Change Validity">
                                                    </form>
                                                @endif
                                            </div> -->

                                        </div>
                                        {{-- <div class="col-7">
                                        <div class=" row">
                                            <h3>Status</h3>
                                            <div class=" col-12">
                                                <h4>Request Placed :
                                                    <strong>{{dateTimeFormat($productDetails->created_at)}}</strong></h4>
    
                                            </div>
                                            <div class=" col-12">
                                                @if ($productDetails->accepted_at) <h4>Order is in process :
                                                    <strong>{{dateTimeFormat($productDetails->accepted_at)}}</strong></h4>
                                                @endif
                                            </div>
                                            <div class=" col-12">
                                                @if ($productDetails->dispatched_on) <h4>Order Dispatched :
                                                    <strong>{{dateTimeFormat($productDetails->dispatched_on)}}</strong></h4>
                                                @endif
                                            </div>
                                            <div class=" col-12">
                                                @if ($productDetails->completed_on) <h4>Order Completed :
                                                    <strong>{{dateTimeFormat($productDetails->completed_on)}}</strong></h4>
                                                @endif
                                            </div>
                                        </div>
                                    </div> --}}
                                        <hr>

                                        <div class=" row">
                                            @if ($productDetails->requestImages)
                                                @foreach ($productDetails->requestImages as $key => $image)
                                                    <div class=" col-6  mt-2">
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
    <script type="text/javascript" src="http://maps.googleapis.com/maps/api/js?key=AIzaSyBTL7wE0eBYvYPjWtdJohqCvtUB5-nK_VM">
    </script>
    <script>
        $(document).ready(function() {
            var lat = parseFloat(document.getElementById("admin_latitude").value);
            if (lat) {
                GetAddress();
            }
        });

        function GetAddress() {
            var lat = parseFloat(document.getElementById("admin_latitude").value);
            var lng = parseFloat(document.getElementById("admin_longitude").value);
            var latlng = new google.maps.LatLng(lat, lng);
            var geocoder = geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                'latLng': latlng
            }, function(results, status) {
                if (status == google.maps.GeocoderStatus.OK) {
                    if (results[1]) {

                        $('#adminLocation').html(
                            `<h4><i class="fa fa-map-marker mr-1"></i>${ results[1].formatted_address}</h4>`);

                    }
                }
            });
        }
    </script>
@endsection
