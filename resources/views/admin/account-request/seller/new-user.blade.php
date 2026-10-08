@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3> New Seller Request</h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total New Seller Request : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        <a href="{{route('seller.new.export')}}"> <button type="button" class="btn  btn-primary">
                                <i class="fa fa-download mr-2"></i>Export
                            </button></a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <input type="text" id="search" class="form-control"
                            placeholder="Search by name,email,company name" onkeyup="get_data()">
                    </div>
                    {{-- <div class=" col-4">
                        <select name="state" id="state" onchange="getCity()" data-placeholder="Select State"
                            class="chosen-select">
                            <option value="">Select state</option>
                            @foreach($states as $key => $state)
                            <option value="{{$state->id}}">{{$state->state_name}}</option>
                    @endforeach
                    </select>
                </div>
                <div class=" col-4">
                    <select name="city" id="city" data-placeholder="Select city" class="chosen-select">

                    </select>
                </div> --}}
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
                    <tbody id="new-request-data">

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
            <form action="{{route('change.account.request.status')}}" method="POST">
                @csrf
                <div class="modal-body" id="account-action">

                </div>
            </form>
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

        // let from_date = $('#from_date').val();
        // let to_date = $('#to_date').val();
        let search = $('#search').val();
        let state_id = $('#state').val();
        let city_id = $('#city').val();
        let from_date = $('#from_date').val();
        let to_date = $('#to_date').val();


        let row = `
        <tr>
            <td colspan="7"> Loading... </td>
        </tr>
    `;
        $('#new-request-data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('account.request.seller.new') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
                search: search,
                state_id: state_id,
                city_id: city_id
            },
            success: function (res) {
                
                $('#data_count').text(res.count);
                $('#meta_data').text('');
                if (res.data.data.length) {
                    table_data = res.data.data;
                    $('#meta_data').text(
                        `Showing results ${res.data.from} to ${res.data.to} of ${res.data.total}`
                    );
                    $('#new-request-data').html('');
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
                                <span class="badge ${value.status==0?'bg-info':'bg-success'} ">${value.status==0?'Pending':'Active'}</span>
                            </td>
                        
                            <td> ${value.created_on} </td>                            
                            <td class="text-capitalize"> 
                                <div class="pull-right">                                    
                                    <button class=" btn btn-success" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                        <ul class="dropdown-menu animated fadeInLeft">                                                     
                                            <li><a onclick='changeStatus(${value.id},${value.user_type},"{{ACTIVE}}")' class="btn btn-light dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-check mr-3"></i>Accept</a></li>                               
                                            <li><a onclick='changeStatus(${value.id},${value.user_type},"{{REJECTED}}")' class="btn btn-light dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-times mr-3"></i> Reject</a></li>                               
                                            <li><a  class="btn btn-light dropdown-item" href="{{route('seller.details')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>View</a></li>                             
                                            
                                        </ul>
                                <div>
                            </td>  
                        </tr>
                    `;
                        $('#new-request-data').append(row);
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
                    $('#new-request-data').html(row);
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

</script>
@endsection