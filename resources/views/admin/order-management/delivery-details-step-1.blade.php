@extends('admin.layout.app')
<link href="{{ asset('admin/css/plugins/clockpicker/clockpicker.css') }}" rel="stylesheet">
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3>
                        <h3><a href="{{ route('inventory') }}"> Inventory Management </a>/Dispatched Details
                            </a></h3>
                </div>
                <div class="ibox">
                    <div class="ibox-content">
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 20%" aria-valuenow="20"
                                aria-valuemin="0" aria-valuemax="20"></div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>Vehicle reaching at warehouse status</div>
                            <div>Vehicle loading status</div>
                            <div>Vehicle left status</div>
                            <div>Vehicle reaching status</div>
                            <div>Vehicle unloading status</div>

                        </div>
                        <form method="post" id="dispatch" action="{{ route('delivery.details.save') }}">
                            @csrf
                            <input type="hidden" name="request_id" value="{{ $request_id }}" />
                            <input type="hidden" name="step" value="1">
                            <input type="hidden" name="type" value="1">
                            <h3> Vechile Details </h3><br>

                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Vechicle Type</label>

                                <div class="col-sm-6"><input type="text" value="{{ old('vehicle_type') }}"
                                        name="vehicle_type" class="form-control">
                                    @error('vehicle_type')
                                        <p class="text-danger" role="alert">
                                            <strong id="error">{{ $message }}</strong>
                                        </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Vechile Number</label>

                                <div class="col-sm-6"><input type="text" value="{{ old('vehicle_no') }}"
                                        name="vehicle_no" class="form-control">

                                </div>
                            </div>

                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Driver Name</label>

                                <div class="col-sm-6"><input type="text" value="{{ old('driver_name') }}"
                                        name="driver_name" class="form-control">

                                </div>
                            </div>

                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Driver Mobile Number</label>

                                <div class="col-sm-6"><input type="text" value="{{ old('driver_mobile_no') }}"
                                        name="driver_mobile_no" class="form-control">
                                    @error('driver_mobile_no')
                                        <p class="text-danger" role="alert">
                                            <strong id="error">{{ $message }}</strong>
                                        </p>
                                    @enderror
                                </div>
                            </div>
                            <br>

                            <h3> Vechicle Reaching Warehouse </h3><br>

                            <div class="form-group  row" id="data_2">
                                <label class="col-sm-3 col-form-label">Date</label>
                                <div class="col-sm-6 input-group date">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input
                                        autocomplete="off" type="text" class="form-control" value="" id="date"
                                        name="date" readonly>
                                </div>
                            </div>

                            <div class="col-ml-4">
                                <div class="form-group  row">
                                    <label class="col-sm-3 col-form-label">Time </label>
                                    <div class=" col-sm-6 input-group clockpicker" data-autoclose="true">
                                        <span class="input-group-addon">
                                            <span class="fa fa-clock-o"></span>
                                        </span>
                                        <input type="text" autocomplete="off" class="form-control"
                                            value="{{ old('time') ?? '' }}" name="time" id="time" readonly>

                                    </div>
                                </div>
                            </div>


                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Reason</label>

                                <div class="col-sm-6"><input type="text" value="{{ old('reason') }}" name="reason"
                                        class="form-control">
                                    @error('reason')
                                        <p class="text-danger" role="alert">
                                            <strong id="error">{{ $message }}</strong>
                                        </p>
                                    @enderror
                                </div>
                            </div>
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
    <script src="{{ asset('admin/js/plugins/clockpicker/clockpicker.js') }}"></script>
    <script src="{{ asset('js/googlemap.js') }}"></script>

    <script>
        $('.clockpicker').clockpicker({
            showMeridian: false,
            twelvehour: true
        });


        var date = new Date();
        date.setDate(date.getDate());
        $('#data_2 .input-group.date').datepicker({
            todayBtn: "linked",
            keyboardNavigation: false,
            forceParse: false,
            calendarWeeks: true,
            autoclose: true,
            startDate: date,
            format: "dd/mm/yyyy"
        });


        $('#date').on('keyup', function() {
            $(this).val('');
        });

        $('#time').on('keyup', function() {
            $(this).val('');
        });

        $(document).ready(function() {

            $('#dispatch').validate({ // initialize the plugin
                rules: {
                    driver_mobile_no: {
                        required: true,
                        number: true,
                        minlength: 10,
                        maxlength: 10,

                    },

                    driver_name: {
                        required: true,

                    },
                    vehicle_no: {
                        required: true,
                    },
                    vehicle_type: {
                        required: true,



                    },

                    reason: {
                        required: true,

                    },
                    date: {
                        required: true,

                    },
                    time: {
                        required: true,

                    }
                }
            });

        });
    </script>
@endsection
