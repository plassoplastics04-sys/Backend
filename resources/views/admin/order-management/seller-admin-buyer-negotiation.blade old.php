@extends('admin.layout.app')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><a href="{{ route('custom.ordermanagement.purchase') }}"> Purchase Request </a>/ Negotiation Status
                    </h3>
                </div>
                @if ($errors)
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                @endif
                <div class="col-md-12">
                    <div class="ibox">
                        <div class="ibox-title">
                            <h5>Seller Personal Detail</h5>
                        </div>
                        <div class="ibox-content">
                            <div class=" row">
                                <div class=" col-6">
                                    <h4>Name : <strong>{{ $orderDetails->user->name }}</strong></h4>
                                </div>

                                <div class=" col-6">
                                    <h4>Mobile No. : <strong>{{ $orderDetails->user->mobile_no }}</strong></h4>
                                </div>

                                <div class=" col-6">
                                    <h4>Email : <strong>{{ $orderDetails->user->email }}</strong></h4>
                                </div>

                                <div class=" col-6">
                                    <h4>Company Name : <strong>{{ $orderDetails->user->company_name }}</strong></h4>
                                </div>

                                <div class=" col-6">
                                    <h4>GST No. <strong>{{ $orderDetails->user->gst_no }}</strong></h4>
                                </div>
                                {{-- <h4>PAN No. <strong>{{ $orderDetails->user->pan_no }}</strong></h4> --}}
                            </div>

                            <div class=" col-6">
                                <h4><i class="fa fa-map-marker mr-1"></i>{{ $orderDetails->user->address }}</h4>
                            </div>

                        </div>

                    </div>
                </div>
                <div class="ibox ">
                    <div class="ibox-title">
                        <div class="col-lg-12">
                            <div class="tabs-container">
                                <ul class="nav nav-tabs">
                                    <li><a class="nav-link active" data-toggle="tab" href="#successful">Successful
                                            Negotiation </a></li>
                                    <li><a class="nav-link" data-toggle="tab" href="#failed-negotiation">Failed
                                            Negotiation</a></li>
                                </ul>
                                <div class="tab-content">
                                    <div id="successful" class="tab-pane active">
                                        <div class="ibox-title">
                                            <h5>Request Details</h5>
                                        </div>
                                        <div class="ibox-content">
                                            <div class="row">
                                                <div class="col-6">
                                                    <h4>Request Id :
                                                        <strong>{{ $orderDetails->id }}</strong>
                                                    </h4>
                                                </div>
                                                <div class="col-6">
                                                    <h4>Request Date :
                                                        <strong>{{ $orderDetails->created_at ? \Carbon\Carbon::parse($orderDetails->created_at)->format('d M Y H:i a') : '' }}</strong>
                                                    </h4>
                                                </div>
                                                <div class="col-6">
                                                    <h4>Requested Item :
                                                        <strong>{{ $orderDetails->details->scrapType->scrap_type_name }}</strong>

                                                    </h4>
                                                </div>
                                                <div class="col-6">
                                                    <h4>Requested Quantity :
                                                        <strong>{{ $orderDetails->quantity }}
                                                            {{ $orderDetails->quantityUnit->unit_name }}</strong>

                                                    </h4>
                                                </div>
                                                <div class="col-6">
                                                    <h4>Requested Price :
                                                        <strong>{{ $orderDetails->price }} / Unit
                                                        </strong>

                                                    </h4>
                                                </div>
                                                <div class="col-6">
                                                    <h4>Request Type :
                                                        <strong>{{ $orderDetails->order_type == 1 ? 'Request' : 'Custom Request' }}</strong>
                                                    </h4>
                                                </div>
                                            </div>
                                            <hr>
                                            <form method="post" id="negotiation-form"
                                                action="{{ route('saveresponse.request.negotiation') }}">
                                                @csrf
                                                <input type="hidden" name="response_id" value="{{ $orderDetails->id }}" />
                                                <div class="row">
                                                    <div class="col-2">
                                                        <h3>
                                                            Price</h3>
                                                    </div>
                                                    <div class="col-3">
                                                        <input type="number" value="{{ old('negotiated_price') }}"
                                                            name="negotiated_price" class="form-control"
                                                            id="negotiated_price" placeholder="Unit price" min="0"
                                                            onkeyup="enableFileds()">
                                                        @error('negotiated_price')
                                                            <p class="text-danger" role="alert">
                                                                <strong id="error">{{ $message }}</strong>
                                                            </p>
                                                        @enderror
                                                    </div>
                                                    <div class="col-2">
                                                        <h3> Total Price</h3>
                                                    </div>
                                                    <div class="col-2">
                                                        <input type="text" class="form-control" id="totalamount"
                                                            readonly>
                                                    </div>
                                                    <div class="col-2">
                                                        <strong class=" text-danger" id="neg_error"></strong>
                                                    </div>
                                                </div>


                                                <div class="row mt-3">
                                                    <div class=" col-4">
                                                        <h3>Scheduled Date</h3>

                                                    </div>
                                                    <div class=" col-3">
                                                        <h3>Scheduled Amount</h3>

                                                    </div>
                                                    <div class=" col-4">
                                                        <h3>Remark</h3>

                                                    </div>
                                                </div>
                                                <div class="form_field">
                                                    @if (old('payment_terms') ? count(old('payment_terms')) : 0)
                                                        @foreach (old('payment_terms') as $payment_terms_key => $payment_terms_value)
                                                            <div class="row">
                                                                <div class=" col-4">
                                                                    <div class="form-group" id="scheduledate">
                                                                        <div class="input-group date">
                                                                            <span class="input-group-addon"><i
                                                                                    class="fa fa-calendar"></i></span>
                                                                            <input type="text" class="form-control "
                                                                                value="{{ $payment_terms_value['schedule_date'] }}"
                                                                                name="payment_terms[{{ $payment_terms_key }}][schedule_date]"
                                                                                readonly>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                                @error('payment_terms.' . $payment_terms_key .
                                                                    '.schedule_date')
                                                                    <p class="text-danger" role="alert">
                                                                        <strong id="error">{{ $message }}</strong>
                                                                    </p>
                                                                @enderror
                                                                <div class="col-3 form-group">
                                                                    <input type="number"
                                                                        class="form-control  schedule_amount"
                                                                        name="payment_terms[{{ $payment_terms_key }}][schedule_amount]"
                                                                        value="{{ $payment_terms_value['schedule_amount'] }}"
                                                                        onkeyup="getScheduleAmount()">
                                                                </div>
                                                                @error('payment_terms.' . $payment_terms_key .
                                                                    '.schedule_amount')
                                                                    <p class="text-danger" role="alert">
                                                                        <strong id="error">{{ $message }}</strong>
                                                                    </p>
                                                                @enderror
                                                                <div class="col-4 form-group">
                                                                    <input type="text" id=""
                                                                        class="form-control "
                                                                        name="payment_terms[{{ $payment_terms_key }}][remarks]">
                                                                </div>
                                                                @error('payment_terms.' . $payment_terms_key . '.remarks')
                                                                    <p class="text-danger" role="alert">
                                                                        <strong id="error">{{ $message }}</strong>
                                                                    </p>
                                                                @enderror
                                                                <div class="col-1">
                                                                    @if ($payment_terms_key == 0)
                                                                        <span class="input-group-btn ml-3 mt-2">
                                                                            <button class="btn btn-warning add-more-item1 "
                                                                                type="button"><i
                                                                                    class="fa fa-plus-square"></i></button>
                                                                        </span>
                                                                    @else
                                                                        <span class="input-group-btn ml-3 mt-2">
                                                                            <button class="btn btn-danger remove-item1 "
                                                                                type="button"><i
                                                                                    class="fa fa-minus-square"></i></button>
                                                                        </span>
                                                                    @endif

                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="row">
                                                            <div class=" col-4">
                                                                <div class="form-group" id="scheduledate">
                                                                    <div class="input-group date">
                                                                        <span class="input-group-addon"><i
                                                                                class="fa fa-calendar"></i></span>
                                                                        <input type="text"
                                                                            class="form-control disable-input"
                                                                            value=""
                                                                            name="payment_terms[0][schedule_date]"
                                                                            readonly>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-3 form-group">
                                                                <input type="number"
                                                                    class="form-control disable-input schedule_amount"
                                                                    name="payment_terms[0][schedule_amount]"
                                                                    onkeyup="getScheduleAmount()">
                                                            </div>
                                                            <div class="col-4 form-group">
                                                                <input type="text" id=""
                                                                    class="form-control disable-input"
                                                                    name="payment_terms[0][remarks]">
                                                            </div>
                                                            <div class="col-1">
                                                                <span class="input-group-btn ml-3 mt-2">
                                                                    <button class="btn btn-warning add-more-item1 "
                                                                        type="button"><i
                                                                            class="fa fa-plus-square"></i></button>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class=" row">
                                                    <div class="table-responsive">
                                                        <table class="table">
                                                            <thead>
                                                                <br>
                                                                <h3>Delivery Terms </h3>
                                                                <tr>
                                                                    <th scope="col">S.no</th>
                                                                    <th scope="col">Delivery Step</th>
                                                                    <th scope="col">Scheduled Date</th>
                                                                    <th scope="col">Scheduled Time</th>
                                                                    <th scope="col">Remarks</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @if (old('delivery_terms') ? count(old('delivery_terms')) : 0)
                                                                    @foreach (old('delivery_terms') as $delivery_terms_key => $delivery_terms_value)
                                                                        <tr>
                                                                            <th scope="row">
                                                                                {{ $delivery_terms_key + 1 }}</th>
                                                                            <td><input type="text" id=""
                                                                                    class="form-control"
                                                                                    value="{{ $delivery_terms_key == 0 ? 'Pickup' : 'Delivery' }}"
                                                                                    readonly
                                                                                    name="delivery_terms[{{ $delivery_terms_key }}][delivery_step]">
                                                                            </td>
                                                                            <td>
                                                                                <div class="form-group  row"
                                                                                    id="scheduledate">
                                                                                    <div class="col-12 input-group date">
                                                                                        <span class="input-group-addon"><i
                                                                                                class="fa fa-calendar"></i></span>
                                                                                        <input type="text"
                                                                                            class="form-control"
                                                                                            value="{{ $delivery_terms_value['schedule_date'] }}"
                                                                                            id="pickupdate"
                                                                                            name="delivery_terms[{{ $delivery_terms_key }}][schedule_date]"
                                                                                            readonly>
                                                                                    </div>

                                                                                </div>
                                                                                @error('delivery_terms.' .
                                                                                    $delivery_terms_key . '.schedule_date')
                                                                                    <p class="text-danger" role="alert">
                                                                                        <strong
                                                                                            id="error">{{ $message }}</strong>
                                                                                    </p>
                                                                                @enderror

                                                                            </td>
                                                                            <td>
                                                                                <div class=" col-12 input-group clockpicker"
                                                                                    data-autoclose="true">
                                                                                    <span class="input-group-addon">
                                                                                        <span class="fa fa-clock-o"></span>
                                                                                    </span>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        value="{{ $delivery_terms_value['schedule_time'] }}"
                                                                                        name="delivery_terms[{{ $delivery_terms_key }}][schedule_time]"
                                                                                        readonly>

                                                                                </div>
                                                                                @error('delivery_terms.' .
                                                                                    $delivery_terms_key . '.schedule_time')
                                                                                    <p class="text-danger" role="alert">
                                                                                        <strong
                                                                                            id="error">{{ $message }}</strong>
                                                                                    </p>
                                                                                @enderror
                                                                            </td>
                                                                            <td><input type="text" id=""
                                                                                    class="form-control"
                                                                                    value="{{ $delivery_terms_value['remarks'] }}"
                                                                                    name="delivery_terms[{{ $delivery_terms_key }}][remarks]">
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @else
                                                                    @for ($i = 0; $i < 2; $i++)
                                                                        <tr>
                                                                            <th scope="row">
                                                                                {{ $i + 1 }}</th>
                                                                            <td><input type="text" id=""
                                                                                    class="form-control"
                                                                                    value="{{ $i == 0 ? 'Pickup' : 'Delivery' }}"
                                                                                    readonly
                                                                                    name="delivery_terms[{{ $i }}][delivery_step]">
                                                                            </td>
                                                                            <td>
                                                                                <div class="form-group  row"
                                                                                    id="scheduledate">
                                                                                    <div class="col-12 input-group date">
                                                                                        <span class="input-group-addon"><i
                                                                                                class="fa fa-calendar"></i></span>
                                                                                        <input type="text"
                                                                                            class="form-control"
                                                                                            value="" id="pickupdate"
                                                                                            name="delivery_terms[{{ $i }}][schedule_date]"
                                                                                            readonly>
                                                                                    </div>

                                                                                </div>
                                                                            </td>
                                                                            <td>
                                                                                <div class=" col-12 input-group clockpicker"
                                                                                    data-autoclose="true">
                                                                                    <span class="input-group-addon">
                                                                                        <span class="fa fa-clock-o"></span>
                                                                                    </span>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="delivery_terms[{{ $i }}][schedule_time]"
                                                                                        readonly>

                                                                                </div>
                                                                            </td>
                                                                            <td><input type="text" id=""
                                                                                    class="form-control"
                                                                                    name="delivery_terms[{{ $i }}][remarks]">
                                                                            </td>
                                                                        </tr>
                                                                    @endfor
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="form-group  row"><label class="col-sm-5 col-form-label">Give
                                                        Reason</label>

                                                    <div class="col-sm-6"><input type="text"
                                                            value="{{ old('reason') }}" required name="reason"
                                                            class="form-control" placeholder="Enter reason">
                                                        @error('reason')
                                                            <p class="text-danger" role="alert">
                                                                <strong id="error">{{ $message }}</strong>
                                                            </p>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="form-group  row">
                                                    <div class="col-sm-10">
                                                        <input type="submit" class=" btn btn-primary float-right"
                                                            value="Submit">
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <div id="failed-negotiation" class="tab-pane">
                                        <div class="ibox-title">
                                            <div class="ibox-content">
                                                <div class="form-group  row"><label class="col-sm-2 col-form-label">Give
                                                        Reason</label>

                                                    <form method="post"
                                                        action="{{ route('failed.negotiation.submit') }}"
                                                        id="failed_negotiation">
                                                        @csrf
                                                        <input type="hidden" name="order_id"
                                                            value="{{ $orderDetails->id }}" />

                                                        <div class="col-sm-12"><input type="text"
                                                                value="{{ old('failed_reason') }}" name="failed_reason"
                                                                class="form-control" placeholder="Enter reason">
                                                            @error('reason')
                                                                <p class="text-danger" role="alert">
                                                                    <strong id="error">{{ $message }}</strong>
                                                                </p>
                                                            @enderror
                                                        </div>
                                                </div>
                                                <div class="form-group  row">
                                                    <div class="col-sm-7">
                                                        <input type="submit" class=" btn btn-primary float-right"
                                                            value="Submit">
                                                    </div>
                                                </div>
                                                </form>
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
    </div>
@endsection

@section('script')
    <script>
        $('.clockpicker').clockpicker({
            showMeridian: false,
            twelvehour: true
        });
        $('#scheduledate .input-group.date').datepicker({
            todayBtn: "linked",
            keyboardNavigation: false,
            forceParse: true,
            calendarWeeks: true,
            autoclose: true,
            format: "dd/mm/yyyy",
            startDate: new Date(new Date("{{ $orderDetails->created_at }}"))
        });






        $(document).ready(function() {

            // $("#failed_negotiation").submit(function() {
            //     alert("Submitted");
            // });

            $('#failed_negotiation').validate({ // initialize the plugin
                rules: {
                    failed_reason: {
                        required: true
                    }
                }
            });


            $(".disable-input").prop('disabled', true);
            $('#negotiation-form').validate({ // initialize the plugin
                rules: {
                    negotiated_price: {
                        required: true,
                        number: true,
                    },
                    "delivery_terms[0][schedule_date]": {
                        required: true,

                    },
                    "delivery_terms[1][schedule_date]": {
                        required: true,
                    },
                    "delivery_terms[0][schedule_time]": {
                        required: true,

                    },
                    "delivery_terms[1][schedule_time]": {
                        required: true,
                    },
                    "payment_terms[0][schedule_date]": {
                        required: true,

                    },
                    "payment_terms[0][schedule_amount]": {
                        required: true,

                    }

                }
            });

        });


        function enableFileds() {
            let neg_price = $('#negotiated_price').val();
            if (neg_price != '' && neg_price != 0) {
                let quantity = "{{ $orderDetails->quantity }}";
                $('#totalamount').val(neg_price * quantity);
                $(".disable-input").prop('disabled', false);

            } else {
                $(".disable-input").prop('disabled', true);
                $('#totalamount').val('');


            }
        }


        function getScheduleAmount() {
            let ScheduleAmount = 0;
            let neg_price = $('#totalamount').val() ?? 0;
            $('.schedule_amount').each(function() {
                if (this.value != '') {
                    ScheduleAmount += parseInt(this.value);
                }
            });

            if (ScheduleAmount > neg_price) {
                $('#neg_error').text('Scheduled amount should be less or equal to negotiated amount');
            } else {
                $('#neg_error').text('');
            }

        }

        $('#pickupdate').on('change', function() {
            let pickupdate = $('#pickupdate').val();
            $('#deliverydate .input-group.date').datepicker({
                todayBtn: "linked",
                keyboardNavigation: false,
                forceParse: false,
                calendarWeeks: true,
                autoclose: true,
                format: "dd/mm/yyyy",
                startDate: new Date(pickupdate)

            });
        });
        $('#deliverydate').on('change', function() {
            let d = $('#deliverydate1').val();

        });






        var count = "{{ old('project') ? count(old('project')) : 1 }}";
        $(document).on('click', '.add-more-item1', function() {
            // let count = $(this).parent().parent().parent().parent().parent().data('count');
            // count++;
            // console.log(count);    
            var html =
                `
                <div class="row">                    
                    <div class=" col-4">
                        <div class="form-group" id="scheduledate">
                            <div class="input-group date">
                                <span class="input-group-addon"><i
                                        class="fa fa-calendar"></i></span>
                                <input type="text" class="form-control disable-input"
                                    value="" name="payment_terms[${count}][schedule_date]"
                                    readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 form-group">
                        <input type="number"
                            class="form-control disable-input schedule_amount"
                            name="payment_terms[${count}][schedule_amount]"
                            onkeyup="getScheduleAmount()">
                    </div>
                    <div class="col-4 form-group">
                        <input type="text" id=""
                            class="form-control disable-input"
                            name="payment_terms[${count}][remarks]">
                    </div>
                    <div class="col-1">
                        <span class="input-group-btn ml-3 mt-2">
                            <button class="btn btn-danger remove-item1 "
                                type="button"><i class="fa fa-minus-square"></i></button>
                        </span>
                    </div>
                </div>
            `;
            $(this).parent().parent().parent().parent().append(html);
            // $(this).parent().parent().parent().parent().parent().data('count', count);
            count++;
            $('#scheduledate .input-group.date').datepicker({
                todayBtn: "linked",
                keyboardNavigation: false,
                forceParse: true,
                calendarWeeks: true,
                autoclose: true,
                format: "dd/mm/yyyy",
                startDate: new Date(new Date("{{ $orderDetails->created_at }}"))
            });
            let neg_price = $('#negotiated_price').val();
            let disabled = neg_price && neg_price != '' ? false : true;
            $(".disable-input").prop('disabled', disabled);
        });
        $(document).on('click', '.remove-item1', function() {
            // console.log($(this).parent().parent().parent().parent().remove());
            // let count = $(this).parent().parent().parent().parent().parent().data('count');
            // console.log(count);
            --count;
            // $(this).parent().parent().parent().parent().parent().data('count', count);
            $(this).parent().parent().parent().remove();
            // console.log(count);

        });
    </script>
@endsection
