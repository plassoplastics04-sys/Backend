@extends('admin.layout.app')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{route('usermanagement.seller')}}"> Seller </a>/ Edit Offline Seller </h3>
            </div>
            <div class="ibox">
                <div class="ibox-content">
                    <form method="post" action="{{route('seller.savee')}}" id="myForm">
                        @csrf
                        <input type="hidden" value="{{$sellerDetails->id}}" name="id">
                        <div class=" ml-4">
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Mobile No</label>

                                <div class="col-sm-6"><input type="number" value="{{$sellerDetails->mobile_no}}" name="mobile_no"
                                        class="form-control" placeholder="Enter your mobile no  here">
                                    @error('mobile_no')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Name</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->name}}" name="name"
                                        class="form-control" placeholder="Enter your name  here">
                                    @error('name')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Email</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->email}}" name="email"
                                        class="form-control" placeholder="Enter your name  here">
                                    @error('email')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Company Name</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->company_name}}"
                                        name="company_name" class="form-control"
                                        placeholder="Enter your company name  here">
                                    @error('company_name')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row"><label class="col-sm-3 col-form-label">Business type</label>

                                <div class="col-sm-6">
                                    <select class="form-control m-b" name="business_type">
                                        <option value="">Select type of Business</option>
                                        <option value="1">Trader</option>
                                        <option value="2">Manufacturer</option>
                                        <option value="3">Recycler</option>
                                    </select>
                                    @error('business_type')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Company Pan No</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->pan_no}}" name="pan_no"
                                        class="form-control" placeholder="Enter pan no here">
                                    @error('pan_no')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group  row"><label class="col-sm-3 col-form-label">GST No.</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->gst_no}}" name="gst_no"
                                        class="form-control" placeholder="Enter GST No here">
                                    @error('gst_no')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Reason</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->accountLog[0]->reason??''}}" name="reason"
                                        class="form-control" placeholder="Enter reason">
                                    @error('reason')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>


                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Location</label>

                                <div class="col-sm-6">

                                    <input type="text" class="form-control pickup_country" name="location" id="location"
                                         placeholder="select location" readonly>
                                </div>
                            </div>
                            @error('latitude')
                            <p class="text-danger" role="alert">
                                <strong id="error">{{ $message }}</strong>
                            </p>
                            @enderror
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">
                            <input type="hidden" name="city" id="city">
                            <input type="hidden" name="state" id="state">
                            <input type="hidden" name="pincode" id="pincode">
                            <input type="hidden" name="address" id="address">
                            <div class="form-group  row">
                                <div class="col-sm-9">
                                    <input type="submit" class=" btn btn-primary float-right" value="save">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{asset('js/googlemap.js')}}"></script>

<script>
    $(".pickup_country").PlacePicker({
        btnClass: "btn btn-secondary btn-sm",
        key: "{{ env('MAP_APP_KEY') }}",
        center: {
            lat: 36.778259,
            lng: -119.417931
        },
        title: "Select Location",
        success: function (data, address, showId) {
            // const index = location_data.indexOf(data.formatted_address);
            // if (index > -1) {
            // location_data.splice(index, 1);
            // } else {
            // location_data.push(data.formatted_address);

            // }

            $("#latitude" + showId).val(data.latitude);
            $("#longitude" + showId).val(data.longitude);
            $("#country" + showId).val(data.country);
            $("#state" + showId).val(data.administrative_area_level_1)
            $("#city" + showId).val(data.locality);
            $("#postal_code" + showId).val(data.postal_code);
            $("#" + showId).val(data.formatted_address);
            // location_id++;

            $('#latitude').val(data.latitude);
            $('#longitude').val(data.longitude);
            $('#city').val(data.locality);
            $('#state').val(data.administrative_area_level_1);
            $('#pincode').val(data.postal_code);
            $('#address').val(data.formatted_address
);

            


        }
    });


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



$(document).ready(function () {            

    $('#myForm').validate({ // initialize the plugin
        rules: {
            mobile_no: {
                required: true,
            
            }, 
            name: {
                required: true,
            
            },
            email: {
                required: true,
            
            },
            company_name: {
                required: true,
            
            },
            pan_no: {
                required: false,
            
            },
            gst_no: {
                required: false,
            
            },
            business_type: {
                required: true,
            
            },
        
            reason: {
                required: true,
            
            },
            location: {
                required: true,
            
            },
            condition_of_scrap: {
                required: true,
            
            },
            


                        
        }
    });

});
</script>
@endsection
@extends('admin.layout.app')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{route('usermanagement.seller')}}"> Seller </a>/ Edit Seller </h3>
            </div>
            <div class="ibox">
                <div class="ibox-content">
                    <form method="post" action="{{route('seller.savee')}}" id="myForm">
                        @csrf
                        <input type="hidden" value="{{$sellerDetails->id}}" name="id">
                        <div class=" ml-4">
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Mobile No</label>

                                <div class="col-sm-6"><input type="number" value="{{$sellerDetails->mobile_no}}" name="mobile_no"
                                        class="form-control" placeholder="Enter your mobile no  here">
                                    @error('mobile_no')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Name</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->name}}" name="name"
                                        class="form-control" placeholder="Enter your name  here">
                                    @error('name')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Email</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->email}}" name="email"
                                        class="form-control" placeholder="Enter your name  here">
                                    @error('email')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Company Name</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->company_name}}"
                                        name="company_name" class="form-control"
                                        placeholder="Enter your company name  here">
                                    @error('company_name')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row"><label class="col-sm-3 col-form-label">Business type</label>

                                <div class="col-sm-6">
                                    <select class="form-control m-b" name="business_type">
                                        <option value="">Select type of Business</option>
                                        <option value="1">Trader</option>
                                        <option value="2">Manufacturer</option>
                                        <option value="3">Recycler</option>
                                    </select>
                                    @error('business_type')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Company Pan No</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->pan_no}}" name="pan_no"
                                        class="form-control" placeholder="Enter pan no here">
                                    @error('pan_no')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group  row"><label class="col-sm-3 col-form-label">GST No.</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->gst_no}}" name="gst_no"
                                        class="form-control" placeholder="Enter GST No here">
                                    @error('gst_no')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Reason</label>

                                <div class="col-sm-6"><input type="text" value="{{$sellerDetails->accountLog[0]->reason??''}}" name="reason"
                                        class="form-control" placeholder="Enter reason">
                                    @error('reason')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>


                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Location</label>

                                <div class="col-sm-6">

                                    <input type="text" class="form-control pickup_country" name="location" id="location"
                                         placeholder="select location" readonly>
                                </div>
                            </div>
                            @error('latitude')
                            <p class="text-danger" role="alert">
                                <strong id="error">{{ $message }}</strong>
                            </p>
                            @enderror
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">
                            <input type="hidden" name="city" id="city">
                            <input type="hidden" name="state" id="state">
                            <input type="hidden" name="pincode" id="pincode">
                            <input type="hidden" name="address" id="address">
                            <div class="form-group  row">
                                <div class="col-sm-9">
                                    <input type="submit" class=" btn btn-primary float-right" value="save">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{asset('js/googlemap.js')}}"></script>

<script>
    $(".pickup_country").PlacePicker({
        btnClass: "btn btn-secondary btn-sm",
        key: "{{ env('MAP_APP_KEY') }}",
        center: {
            lat: 36.778259,
            lng: -119.417931
        },
        title: "Select Location",
        success: function (data, address, showId) {
            // const index = location_data.indexOf(data.formatted_address);
            // if (index > -1) {
            // location_data.splice(index, 1);
            // } else {
            // location_data.push(data.formatted_address);

            // }

            $("#latitude" + showId).val(data.latitude);
            $("#longitude" + showId).val(data.longitude);
            $("#country" + showId).val(data.country);
            $("#state" + showId).val(data.administrative_area_level_1)
            $("#city" + showId).val(data.locality);
            $("#postal_code" + showId).val(data.postal_code);
            $("#" + showId).val(data.formatted_address);
            // location_id++;

            $('#latitude').val(data.latitude);
            $('#longitude').val(data.longitude);
            $('#city').val(data.locality);
            $('#state').val(data.administrative_area_level_1);
            $('#pincode').val(data.postal_code);
            $('#address').val(data.formatted_address
);

            


        }
    });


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



$(document).ready(function () {            

    $('#myForm').validate({ // initialize the plugin
        rules: {
            mobile_no: {
                required: true,
            
            }, 
            name: {
                required: true,
            
            },
            email: {
                required: true,
            
            },
            company_name: {
                required: true,
            
            },
            pan_no: {
                required: false,
            
            },
            gst_no: {
                required: false,
            
            },
            business_type: {
                required: true,
            
            },
        
            reason: {
                required: true,
            
            },
            location: {
                required: true,
            
            },
            condition_of_scrap: {
                required: true,
            
            },
            


                        
        }
    });

});
</script>
@endsection
