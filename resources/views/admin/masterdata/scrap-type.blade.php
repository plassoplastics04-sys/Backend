@extends('admin.layout.app')
@section('content')
<style>
    .gallery{
        
    margin-left: 10rem!important;
    }
    
    .gallery>img{
        height: 100px;
        width: 100px;
        margin-right: 5px;

    }

</style>
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3> Scrap Type</h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Scrap Type : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        {{-- <button class="btn btn-sm btn-circle btn-success pull-right" data-toggle="modal"
                            data-target="#myModal"> --}}
                        <button type="button" class="btn  btn-primary" data-toggle="modal"
                            data-target="#myModal">

                            <i class="fa fa-plus mr-2"></i>New Scrap Type
                        </button>
                    </div>
                </div>
                <div class="row float-right">
                    <div class="col-md-12 m-b-xs">
                        <input type="text" id="search" placeholder="Search by scrap type" onkeyup="get_data()" class="form-control">
                    </div>                    
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th># </th>
                                <th> </th>
                                <th>Scrap Type Name </th>
                                <th>Created On</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody id="scrap-type-data">

                            {{-- scrap-type Data --}}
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
                <h5 class="modal-title" id="exampleModalLabel">Add Scrap Type</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('scraptype.add')}}" method="POST" id="addForm" enctype="multipart/form-data">
                <div class="modal-body">
                    @csrf

                    <div class="form-group">                        
                        <div>
                            <input type="text" name="scrap_type_name" placeholder="Enter scrap type here " class="form-control" value="{{@old('scrap_type_name')??''}}">
                        </div>
                        @error('scrap_type_name')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                        @enderror
                    </div>
                   

                    <div class="form-group">                        
                        <div>
                            <textarea name="description"  class=" form-control" id="description" cols="42" rows="3" placeholder="Enter some content here ...">{{ old('description') }}</textarea>
                           
                        </div>
                        @error('description')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                        @enderror
                    </div>
                    <div class="form-group  row"><label class="col-sm-5 col-form-label">Scrap Type Image</label>

                        <div class="col-sm-7">

                            <input  name="images[]" type="file" class="custom-file-input" multiple id="gallery-photo-add">
                            <label for="logo" class="custom-file-label">Choose file...</label>
                            @error('images')
                            <p class="text-danger" role="alert">
                                <strong id="error">{{ $message }}</strong>
                            </p>
                            @enderror
                        </div>                       
                           
                    </div>
                    <div class="form-group  row">
                        <div class="col-sm-12 ml-4">
                            <div class="gallery">

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Scrap Type Details</h5>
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
        $('#scrap-type-data').html(row);
        $('#pagination').html('');

        $.ajax({

            url: link ? link : "{{ route('scrap.type') }}",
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
                    $('#scrap-type-data').html('');
                    $.each(res.data.data, function (key, value) {
                        let row = `
								<tr>
	    	                        <td> ${res.data.from++} </td>
	    	                        <td>  </td>
	    	                        <td> ${value.scrap_type_name} </td>	    	                        
	    	                       <td> ${value.created_on} </td>
	    	                        <td class="text-capitalize">
										<div class="pull-right">
                                            <button class="btn btn-xs btn-primary" onclick="details(1,${value.id})"  data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye"></i> View</button>
                                            <button class="btn btn-xs btn-${value.status==1?'primary':'danger'}" onclick="edit(${value.id},${value.status})" ><i class="fa fa-${value.status==1?'check':'times'}"></i>${value.status==1?'Enable':'Disable'}</button>
											
										<a href="{{route('scraptype.edit')}}/${value.id}"	<button  class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</button></a>
                                        <button class="btn btn-xs btn-primary" onclick="details(2,${value.id})"  data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye"></i> Log</button>

										<div>
									</td>
	    	                    </tr>
			    			`;
                        $('#scrap-type-data').append(row);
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
                    $('#scrap-type-data').html(row);
                }
            },
            error: function (err) {
                console.log(err);
            }
        });
    }

    function edit(scrap_type_id,status) {
        let t=status==1?"You want to disable it!":"You want to enable it!";
        swal({
            title: "Are you sure?",
            text: t,
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes",
            closeOnConfirm: true
        }, function () {
            $.ajax({

                url: "{{route('scraptype.change-status')}}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    // from_date: from_date,
                    // to_date: to_date,
                    scrap_type_id: scrap_type_id,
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


    function details(type,id) {			
			$('#details').html('');
			let details = table_data.find(o => o.id === id);
        
            // type 1=>details ,2=>log

            if(type==1){
            let row=`			
                <div class="col-12">
                <p> <strong>Scrap Type : </strong>${details.scrap_type_name} </p>
                </div>
                <div class="col-12">
                <p> <strong>Description : </strong>${details.description} </p>
                </div>          
                <div class="row">`;
                if(details.scrap_type_image.length){
                $.each(details.scrap_type_image,function(key,value){
                    row+=`<div class="col-sm-6">
                        <img src="${value.image}" height="200px" width="200px" >
                    </div>`;
                });
                }
                row+=`</div>
                `;
                $('#details').html(row);
            }
            if(type==2){
                
                
                if(details.log.length >0){
                    let row=``;	
                    
                    $.each(details.log,function(key,val){		
                        row+=`<div class="col-12">
                            <p> <strong>${val.action_type==1?'Scrap Type name ':'Old Scrap Type name '}: </strong>${val.old_scrap_type_name} </p>
                            </div>
                            <div class="col-12">
                            <p> <strong>Old Description : </strong>${val.old_description} </p>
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
    }

    


    $(function() {
    // Multiple images preview in browser
    var imagesPreview = function(input, placeToInsertImagePreview) {

        if (input.files) {
            var filesAmount = input.files.length;

            for (i = 0; i < filesAmount; i++) {
                var reader = new FileReader();

                reader.onload = function(event) {
                    $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(placeToInsertImagePreview);
                }

                reader.readAsDataURL(input.files[i]);
            }
        }

    };

    $('#gallery-photo-add').on('change', function() {
        imagesPreview(this, 'div.gallery');
    });
});

@if(count($errors) > 0)
    $('#myModal').modal('show');
    get_data();
    @endif



    //validation
$(document).ready(function () {            

    $('#addForm').validate({ // initialize the plugin
        rules: {
            scrap_type_name: {
                required: true,
            
            }, 
        
            description: {
                required: true,
            
            },
            
            
            "images[]": {
                required: true,
            
            },
                        
        }
    });
});
</script>
@endsection
