@extends('admin.layout.app')
@section('content')
<style>
    .product-imitation {
        text-align: center;
        padding: 0px 0;
        background-color: #f8f8f9;
        color: #bebec3;
        font-weight: 600;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Banner </h3>
            </div>

            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Banner : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        <button type="button" class="btn  btn-primary" data-toggle="modal" data-target="#myModal">

                            <i class="fa fa-plus mr-2"></i>New Banner
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" id="search" placeholder="Search" onkeyup="get_data()" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <select id="user_type" class=" form-control">
                            <option value="">Select user type</option>
                            @foreach(config('constants.USERTYPEVALUES') as $key => $value)

                            <option value="{{$key}}">{{$value}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="status" class=" form-control" onchange="get_data()">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>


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
                {{-- <div class="row">
                    <div class="col-lg-12">
                        <div class="row" id="banner_data"> --}}
                {{-- Banner Data --}}
                {{-- </div>
                    </div>
                </div> --}}
                <div class="wrapper wrapper-content animated fadeInRight">
                    <div class="row" id="banner_data">
                    </div>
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
                <h5 class="modal-title" id="exampleModalLabel">Add Banner</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('banner.add')}}" method="POST" id="addForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input type="text" value="{{old('title')}}" name="title" placeholder="Enter banner title"
                                class="form-control">
                        </div>
                        @error('title')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        <div class="col-sm-12 mt-2">
                            <textarea name="description" class=" form-control" id="description" cols="42" rows="3"
                                placeholder="Enter some content here ...">{{ old('description') }}</textarea>
                        </div>
                        @error('description')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        <div class="col-sm-12 mt-2">
                            <textarea name="reason" class=" form-control" id="reason" cols="42" rows="3"
                                placeholder="Enter some reason here ...">{{ old('reason') }}</textarea>
                        </div>
                        @error('reason')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        <div class=" col-sm-12 mt-2">
                            <select name="user_type" class=" form-control">
                                <option value="">Select recipients</option>
                                @foreach(config('constants.USERTYPEVALUES') as $key => $value)

                                <option value="{{$key}}">{{$value}}</option>
                                @endforeach
                            </select>

                        </div>
                        @error('user_type')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        {{-- <div class=" col-sm-12 mt-2">
                            <select name="badge_type" id="badge_type" class=" form-control">
                                <option value="">Select badge</option>

                            </select>
                        </div> --}}
                        <div class="col-md-11 mt-2 ml-3">
                            <input id="logo" name="file" type="file" class="custom-file-input">
                            <label for="logo" class="custom-file-label">Choose file...</label>
                        </div>
                        @error('file')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror

                        <div class="col-12 mt-2">
                            <div class="form-group" id="start_date">
                                <div class="input-group date">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    <input type="text" value="{{old('start_date')}}" name="start_date"
                                        class="form-control" placeholder="Start date">
                                </div>
                            </div>
                        </div>
                        @error('start_date')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        <div class="col-12 mt-2">
                            <div class="form-group" id="end_date">
                                <div class="input-group date">
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    <input type="text" value="{{old('end_date')}}" name="end_date" class="form-control"
                                        placeholder="End date">
                                </div>
                            </div>
                        </div>
                        @error('end_date')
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


{{-- show banner details --}}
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
{{-- submit reason to change status of banner --}}
<div class="modal fade" id="account" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('banner.delete')}}" method="POST">
                @csrf
                <div class="modal-body" id="account-action">

                </div>
            </form>
        </div>
    </div>
</div>
{{-- show details of log of banner --}}
<div class="modal fade" id="logModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Banner log</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="log">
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
        let user_type = $('#user_type').val();
        let status = $('#status').val();

        let row = `
				<tr>
                    <td colspan="12"> Loading... </td>
                </tr>
			`;
        $('#banner_data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('banner.get') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
                search: search,
                user_type: user_type,
                status: status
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
                    $('#banner_data').html('');
                    $.each(res.data.data, function (key, value) {
                        let row = `
                        <div class="col-md-3">
                            <div class="ibox">
                                <div class="ibox-content product-box">

                                    <div class="product-imitation">`;
                                        if (value.file_type == "{{IMAGE}}") {
                                            row += ` 
                                                            <img alt="image" src="${value.file}" width="217px" height="200px">
                                                        `;
                                        }
                                        if (value.file_type == "{{VIDEO}}") {
                                            row += `<video width="320" height="240" controls>
                                                                <source src="${value.file}" type="video/mp4">                                               
                                                                Your browser does not support the video tag.
                                                                </video>`;
                                        }
                                        row += `</div>
                                            <div class="product-desc"> 
                                                <div class="mt-1">
                                                    ${value.title}
                                                </div>
                                                <div class="m-t text-left">
                                                      <a href="javascript:void(0)" class="btn btn-xs btn-outline btn-primary" onclick="details(${value.id})"  data-toggle="modal"
                                                            data-target="#detailsModal">Info <i class="fa fa-long-arrow-right"></i> </a>
                                                
                                                    <button class="btn btn-xs btn-outline btn-primary ml-5" data-toggle="dropdown">Action<i class="fa fa-long-arrow-right"></i></button>
                                                    <ul class="dropdown-menu animated fadeInLeft">`;
                                                        if (value.status == "{{INACTIVE}}") {
                                                            row +=
                                                                ` <li><a onclick="changeStatus(${value.id},{{ACTIVE}})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-check  mr-3"></i>Active</a></li>`;
                                                        } else {
                                                            row +=
                                                                ` <li><a onclick="changeStatus(${value.id},{{INACTIVE}})" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#account"><i class="fa fa-times  mr-3"></i>Inactive</a></li>   `;


                                                        }
                                                        if (value.isAdmin && value.banner_log.length) {
                                                            row +=
                                                                ` <li><a onclick="logDetails(${value.id},2)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#logModal"><i class="fa fa-eye  mr-3"></i>Log</a></li>`;

                                                        }
                                                row+=`</ul></div>
                                            </div>
                                    
                                </div>
                            </div>
                        </div>
                        `;
                        $('#banner_data').append(row);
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
    	                        <td colspan="7"> Record not found! </td>
    	                    </tr>
		    			`;
                    $('#banner_data').html(row);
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

            <div class="col-12">
              <p> <strong>Status : </strong>${details.status==0?'Inactive':'Active'} </p>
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



    function changeStatus(bannerId, status) {

        let row = `<div class="form-group row">
        <input type="hidden" name="bannerId" value="${bannerId}">                        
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

    function logDetails(id) {
        $('#details').html('');
        let details = table_data.find(o => o.id === id);

        console.log(details);
        var row = ``;
        $.each(details.banner_log, function (key, value) {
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

        $('#log').html(row);
    }


$(document).ready(function () {            

    $('#addForm').validate({ // initialize the plugin
        rules: {
            title: {
                required: true,
            
            }, 
            description: {
                required: true,
            
            },
            user_type: {
                required: true,
            
            },
            // badge_type: {
            //     required: true,
            
            // },
            file: {
                required: true,
            
            },
            start_date: {
                required: true,
            
            },
            end_date: {
                required: true,
            
            },
        
            reason: {
                required: true,
            
            },
           
            


                        
        }
    });

});
</script>
@endsection