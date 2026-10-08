@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Subadmin </h3>
            </div>

            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Subadmin : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        <button type="button" class="btn  btn-primary" data-toggle="modal" data-target="#myModal">

                            <i class="fa fa-plus mr-2"></i>Subadmin
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" id="search" placeholder="Search" onkeyup="get_data()" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <select id="user_type" class=" form-control">
                            <option value="">Select role</option>
                            @php
                            $role=\App\AdminRole::get();
                            @endphp
                            @foreach($role as $key => $value)

                            <option value="{{$value->id}}">{{$value->role_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group" id="data_1">
                            <div class="input-group date">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="from_date" class="form-control" placeholder="From">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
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
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact No.</th>
                                <th>Role</th>
                                <th>Login Time</th>
                                <th>Status</th>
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
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Subadmin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('subadmin.add')}}" method="POST" id="myForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf

                    <div class="form-group row">
                        <div class=" col-sm-12">
                            <select name="role_type" class=" form-control">
                                <option value="">Select role</option>
                                @foreach($role as $key => $value)
                                <option value="{{$value->id}}">{{$value->role_name}}</option>
                                @endforeach
                            </select>

                        </div>
                        @error('role_type')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        <div class="col-sm-12  mt-2">
                            <input type="text" value="{{old('name')}}" name="name" placeholder="Enter subadmin name"
                                class="form-control">
                        </div>
                        @error('name')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        <div class="col-sm-12  mt-2">
                            <input type="text" value="{{old('email')}}" name="email" placeholder="Enter subadmin email"
                                class="form-control">
                        </div>
                        @error('email')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        <div class="col-sm-12  mt-2">
                            <input type="number" value="{{old('mobile_no')}}" min="0" name="mobile_no"
                                placeholder="Enter subadmin mobile no" class="form-control">
                        </div>
                        @error('mobile_no')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        <div class="col-sm-12  mt-2">
                            <input type="password" value="{{old('password')}}" minlength="8" name="password"
                                placeholder="Enter subadmin password" class="form-control">
                        </div>
                        @error('password')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        <div class="col-md-11 mt-2 ml-3">
                            <input id="logo" name="profile_image" type="file" class="custom-file-input">
                            <label for="logo" class="custom-file-label">Choose file...</label>
                        </div>
                        @error('profile_image')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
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
                <h5 class="modal-title" id="exampleModalLabel">Banner Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="form-group row" id="details">


                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    let table_data = [];

        $(document).ready(function () {
            $('.custom-file-input').on('change', function () {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            });

            get_data();

        });

        function get_data(link = null) {

            let from_date = $('#from_date').val();
            let to_date = $('#to_date').val();
            let search = $('#search').val();
            let role_type = $('#role_type').val();

            let row = `
				<tr>
                    <td colspan="12"> Loading... </td>
                </tr>
			`;
            $('#table_data').html(row);
            $('#pagination').html('');

            $.ajax({
                url: link ? link : "{{ route('subadmin.list') }}",
                type: 'get',
                data: {
                    _token: "{{ csrf_token() }}",
                    from_date: from_date,
                    to_date: to_date,
                    search: search,
                    role_type: role_type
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
                        let row = ``;
                        $.each(res.data.data, function (key, value) {
                             row += `
							<tr>
                            <td> ${res.data.from++} </td>                            
                            <td> ${value ? value.name : '-'} </td>                           
                            <td> ${value.email ? value.email : '-'} </td>
                            <td> ${value.mobile_no ? value.mobile_no : '-'} </td>                            
                            <td> ${value.role ? value.role.role_name : '-'} </td> 
                            <td> ${value.login_at ? value.login_at : '-'} </td> 
                            <td>                           
                                <span class="badge ${value.status=="{{INACTIVE}}"?'bg-info':'bg-success' }">${value.status=="{{ACTIVE}}"?'Active':'Inactive'}</span>                            
                            </td>                       
                           <td> ${value.created_at} </td> 
                           <td class="text-capitalize">
                                <div class="pull-right">
                                        <button onclick="deleteAdmin(${value.id},${value.status})" class="btn btn-xs btn-${value.status=="{{ACTIVE}}"?'danger':'success'}" ${value.role.role_name=='admin'?'disabled':''}><i class="fa fa-${value.status=="{{ACTIVE}}"?'times':'check'}"></i> ${value.status=="{{ACTIVE}}"?'Inactive':'Active'}</button>
                                <div>
							</td>
                            </tr>
						`;
                            
                        });
                        $('#table_data').html(row);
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
    	                        <td colspan="7"> Record not found! </td>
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

        @if(count($errors) > 0)
        $('#myModal').modal('show');
        get_data();
        @endif


        function deleteAdmin(admin_id,status) {
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this record!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, change it!",
                closeOnConfirm: true
            }, function () {
                $.ajax({

                    url: "{{ route('subadmin.delete') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        admin_id: admin_id,
                        status:status
                    },
                    success: function (res) {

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
                        console.log(err);
                    }
                });

            });
        }

        function details(id) {
            $('#details').html('');
            let details = table_data.find(o => o.id === id);


            $('#details').html(`
			<div class="col-12">
              <p> <strong>Title : </strong>${details.title} </p>
            </div>
            <div class="col-12">
              <p> <strong>Description : </strong>${details.description} </p>
            </div>
            <div class="col-12">
              <p> <strong>Start Date : </strong>  ${details.start_date} </p>
            </div>
            <div class="col-12">
              <p> <strong>End Date : </strong>${details.end_date} </p>
            </div>

			`);
        }

        @if(count($errors) > 0)
        $('#myModal').modal('show');
        get_data();
        @endif

        

</script>



<script>
    var date = new Date();
        date.setDate(date.getDate());
        $('#start_date .input-group.date').datepicker({
            todayBtn: "linked",
            keyboardNavigation: false,
            forceParse: false,
            calendarWeeks: true,
            autoclose: true,
            startDate: date
        });
        $('#end_date .input-group.date').datepicker({
            todayBtn: "linked",
            keyboardNavigation: false,
            forceParse: false,
            calendarWeeks: true,
            autoclose: true,
            startDate: date
        });

$(document).ready(function () {           

$('#myForm').validate({ // initialize the plugin
    rules: {
        role_type: {
            required: true,
        
        },
        name: {
            required: true,
        
        },
        email: {
            required: true,
        
        },
        password: {
            required: true,
        
        },
        mobile_no: {
            required: true,
        
        },
                          
    }
});

});

</script>
@endsection