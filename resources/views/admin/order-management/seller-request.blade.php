@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Sell Request</h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Selling : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        <a href="{{route('sale-request.export')}}"> <button type="button" class="btn  btn-primary">
                                <i class="fa fa-download mr-2"></i>Export
                            </button></a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 ">
                        <input type="text" id="search" onkeyup="get_data()" placeholder="Search by name, email ,company name" class="form-control">
                    </div>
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
                                <th>Request Id</th>
                                <th>Name</th>
                                <th>Company Name </th>
                                <th>Email</th>
                                <th>Contact No.</th>
                                <th>Scrap Type</th>
                                <th>Scrap Color</th>
                                <th>Scrap Form</th>
                                <th>Application</th>
                                <th>Supply Type</th>
                                <th>Quantity</th>
                                <th>Quantity Unit</th>
                                <th>Seller Status</th>
                                <th>Request Type</th>
                                <th>Requested On</th>
                                <th>Buyer Responses</th>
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
<div class="modal fade" id="account" tabindex="-1" role="dialog" aria-labelledby="ActionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ActionModalLabel">Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('sale.changestatus')}}" method="POST">
                @csrf
                <div class="modal-body" id="account-action">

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
            <form action="{{ route('sale.changestatus') }}" method="POST">
                @csrf
                <div class="modal-body" id="samplestatus">

                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Seller Request log</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="details">

            </div>
        </div>
    </div>
</div>


@endsection
@section('script')
<script src="{{asset('admin/js/plugins/clockpicker/clockpicker.js')}}"></script>

<script>
    $(document).ready(function() {
        get_data();
        $('#po-status').validate({ // initialize the plugin
            rules: {
                po_no: {
                    required: true,
                    number: true,
                    minlength: 10,
                    maxlength: 10,

                },
            }
        });
    });


    function get_data(link = null) {

        let from_date = $('#from_date').val();
        let to_date = $('#to_date').val();
        let scrapType = $('#scrapType').val();
        let scrapForm = $('#scrapForm').val();
        let application = $('#application').val();  
        let search = $('#search').val();

        let row = `
        <tr>
            <td colspan="12"> Loading... </td>
        </tr>
    `;
        $('#table_data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('custom.ordermanagement.sale') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
                scrapType: scrapType,
                scrapForm: scrapForm,
                application: application,
                search: search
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
                            <td> ${value.id ? value.id : '-'} </td>
                            <td> ${value.seller.name ? value.seller.name : '-'} </td>
                            <td> ${value.seller.company_name ? value.seller.company_name : '-'} </td>
                            <td> ${value.seller.email ? value.seller.email : '-'} </td>
                            <td> ${value.seller.mobile_no ? value.seller.mobile_no : '-'} </td>
                            <td> ${value.details.scrap_type? value.details.scrap_type.scrap_type_name : '-'} </td>
                            <td> ${value.details.scrap_color ? value.details.scrap_color : '-'} </td>
                            <td> ${value.details.scrap_form? value.details.scrap_form.scrap_form_name : '-'} </td>
                            <td> ${value.details.application ? value.details.application : '-'} </td>
                            <td> ${value.details.supply_type ? value.details.supply_type : '-'} </td>
                            <td> ${value.quantity ? value.quantity : '-'} </td>
                            <td> ${value.quantity_unit ? value.quantity_unit.unit_name : '-'} </td>
                           
                        
                      
                            <td>
                               <!-- <span class="badge ${value.request_status=="{{config('constants.SELLERPRODUCTSTATUS.PLACED')}}"?'bg-info':'bg-success'}">${value.request_status=="{{config('constants.SELLERPRODUCTSTATUS.PLACED')}}" ? 'Placed' :(value.request_status=="{{config('constants.SELLERPRODUCTSTATUS.ACCEPTED')}}" ? 'Accepted':(value.request_status=="{{config('constants.SELLERPRODUCTSTATUS.PICKED')}}" ? 'Picked':(value.request_status=="{{config('constants.SELLERPRODUCTSTATUS.COMPLETED')}}"?'Completed':'Completed')))}</span>        -->                    
                                <span class="badge ${value.request_status==1?'bg-info':'bg-success'}">${value.request_status==2?'ACCEPT':(value.request_status==3?'Initiate Sample':(value.request_status==4 && value.details.scrap_form_id==3 ?'Sample Status':(value.request_status==5?'Negotiation Status':(value.request_status==6?'Create PO':(value.request_status==7?'PO Status':(value.request_status==8?'Pick up status':(value.request_status==9?'Delivered / Completed':(value.request_status==10?'Reject':'-'))))))))}</span>                            
                            </td>
                                                      
                            <td><span class="badge bg-success">${value.product_type==1?'Custom':'Market Place'}</span></td>
                           <td> ${moment(value.created_on).format('Do MMMM YYYY')} </td>`;
                        // if (value.request_status == 7 || value.request_status == 8 || value.request_status == 9) {

                        //     row += `<td><a href="{{route('buyer.view.response')}}/${value.id}" class="btn btn-primary">View Response</a> </td>`;
                        // } else {

                        //     row += `<td> NA </td>`;
                        // }


                        if (value.request_status == 0 || value.request_status == 1 ) {
                            // row += `<td>  New </td>`;
                            row += `<td><a href="{{route('custom.sale.request.details')}}/${value.id}" class=${value.is_seen>0?'btn-primary-sucess':'btn-primar-danger'}>View Request </a> </td>`;

                        } else {

                            row += `<td><button class="btn btn-primary"> Responded</button> </td>`;

                        }



                        row += `<td class="text-capitalize"> 
                                <div class="pull-right">                                    
                                    <button class=" btn btn-success" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                        <ul class="dropdown-menu animated fadeInLeft">`;
                        if (value.request_status == 0 || value.request_status == 1) {
                            row +=
                                ` <li><a onclick="changeStatus(${value.id},${value.request_status},1)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-check  mr-3"></i>Accept</a></li>                        
                                    <li><a onclick="changeStatus(${value.id},10,1)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-times  mr-3"></i>Reject</a></li>`;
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
                                `<li><a  class="btn btn-light  dropdown-item" href="{{ route('purchase.request.negotiation') }}/${value.id}" ><i class="fa fa-binoculars  mr-3"></i>Negotiation Status</a></li>`;

                        }
                        if (value.request_status == 5) {
                            row +=
                                `<li><a onclick="changeStatus(${value.id},${value.request_status})" class="btn btn-light  dropdown-item" href="{{ route('seller.create.po') }}/${value.id}"><i class="fa fa-binoculars  mr-3"></i>Create PO</a></li>`;
                        }
                        if (value.request_status == 6) {
                            row +=
                                `<li><a onclick="changeStatus(${value.id}, ${value.request_status},3)" class="btn btn-light  dropdown-item"  data-toggle="modal" data-target="#account"><i class="fa fa-binoculars  mr-3"></i>PO Status</a></li>`;

                        }
                        if (value.request_status == 7) {
                            row +=
                                `<li><a  class="btn btn-light  dropdown-item" href="{{ route('picking.up.status') }}/${value.id}" ><i class="fa fa-binoculars  mr-3"></i>Pick UP Status</a></li>`;
                        }
                        if (value.request_status == 8) {
                            row +=
                                `<li><a  class="btn btn-light  dropdown-item" href="{{ route('payment.status') }}/${value.id}" ><i class="fa fa-binoculars  mr-3"></i>Payment Status</a></li>`;

                        }


                        if (value.isAdmin && value.seller_request_log && value.seller_request_log.length) {
                            row += ` <li><a onclick="details(${value.id},2)"" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye  mr-3"></i>Log</a></li>`;

                        }

                        row += ` <li><a  class="btn btn-light dropdown-item" href="{{route('custom.sale.request.log.details')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>Log</a></li>`
                        row += ` <li><a  class="btn btn-light dropdown-item" href="{{route('custom.sale.request.details')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>View</a></li>                             
                                            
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




    function changeStatus(productID, productStatus, type) {
        // alert(type);
        if (type == 1) {
            //for initial sample
            let row = `<div class="form-group row">
        <input type="hidden" name="productId" value="${productID}">                                                       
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
            $('#ActionModalLabel').text('sample status');
            let row = `<div class="form-group row">
        <input type="hidden" name="productId" value="${productID}">                                                      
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

            $('#ActionModalLabel').text('P O Status')
            let row = `<div class="form-group row ">
        <input type="hidden" name="productId" value="${productID}">                                                      
        <input type="hidden" name="productStatus" value="${productStatus}">
        <div class="form-group  row" id="po_date">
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
            //date.setDate(date.getDate());
            $('#po_date .input-group.date').datepicker({
                todayBtn: "linked",
                keyboardNavigation: false,
                forceParse: false,
                calendarWeeks: true,
                autoclose: true,
                format: 'dd/mm/yyyy',
               // startDate: date
            });

        }

    }


    function details(id) {
        $('#details').html('');
        let details = table_data.find(o => o.id === id);

        console.log(details);
        var row = ``;
        $.each(details.seller_request_log, function(key, value) {
            row += `
    <div class="form-group row">
        <div class="col-12">
        <p> <strong>Action Type : </strong> ${value.action_type==1?'Validity change':(value.action_type==2?'Accept':(value.action_type==3?'Initiate Sample':(value.action_type==4?'Sample Status':(value.action_type==5?'Negotiation Status':(value.action_type==6?'Create PO':(value.action_type==7?'PO Status':(value.action_type==8?'Complete':'Reject')))))))}</p>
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

        var date = new Date();
        date.setDate(date.getDate());
        $('#data_3 .input-group.date').datepicker({
            todayBtn: "linked",
            keyboardNavigation: false,
            forceParse: false,
            calendarWeeks: true,
            autoclose: true,
            startDate: date
        });
    }
</script>
@endsection