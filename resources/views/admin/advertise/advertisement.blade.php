@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Advertisements </h3>
            </div>

            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Advertisement : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right ">
                        <button type="button" class="btn  btn-primary" data-toggle="modal" data-target="#myModal">

                            <i class="fa fa-plus mr-2"></i>New Advertisement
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
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row" id="table_data">
                            {{--  Data --}}
                        </div>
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
                <h5 class="modal-title" id="exampleModalLabel">Add Advertisement</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('advertisement.add')}}" method="POST" id="addForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input type="text" name="title" placeholder="Enter advertisement title"
                                class="form-control">
                        </div>
                        @error('title')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                        <div class="col-sm-12 mt-2">
                            <textarea name="description" class=" form-control" id="description" cols="42" rows="3"
                                placeholder="Enter some content here ..."></textarea>
                        </div>
                        @error('description')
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
                                    <input type="text" name="start_date" class="form-control" placeholder="Start date">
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
                                    <input type="text" name="end_date" class="form-control" placeholder="End date">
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
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Advertisement Details</h5>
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
        $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });        

        get_data();

    });

    function get_data(link = null) {        

        let from_date = $('#from_date').val();
        let to_date = $('#to_date').val();
        let search = $('#search').val();
        let user_type=$('#user_type').val();

        let row = `
				<tr>
                    <td colspan="12"> Loading... </td>
                </tr>
			`;
        $('#table_data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('advertisement.get') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
                search: search,
                user_type:user_type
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
							<div class="col-md-3">
								<div class="file-box m-b-xl">
									<div class="file">
                                         
										<span class="corner"></span>`;
                                        if(value.file_type=="{{IMAGE}}")
                                        {
                                           row+=` <div class="image">
											<img alt="image" class="img-responsive" src="${value.file}" width="100%" height="100%">
										</div>`;
                                        }
                                        if(value.file_type=="{{VIDEO}}")
                                        {
                                            row+=`<video width="320" height="240" controls>
                                                <source src="${value.file}" type="video/mp4">                                               
                                                Your browser does not support the video tag.
                                                </video>`;
                                        }
                                        
										
									row+=`	<div class="file-name ">
											<p class="pull-left" onclick="details(${value.id})" style="cursor:pointer" data-toggle="modal"
                            data-target="#detailsModal"> ${value.title}</p>
											<div class="pull-right">
                                                
												<button onclick="deleteAdvertisement(${value.id})" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i></button>
                                               
											</div>
										</div>
									</div>
								</div>
							</div>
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

    
function deleteAdvertisement(adv_id)
{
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

                    url:  "{{ route('advertisement.delete') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",                        
                        adv_id: adv_id
                    },
                    success: function (res) {
                        if(res.status==200)
                        {
                            toastr.success(res.message), {
                                    "closeButton": true
                            };
                            get_data();
                        }
                        else{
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
        title: {
            required: true,
        
        }, 
        description: {
            required: true,
        
        },
        user_type: {
            required: true,
        
        },
        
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