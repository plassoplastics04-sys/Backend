@extends('admin.layout.app')
<link href="{{ asset('admin/css/plugins/clockpicker/clockpicker.css') }}" rel="stylesheet">
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><a href=" ">Request Payment Status </a></h3>
                </div>
                <div class="ibox">
                    <div class="ibox-content">
                        <form method="post" action="{{ route('update.payment.status') }}" id="paymentForm">
                            @csrf
                            <input type="hidden" name="productId" value="{{ $productId }}" />
                            <div class="form-group  row">
                                <label class="col-sm-3 col-form-label">Delivery Date</label>
                                <div class="col-sm-6 input-group ">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input
                                        type="text" class="form-control"
                                        value="{{ \Carbon\Carbon::parse($sellerAdminPayment[0]->date)->format('d/m/Y') }}"
                                        id="date" name="date" readonly>
                                </div>
                            </div>

                            <div class="col-ml-4">
                                <div class="form-group  row">
                                    <label class="col-sm-3 col-form-label">Delivery Time </label>
                                    <div class=" col-sm-6 input-group" data-autoclose="true">
                                        <span class="input-group-addon">
                                            <span class="fa fa-clock-o"></span>
                                        </span>
                                        <input type="text" class="form-control"
                                            value="{{ $sellerAdminPayment[0]->time }}" id="time" name="time"
                                            readonly>

                                    </div>
                                </div>
                            </div>

                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Order Picked By
                                    Details</label>

                                <div class="col-sm-6"><input type="text"
                                        value="{{ $sellerAdminPayment[0]->order_picked_by_details }}" readonly
                                        name="order_picked_by_details" class="form-control ">

                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <br>
                                        <h3>Order Payment Received By </h3>

                                    </thead>
                                    <tbody>

                                        <!-- table -->
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>

                                                    <tr>
                                                        <th scope="col">S.no</th>
                                                        <th scope="col">Due Date</th>
                                                        <th scope="col">Due Amount</th>
                                                        <th scope="col">Payment Date</th>
                                                        <th scope="col">Payment Mode</th>
                                                        <th scope="col">Paid Amount</th>
                                                        <th scope="col">Bank Name</th>
                                                        <th scope="col">Reference Number</th>
                                                        <th scope="col">Remarks</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($sellerAdminPayment->count())
                                                        @foreach ($sellerAdminPayment as $key => $payment_schedule)
                                                            <tr>
                                                                <th scope="row">{{ ++$key }}</th>
                                                                <td>
                                                                    <input type="hidden"
                                                                        name="payment_status[{{ $key }}][seller_admin_payment_statuse_id]"
                                                                        value="{{ $payment_schedule->id }}">
                                                                    <div class="form-group  row" id="data_2">
                                                                        <div class="col-sm-12 input-group date">
                                                                            <span class="input-group-addon"><i
                                                                                    class="fa fa-calendar"></i></span>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ \Carbon\Carbon::parse($payment_schedule->scheduled_date)->format('d/m/Y') }}"
                                                                                readonly
                                                                                name="payment_status[{{ $key }}][due_date]">
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td><input type="text" id=""
                                                                        class="form-control"
                                                                        value="{{ $payment_schedule->due_amount }}"
                                                                        name="payment_status[{{ $key }}][due_amount]"
                                                                        readonly>
                                                                </td>
                                                                <td>
                                                                    <div class="form-group  row" id="data_2">
                                                                        <div class="col-sm-12 input-group date">
                                                                            <span class="input-group-addon"><i
                                                                                    class="fa fa-calendar"></i></span>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $payment_schedule->payment_date ?\Carbon\Carbon::parse($payment_schedule->payment_date)->format('d/m/Y'): '' }}"
                                                                                readonly
                                                                                name="payment_status[{{ $key }}][payment_date]">
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td><input type="text" id=""
                                                                        class="form-control"
                                                                        value="{{ $payment_schedule->payment_mode ?? '' }}"
                                                                        name="payment_status[{{ $key }}][payment_mode]">
                                                                </td>
                                                                <td><input type="text" id=""
                                                                        class="form-control"
                                                                        value="{{ $payment_schedule->paid_amount ?? '' }}"
                                                                        name="payment_status[{{ $key }}][paid_amount]">
                                                                </td>
                                                                <td><input type="text" id=""
                                                                        class="form-control"
                                                                        value="{{ $payment_schedule->bank_name ?? '' }}"
                                                                        name="payment_status[{{ $key }}][bank_name]">
                                                                </td>
                                                                <td><input type="text" id=""
                                                                        class="form-control"
                                                                        value="{{ $payment_schedule->reference_number ?? '' }}"
                                                                        name="payment_status[{{ $key }}][reference_number]">
                                                                </td>
                                                                <td><input type="text" id=""
                                                                        class="form-control"
                                                                        value="{{ $payment_schedule->remarks ?? '' }}"
                                                                        name="payment_status[{{ $key }}][remarks]">
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif

                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="form-group  row">
                                            <div class="col-sm-9">
                                                <input type="submit" class=" btn btn-primary float-right"
                                                    value="save">
                                            </div>
                                        </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        @endsection
        @section('script')
            <script src="{{ asset('admin/js/plugins/clockpicker/clockpicker.js') }}"></script>\
            <script src="{{ asset('js/googlemap.js') }}"></script>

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

                    $('#paymentForm').validate({ // initialize the plugin
                        rules: {
                            date: {
                                required: true,
                            },
                            time: {
                                required: true,

                            },

                            reason: {
                                required: true,

                            },


                        }
                    });

                });
            </script>
        @endsection
