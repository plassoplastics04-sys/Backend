@extends('admin.layout.app')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>
                    <!-- <h3><a href="{{route('custom.ordermanagement.sale')}}"> Buyer Response details </a></h3> -->
                    <h3><a href="{{route('inventory')}}"> Buyer Response details </a></h3>
                    <!-- <h3>Buyer request details </h3> -->
            </div>
            {{-- view response dedails --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="tabs-container">
                        <ul class="nav nav-tabs">
                            <li><a class="nav-link active" data-toggle="tab" href="#marketplace" onclick="getType(1)">Marketplace Quotes </a></li>
                            <li><a class="nav-link" data-toggle="tab" href="#offline-vendor" onclick="getType(2)">Offline Buyers</a></li>
                            <li><a class="nav-link" data-toggle="tab" href="#selected-seller" onclick="getType(3)"> Selected Buyer</a></li>

                        </ul>
                        <div class="tab-content">
                            <div id="marketplace" class="tab-pane active">
                                <div id="marketPlaceData">
                                </div>

                            </div>
                            <div id="offline-vendor" class="tab-pane">
                                <div class="row">
                                    <div class="col-4">
                                        <input type="text" id="search" placeholder="Search by Company Name" onkeyup="get_data()" class="form-control">
                                    </div>

                                </div>
                                <div id="offlinevendors">

                                </div>
                            </div>
                            <div id="selected-seller" class="tab-pane">
                                <div id="selectedseller">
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
@section('modal')
<div class="modal fade" id="account" tabindex="-1" role="dialog" aria-labelledby="ActionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ActionModalLabel">Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('accepted-buyer')}}" method="POST">
                @csrf
                <div class="modal-body" id="account-action">

                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="bAcceptModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{  route('accepted-buyer') }}" method="POST">
                @csrf
                <div class="modal-body" id="bAccept">

                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="bselectModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{  route('offline-buyer') }}" method="POST">
                @csrf
                <div class="modal-body" id="bSelect">

                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="SampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sample Approval Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{  route('accepted-buyer') }}" method="POST">
                @csrf
                <div class="modal-body" id="samplestatus">

                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<!-- <script>
        $(document).ready(function() {
            $('#myModal').modal('show');
        });
    </script> -->
<script>
    var type = 1;

    function getType(TabType) {
        type = TabType;
        get_data();
    }
    $(document).ready(function() {
        get_data();
    });

    function get_data(link = null) {
        let search = $('#search').val();
        let row = `
        <tr>
            <td colspan="12"> Loading... </td>
        </tr>
    `;
        // $('#table_data').html(row);
        // $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('buyer.view.response') }}",
            type: 'get',
            data: {
                requestId: "{{$requestId}}",
                type: type,
                search: search
            },
            success: function(res) {
                console.log(res);
                if (res.status == 200) {
                    if (type == 1) {
                        console.log(res.data);
                        let row = ``;
                        var count = 1;
                        $.each(res.data, function(key, value) {

                            row += `
                        
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="tabs-container">
                                                <ul class="nav nav-tabs">
                                                    <li><a class="nav-link active" data-toggle="tab" href="#quotes-details${count}"> Quotes Details</a></li>

                                                    <li><a class="nav-link" data-toggle="tab" href="#personal-detailss${count}">
                                                            Personal Details</a></li>

                                                    <li><a class="nav-link" data-toggle="tab" href="#company-details${count}"> Company Details
                                                        </a></li>

                                                </ul>

                                                <div class="tab-content">
                                                    <div id="quotes-details${count}" class="tab-pane active">

                                                        <div class="panel-body">
                                                            <fieldset>
                                                              
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">  
                                                                            Request ID :     ${value.id} <br><br> 
                                                                            Quantity Required : ${value.quantity} <br><br>
                                                                            Price : ${value.price} <br><br>
                                                                            Location : ${value.user.address}<br><br>    
                                                                            Request Date & Time : ${moment(value.created_at).format('Do MMMM YYYY HH:MM a')}

                                                                        </div>

                                                                        
                                                                    </div>
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">

                                                                            <button class=" btn btn-primary float-right" data-toggle="modal" data-target="#bAcceptModal" onclick="bAccept(${value.id},${value.user_id}, 'selected_buyer_accept')">Select1</button>
                                                                        </div>
                                                                    </div>
                                                                    
                                                            </fieldset>

                                                        </div>
                                                    </div>
                                                    <div id="personal-detailss${count}" class="tab-pane">
                                                        <div class="panel-body">
                                                            <fieldset>
                                                               
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                           
                                                                            Name :
                                                                            ${value.user.name} <br><br>
                                                                            Mobile : ${value.user.mobile_no} <br><br>
                                                                            E-mail : ${value.user.email} <br><br>
                                                                            Address : ${value.user.address}

                                                                        </div>
                                                                    </div>                                                                    
                                                            

                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <div id="company-details${count}" class="tab-pane">
                                                        <div class="panel-body">
                                                            <fieldset>
                                                               
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">                                                                           
                                                                            Company Name : ${value.user.company_name} <br><br>
                                                                            Mobile : ${value.user.mobile_no} <br><br>
                                                                            GST Number : ${value.user.gst_no}<br><br>
                                                                            Location : ${value.user.address}
                                                                        </div>
                                                                        <p class="text-danger" role="alert">
                                                                            <strong id="bTermserror"></strong>
                                                                        </p>
                                                                    </div>                                                                    
                                                                
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                        `;
                            count++;
                        });

                        $('#marketPlaceData').html(row);
                    }

                    if (type == 2) {
                        $('#offlinevendors').html('');
                        let row = ``;
                        $.each(res.data, function(key, value) {
                            // $('#offlinevendors').empty();
                            console.log(res.data.remaining_quantity);
                            row += `<div class="panel-body">                           
                                <div class="">
                               Company Name : ${value.company_name} <br>`;
                            if (res.data.remaining_quantity == null || res.data.remaining_quantity == 0) {
                                row += `  <button class=" btn btn-primary float-right" data-toggle="modal" data-target="#bAcceptModal" onclick="bAccept(${"{{$requestId}}"},${value.id},'offline')">Select</button>`
                            } else {
                                row += `<button class="btn btn-danger float-right">You can't Select Another Seller as already assigned other Seller</button>`
                            }
                            row += `  </div>

                               Contact Person : ${value.name} <br>
                               Contact Phone : ${value.mobile_no} <br>
                               Company Address : ${value.address}<br>
                            </div>
                            </div>`;

                        });
                        $('#offlinevendors').html(row);
                    }

                    if (type == 3) {
                        let row = ``;
                        $.each(res.data, function(key, value) {
                            console.log('select action');
                            row += `
                        
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="tabs-container">
                                                <ul class="nav nav-tabs">
                                                    <li><a class="nav-link active" data-toggle="tab" href="#quotes-details${key}"> Quotes Details</a></li>

                                                    <li><a class="nav-link" data-toggle="tab" href="#personal-detailss${key}">
                                                            Personal Details</a></li>

                                                    <li><a class="nav-link" data-toggle="tab" href="#company-details${key}"> Company Details
                                                        </a></li>

                                                </ul>

                                                <div class="tab-content">
                                                    <div id="quotes-details${key}" class="tab-pane active">

                                                        <div class="panel-body">
                                                            <fieldset>
                                                              
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">       
                                                                            Request ID :     ${value.id} <br><br>                                                                     
                                                                            Quantity Required : ${value.quantity} <br><br>
                                                                            Price : ${value.price} <br><br>

                                                                            Buyer Type : ${value.user.account_type==1?'MARKET PLACE':'OFFLINE'}<br><br>
                                                                            Request Date & Time : ${moment(value.created_at).format('Do MMMM YYYY HH:MM a')}

                                                                        </div>

                                                                    </div>
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                        

                                                                        <div class="pull-right accepted-class">`;
                            if (value.request_status == 0 || value.request_status == 1) {
                                row += `<button class=" btn btn-success" data-toggle="dropdown" ${value.is_accepted==1?'':''}>Select Action</button>
                                        <ul class="dropdown-menu animated fadeInLeft">
                                            <li><a  class="btn btn-light  dropdown-item" href="javascript:void(0)" onclick="AcceptSeller(${value.id},${value.user_id},1,'selected_buyer')"><i class="fa fa-check  mr-3"></i>Accept</a></li>                        
                                            <li><a  class="btn btn-light  dropdown-item" href="javascript:void(0)" onclick="AcceptSeller(${value.id},${value.user_id},1,'rejected_buyer')"><i class="fa fa-times  mr-3"></i>Reject</a></li>`;
                            } else {
                                row += `
                                <button class=" btn ${value.request_status==10?'btn-gray':'btn-success'} " data-toggle="dropdown">${value.request_status == 10 ? 'Rejected' : (value.request_status == 3 ? 'Initiate Sample' :value.request_status == 4 ? 'Sample Status' : value.request_status == 5 ? 'Negotiation Status' : value.request_status == 6 ? 'Create PO' : value.request_status == 7 ? 'PO Status' : value.request_status == 8 ? 'Delivery Status' : value.request_status == 9 ? 'Request Completed' : 'Accepted')}</button>
                                  <ul class="dropdown-menu animated fadeInLeft">`;

                                if (value.request_status == 2) {
                                    row += ` <li><a  class="btn btn-light  dropdown-item" href="javascript:void(0)" onclick="InitialSample(${value.id},${value.user_id},1)" data-toggle="modal" data-target="#bAcceptModal"></i>Initiate Sample</a></li>`;
                                }
                                if (value.request_status == 3) {
                                    row += ` <li><a  onclick="InitialSample(${value.id},${value.user_id},2)" data-toggle="modal" data-target="#account"></i>Sample Status</a></li>`;
                                }
                                if (value.request_status == 4) {
                                    row +=
                                        `<li><a  class="btn btn-light  dropdown-item" href="{{ route('viewresponse.request.negotiation') }}/${value.id}" ><i class="fa fa-binoculars  mr-3"></i>Negotiation Status</a></li>`;

                                }
                                if (value.request_status == 5) {
                                    row += ` <li><a class="btn btn-light dropdown-item" href="{{ route('sale.createpo') }}/${value.id}" ></i>Create PO</a></li>`;
                                }

                                if (value.request_status == 6) {
                                    row += ` <li><a  onclick="InitialSample(${value.id},${value.user_id},3)" data-toggle="modal" data-target="#account"></i>PO Status</a></li>`;
                                }

                                if (value.request_status == 7) {
                                    row +=
                                        `<li><a  class="btn btn-light dropdown-item" href="{{ route('viewresponse.request.delivery') }}/${value.id}" ><i class="fa fa-binoculars  mr-3"></i>Delivery Status</a></li>`;

                                }
                                if (value.request_status == 8) {
                                    row +=
                                        `<li><a  class="btn btn-light dropdown-item" href="{{ route('viewresponse.request.payment') }}/${value.id}" ><i class="fa fa-binoculars  mr-3"></i>Payment Status</a></li>`;

                                }
                                //   row+=`  <li><a  class="btn btn-light  dropdown-item" href="javascript:void(0)" onclick="SampleStatus(${value.id},${value.user_id})" data-toggle="modal" data-target="#SampleModal"></i>Sample Status</a></li>
                                //     <li><a  class="btn btn-light  dropdown-item" href="{{route('purchase.request.negotiation')}}/${value.id}" data-toggle="" data-target="#"></i>Negotiation Status</a></li>
                                //     <li><a  class="btn btn-light  dropdown-item" href=" " data-toggle="" data-target="#">Create PO </a></li>
                                //     <li><a  class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="" data-target="#"></i>PO Status</a></li>
                                //     <li><a  class="btn btn-light  dropdown-item" href=""  data-toggle="" data-target="#"></i>Pick up Status</a></li>
                                //     <li><a  class="btn btn-light  dropdown-item" href=""  data-toggle="" data-target="#"></i>Payment Status</a></li>
                                //     <li><a  class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="" data-target="#"></i>View</a></li>
                                // </ul>`;
                            }

                            row += `</div>
                                                                    </div>
                                                               
                                                            </fieldset>

                                                        </div>
                                                    </div>
                                                    <div id="personal-detailss${key}" class="tab-pane">
                                                        <div class="panel-body">
                                                            <fieldset>
                                                               
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                           
                                                                            Name :
                                                                            ${value.user.name} <br><br>
                                                                            Mobile : ${value.user.mobile_no} <br><br>
                                                                            E-mail : ${value.user.email} <br><br>
                                                                            Address : ${value.user.address}

                                                                        </div>
                                                                    </div>                                                                    
                                                            

                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <div id="company-details${key}" class="tab-pane">
                                                        <div class="panel-body">
                                                            <fieldset>
                                                               
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">                                                                           
                                                                            Company Name : ${value.user.company_name} <br><br>
                                                                            Mobile : ${value.user.mobile_no} <br><br>
                                                                            GST Number : ${value.user.gst_no}<br><br>
                                                                            Location : ${value.user.address}
                                                                        </div>
                                                                        <p class="text-danger" role="alert">
                                                                            <strong id="bTermserror"></strong>
                                                                        </p>
                                                                    </div>                                                                    
                                                                
                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            
                        `;

                        });

                        $('#selectedseller').html(row);
                    }


                }

            },
            error: function(err) {
                console.log(err);
            }
        });

    }

    function bAccept(responseId, userId, type) {

        console.log(userId);

        let row = `<div class="form-group row">
                                                 
        <div class="col-sm-12  mt-2">
        <textarea col="5" row="5" name="reason" class="form-control" required placeholder="Enter reason"></textarea>
            
        </div>
        
        <div class="col-sm-12 mt-2">
           <input type="hidden" value="${userId}" id="" name='user_id'>
           <input type="hidden" value="${responseId}" id="" name='response_id'>
           <input type="hidden" value="${type}" id="" name='type'>
            <input type="submit" class=" btn btn-primary float-right" value="save">
        </div>
        </div>`;
        $('#bAccept').html(row);


    }

    function bSelect(responseId, userId, type) {
        // alert(responseId);
        console.log(userId);

        let row = `<div class="form-group row">
                                            
    <div class="col-sm-12  mt-2">
    <textarea col="5" row="5" name="reason" class="form-control" required placeholder="Enter reason"></textarea>
        
    </div>

    <div class="col-sm-12 mt-2">
    <input type="hidden" value="${userId}" id="" name='user_id'>
    <input type="hidden" value="${responseId}" id="" name='response_id'>
    <input type="hidden" value="${type}" id="" name='type'>
        <input type="submit" class=" btn btn-primary float-right" value="save">
    </div>
    </div>`;
        $('#bSelect').html(row);


    }

    function AcceptSeller(responseId, userId, changeStatus, type) {
        $.ajax({
            url: "{{route('accepted-buyer')}}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                responseId: responseId,
                changeStatus: changeStatus,
                userId: userId,
                type: type,

            },
            success: function(res) {
                console.log(res);
                if (res.status == 200) {
                    toastr.success(res.message), {
                        "closeButton": true
                    };
                    location.reload();
                } else {
                    toastr.error(res.message), {
                        "closeButton": true
                    };
                    get_data();
                }
            },
            error: function(err) {

                console.log(err);
            }
        });
    }


    function InitialSample(responseId, userId, type) {
        if (type == 1) {

            // alert('Initial Sample');
            console.log(userId);
            let row = `<div class="form-group row">
                                                 
        <div class="col-sm-12  mt-2">
        <textarea col="5" row="5" name="reason" class="form-control" required placeholder="Enter reason"></textarea>
            
        </div>
        
        <div class="col-sm-12 mt-2">
           <input type="hidden" value="${userId}" id="" name='user_id'>
           <input type="hidden" value="${responseId}" id="" name='response_id'>
            <input type="submit" class=" btn btn-primary float-right" value="save">
        </div>
        </div>`;
            $('#bAccept').html(row);

        }
        if (type == 2) {

            // alert('Sample Status');
            $('#ActionModalLabel').text('Sample Status');

            let row = `<div class="form-group row">
            <input type="hidden" value="${userId}" id="" name='user_id'>
           <input type="hidden" value="${responseId}" id="" name='response_id'>
        <div class="col-sm-12  mt-2">
       Accept: <input type="radio" name="sampleStatus" value="1" checked>
       Reject: <input type="radio" name="sampleStatus" value="0">
        </div>                           
        <div class="col-sm-12  mt-2">
        <textarea col="5" row="5" name="reason" class="form-control" required placeholder="Enter reason"></textarea>
            
        </div>
        @error('reason')
        <p class="text-danger" role="alert">
            <strong id="error">{{ $message }}</strong>
        </p>
        @enderror
        <div class="col-sm-12 mt-2">
            <input type="submit" class=" btn btn-primary float-right" value="save">
        </div>
        </div>`;
            $('#account-action').html(row);
        }

        if (type == 3) {
            // For PO Status

            $('#ActionModalLabel').text('P O Status');
            let row = `<div class="form-group row ">
            <input type="hidden" value="${userId}" id="" name='user_id'>
           <input type="hidden" value="${responseId}" id="" name='response_id'>
        <div class="form-group  row" id="data_3">
            <label class="col-sm-3 col-form-label">PO Date</label>
            <div class="col-sm-8 input-group date">
                <span class="input-group-addon"><i class="fa fa-calendar"></i></span><input type="text"  required class="form-control" value="" name="date" readonly>
            </div>
        </div>

        <div class="form-group  row">
            <label class="col-sm-3 col-form-label">  PO  NO.  </label>
            <div class="col-sm-9 input-group">
                <input type="number" required class="form-control ml-2" value="" name="po_no">
            </div>
        </div>

        <div class="col-sm-12  mt-2">
       Accept: <input type="radio" name="poStatus" value="1" checked>
       Reject: <input type="radio" name="poStatus" value="0">
        </div>                           
        <div class="col-sm-12  mt-2">
        <textarea col="5" row="5" name="reason" class="form-control" required placeholder="Enter reason"></textarea>
            
        </div>
        @error('reason')
        <p class="text-danger" role="alert">
            <strong id="error">{{ $message }}</strong>
        </p>
        @enderror
        <div class="col-sm-12 mt-2">
            <input type="submit" class=" btn btn-primary float-right" value="save">
        </div>
        </div>`;


            $('#account-action').html(row);
            var date = new Date();
            date.setDate(date.getDate());
            $('#data_3 .input-group.date').datepicker({
                todayBtn: "linked",
                keyboardNavigation: false,
                forceParse: false,
                calendarWeeks: true,
                autoclose: true,
                format: 'dd/mm/yyyy',
                startDate: date
            });

        }
    }
</script>
@endsection