@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Role </h3>
            </div>

            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-8 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Role : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        <button type="button" class="btn  btn-primary" data-toggle="modal" data-target="#myModal">

                            <i class="fa fa-plus mr-2"></i>Add Role
                        </button>
                    </div>
                    <div class=" col-md-2 float-right">
                      <a href="{{route('role.permission')}}">  <button type="button" class="btn  btn-primary">

                            <i class="fa fa-plus mr-2"></i>Add Permission
                        </button></a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" id="search" placeholder="Search" onkeyup="get_data()" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <select id="role_type" class=" form-control" onchange="get_data()">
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
                                <th>Role Name</th>
                                <th>Permission</th>
                                <th>Status</th>

                                {{-- <th class="text-right">Action</th> --}}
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
                <h5 class="modal-title" id="exampleModalLabel">Add Role</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('role.add')}}" method="POST" id="addForm">
                <div class="modal-body">
                    @csrf

                    <div class="form-group row">
                       
                        <div class="col-sm-12">
                            <input type="text" value="{{old('role_name')}}" name="role_name"
                                placeholder="Enter role name" class="form-control">
                        </div>
                        @error('role_name')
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
                url: link ? link : "{{ route('role') }}",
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
                            <td class="text-capitalize"> ${value.role_name.replace('_',' ')} </td> <td class="text-capitalize">`;

                            if (value.modules.length > 0) {                               
                                $.each(value.modules, function (key, val) {
                                    row += `${val.name.replace('_',' ') + ' =>'}`;

                                    if (val.accesses.length > 0) {
                                        $.each(val.accesses, function (k, v) {
                                            row +=
                                                `${v.name} ${ k==val.accesses.length-1?'':','} `;
                                        });
                                    }
                                    row += `<br>`;
                                });

                            } else {
                                row += `${value.role_name=='admin'?'All':'Access not allowed'}`;
                            }

                            row += ` <td>                           
                                <span class="badge ${value.status=="{{INACTIVE}}"?'bg-info':'bg-success' }">${value.status=="{{ACTIVE}}"?'Active':'Inactive'}</span>                            
                            </td>                       
                          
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


        function deleteBanner(banner_id) {
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this record!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, delete it!",
                closeOnConfirm: true
            }, function () {
                $.ajax({

                    url: "{{ route('banner.delete') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        banner_id: banner_id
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

$('#addForm').validate({ // initialize the plugin
    rules: {
        role_name: {
            required: true,
        
        },
       
                          
    }
});

});
    </script>
    @endsection
