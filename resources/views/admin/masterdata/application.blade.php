@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3> Application</h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Application : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        {{-- <button class="btn btn-sm btn-circle btn-success pull-right" data-toggle="modal"
                            data-target="#myModal"> --}}
                        <button type="button" class="btn  btn-primary" data-toggle="modal" data-target="#myModal"
                            onclick="addEdit()">

                            <i class="fa fa-plus mr-2"></i>New Application
                        </button>
                    </div>
                </div>
                <div class="row float-right">
                    <div class="col-md-12 m-b-xs">
                        <input type="text" id="search" placeholder="Search by application name" onkeyup="get_data()"
                            class="form-control">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th># </th>
                                <th> </th>
                                <th>Application Name </th>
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
                <h5 class="modal-title" id="exampleModalLabel">Add Application</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('application.add')}}" method="POST" id="addForm">
                @csrf
                <div class="modal-body" id="addEdit">


                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Application Details</h5>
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

        get_data();

    });

    function get_data(link = null) {


        // let from_date = $('#from_date').val();
        // let to_date = $('#to_date').val();
        let search=$('#search').val();

       


        let row = `
				<tr>
                    <td colspan="7"> Loading... </td>
                </tr>
			`;
        $('#table_data').html(row);
        $('#pagination').html('');

        $.ajax({

            url: link ? link : "{{ route('application.list') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                search:search                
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
	    	                        <td>  </td>
	    	                        <td> ${value.application_name} </td>	    	                        
	    	                       <td> ${value.created_on} </td>
	    	                        <td class="text-capitalize">
										<div class="pull-right">
                                            	
                                            	<button data-toggle="modal" data-target="#myModal" onclick="addEdit(${value.id})" class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button>
                                                <button class="btn btn-xs btn-primary" onclick="details(${value.id})"  data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye"></i> Log</button>

                                                
										<div>
									</td>
	    	                    </tr>
			    			`;
                            $('#table_data').append(row);
                    });
                    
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

    function addEdit(id=null)
    {
        $('#addEdit').html('');
		let details = table_data.find(o => o.id === id);
        console.log(details);
        let row =`
        <input type="hidden" name="application_id" value="${details?details.id:''}">
        <div class="form-group">                        
            <div>
                <input type="text" name="application_name" placeholder="Enter application name here " class="form-control" value="${details?details.application_name:'{{@old('application_name')}}'}">
            </div>
            @error('application_name')
                    <p class="text-danger" role="alert">
                        <strong id="error">{{ $message }}</strong>
                    </p>
            @enderror
        </div>
        
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
        `;
        $('#addEdit').html(row);
    }


    
@if(count($errors) > 0)
    $('#myModal').modal('show');
    get_data();
    @endif



     //validation
$(document).ready(function () {            

$('#addForm').validate({ // initialize the plugin
    rules: {
        application_name: {
            required: true,
        
        }, 
        
                    
    }
});
});

function details(id) {			
			$('#details').html('');
			let details = table_data.find(o => o.id === id);
        
            
                
                
                if(details.log.length >0){
                    let row=``;	
                    
                    $.each(details.log,function(key,val){		
                        row+=`<div class="col-12">
                            <p> <strong>${val.action_type==1?'Application name':'Old Application name'} : </strong>${val.old_application_name} </p>
                            </div>
                            
                            <div class="col-12">
                            <p> <strong>Action Taken By : </strong>${val.admin.name} </p>
                            </div>    
                            <div class="col-12">
                            <p> <strong>Action Type : </strong>${val.action_type==1?'Add':'Edit'} </p>
                            
                            </div>
                            <div class="col-12">
                            <p> <strong>Action Taken On : </strong>${val.created_at} </p>
                            <hr>
                            </div>    
                            
                            
                        `;
                    });
                    $('#details').html(row);
                }
                else{
                    $('#details').html(`<p>Log not available</p>`);
                }
            
    }
</script>
@endsection