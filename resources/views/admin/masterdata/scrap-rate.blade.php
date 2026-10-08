@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3> Scrap Rate</h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Scrap Rate : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        {{-- <button class="btn btn-sm btn-circle btn-success pull-right" data-toggle="modal"
                            data-target="#myModal"> --}}
                        <button type="button" class="btn  btn-primary" data-toggle="modal" data-target="#myModal"
                            onclick="addUpdate()">

                            <i class="fa fa-plus mr-2"></i>Scrap rate
                        </button>
                    </div>
                </div>
                <div class="row float-right">
                    <div class="col-md-12 m-b-xs">
                        <input type="text" id="search" placeholder="Search by application" onkeyup="get_data()"
                            class="form-control">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th># </th>
                                <th> Scrap Type</th>
                                <th>Application</th>
                                <th>Plasso Rate</th>
                                <th>International Rate</th>
                                <th>Unit Name </th>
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
                <h5 class="modal-title" id="exampleModalLabel">Add Scrap Rate</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div>


                <form action="{{route('scrap.rate.add')}}" method="POST">
                    @csrf
                    <div class="modal-body" id="addForm">


                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Scrap Rate Details</h5>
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

            url: link ? link : "{{ route('scrap.rate') }}",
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
	    	                        
	    	                        <td> ${value.scrap_type.scrap_type_name} </td>	    	                        
	    	                        <td> ${value.application} </td>	    	                        
	    	                        <td> ${value.plasso_rate} </td>	    	                        
	    	                        <td> ${value.international_rate} </td>	    	                        
	    	                        <td> ${value.unit.unit_name} </td>	    	                        
	    	                       <td> ${value.created_on} </td>
	    	                        <td class="text-capitalize">
										<div class="pull-right">
                                            	<button onclick="addUpdate(${value.id})" class="btn btn-xs btn-danger" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit</button>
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


function addUpdate(id=null)
{

    let details = table_data.find(o => o.id === id);

    console.log(details);

  
    let row=`
                
                    <input type="hidden" name="scrap_rate_id" value="${id??''}">
                   
                    <div class="form-group">
                        <div>
                            <select data-placeholder="Choose a scrap type..." class="chosen-select" name="scrap_type_id"
                                tabindex="2" required>
                                <option value="">Select scrap type</option>
                                @foreach($scrapType as $key => $scrap)
                                <option value="{{$scrap->id}}" ${details?("{{$scrap->id}}"==details.scrap_type_id?'selected':''):''}>{{$scrap->scrap_type_name}}</option>
                                @endforeach
                            </select>
                            @error('scrap_type_id')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">                        
                        <div>
                            <input type="text" name="application" placeholder="Enter  application here " class="form-control" value="${details?details.application:''}" required>
                        </div>
                        @error('application')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                        @enderror
                    </div>
                    <div class="form-group">                        
                        <div>
                            <input type="number" name="plasso_rate" placeholder="Enter  plasso rate here " class="form-control" value="${details?details.plasso_rate:''}" required>
                        </div>
                        @error('plasso_rate')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                        @enderror
                    </div>
                    <div class="form-group">                        
                        <div>
                            <input type="number" name="international_rate" placeholder="Enter  international rate here " class="form-control" value="${details?details.international_rate:''}" required>
                        </div>
                        @error('international_rate')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                        @enderror
                    </div>
                    <div class="form-group">
                        <div>
                            <select data-placeholder="Choose a unit..." class="chosen-select" name="unit"
                                tabindex="2" required>
                                <option value="">Select unit</option>
                                @foreach($units as $key => $unit)
                                <option value="{{$unit->id}}" ${details?("{{$unit->id}}"==details.unit.id?'selected':''):''}>{{$unit->unit_name}}</option>
                                @endforeach
                            </select>
                            @error('unit')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                
    `;

    $('#addForm').html(row);
}

@if(count($errors) > 0)
    $('#myModal').modal('show');
    get_data();
@endif





        function details(id) {			
			$('#details').html('');
			let details = table_data.find(o => o.id === id);             
                if(details.log.length >0){
                    let row=``;	
                    
                    $.each(details.log,function(key,val){		
                        row+=`
                            <div class="col-12">
                            <p> <strong>${val.action_type==1?'Scrap Type':'Old Scrap Type'} : </strong>${val.scrap_type.scrap_type_name} </p>
                            </div>
                            <div class="col-12">
                            <p> <strong>${val.action_type==1?'Unit':'Old Unit'} : </strong>${val.unit.unit_name} </p>
                            </div>
                            <div class="col-12">
                            <p> <strong>${val.action_type==1?'Application':'Old Application'} : </strong>${val.old_application} </p>
                            </div>
                            <div class="col-12">
                            <p> <strong>${val.action_type==1?'Plasso Rate':'Old Plasso Rate'} : </strong>${val.old_plasso_rate} </p>
                            </div>
                            <div class="col-12">
                            <p> <strong>${val.action_type==1?'International Rate':'Old International Rate'} : </strong>${val.old_international_rate} </p>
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