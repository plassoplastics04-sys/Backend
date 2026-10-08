<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PO Emailer </title>
    <style>
        body {
            font-family: 'sans-serif';
        }

        @media only screen and (max-width: 991px) {
            .table_overflow_class {
                display: block;
                overflow-x: auto;
                width: 100%;
            }
        }

        @media only screen and (max-width: 575px) {
            .deviceWidth_main_div {
                max-width: 100% !important;
            }
        }
    </style>
</head>

<body style="margin: 0;">
    <div style="max-width: 640px; margin: 0 auto;  border:  1px solid grey; padding: 20px 25px; margin-bottom: 20px;" class="deviceWidth_main_div">
        <table width="100%">
            <tr>
                <!-- <td>
                    Please generate a <span style="font-weight: 600;">Purchase Order</span> for the following order and
                    send
                </td> -->
                 <td>
                   Hello Admin,
                   <br>
                   <br>
                   The Buyer detailed below has consented to acquire the specified product through the Plasso App.
                </td>
            </tr>
           <!--  <tr>
                <td>
                    <p style="margin: 15px 0 0 0;">1. <span style="font-weight: 600;">PO Number </span></p>
                </td>
            </tr>
            <tr>
                <td>
                    <p style="margin: 0px 0 15px 0;">2. <span style="font-weight: 600;">PO Date</span></p>
                </td>
            </tr> -->
            <tr>
                <td style="font-weight: 600;">
                    PO from : - {{$requestLogs->first()->requestData->user ?$requestLogs->first()->requestData->user->company_name:$requestLogs->first()->requestData->seller->company_name}}
                    <!-- PO to : Seller Company Name - {{$requestLogs->first()->requestData->user ?$requestLogs->first()->requestData->user->company_name:$requestLogs->first()->requestData->seller->company_name}} -->
                </td>
            </tr>
            <tr>
                <td>
                    <p style="margin:0 0 0 70px;">Address - {{$requestLogs->first()->requestData->user?$requestLogs->first()->requestData->user->address:$requestLogs->first()->requestData->seller->address}} </p>
                </td>
            </tr>
            <tr>
                <td>
                    <p style="margin:0 0 0 70px;">Contact Phone - {{$requestLogs->first()->requestData->user?$requestLogs->first()->requestData->user->mobile_no:$requestLogs->first()->requestData->seller->mobile_no}}</p>
                </td>
            </tr>
            <tr>
                <td>
                    <p style="margin:0 0 0 70px;">GST - {{$requestLogs->first()->requestData->user?$requestLogs->first()->requestData->user->gst_no:$requestLogs->first()->requestData->seller->gst_no}}</p>
                </td>
            </tr>
        </table>
        <table style="margin-top: 25px;">
            <tr>
                <td style="font-weight: 600;">Request Details</td>
            </tr>
        </table>
        <table width="100%" align="center" cellspacing="0" cellpadding="0" class="table_overflow_class" style=" margin-top: 10px; border:1px solid grey">
            <thead>
                <tr>
                    <td bgcolor="#bec0bf" style="padding: 10px; border: 1px solid #000;" align="center">Request
                        ID
                    </td>
                    <td bgcolor="#bec0bf" style="padding: 10px; border: 1px solid #000;" align="center">Scrap
                        Type
                    </td>
                    <td bgcolor="#bec0bf" style="padding: 10px; border: 1px solid #000;" align="center">Scrap
                        Colour
                    </td>
                    <td bgcolor="#bec0bf" style="padding: 10px; border: 1px solid #000;" align="center">Scrap
                        Form
                    </td>
                    <td bgcolor="#bec0bf" style="padding: 10px; border: 1px solid #000;" align="center">Application</td>
                    <td bgcolor="#bec0bf" style="padding: 10px; border: 1px solid #000;" align="center">Quantity
                    </td>
                    <td bgcolor="#bec0bf" style="padding: 10px; border: 1px solid #000;" align="center">Unit
                    </td>
                    <td bgcolor="#bec0bf" style="padding: 10px; border: 1px solid #000;" align="center">Negotiated
                        Price
                    </td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$requestLogs->first()->requestData->id}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$requestLogs->first()->requestdetailData->scrapType->scrap_type_name}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$requestLogs->first()->requestdetailData->scrap_color}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$requestLogs->first()->requestdetailData->scrapForm->scrap_form_name}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$requestLogs->first()->requestdetailData->application}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$requestLogs->first()->requestData->negotiated_quantity}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$requestLogs->first()->requestData->quantityUnit->unit_name}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$requestLogs->first()->requestData->negotiated_price}}</td>

                    <!-- @foreach ($requestLogs as $log)
                    @if($log->action_type==5)
                    @if($log->sellerAdminPayment->count())
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$log->sellerAdminPayment->first()->negotiated_price}}</td>
                    @endif
                    @endif
                    @endforeach -->

                </tr>

            </tbody>
        </table>
        <td>
            <tr>
                Please request the Buyer to send a Purchase Order in accordance with the following Payment
and Delivery Terms:
            </tr>
        </td>
        <table style="margin-top: 25px;" width="100%">
            <tr>
                <td style="margin-bottom: 20px; font-weight: 600;">Payment Schedule</td>
            </tr>
        </table>
        <table width="100%" align="center" cellspacing="0" cellpadding="0" class="table_overflow_class" style=" margin-top: 10px; border:1px solid grey">
            <thead>
                <tr>
                    <td bgcolor="#b7e0f8" style="padding: 10px; border: 1px solid #000; width: 25%;" align="center">Sl
                    </td>
                    <td bgcolor="#b7e0f8" style="padding: 10px; border: 1px solid #000; width: 25%;" align="center">Due
                        Date
                    </td>
                    <td bgcolor="#b7e0f8" style="padding: 10px; border: 1px solid #000; width: 25%;" align="center">Due
                        Amount
                    </td>
                    <td bgcolor="#b7e0f8" style="padding: 10px; border: 1px solid #000; width: 25%;" align="center">Remarks
                    </td>
                </tr>
            </thead>
            <tbody>
                <tr> @foreach ($requestLogs as $log)
                    @if($log->action_type==5)
                    @if($log->sellerAdminPayment->count())
                    @php $count = 1; @endphp
                    @foreach($log->sellerAdminPayment as $sellerPayment )
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{ $count++ }}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{\Carbon\Carbon::parse($sellerPayment->scheduled_date ?? '')->format('d M Y')}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$sellerPayment->scheduled_amount}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$sellerPayment->remarks}}</td>

                </tr>
                @endforeach
                @endif
                @endif
                @endforeach
            </tbody>
            <!-- <tbody>
                
                <tr>
                    @php $count = 1; @endphp
                    @foreach($paymentSchedules as $sellerPayment )
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{ $count++ }}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{\Carbon\Carbon::parse($sellerPayment->scheduled_date ?? '')->format('d M Y')}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$sellerPayment->scheduled_amount}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$sellerPayment->remarks}}</td>
                </tr>
                @endforeach

            </tbody> -->
        </table>
        <table style="margin-top: 25px;">
            <tr>
                <td style="margin-bottom: 20px; font-weight: 600;">Delivery Schedule</td>
            </tr>
        </table>
        <table width="100%" align="center" cellspacing="0" cellpadding="0" class="table_overflow_class" style="border: 1px solid grey ; margin-top: 10px;">
            <thead>
                <tr>
                    <td bgcolor="#f5c762" style="padding: 10px; border: 1px solid #000;" align="center">Sl

                    </td>
                    <td bgcolor="#f5c762" style="padding: 10px; border: 1px solid #000;" align="center">Delivery Step

                    </td>
                    <td bgcolor="#f5c762" style="padding: 10px; border: 1px solid #000;" align="center">Scheduled Date

                    </td>
                    <td bgcolor="#f5c762" style="padding: 10px; border: 1px solid #000;" align="center">Scheduled Time

                    </td>
                    <td bgcolor="#f5c762" style="padding: 10px; border: 1px solid #000;" align="center">Remarks

                    </td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    @foreach ($requestLogs as $log)
                    @if($log->action_type==5)
                    @if($log->sellerAdminPayment->count())
                    @php $count = 1; @endphp
                    @foreach ($log->sellerAdminDelivery as $sellerDelivery)
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{ $count++ }}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$sellerDelivery->delivery_step}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{\Carbon\Carbon::parse($sellerDelivery->scheduled_date ?? '')->format('d M Y')}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{date('H:i A', strtotime($sellerDelivery->scheduled_time))}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$sellerDelivery->remarks}}</td>
                </tr>
                @endforeach
                @endif
                @endif
                @endforeach
            </tbody>
            <!-- <tbody>
                <tr>
                    @php $count = 1; @endphp
                    @foreach($deliverySchedules as $sellerDelivery )
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{ $count++ }}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$sellerDelivery->delivery_step}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{\Carbon\Carbon::parse($sellerDelivery->scheduled_date ?? '')->format('d M Y')}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{date('H:i A', strtotime($sellerDelivery->scheduled_time))}}</td>
                    <td style="padding: 10px; border: 1px solid #000; height: 25px;" align="center">{{$sellerDelivery->remarks}}</td>
                </tr>
                @endforeach

            </tbody> -->
        </table>
         <tr>
            <td>
                <p>This is a system generated email. Please do not reply. Contact Plasso
Backend Administrator for further clarifications.</p>
            </td>
        </tr>
    </div>

</body>
</html>