@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{route('inventory')}}"> Inventory Management </a>/ Create PO</h3>
            </div>
            <div class="wrapper wrapper-content">
                <div class="row animated fadeInRight">
                    <div class="col-md-12">
                        <div class="ibox">
                            <div class="ibox-title">
                                <h5>Please generate a Purchase Order for the following order and send
                                </h5>
                            </div>

                            <div class="ibox-title">
                                <h3>1. PO Number<br>
                                    2. PO Date
                                </h3>
                            </div>
                            
                            <div class="ibox-content border-left-right">
                                <div class="ibox-content profile-content">
                                    <div class="ibox-content profile-content">
                                        
                                            <h4>
                                                <p align="center">
                                                    Payment Schedule</p>
                                            </h4>                                          
                                            <div> 
                                                @if($paymentSchedules->count())
                                                {{\Carbon\Carbon::parse($paymentSchedules[0]->created_at)->format('d M y h:i a')}}
                                                <div class="table-responsive">
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th>Scheduled Date</th>
                                                                <th>Scheduled Amount</th>
                                                                <th>Negotiated Price </th>
                                                                <th>Negotiated Quantity </th>
                                                                <th>Remarks</th>
                                                                <th>Created At</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            @foreach($paymentSchedules as $sellerPayment )
                                                            <tr>
                                                                <td>{{$sellerPayment->scheduled_date?\Carbon\Carbon::parse($sellerPayment->scheduled_date)->format('d M y h:i a'):''}}</td>
                                                                <td>{{$sellerPayment->scheduled_amount}}</td>
                                                                <td>{{$sellerPayment->negotiated_price}}</td>
                                                                <td>{{$sellerPayment->negotiated_quantity}}</td>
                                                                <td>{{$sellerPayment->remarks}}</td>
                                                                <td>{{$sellerPayment->created_at?\Carbon\Carbon::parse($sellerPayment->created_at)->format('d M y h:i a'):''}}</td>


                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>

                                                    @endif
                                                </div>
                                                <br>
                                                <h4>
                                                    <p align="center">
                                                        Delivery Schedule</p>
                                                </h4>
                                                <div>
                                                    @if($deliverySchedules->count())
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

                                                                @foreach ($deliverySchedules as $sellerDelivery)
                                                                <tr>
                                                                    <td>{{$sellerDelivery->delivery_step}}</td>
                                                                    <td>{{$sellerDelivery->scheduled_date?\Carbon\Carbon::parse($sellerDelivery->scheduled_date)->format('d M y h:i a'):''}}</td>
                                                                    <td>{{date('H:i A', strtotime($sellerDelivery->scheduled_time))}}</td></td>
                                                                    <td>{{$sellerDelivery->remarks}}</td>
                                                                    <td>{{$sellerDelivery->created_at?\Carbon\Carbon::parse($sellerDelivery->created_at)->format('d M y h:i a'):''}}</td>

                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                    </div>                                   
                                    
                                    <div>
                                        <form action="{{route('seller.response.sendmail')}}" method="post">
                                            @csrf
                                            <input type="hidden" name=" " value="" <div class="col-12">
                                    </div>
                                    <div class="col-12">
                                        <p align="center">
                                            <a href="{{ route('seller.response.sendmail', ['id'=> $requestId]) }}" class=" btn btn-primary mt-2 float-center">Send Mail</a>
                                            <!-- <input type="submit" value="Send Mail" class=" btn btn-primary mt-2 float-center"> -->
                                        </p>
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

@endsection