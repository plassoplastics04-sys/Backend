@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Seller </h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-8 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Seller : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        <a href="{{route('seller.add')}}">  <button type="button" class="btn  btn-primary">
                              <i class="fa fa-plus mr-2"></i>New Seller
                          </button></a>
                    </div>
                    <div class=" col-md-2 float-right">
                        <a href="{{route('seller.export')}}">  <button type="button" class="btn  btn-primary">
                              <i class="fa fa-download mr-2"></i>Export
                          </button></a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-3">
                        <input type="text" id="search" class="form-control" placeholder="Search by name,email,company name" onkeyup="get_data()">
                    </div>   
                    <div class="col-3">
                        <div class="form-group">
                            <select class="form-control m-b"  id="status" onchange="get_data()">
                                <option value="">Select status</option>
                                <option value="{{ACTIVE}}">Active</option>
                                <option value="{{REJECTED}}">Rejected</option>
                            </select>
                        </div>
                    </div>                  
                    <div class="col-3">
                        <div class="form-group" id="data_1">
                            <div class="input-group date">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="from_date" class="form-control"  placeholder="From">
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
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
                                <th>Name </th>
                                <th>Company name</th>
                                <th>Email</th>
                                <th>Contact No.</th>
                                <th>Pan No.</th>
                                <th>Gst No.</th>
                                <th>User type</th>
                                <th>Status</th>
                                <th>Requested On</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody id="table_data">

                            {{-- new-request Data --}}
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
            <form action="{{route('change.seller.status')}}" method="POST">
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
                <h5 class="modal-title" id="exampleModalLabel">Account log</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="details">
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Account log</h5>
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
        get_data()
    });

    function get_data(link = null) {

       
        let search = $('#search').val();
        let status=$('#status').val();        
        let from_date=$('#from_date').val();
        let to_date=$('#to_date').val();
       

        let row = `
        <tr>
            <td colspan="7"> Loading... </td>
        </tr>
    `;
        $('#table_data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('usermanagement.seller') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
                search: search,
                status:status,
               
            },
            success: function (res) {
                console.log(res);
                $('#data_count').text(res.data.total);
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
                            <td> ${value.name ? value.name : '-'} </td>
                            <td> ${value.company_name ? value.company_name : '-'} </td>
                            <td> ${value.email ? value.email : '-'} </td>
                            <td> ${value.mobile_no ? value.mobile_no : '-'} </td>
                            <td> ${value.pan_no ? value.pan_no : '-'} </td>
                            <td> ${value.gst_no ? value.gst_no : '-'} </td>
                            <td> ${value.user_type=="{{SELLER}}"? 'Seller' : '-'} </td>
                            <td>
                                <span class="badge ${value.status=="{{ACTIVE}}"?'bg-success':'bg-danger'} ">${value.status=="{{ACTIVE}}"?'Active':value.status=="{{INACTIVE}}"?'Inactive':'REJECTED'}</span>
                            </td>
                        
                            <td> ${value.created_on} </td>
                            <td class="text-capitalize"> 
                                <div class="pull-right">                                    
                                    <button class=" btn btn-success" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                        <ul class="dropdown-menu animated fadeInLeft">`;
                        if (value.status == "{{REJECTED}}") {
                            row +=
                                ` <li><a onclick="changeStatus(${value.id},${value.user_type},{{ACTIVE}})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-check  mr-3"></i>Active</a></li>                        
                                                `;
                        }
                        if (value.status == "{{INACTIVE}}") {
                            row +=
                                ` <li><a onclick="changeStatus(${value.id},${value.user_type},{{ACTIVE}})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-check  mr-3"></i>Active</a></li>                        
                                                `;
                        }
                        if (value.status == "{{ACTIVE}}") {
                            row +=`<li><a onclick="changeStatus(${value.id},${value.user_type},{{INACTIVE}})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-times  mr-3"></i>Inactive</a></li>
                            `;
                                

                        }
                        if(value.isAdmin && value.account_log.length)
                        {
                            row+=` <li><a onclick="details(${value.id},2)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye  mr-3"></i>Log</a></li>`;

                        }
                                               
                        row += ` <li><a  class="btn btn-light dropdown-item" href="{{route('usermanagement.seller.profile')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>View</a></li> `;
                        row += ` <li><a  class="btn btn-light dropdown-item" href="{{route('seller.edit')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>Edit</a></li>      
                                                 
                                            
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

    

    function changeStatus(id, user_type, request_type) {

        let row=`<div class="form-group row">
                <input type="hidden" name="id" value="${id}">                        
                <input type="hidden" name="user_type" value="${user_type}">                        
                <input type="hidden" name="request_type" value="${request_type}">                        
                <div class="col-sm-12  mt-2">
                <textarea col="5" row="5" name="reason" class="form-control" required placeholder="Enter reason"></textarea>
                    
                </div>
                @error('amount')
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
            
           
            let account_type=1;
            var row=``;
            $.each(details.account_log,function(key,value){
                if(details.account_log.length == key+1)
                {
                   if(value.action_type==1)
                   {
                    account_type=0;
                   }
                    
                }
                
                
               
            row+=`
            <div class="form-group row">
                <div class="col-12">
                <p> <strong>Action Type : </strong> ${value.action_type==0?'Disable':(value.action_type==3?'Add':(value.action_type==2?'Reject':(value.action_type==1 && account_type==0?'Accept':'Active')))}</p>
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
