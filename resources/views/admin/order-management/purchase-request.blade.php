@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Purchase 111Request </h3>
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
                    <div class=" col-md-2 float-right">
                        <a href="{{route('purchase-request.export')}}"> <button type="button" class="btn  btn-primary">
                                <i class="fa fa-download mr-2"></i>Export
                            </button></a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <input type="text" id="search" onkeyup="get_data()"
                            placeholder="Search by name,email,company name" class="form-control">
                    </div>
                    <div class="col-4">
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
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Request Id</th>
                                <th>Name</th>
                                <th>Company Name </th>
                                <th>Email</th>
                                <th>Contact No.</th>
                                <th>Scrap Type</th>
                                <th>Scrap Form</th>
                                <th>Scrap Color</th>
                                <th>Condition of Scrap</th>
                                <th>Application</th>
                                <th>Supply Type</th>
                                <th>Quantity</th>
                                <th>Quantity Unit</th>
                                <th>Status</th>
                                <th>Order Status</th>
                                <th>Order Type</th>
                                <th>Requested On</th>
                                <th>Sellers Responses</th>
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
<div class="modal fade" id="account" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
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
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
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

@endsection
@section('script')
<script>
    $(document).ready(function () {
        get_data();
    });


    function get_data(link = null) {

        let from_date = $('#from_date').val();
        let to_date = $('#to_date').val();
        let search = $('#search').val();
        let status=$('#status').val();

        let row = `
        <tr>
            <td colspan="12"> Loading... </td>
        </tr>
    `;
        $('#table_data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('ordermanagement.purchase') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
                search: search,
                status:status
            },
            success: function (res) {               
            console.log(res);
                $('#data_count').text(res.count);
                $('#meta_data').text('');
                if (res.data.data.length) {
                    table_data = res.data.data;
                    $('#meta_data').text(
                        `Showing results ${res.data.from} to ${res.data.to} of ${res.data.total}`
                    );
                    $('#table_data').html('');
                    $.each(res.data.data, function (key, value) {                                    

                        let row = `
                        <tr>
                            <td> ${res.data.from++} </td>                            
                            <td> ${value.user.name ? value.user.name : '-'} </td>
                            <td> ${value.user.company_name ? value.user.company_name : '-'} </td>
                            <td> ${value.user.email ? value.user.email : '-'} </td>
                            <td> ${value.user.mobile_no ? value.user.mobile_no : '-'} </td>
                            <td> ${value.product && value.product.scrap_type ? value.product.scrap_type.scrap_type_name : value.scrap_type.scrap_type_name} </td>
                            <td> ${value.product && value.product.scrap_form ? value.product.scrap_form.scrap_form_name : value.scrap_form.scrap_form_name} </td>
                            <td> ${value.product && value.product.scrap_color ? value.product.scrap_color : value.scrap_color} </td>
                            <td> ${value.product && value.product.condition_of_scrap ? value.product.condition_of_scrap : value.condition_of_scrap} </td>
                            <td> ${value.product && value.product.application ? value.product.application : value.application} </td>
                            <td> ${value.product && value.product.supply_type ? value.product.supply_type : value.supply_type} </td>
                            
                            <td> ${value.quantity ? value.quantity : '-'} </td>
                            <td> ${value.quantity_unit ? value.quantity_unit.unit_name : '-'} </td>
                            <td>`;
                                if(value.order_status != "{{config('constants.ORDERSTATUS.DELIVERED')}}"){
                               row+=` <span class="badge ${value.status=="{{INACTIVE}}"?'bg-info':(value.status=="{{ACTIVE}}"?'bg-success':(value.status=="{{REJECTED}}"?'bg-danger':'bg-danger'))}">${value.status=="{{INACTIVE}}"?'Pending':(value.status=="{{ACTIVE}}"?'Active':(value.status=="{{REJECTED}}"?'Rejected':''))}</span>  `;
                                }else{
                                   row+=` <span class="badge bg-success">Completed</span>  `;

                                }                          
                            row+=`</td>
                            <td>
                                <span class="badge ${value.order_status=="{{config('constants.ORDERSTATUS.PLACED')}}"?'bg-info':'bg-success'}">${value.order_status=="{{config('constants.ORDERSTATUS.PLACED')}}" ? 'Placed' :(value.order_status=="{{config('constants.ORDERSTATUS.ACCEPTED')}}" ? 'Accepted':(value.order_status=="{{config('constants.ORDERSTATUS.DISPATCHED')}}" ? 'Dispatched':(value.order_status=="{{config('constants.ORDERSTATUS.DELIVERED')}}"?'Delivered':'Completed')))}</span>                            
                            </td>
                            <td>${value.order_type==1?'Product':'Custom'}</td>                     
                            
                           <td> ${value.created_on} </td>

                           <td class="text-capitalize"> ${value.seller_response.length > 0 ? `<a href="{{ route('view-response') }}/${value.id}" class=" btn btn-success">View Response</i></a>`  : 'NA'}</td>      
                           <td class="text-capitalize"> 

                                <div class="pull-right">
                                    
                                        <button class=" btn btn-success" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                        <ul class="dropdown-menu animated fadeInLeft">`;
                                    
                                    
                        if (value.status == "{{INACTIVE}}") {
                            row +=
                                ` <li><a onclick="changeStatus(${value.id},{{ACTIVE}},${value.order_status})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-check  mr-3"></i>Accept</a></li>                        
                                                <li><a onclick="changeStatus(${value.id},{{REJECTED}},${value.order_status})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-times  mr-3"></i>Reject</a></li>`;
                        }
                        if (value.status == "{{ACTIVE}}" && value.order_status ==
                            "{{config('constants.ORDERSTATUS.ACCEPTED')}}") {
                            row +=
                                `<li><a onclick="changeStatus(${value.id},{{ACTIVE}},{{config('constants.ORDERSTATUS.DISPATCHED')}})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-binoculars  mr-3"></i>Ship</a></li>`;

                        }
                        if (value.status == "{{ACTIVE}}" && value.order_status ==
                            "{{config('constants.ORDERSTATUS.DISPATCHED')}}") {
                            row +=
                                `<li><a onclick="changeStatus(${value.id},{{ACTIVE}},{{config('constants.ORDERSTATUS.DELIVERED')}})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-binoculars  mr-3"></i>Deliver</a></li>`;

                        }
                        if(value.isAdmin && value.buyer_request_log.length)
                        {
                            row+=` <li><a onclick="details(${value.id},2)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye  mr-3"></i>Log</a></li>`;

                        }  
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
            error: function (err) {
                console.log(err);
            }
        });
    }

    function changeStatus(orderId, status, orderStatus) {
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this record!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ok",
            closeOnConfirm: true
        }, function () {
            $.ajax({
                url: "{{route('purchase.changestatus')}}",
                type: "post",
                data: {
                    _token: "{{ csrf_token() }}",
                    orderId: orderId,
                    changeStatus: status,
                    orderStatus: orderStatus
                },
                success: function (res) {
                    console.log(res);
                    if (res.status == 200) {
                        toastr.success(res.message), {
                            "closeButton": true
                        };
                        get_data();
                    } else {
                        toastr.error(res.message), {
                            "closeButton": true
                        };
                        get_data();
                    }
                },
                error: function (err) {

                }
            });
        });
    }

    function changeStatus(orderId, status, orderStatus) {

let row=`<div class="form-group row">
        <input type="hidden" name="orderId" value="${orderId}">                        
        <input type="hidden" name="changeStatus" value="${status}">                                 
        <input type="hidden" name="orderStatus" value="${orderStatus}">                                 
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

function details(id) {
    $('#details').html('');
    let details = table_data.find(o => o.id === id);

    console.log(details);
    var row=``;
    $.each(details.buyer_request_log,function(key,value){
    row+=`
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

</script>
@endsection