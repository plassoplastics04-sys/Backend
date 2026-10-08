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
                    <div class=" col-md-2 float-right">
                      <a href="{{route('product.new')}}">  <button type="button" class="btn  btn-primary">
                            <i class="fa fa-plus mr-2"></i>New Product
                        </button></a>
                    </div>
                    <div class=" col-md-2 float-right">
                        <a href="{{route('product.export')}}">  <button type="button" class="btn  btn-primary">
                              <i class="fa fa-download mr-2"></i>Export
                          </button></a>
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
                                <input type="text" id="from_date" class="form-control"  placeholder="From">
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group" id="data_2">
                            <div class="input-group date">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="to_date" class="form-control"  placeholder="To">
                            </div>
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
                                <th>Rquest For</th>
                                <th>Scrap Tyep</th>
                                <th>Scrap Color</th>                                
                                <th>Application</th>
                                <th>Scrap Form</th>
                                <th>Supply Type</th>
                                <th>Quantity</th>
                                <th>Quantity Unit</th>
                                <th>Available Quantity</th>
                                <th>Sold Quantity</th>
                                <th>Status</th>
                                <th>Sell Status</th>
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
            <form action="{{route('product.changestatus')}}" method="POST">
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
    $(document).ready(function () {
        get_data();
    });


    function get_data(link = null) {

        let from_date = $('#from_date').val();
        let to_date = $('#to_date').val();
        let search = $('#search').val();

        let row = `
        <tr>
            <td colspan="12"> Loading... </td>
        </tr>
    `;
        $('#table_data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('product') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
                search: search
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
                            <td> ${value.product_code??'-'} </td>                            
                            <td> ${value.seller ? value.seller.name : value.admin.name} </td>
                            <td> ${value.seller ? value.seller.company_name : 'Plasso'} </td>
                            <td> ${value.seller ? value.seller.email : value.admin.email} </td>
                            <td> ${value.seller ? value.seller.mobile_no : value.admin.mobile_no??'-'} </td>
                            <td> ${value.requested_to==1?'Seller':'Buyer'} </td>    
                            <td> ${value.details.scrap_type.scrap_type_name ? value.details.scrap_type.scrap_type_name : '-'} </td>
                            <td> ${value.details.scrap_color ? value.details.scrap_color : '-'} </td>                           
                            <td> ${value.details.application ? value.details.application : '-'} </td>
                            <td> ${value.details.scrap_form ? value.details.scrap_form.scrap_form_name : '-'} </td>
                            <td> ${value.details.supply_type ? value.details.supply_type : '-'} </td>
                            <td> ${value.quantity ? value.quantity : '-'} </td>
                            <td> ${value.quantity_unit ? value.quantity_unit.unit_name : '-'} </td>
                            <td> ${value.available_quantity ? value.available_quantity + value.quantity_unit.unit_name  : value.quantity} </td>
                            <td> ${value.sold_quantity ? value.sold_quantity + value.quantity_unit.unit_name  : '-'} </td>
                            <td>
                                <span class="badge ${value.status=="{{INACTIVE}}"?'bg-danger':'bg-success'}">${value.status=="{{INACTIVE}}"?'Inactive':'Active'}</span>                            
                            </td>
                            <td>
                                <span class="badge ${value.is_sold=="{{config('constants.PRODUCTSTATUS.AVAILABLE')}}"?'bg-info':'bg-danger'}">${value.is_sold=="{{config('constants.PRODUCTSTATUS.AVAILABLE')}}" ? 'Available':'Sold'}</span>                            
                            </td>
                                                      
                            
                           <td> ${value.created_on} </td>
                           <td class="text-capitalize"> 
                                <div class="pull-right">                                    
                                    <button class=" btn btn-success" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                        <ul class="dropdown-menu animated fadeInLeft">`;
                        if (value.status == "{{INACTIVE}}") {
                            row +=
                                ` <li><a onclick="changeStatus(${value.id},{{ACTIVE}})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-check  mr-3"></i>Active</a></li>                        
                                <li><a  class="btn btn-light  dropdown-item" href="{{route('product.details')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>View</a></li>`;
                        }
                        else{
                            row +=
                                ` <li><a onclick="changeStatus(${value.id},{{INACTIVE}})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-check  mr-3"></i>Inactive</a></li>                        
                                <li><a  class="btn btn-light  dropdown-item" href="{{route('product.details')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>View</a></li>`;
                      

                        }
                        if(value.isAdmin && value.product_log.length)
                        {
                            row+=` <li><a onclick="details(${value.id},2)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye  mr-3"></i>Log</a></li>`;

                        }
                        row+=`</td> 
                        
                                                                               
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

    function changeStatus(productID, status) {

        let row=`<div class="form-group row">
                <input type="hidden" name="productId" value="${productID}">                        
                <input type="hidden" name="changeStatus" value="${status}">                                 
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
            $.each(details.product_log,function(key,value){
            row+=`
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
