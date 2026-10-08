@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3> <a href="{{route('master-data')}}">State/</a> Cities </h3>
            </div>
            <input type="hidden" name="state_id" id="state_id" value="{{$state_id}}">

            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total City : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        {{-- <button class="btn btn-sm btn-circle btn-success pull-right" data-toggle="modal"
                            data-target="#myModal"> --}}
                        <button type="button" class="btn btn-circle btn-primary" data-toggle="modal"
                            data-target="#myModal">

                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="row float-right">
                    <div class="col-md-8 m-b-xs">
                        <input type="text" id="search" placeholder="Search" class="form-control">
                    </div>                    
                    <div class="col-md-2 m-b-xs">
                        <button type="button" onclick="get_data()" class="btn btn-sm btn-primary"> Apply </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th># </th>
                                <th> </th>
                                <th>State Name </th>
                                <th>City Name </th>
                                <th>Created On</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody id="city_data">

                            {{-- city Data --}}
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
<input type="hidden" name="state_name" id="state_name" value="{{$state_name}}">
@endsection
@section('modal')
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add City</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('city.add')}}" method="POST" id="addForm">
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="plasso_state_id" id="palosso_state_id" value="{{$state_id}}">
                    <div class="form-group">
                        <div>
                            <select data-placeholder="Choose a State..." class="chosen-select" name="city_name"
                                tabindex="2">
                                <option value="">Select city</option>
                                @foreach($cities as $key => $city)
                                <option value="{{$city->name}}">{{$city->name}}</option>
                                @endforeach
                            </select>
                            @error('city_name')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                            @enderror
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script> 
   
    let table_data = [];

    $(document).ready(function () {       

        get_data();

    });

    function get_data(link = null) {
       

        // let from_date = $('#from_date').val();
        // let to_date = $('#to_date').val();

        let search = $('#search').val();
        let state_id = $('#state_id').val();
        let state_name= $('#state_name').val();       

        let row = `
				<tr>
                    <td colspan="7"> Loading... </td>
                </tr>
			`;
        $('#city_data').html(row);
        $('#pagination').html('');

        $.ajax({
            
            url: link ? link : "{{ route('masterdata.city.get') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                plasso_state_id: state_id,
                // from_date: from_date,
                // to_date: to_date,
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
                    $('#city_data').html('');
                    $.each(res.data.data, function (key, value) {
                        let row = `
								<tr>
	    	                        <td> ${res.data.from++} </td>
	    	                        <td>  </td>
	    	                        <td> ${state_name} </td>
	    	                        <td> ${value.city_name ? value.city_name : '-'} </td>
	    	                       <td> ${value.created_on} </td>
	    	                        <td class="text-capitalize">
										<div class="pull-right">
											<button onclick="deleteCity(${value.id},${value.plasso_state_id})" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i> Delete</button>
										<div>
									</td>
	    	                    </tr>
			    			`;
                        $('#city_data').append(row);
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
                    $('#city_data').html(row);
                }
            },
            error: function (err) {
                console.log(err);
            }
        });
    }

    function deleteCity(city_id,state_id)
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

                    url:  "{{ route('city.delete') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        // from_date: from_date,
                        // to_date: to_date,
                        city_id:city_id,
                        plasso_state_id: state_id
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
   
@if(count($errors) > 0) 
        $('#myModal').modal('show');        
            get_data();                    
@endif 
</script>
@endsection
