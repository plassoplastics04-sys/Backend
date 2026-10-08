@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3> Profit</h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Profit  : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        {{-- <button class="btn btn-sm btn-circle btn-success pull-right" data-toggle="modal"
                            data-target="#myModal"> --}}
                            <button type="button" class="btn  btn-primary" data-toggle="modal" data-target="#myModal"
                            onclick="addUpdate()">         

                            <i class="fa fa-plus mr-2"></i>New Profit
                        </button>
                    </div>
                </div>
                {{-- <div class="row float-right">
                    <div class="col-md-12 m-b-xs">
                        <input type="text" id="search" placeholder="Search by unit" onkeyup="get_data()" class="form-control">
                    </div>                    
                </div> --}}
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th># </th>
                                <th> </th>
                                <th>Rating </th>
                                <th>Profit Amount</th>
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
                <h5 class="modal-title" id="exampleModalLabel">Add/Edit Profit</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('profit.add')}}" method="POST" id="myForm">
                @csrf
                <div class="modal-body" id="addForm">
                   
                   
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
        let search=$('#search').val();

       


        let row = `
				<tr>
                    <td colspan="7"> Loading... </td>
                </tr>
			`;
        $('#table_data').html(row);
        $('#pagination').html('');

        $.ajax({

            url: link ? link : "{{ route('profit') }}",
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
	    	                        <td> ${value.rating} </td>	    	                        
	    	                        <td> ${value.profit_amount} </td>	    	                        
	    	                       <td> ${value.created_on} </td>
	    	                        <td class="text-capitalize">
										<div class="pull-right">
                                            	<button onclick="addUpdate(${value.id})" class="btn btn-xs btn-danger" data-toggle="modal" data-target="#myModal"><i class="fa fa-edit"></i> Edit</button>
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
    var existing_id=null;
    function addUpdate(id=null)
    {
        
        let details = table_data.find(o => o.id === id);

      

        let row=` <div class="form-group">
                        <input type="hidden" value="${id}" name="profit_id">
                        <select name="rating" class=" form-control" required ${id?'disabled':''}>
                            <option value="">Select rating</option>                  
                            <option value="1" ${details && details.rating==1?'selected':''} >1</option>
                            <option value="2" ${details && details.rating==2?'selected':''}>2</option>
                            <option value="3" ${details && details.rating==3?'selected':''}>3</option>
                            <option value="4" ${details && details.rating==4?'selected':''}>4</option>
                            <option value="5" ${details && details.rating==5?'selected':''}>5</option>

                        </select>

                    </div>
                    <div class="text-danger" id="rate_err"></div>
                    <div class="form-group">                        
                        <div>
                            <input type="number" min="0" name="profit_amount" placeholder="Enter profit amount here " class="form-control" value="${details && details.profit_amount?details.profit_amount:''}" required>
                        </div>
                        @error('profit_amount')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                        @enderror
                    </div>
                    
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>`;
            $('#addForm').html(row);
    }

    
@if(count($errors) > 0)   
    addUpdate();
    
    $('#myModal').modal('show');
    
    get_data();
    @endif

    $(document).ready(function () {            

$('#myForm').validate({ // initialize the plugin
    rules: {
        rating: {
            required: true,
        
        }, 
        profit_amount: {
            required: true,
        
        },               
    }
});

});
</script>
@endsection
