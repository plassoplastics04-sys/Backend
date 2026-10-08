@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{ route('custom.ordermanagement.sale') }}"> Sell Request </a>/Sell Request Details</h3>
            </div>
            <div class="wrapper wrapper-content">
                <div class="row animated fadeInRight">
                    <div class="col-md-12">
                        <div class="ibox">
                            <div class="ibox-title">
                                <h5>Log Detail</h5>
                            </div>
                            @if(count($request_logs) > 0)
                            @foreach ($request_logs as $log)
                            @if ($log->action_type == 1)
                            <div class="ibox-content border-left-right">
                                <div class="ibox-content profile-content">
                                    <div class="ibox-content profile-content">
                                        <h4>Validity log</h4>
                                        <h5>{{ $log->reason }}</h5>

                                        {{ \Carbon\Carbon::parse($log->created_at)->format('d M Y h:i a') }}

                                    </div>
                                </div>
                            </div>
                            @elseif ($log->action_type == 2)
                            <div class="ibox-content border-left-right">
                                <div class="ibox-content profile-content">
                                    <div class="ibox-content profile-content">
                                        <h4>Accept log</h4>
                                        <h5>{{ $log->reason }}</h5>
                                        {{ \Carbon\Carbon::parse($log->created_at)->format('d M y h:i a') }}
                                    </div>
                                </div>
                            </div>
                            @elseif ($log->action_type == 3)
                            <div class="ibox-content border-left-right">
                                <div class="ibox-content profile-content">
                                    <div class="ibox-content profile-content">
                                        <h4>Initiate sample log</h4>
                                        <h5>{{ $log->reason }}</h5>
                                        {{ \Carbon\Carbon::parse($log->created_at)->format('d M y h:i a') }}
                                    </div>
                                </div>
                            </div>
                            @elseif ($log->action_type == 4)
                            <div class="ibox-content border-left-right">
                                <div class="ibox-content profile-content">
                                    <div class="ibox-content profile-content">
                                        <h4>Sample status log</h4>
                                        <h5>{{ $log->reason }}</h5>
                                        {{ \Carbon\Carbon::parse($log->created_at)->format('d M y h:i a') }}
                                    </div>
                                </div>
                            </div>
                            @elseif ($log->action_type == 5)
                            <div class="ibox-content border-left-right">
                                <div class="ibox-content profile-content">
                                    <div class="ibox-content profile-content">
                                        <h4>Negotiation log</h4>
                                        <h5>{{ $log->reason }}</h5>
                                        <div>
                                            {{ \Carbon\Carbon::parse($log->created_at)->format('d M y h:i a') }}
                                            @if ($log->sellerAdminPayment->count())
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>Scheduled Date</th>
                                                            <th>Scheduled Amount</th>
                                                            <th>Negotiated Price </th>
                                                            <th>Remarks</th>
                                                            <th>Created At</th>

                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @foreach ($log->sellerAdminPayment as $sellerPayment)
                                                        <tr>
                                                            <td>{{ $sellerPayment->scheduled_date }}
                                                            </td>
                                                            <td>{{ $sellerPayment->scheduled_amount }}
                                                            </td>
                                                            <td>{{ $sellerPayment->negotiated_price }}
                                                            </td>
                                                            <td>{{ $sellerPayment->remarks }}</td>
                                                            <td>{{ $sellerPayment->created_at }}</td>


                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                @endif
                                            </div>
                                            <div>
                                                @if ($log->sellerAdminDelivery->count())
                                                <div class="table-responsive">
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>Delivery Step</th>
                                                                <th>Scheduled Date</th>
                                                                <th>Scheduled Time </th>
                                                                <th>Remarks</th>
                                                                <th>Created At</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            @foreach ($log->sellerAdminDelivery as $sellerDelivery)
                                                            <tr>
                                                                <td>{{ $sellerDelivery->delivery_step }}
                                                                </td>
                                                                <td>{{ $sellerDelivery->scheduled_date }}
                                                                </td>
                                                                <td>{{ $sellerDelivery->scheduled_time }}
                                                                </td>
                                                                <td>{{ $sellerDelivery->remarks }}</td>
                                                                <td>{{ $sellerDelivery->created_at }}</td>

                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @elseif ($log->action_type == 6)
                                    <div class="ibox-content border-left-right">
                                        <div class="ibox-content profile-content">
                                            <div class="ibox-content profile-content">
                                                <h4>Create po log</h4>
                                                <h5>{{ $log->reason }}</h5>
                                                {{ \Carbon\Carbon::parse($log->created_at)->format('d M y h:i a') }}
                                            </div>
                                        </div>
                                    </div>
                                    @elseif ($log->action_type == 7)
                                    <div class="ibox-content border-left-right">
                                        <div class="ibox-content profile-content">
                                            <div class="ibox-content profile-content">
                                                <h4>PO status log</h4>
                                                <h5>{{ $log->reason }}</h5>
                                                {{ \Carbon\Carbon::parse($log->created_at)->format('d M y h:i a') }}

                                                @if ($log->POStatus)
                                                <div class="table-responsive">
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>PO Date</th>
                                                                <th>PO Number</th>
                                                                <th>Created At </th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>


                                                            <tr>
                                                                <td>{{ \Carbon\Carbon::parse($log->POStatus->po_date)->format('d M y ') }}
                                                                </td>
                                                                <td>{{ $log->POStatus->po_number }}</td>
                                                                <td>{{ \Carbon\Carbon::parse($log->POStatus->created_at)->format('d M y h:i a') }}
                                                                </td>

                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @elseif ($log->action_type == 8)
                                        <div class="ibox-content border-left-right">
                                            <div class="ibox-content profile-content">
                                                <div class="ibox-content profile-content">
                                                    <h4>Pickup status log</h4>
                                                    <h5>{{ $log->reason }}</h5>
                                                    {{ \Carbon\Carbon::parse($log->created_at)->format('d M y h:i a') }}
                                                    @if ($log->sellerAdminPickup)
                                                    <div class="table-responsive">
                                                        <table class="table table-striped">
                                                            <thead>
                                                                <tr>
                                                                    <th>Date</th>
                                                                    <th>Time</th>
                                                                    <th>Order Picked By </th>
                                                                    <th>Location of Scrap</th>
                                                                    <th>Location of Delivery</th>
                                                                    <th>Vehicle Type </th>
                                                                    <th>Vehicle No.</th>
                                                                    <th>Driver Name</th>
                                                                    <th>Driver Mobile No. </th>
                                                                    <th>Reason </th>
                                                                    <th>Updated ON </th>



                                                                </tr>
                                                            </thead>
                                                            <tbody>


                                                                <tr>
                                                                    <td>{{ \Carbon\Carbon::parse($log->sellerAdminPickup->date)->format('d M y h:i a') }}
                                                                    </td>
                                                                    <td>{{ $log->sellerAdminPickup->time }}</td>
                                                                    <td>{{ $log->sellerAdminPickup->order_picked_by_details }}
                                                                    </td>
                                                                    <td>{{ $log->sellerAdminPickup->location_of_scrap }}
                                                                    </td>
                                                                    <td>{{ $log->sellerAdminPickup->location_of_delivery }}
                                                                    </td>
                                                                    <td>{{ $log->sellerAdminPickup->vechicle_type }}
                                                                    </td>
                                                                    <td>{{ $log->sellerAdminPickup->vechicle_number }}
                                                                    </td>
                                                                    <td>{{ $log->sellerAdminPickup->driver_name }}</td>
                                                                    <td>{{ $log->sellerAdminPickup->driver_mobile_no }}
                                                                    </td>
                                                                    <td>{{ $log->sellerAdminPickup->reason }}</td>


                                                                    <td>{{ \Carbon\Carbon::parse($log->sellerAdminPickup->created_at)->format('d M y h:i a') }}
                                                                    </td>

                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            @elseif ($log->action_type == 9)
                                            <div class="ibox-content border-left-right">
                                                <div class="ibox-content profile-content">
                                                    <div class="ibox-content profile-content">
                                                        <h4>Payment log / <a href="{{ route('update.payment.status') }}/{{$log->request_id}}">Update</a>
                                                        </h4>
                                                        <h5>{{ $log->reason }}</h5>
                                                        {{ \Carbon\Carbon::parse($log->created_at)->format('d M y h:i a') }}
                                                        @if ($log->sellerpaymentStatus->count())
                                                        <div class="table-responsive">
                                                            <table class="table table-striped">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Date</th>
                                                                        <th>Time</th>
                                                                        <th>Order Picked By</th>
                                                                        <th>Due Date </th>
                                                                        <th>Due Amount</th>
                                                                        <th>Payment Date</th>
                                                                        <th>Payment Mode</th>
                                                                        <th>Paid Amount</th>
                                                                        <th>Bank Name </th>
                                                                        <th>Remarks</th>
                                                                        <th>Updated On</th>

                                                                    </tr>
                                                                </thead>
                                                                <tbody>

                                                                    @foreach ($log->sellerpaymentStatus as $payment)
                                                                    <tr>

                                                                        <td>{{ \Carbon\Carbon::parse($payment->date ?? '')->format('d M Y') }}
                                                                        </td>
                                                                        <td>{{ $payment->time ?? '' }}</td>
                                                                        <td>{{ $payment->order_picked_by_details ?? '' }}
                                                                        </td>
                                                                        <td>{{ \Carbon\Carbon::parse($payment->due_date ?? '')->format('d M Y') }}
                                                                        </td>
                                                                        <td>{{ $payment->due_amount ?? '' }}</td>
                                                                        <td>{{ \Carbon\Carbon::parse($payment->payment_date ?? '')->format('d M Y') }}
                                                                        </td>
                                                                        <td>{{ $payment->payment_mode ?? '' }}</td>
                                                                        <td>{{ $payment->paid_amount ?? '' }}</td>
                                                                        <td>{{ $payment->bank_name }}</td>
                                                                        <td>{{ $payment->remarks ?? '' }}</td>
                                                                        <td>{{ \Carbon\Carbon::parse($payment->created_at ?? '')->format('d M Y') }}
                                                                        </td>

                                                                    </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                @else
                                                <div class="ibox-content border-left-right">
                                                    <div class="ibox-content profile-content">
                                                        <div class="ibox-content profile-content">
                                                            <h4>Reject log</h4>
                                                            <h5>{{ $log->reason }}</h5>
                                                            {{ \Carbon\Carbon::parse($log->created_at)->format('d M y h:i a') }}
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                                @endforeach

                                                @else
                                                <div class="ibox-content border-left-right">
                                                    <div class="ibox-content profile-content">
                                                        <div class="ibox-content profile-content">
                                                            <h4>Record Not Found</h4>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endsection