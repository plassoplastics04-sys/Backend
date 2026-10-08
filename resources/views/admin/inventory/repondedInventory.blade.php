@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Purchase Request </h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Purchase Request : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                   <!--  <div class=" col-md-2 float-right">
                        <a href="{{route('purchase-request.export')}}"> <button type="button" class="btn  btn-primary">
                                <i class="fa fa-download mr-2"></i>Export
                            </button></a>
                    </div> -->
                </div>
                <div class="row">
                    <div class="col-4">
                        <input type="text" id="search" onkeyup="get_data()" placeholder="Search by name,email,company name" class="form-control">
                    </div>
                    <!-- <div class="col-4">
                        <div class="form-group">
                            <select class="form-control m-b" id="status" onchange="get_data()">
                                <option value="">Select status</option>
                                <option value="{{INACTIVE}}">Inactive</option>
                                <option value="{{ACTIVE}}">Active</option>
                                <option value="{{REJECTED}}">Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group">
                            <select class="form-control m-b" id="scrap_type" onchange="get_data()">
                                <option value="">Select scrap type</option>
                                @if($scrapType)
                                @foreach($scrapType as $key => $value)
                                <option value="{{$value->id}}">{{$value->scrap_type_name}}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                    </div> -->
                    <div class="col-4">
                        <div class="form-group" id="data_1">
                            <div class="input-group date">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="from_date" class="form-control" placeholder="From">
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group" id="data_2">
                            <div class="input-group date">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="to_date" class="form-control" placeholder="To">
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-4">
                        <div class="form-group">
                            <select class="form-control m-b" id="scrapType" onchange="get_data()">
                                <option value="">Select Scrap Type</option>
                                @foreach (\App\Model\ScrapType::get() as $scrap_type)
                                <option value="{{ $scrap_type->id }}"> {{ $scrap_type->scrap_type_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <select class="form-control m-b" id="scrapForm" onchange="get_data()">
                                <option value="">Select Scrap Form</option>
                                @foreach (\App\Model\ScrapForm::get() as $scrap_form)
                                <option value="{{ $scrap_form->id }}"> {{ $scrap_form->scrap_form_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-4">
                        <div class="form-group">
                            <select class="form-control m-b" id="application" onchange="get_data()">
                                <option value="">Select Application</option>
                                @foreach (\App\Model\Application::get() as $application)
                                <option value="{{ $application->application_name }}"> {{ $application->application_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>

                
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Code</th>
                                <th>Request Id</th>
                                <th>Name</th>
                                <th>Company Name </th>
                                <th>Email</th>
                                <th>Contact No.</th>
                                <th>Scrap Type</th>
                                <th>Scrap Form</th>
                                <th>Scrap Color</th>
                                <!-- <th>Condition of Scrap</th> -->
                                <th>Application</th>
                                <th>Supply Type</th>
                                <th>Quantity</th>
                                <th>Quantity Unit</th>
                                <th>Order Status</th>
                                <th>Request Type</th>
                                <th>Requested On</th>
                                <!-- <th>Admin Responses</th> -->
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody id="table_data">

                            {{-- table Data --}}
                        </tbody>
                    </table>
                </div>
                <div class="pull-left" id="meta_data"></div>
                <div class="btn-group pull-right" id="pagination">
                    {{-- Pagination --}}
                </div>
                <br><br>
            </div>
        </div>
    </div>
</div>
@endsection
@section('modal')
<div class="modal fade" id="account" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ModalLabel">Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('purchase.changestatus')}}" method="POST">
                @csrf
                <div class="modal-body" id="account-action">

                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Buyer Request log</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="details">
            </div>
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
            <form action="{{  route('accepted-buyer-responded') }}" method="POST">
                @csrf
                <div class="modal-body" id="bAccept">

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    $(document).ready(function() {
        get_data();
    });


    function get_data(link = null) {

        let from_date = $('#from_date').val();
        let to_date = $('#to_date').val();
        let search = $('#search').val();
        // let status = $('#status').val();
        let scrapType = $('#scrapType').val();
        let scrapForm = $('#scrapForm').val();
        let application = $('#application').val();

        let row = `
        <tr>
            <td colspan="12"> Loading... </td>
        </tr>
    `;
        $('#table_data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('respondedInventory') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
                search: search,
                // status: status
                scrapType: scrapType,
                scrapForm: scrapForm,
                application: application,
            },
            success: function(res) {
                console.log(res);
                $('#data_count').text(res.count);
                $('#meta_data').text('');
                if (res.data.data.length) {
                    table_data = res.data.data;
                    $('#meta_data').text(
                        `Showing results ${res.data.from} to ${res.data.to} of ${res.data.total}`
                    );
                    $('#table_data').html('');
                    $.each(res.data.data, function(key, value) {

                        let row = `
                        <tr>
                            <td> ${res.data.from++} </td>           
                            <td> ${value.product_code1.product_code ? value.product_code1.product_code : '-'} </td>
                            <td> ${value.id ? value.id : '-'} </td>
                            <td> ${value.user.name ? value.user.name : '-'} </td>
                            <td> ${value.user.company_name ? value.user.company_name : '-'} </td>
                            <td> ${value.user.email ? value.user.email : '-'} </td>
                            <td> ${value.user.mobile_no ? value.user.mobile_no : '-'} </td>
                            <td> ${value.details.product && value.details.product.scrap_type ? value.details.product.scrap_type.scrap_type_name : value.details.scrap_type.scrap_type_name} </td>
                            <td> ${value.details.product && value.details.product.scrap_form ? value.details.product.scrap_form.scrap_form_name : value.details.scrap_form.scrap_form_name} </td>
                            <td> ${value.details.product && value.details.product.scrap_color ? value.details.product.scrap_color : value.details.scrap_color} </td>
                            <td> ${value.details.product && value.details.product.application ? value.details.product.application : value.details.application} </td>
                            <td> ${value.details.product && value.details.product.supply_type ? value.details.product.supply_type : value.details.supply_type} </td>
                            <td> ${value.quantity ? value.quantity : '-'} </td>
                            <td> ${value.quantity_unit ? value.quantity_unit.unit_name : '-'} </td>                        
                            
                            <td>
                               <!-- <span class="badge ${value.request_status=="{{config('constants.SELLERPRODUCTSTATUS.PLACED')}}"?'bg-info':'bg-success'}">${value.request_status=="{{config('constants.SELLERPRODUCTSTATUS.PLACED')}}" ? 'Placed' :(value.request_status=="{{config('constants.SELLERPRODUCTSTATUS.ACCEPTED')}}" ? 'Accepted':(value.request_status=="{{config('constants.SELLERPRODUCTSTATUS.PICKED')}}" ? 'Picked':(value.request_status=="{{config('constants.SELLERPRODUCTSTATUS.COMPLETED')}}"?'Completed':'Completed')))}</span>        -->                    
                               <span class="badge ${value.request_status==1?'bg-info':'bg-success'}">${value.request_status==2?'ACCEPT':(value.request_status==3?'Initiate Sample':(value.request_status==4 && value.details.scrap_form_id==3 ?'Sample Status':(value.request_status==5?'Negotiation Status':(value.request_status==6?'Create PO':(value.request_status==7?'PO Status':(value.request_status==8?'Dispatched':(value.request_status==9?'Payment Status':(value.request_status==10?'Reject':'-'))))))))}</span>
                            </td>
                                                      
                            
                            <td><span class="badge bg-success">${value.product_type==1?'Custom':'Market Place'}</span></td>
                           <td> ${moment(value.created_on).format('Do MMMM YYYY')} </td>`;


                        // if (value.isProcess == 0 || value.request_status == 1) {
                        //     // row += `<td>  New </td>`;
                        //     row += `<td><a href="{{route('purchase.request.details')}}/${value.id}" class=${value.is_seen>0?'btn-primary-sucess':'btn-primar-danger'}>View Request </a> </td>`;

                        // } else {

                        //     row += `<td><button class="btn btn-primary"> Responded</button> </td>`;

                        // }

                        // if (value.requested_to == 1) {
                        //     row += `<td><a href="{{route('seller.view.response')}}/${value.id}" class=${value.is_seen>0?'btn-primary-sucess':'btn-primar-danger'}>View Response <span>${value.is_seen!=0?value.is_seen:''}</span></a> </td>`;
                        // } else {
                        //     row += `<td><a href="{{route('buyer.view.response')}}/${value.id}" class=${value.is_seen>0?'btn-primary-sucess':'btn-primar-danger'}>View Response <span>${value.is_seen!=0?value.is_seen:''}</span></a> </td>`;
                        // }







                        row += `<td class="text-capitalize"> 
                                <div class="pull-right">                                    
                                    <button class=" btn btn-success" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                        <ul class="dropdown-menu animated fadeInLeft">`;

                        if(value.request_status == 0){
                            row +=
                                ` <li><a data-toggle="modal" data-target="#bAcceptModal" onclick="bAccept(${value.id},${value.user_id}, 'selected_buyer_accept')" class="btn btn-light  dropdown-item" href="javascript:void(0)" ><i class="fa fa-check  mr-3"></i>Select</a></li>                        
                                    `;
                        }
                        if ( value.request_status == 1) {
                            row +=
                                ` <li><a onclick="AcceptSeller(${value.id},${value.user_id},1,'selected_buyer')" class="btn btn-light  dropdown-item" href="javascript:void(0)" ><i class="fa fa-check  mr-3"></i>Accept</a></li>                        
                                    <li><a onclick="AcceptSeller(${value.id},${value.user_id},1,'rejected_buyer')" class="btn btn-light  dropdown-item" href="javascript:void(0)"><i class="fa fa-times  mr-3"></i>Reject</a></li>`;
                        }

                        if (value.request_status == 2) {
                            row +=
                                `<li><a onclick="changeStatus(${value.id}, ${value.request_status},1)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-binoculars  mr-3"></i>Initiate Sample</a></li>`;

                        }
                        if (value.request_status == 3) {
                            row +=
                                `<li><a onclick="changeStatus(${value.id}, ${value.request_status},2)" class="btn btn-light  dropdown-item"  data-toggle="modal" data-target="#account"><i class="fa fa-binoculars  mr-3"></i>Sample Status</a></li>`;

                        }


                        if (value.request_status == 4) {
                            row +=
                                `<li><a  class="btn btn-light  dropdown-item" href="{{ route('buyer.request.negotiation') }}/${value.id}" ><i class="fa fa-binoculars  mr-3"></i>Negotiation Status</a></li>`;

                        }
                        if (value.request_status == 5) {
                            row +=
                                `<li><a onclick="changeStatus(${value.id},${value.request_status})" class="btn btn-light  dropdown-item" href="{{ route('purchase.createpo') }}/${value.id}"><i class="fa fa-binoculars  mr-3"></i>Create PO</a></li>`;
                        }
                        if (value.request_status == 6) {
                            row +=
                                `<li><a onclick="changeStatus(${value.id}, ${value.request_status},3)" class="btn btn-light  dropdown-item"  data-toggle="modal" data-target="#account"><i class="fa fa-binoculars  mr-3"></i>PO Status</a></li>`;


                        }
                        if (value.request_status == 7) {
                            row +=
                                `<li><a  class="btn btn-light  dropdown-item" href="{{ route('dispatch.status') }}/${value.id}" ><i class="fa fa-binoculars  mr-3"></i>Dispatch Details</a></li>`;
                        }
                        if (value.request_status == 8) {
                            row +=
                                `<li><a  class="btn btn-light  dropdown-item" href="{{ route('purchase.request.payment-status') }}/${value.id}" ><i class="fa fa-binoculars  mr-3"></i>Payment Status</a></li>`;

                        }


                        // if (value.isAdmin && value.seller_request_log && value.seller_request_log.length) {
                        //     row += ` <li><a onclick="details(${value.id},2)"" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye  mr-3"></i>Log</a></li>`;

                        // }

                        row += ` <li><a  class="btn btn-light dropdown-item" href="{{route('custom.buyer.log.details')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>Log</a></li>`
                        row += ` <li><a  class="btn btn-light dropdown-item" href="{{route('purchase.request.details')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>View</a></li>                               
                                            
                                        </ul>
                                <div>
                            </td>                        
                        </tr>
                    `;
                        $('#table_data').append(row);
                    })
                    let pagination = `
                    <button type="button" onclick="get_data('${res.data.first_page_url}')" class="btn btn-white text-muted"><i class="fa fa-chevron-left"></i><i class="fa fa-chevron-left"></i></button>
                `;
                    if (res.data.prev_page_url) {
                        pagination += `
                        <button onclick="get_data('${res.data.prev_page_url}')" class="btn btn-white">${res.data.current_page - 1}</button>
                    `;
                    }
                    pagination += `
                      <button class="btn btn-white active">${res.data.current_page}</button>
                `;
                    if (res.data.next_page_url) {
                        pagination += `
                        <button onclick="get_data('${res.data.next_page_url}')" class="btn btn-white">${res.data.current_page + 1}</button>
                    `;
                    }
                    pagination += `
                      <button type="button" onclick="get_data('${res.data.last_page_url}')" class="btn btn-white text-muted"><i class="fa fa-chevron-right"></i><i class="fa fa-chevron-right"></i> </button>
                `;
                    $('#pagination').html(pagination);
                } else {
                    let row = `
                    <tr>
                        <td colspan="12"> Record not found! </td>
                    </tr>
                `;
                    $('#table_data').html(row);
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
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
    function changeStatus(productId, productStatus, type) {
        // alert(productStatus);
        if (type == 1) {
            //for initial sample
            let row = `<div class="form-group row">
        <input type="hidden" name="productId" value="${productId}">                                                       
        <input type="hidden" name="productStatus" value="${productStatus}">                                 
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
        if (type == 2) {
            //for sample status
            $('#ModalLabel').text('sample status');

            let row = `<div class="form-group row">
        <input type="hidden" name="productId" value="${productId}">                                                      
        <input type="hidden" name="productStatus" value="${productStatus}">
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

            $('#ModalLabel').text('P O Status');
            let row = `<div class="form-group row ">
        <input type="hidden" name="productId" value="${productId}">                                                      
        <input type="hidden" name="productStatus" value="${productStatus}">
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
            // var date = new Date();
            // date.setDate(date.getDate());
            $('#data_3 .input-group.date').datepicker({
                todayBtn: "linked",
                keyboardNavigation: false,
                forceParse: false,
                calendarWeeks: true,
                autoclose: true,
                //  startDate: date,
                format: 'dd/mm/yyyy'
            });

        }

    }

    function details(id) {
        $('#details').html('');
        let details = table_data.find(o => o.id === id);

        console.log(details);
        var row = ``;
        $.each(details.buyer_request_log, function(key, value) {
            row += `
    <div class="form-group row">
        <div class="col-12">
        <p> <strong>Action Type : </strong> ${value.action_type==6?'Price Add':(value.action_type==2?'Accept':(value.action_type==3?'Dispatch':(value.action_type==4?'Complete':'Reject')))}</p>
        </div>
        <div class="col-12">
        <p> <strong>Action Taken By : </strong>${value.action_taken_by.name??''} </p>
        </div>
        <div class="col-12">
        <p> <strong>Reason : </strong> ${value.reason??''} </p>
        </div>
        <div class="col-12">
        <p> <strong>Action Date : </strong>${value.created_at} </p>
        </div>
        
    </div>
    <hr>
    
    `;
        });

        $('#details').html(row);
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
</script>
@endsection