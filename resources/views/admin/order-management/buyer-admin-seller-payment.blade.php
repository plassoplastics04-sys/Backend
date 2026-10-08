@extends('admin.layout.app')
<link href="{{ asset('admin/css/plugins/clockpicker/clockpicker.css') }}" rel="stylesheet">
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3>
                        <h3><a href="{{ route('inventory') }}"> Buyer Request </a>/ Seller Order
                            Payment Status </a></h3>
                </div>
                <div class="ibox">
                    <div class="ibox-content">


                        <form method="post" id="payment_status" action="{{ route('seller.payment.response') }}">
                            @csrf
                            <input type="hidden" name="request_id" value="{{ $request_id }}" />
                            <!-- <input type="hidden" name="step" value="1">
                                                <input type="hidden" name="type" value="1"> -->




                            <div class="form-group  row" id="data_2">
                                <label class="col-sm-3 col-form-label">Delivery Date</label>
                                <div class="col-sm-6 input-group date">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input
                                        type="text" readonly class="form-control" value="" id="date"
                                        name="date">
                                </div>
                            </div>

                            <div class="col-ml-4">
                                <div class="form-group  row">
                                    <label class="col-sm-3 col-form-label">Delivery Time </label>
                                    <div class=" col-sm-6 input-group clockpicker" data-autoclose="true">
                                        <span class="input-group-addon">
                                            <span class="fa fa-clock-o"></span>
                                        </span>
                                        <input type="text" class="form-control" value="{{ old('time') ?? '' }}" readonly
                                            name="time" id="time">

                                    </div>
                                </div>
                            </div>

                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Order Picked By
                                    Deatils</label>

                                <div class="col-sm-6"><input type="text" value="{{ old('order_picked_by_details') }}"
                                        name="order_picked_by_details" class="form-control">

                                </div>
                            </div>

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
                                        @if ($payment_schedules->count())
                                            @foreach ($payment_schedules as $key => $payment_schedule)
                                                <tr>
                                                    <th scope="row">{{ ++$key }}</th>
                                                    <td>
                                                        <div class="form-group  row">
                                                            <div class="col-sm-12 input-group">
                                                                {{-- <span class="input-group-addon"><i
                                                                        class="fa fa-calendar"></i></span> --}}
                                                                <input type="text" class="form-control"
                                                                    value="{{ \Carbon\Carbon::parse($payment_schedule->scheduled_date)->format('Y-m-d') }}"
                                                                    readonly
                                                                    name="payment_status[{{ $key }}][due_date]">
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><input type="text" id="" class="form-control"
                                                            name="payment_status[{{ $key }}][due_amount]"
                                                            value="{{ $payment_schedule->scheduled_amount }}" readonly>
                                                    </td>
                                                    <td>
                                                        <div class="form-group  row" id="data_1">
                                                            <div class="col-sm-12 input-group date">
                                                                <span class="input-group-addon"><i
                                                                        class="fa fa-calendar"></i></span>
                                                                <input type="text" class="form-control" value=""
                                                                    readonly
                                                                    name="payment_status[{{ $key }}][payment_date]">
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><input type="text" id="" class="form-control"
                                                            name="payment_status[{{ $key }}][payment_mode]"></td>
                                                    <td><input type="text" id="" class="form-control"
                                                            name="payment_status[{{ $key }}][paid_amount]"></td>
                                                    <td><input type="text" id="" class="form-control"
                                                            name="payment_status[{{ $key }}][bank_name]"></td>
                                                    <td><input type="text" id="" class="form-control"
                                                            name="payment_status[{{ $key }}][reference_number]">
                                                    </td>
                                                    <td><input type="text" id="" class="form-control"
                                                            name="payment_status[{{ $key }}][remarks]"></td>
                                                </tr>
                                            @endforeach
                                        @endif





                                    </tbody>
                                </table>
                            </div>

                            <!-- </table> -->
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
        var date = new Date();
        date.setDate(date.getDate());
        $('#data_1 .input-group.date').datepicker({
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

            $('#payment_status').validate({ // initialize the plugin
                rules: {

                    order_picked_by_details: {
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
