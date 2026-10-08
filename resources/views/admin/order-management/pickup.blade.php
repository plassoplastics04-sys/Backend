@extends('admin.layout.app')
<link href="{{asset('admin/css/plugins/clockpicker/clockpicker.css')}}" rel="stylesheet">
@section('content')


<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><h3><a href="{{route('custom.ordermanagement.sale')}}"> Sell Request </a>/Request Picking Status </a></h3>
            </div>
            <div class="ibox">
                <div class="ibox-content">
                    <form method="post"  id="pick-up" action="{{route( 'purchase.request.save') }}">
                        @csrf
                        <input type="hidden" name="productId" value="{{$productId}}" />
                        <div class="form-group  row" id="data_2">
                            <label class="col-sm-3 col-form-label">Date</label>
                            <div class="col-sm-6 input-group date">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text" class="form-control" value="" id="date" name="date" readonly>
                            </div>
                        </div>

                        <div class="col-ml-4">
                            <div class="form-group  row">
                                <label class="col-sm-3 col-form-label">Time </label>
                                <div class=" col-sm-6 input-group clockpicker" data-autoclose="true">
                                    <span class="input-group-addon">
                                        <span class="fa fa-clock-o"></span>
                                    </span>
                                    <input type="text" class="form-control" value="{{old('time')??''}}" name="time" id="time" readonly>

                                </div>
                            </div>
                        </div>

                        <div class="form-group  row"><label class="col-sm-3 col-form-label">Order Picked By Details</label>

                            <div class="col-sm-6"><input type="text" value="" name="order_picked_by_details" class="form-control">

                            </div>
                        </div>

                        <div class="form-group  row"><label class="col-sm-3 col-form-label">Location of Scrap</label>

                            <div class="col-sm-6">

                                <input type="text" class="form-control pickup_country" name="location_of_scrap" id="location_of_scrap" placeholder="Location of scrap" >
                            </div>
                        </div>

                        <div class="form-group  row"><label class="col-sm-3 col-form-label">Location of Delivery</label>

                            <div class="col-sm-6">

                                <input type="text" class="form-control pickup_country1" name="location_of_delivery" id="location_of_delivery" placeholder="Location of delivery" >
                            </div>
                        </div>

                        <br>
                        <h3> Order Logistics Details </h3><br>

                        <div class="form-group  row"><label class="col-sm-3 col-form-label">Vechicle Type</label>

                            <div class="col-sm-6"><input type="text" value="{{old('vechicle_type')}}" name="vechicle_type" class="form-control">
                                @error('vechicle_type')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group  row"><label class="col-sm-3 col-form-label">Vechile Number</label>

                            <div class="col-sm-6"><input type="text" value="{{old('vechile_no')}}" name="vechile_no" class="form-control">

                            </div>
                        </div>

                        <div class="form-group  row"><label class="col-sm-3 col-form-label">Driver Name</label>

                            <div class="col-sm-6"><input type="text" value="{{old('driver_name')}}" name="driver_name" class="form-control">

                            </div>
                        </div>

                        <div class="form-group  row"><label class="col-sm-3 col-form-label">Driver Mobile Number</label>

                            <div class="col-sm-6"><input type="text" value="{{old('driver_mobile_no')}}" name="driver_mobile_no" class="form-control">
                                @error('driver_mobile_no')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                                @enderror
                            </div>
                        </div>


                        <div class="form-group  row"><label class="col-sm-3 col-form-label">Reason</label>

                            <div class="col-sm-6"><input type="text" value="{{old('reason')}}" name="reason" class="form-control">
                                @error('reason')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                                @enderror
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
                        <input type="hidden" name="delivery_latitude" id="delivery_latitude">
                        <input type="hidden" name="delivery_longitude" id="delivery_longitude">
                        <input type="hidden" name="delivery_city" id="delivery_city">
                        <input type="hidden" name="delivery_state" id="delivery_state">
                        <input type="hidden" name="delivery_pincode" id="delivery_pincode">
                        <input type="hidden" name="delivery_address" id="delivery_address">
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

@endsection
@section('script')
<script src="{{asset('admin/js/plugins/clockpicker/clockpicker.js')}}"></script>
<script src="{{asset('js/googlemap.js')}}"></script>

<script>
    $('.clockpicker').clockpicker({
        showMeridian: false,
        twelvehour: true
    });
    $(".pickup_country").PlacePicker({
        btnClass: "btn btn-secondary btn-sm",
        key: "{{ env('MAP_APP_KEY') }}",
        center: {
            lat: 36.778259,
            lng: -119.417931
        },
        title: "Select Location",
        success: function(data, address, showId) {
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
            $('#address').val(data.formatted_address);




        }
    });
    $(".pickup_country1").PlacePicker({
        btnClass: "btn btn-secondary btn-sm",
        key: "{{ env('MAP_APP_KEY') }}",
        center: {
            lat: 36.778259,
            lng: -119.417931
        },
        title: "Select Location",
        success: function(data, address, showId) {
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

            $('#delivery_latitude').val(data.latitude);
            $('#delivery_longitude').val(data.longitude);
            $('#delivery_city').val(data.locality);
            $('#delivery_state').val(data.administrative_area_level_1);
            $('#delivery_pincode').val(data.postal_code);
            $('#delivery_address').val(data.formatted_address);




        }
    });


    // var date = new Date();
    // date.setDate(date.getDate());
    // $('#data_2 .input-group.date').datepicker({
    //     todayBtn: "linked",
    //     keyboardNavigation: false,
    //     forceParse: false,
    //     calendarWeeks: true,
    //     autoclose: true,
    //     startDate: new Date(pickupdate),
    //     // startDate: date,
    //     format:"dd/mm/yyyy"
    // });


    $('#date').on('keyup', function () {
                $(this).val('');
            });

    $('#time').on('keyup', function () {
        $(this).val('');
    });

    $(document).ready(function() {

        $('#pick-up').validate({ // initialize the plugin
            rules: {
                driver_mobile_no: {
                    required: true,
                    number: true,
                    minlength: 10,
                    maxlength: 10,

                },
                order_picked_by_details: {
                    required: true,


                },
                driver_name: {
                    required: true,

                },
                vechile_no: {
                    required: true,
                },
                vechicle_type: {
                    required: true,



                },

                reason: {
                    required: true,

                },
                location_of_scrap: {
                    required: true,
                },
                location_of_delivery: {
                    required: true,
                },




            }
        });

    });
</script>
@endsection
