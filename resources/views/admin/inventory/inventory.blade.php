@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Product </h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-8 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Product : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row ">
                    <div class="col-4 ">
                        <input type="text" id="search" onkeyup="get_data()" placeholder="Search by name, email" class="form-control">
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
                                <th># </th>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Company Name </th>
                                <th>Email</th>
                                <th>Contact No.</th>
                                <th>Request For</th>
                                <th>Scrap Type</th>
                                <th>Scrap Color</th>
                                <th>Scrap Form</th>
                                <th>Application</th>
                                <th>Supply Type</th>
                                <th>Quantity</th>
                                <th>Quantity Unit</th>
                                <th>Reserved Quantity</th>
                                <th>Available Quantity</th>
                                <th>Sold Quantity</th>
                                <th>Status</th>
                                <th>Sell Status</th>
                                <th>Total Response</th>
                                <th>Created On</th>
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
            <form action="{{route('inventory.changestatus')}}" method="POST">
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
                <h5 class="modal-title" id="exampleModalLabel">Product log</h5>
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
    $(document).ready(function() {
        get_data();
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
            url: link ? link : "{{ route('inventory') }}",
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
                $('#is_seen').text(res.is_seen);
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
                            <td> ${value.product_code??'-'} </td>                            
                            <td> ${value.seller ? value.seller.name : value.admin.name} </td>
                            <td> ${value.seller ? value.seller.company_name : 'Plasso'} </td>
                            <td> ${value.seller ? value.seller.email : value.admin.email} </td>
                            <td> ${value.seller ? value.seller.mobile_no : value.admin.mobile_no??'-'} </td>
                            <td> ${value.requested_to==1?'Seller':'Buyer'} </td>    
                            <td> ${value.details.scrap_type.scrap_type_name ? value.details.scrap_type.scrap_type_name : '-'} </td>
                            <td> ${value.details.scrap_color ? value.details.scrap_color : '-'} </td>                           
                            <td> ${value.details.scrap_form ? value.details.scrap_form.scrap_form_name : '-'} </td>
                            <td> ${value.details.application ? value.details.application : '-'} </td>
                            <td> ${value.details.supply_type ? value.details.supply_type : '-'} </td>
                            <td> ${value.quantity ? value.quantity : '-'} </td>
                            <td> ${value.quantity_unit ? value.quantity_unit.unit_name : '-'} </td>
                            <td> ${value.reserved_quantity ? value.reserved_quantity   : '-'} </td>
                            <td> ${value.remaining_quantity ? value.remaining_quantity   : value.quantity} </td>
                            <td> ${value.sold_quantity } </td>
                            <td>
                                <span class="badge ${value.post_status=="{{INACTIVE}}"?'bg-danger':'bg-success'}">${value.post_status=="{{INACTIVE}}"?'Inactive':'Active'}</span>                            
                            </td>
                            <td>
                                <span class="badge ${value.is_sold=="{{config('constants.PRODUCTSTATUS.AVAILABLE')}}"?'bg-info':'bg-danger'}">${value.is_sold=="{{config('constants.PRODUCTSTATUS.AVAILABLE')}}" ? 'Available':'Sold'}</span>                            
                            </td>`;

                        if(value.is_seen>0){
                          var seenCount = "success";
                        }else{
                            var seenCount = "danger";
                        }
                        // if (value.requested_to == 1) {
                        //     row += `<td><a href="{{route('seller.view.response')}}/${value.id}" class=${value.is_seen>0?'btn-primary-sucess':'btn-primar-danger'}>${value.requestCount} <span>${value.is_seen!=0?value.is_seen:''}</span></a> </td>`;
                        // } else {
                        //     row += `<td><a href="{{route('buyer.view.response')}}/${value.id}" class=${value.is_seen>0?'btn-primary-sucess':'btn-primar-danger'}>${value.requestCount} <span>${value.is_seen!=0?value.is_seen:''}</span></a> </td>`;
                        // } 
                        if (value.requested_to == 1) {
                            row += `<td>${value.requestCount}</td>`;
                        } else {
                            row += `<td>${value.requestCount} </td>`;
                        }

                        row += ` <td> ${value.created_on} </td>
                           <td class="text-capitalize"> 
                                <div class="pull-right">                                    
                                    <button class=" btn btn-success" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                        <ul class="dropdown-menu animated fadeInLeft">`;
                        if (value.post_status == "{{INACTIVE}}") {
                            row +=
                                ` <li><a onclick="changeStatus(${value.id},{{ACTIVE}},${value.requested_to},${value.is_price_visible})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-check  mr-3"></i>Active</a></li>                        
                                <li><a  class="btn btn-light  dropdown-item" href="{{route('inventory.details')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>View</a></li>
                                <li><a  class="btn btn-light  dropdown-item" href="{{route('inventory.edit')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>Edit</a></li>`;
                        } else {
                            row +=
                                ` <li><a onclick="changeStatus(${value.id},{{INACTIVE}},null,${value.is_price_visible})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-check  mr-3"></i>Inactive</a></li>                        
                                <li><a  class="btn btn-light  dropdown-item" href="{{route('inventory.details')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>View</a></li>
                                <li><a  class="btn btn-light  dropdown-item" href="{{route('inventory.edit')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>Edit</a></li>`;


                        }
                        if (value.isAdmin && value.inventory_log.length) {
                            row += ` <li><a onclick="details(${value.id},2)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye  mr-3"></i>Log</a></li>`;

                        }
                        row += `</td> 
                        
                                                                               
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

    function changeStatus(productID, status, user_type = null, isPriceVisible) {
        console.log("isPriceVisible", isPriceVisible)
        if (user_type != null) {
            let data = {
                user_type: user_type
            }
            var users = [];
            $.ajax({
                headers: {
                    'Accept': 'application/json'
                },
                url: '{{ route("user.get") }}',
                type: 'GET',
                data: data
            }).done(function(response) {
                // console.log(response.data);
                users = response.data;
            }).fail(function(response) {
                console.log(response);

            }).always(function(response) {
                // console.log(response);

            });
        }
        setTimeout(() => {
            let row = `<div class="form-group row">
                <input type="hidden" name="productId" value="${productID}">                        
                <input type="hidden" name="changeStatus" value="${status}"> 
                <div class="col-sm-12  mt-2">
                <label class="col-sm-6 col-form-label">  Price Visible on MarketPlace : </label>
                Yes: <input type="radio" name="price_visible" value="1" ${isPriceVisible == 1 ? "checked":""}>
                No: <input type="radio" name="price_visible" value="0" ${isPriceVisible == 0 ? "checked":""}>
                </div>                                 
                <div class="col-sm-12  mt-2">
                <textarea col="5" row="5" name="reason" class="form-control" required placeholder="Enter reason"></textarea>
                    
                </div>
                @error('reason')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                `;
            if (user_type != null) {

                row += `<span class="mt-3">${user_type==1?'Select sellers':'Select buyers'} <b> (In case of all leave it blank) </b></span> 
               <input type="hidden" name="user_type" value="${user_type}">                                 
               
               <select data-placeholder="${user_type==1?'Select sellers':'Select buyers'}" name="selected_users[]" class="chosen-select" multiple style="width:350px;" tabindex="4">
                 `;
                users.forEach(element => {
                    row += `<option value="${element.id}">${element.name}</option>`;
                });
            }

            row += ` </select>
                <div class="col-sm-12 mt-2">
                    <input type="submit" class=" btn btn-primary float-right" value="save">
                </div>
                </div>`;
            $('#account-action').html(row);
            $('.chosen-select').chosen({
                width: "100%"
            });
        }, 200);

    }

    function details(id) {
        $('#details').html('');
        let details = table_data.find(o => o.id === id);

        console.log(details);
        var row = ``;
        $.each(details.inventory_log, function(key, value) {
            row += `
            <div class="form-group row">
                <div class="col-12">
                <p> <strong>Action Type : </strong> ${value.action_type==0?'Disable':(value.action_type==1?'Enable':(value.action_type==3?'Add':'Validity change'))}</p>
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