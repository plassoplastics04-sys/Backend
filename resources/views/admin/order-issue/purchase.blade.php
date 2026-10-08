@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Ongoing Purchase Order  </h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Ongoing Purchase Order : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 ">
                        <input type="text" id="search" onkeyup="get_data()" placeholder="Search by order id, name, email " class="form-control">
                    </div>
                    <div class="col-4">
                        <div class="form-group" id="data_1">
                            <div class="input-group date">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="from_date" class="form-control"  placeholder="From">
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="form-group" id="data_2">
                            <div class="input-group date">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="to_date" class="form-control"  placeholder="To">
                            </div>
                        </div>
                    </div>                   
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th># </th>
                                <th>Order Id </th>
                                <th>Name</th>
                                <th>Company Name </th>
                                <th>Email</th>
                                <th>Contact No.</th>
                                <th>Scrap Tyep</th>                                                             
                                <th>Status</th>
                                <th>Payment Status</th>
                                <th>Your Response</th>                               
                                <th>Requested On</th>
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

<div class="modal fade" id="Modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Your Response</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">                   
                <div class="row" id="responseDetail">                       
                    
            </div>                        
        </div>
    </div>
</div>

</div>
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Your Response</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">                   
                <div class="row" id="details">                       
                    
            </div>                        
        </div>
    </div>
</div>



@endsection
@section('script')
<script>
    $(document).ready(function () {
        get_data();
    });


    function get_data(link = null) {

        let from_date = $('#from_date').val();
        let to_date = $('#to_date').val();
        let search = $('#search').val();

        let row = `
        <tr>
            <td colspan="12"> Loading... </td>
        </tr>
    `;
        $('#table_data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('admin-response.purchase') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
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
                    $('#table_data').html('');
                    $.each(res.data.data, function (key, value) {
                       

                        let row = `
                        <tr>
                            <td> ${res.data.from++} </td>                            
                            <td> ${value.id} </td>                            
                            <td> ${value.user.name ? value.user.name : '-'} </td>
                            <td> ${value.user.company_name ? value.user.company_name : '-'} </td>
                            <td> ${value.user.email ? value.user.email : '-'} </td>
                            <td> ${value.user.mobile_no ? value.user.mobile_no : '-'} </td>
                            <td> ${value.scrap_type.scrap_type_name ? value.scrap_type.scrap_type_name : '-'} </td>                   
                            <td>
                                <span class="badge ${value.order_status=="{{config('constants.ORDERSTATUS.PLACED')}}"?'bg-info':'bg-success'}">${value.order_status=="{{config('constants.ORDERSTATUS.PLACED')}}" ? 'Placed' :(value.order_status=="{{config('constants.ORDERSTATUS.ACCEPTED')}}" ? 'Accepted':(value.order_status=="{{config('constants.ORDERSTATUS.PICKED')}}" ? 'Picked':(value.order_status=="{{config('constants.ORDERSTATUS.COMPLETED')}}"?'Completed':'Completed')))}</span>                            
                            </td>
                            <td>
                                <span class="badge ${value.payment_status==0?'bg-info':'bg-success'}">${value.payment_status==0?'Pending':'Recieved'}</span>                            

                            </td>                      
                            <td>
                                <button class="btn btn-primary" onclick="responseDetails(${value.id})"  data-toggle="modal" data-target="#Modal"><i class="fa fa-eye"></i></button></div>                          

                            </td>
                           <td> ${value.created_on} </td>   
                           <td class="text-capitalize"> 
                                <div class="pull-right">
                            <button class="btn btn-secondary" onclick="response(${value.id})"  data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye"></i> Response</button>
                            <a  class="btn btn-primary" href="{{route('admin-response.purchase.details')}}/${value.id}"><i class="fa fa-eye  mr-1"></i>View</a>                             
                                 
                                </div>
                            </td>                                    
                                                 
                        </tr>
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

    function response(id) {	
        		
			$('#details').html('');
			let details = table_data.find(o => o.id === id);           
			$('#details').html(`            			
            
            <form action="{{route('admin-response.purchase.save')}}" method="post" id="myForm">
                @csrf      
                <input type="hidden" name="order_id" value="${details.id}"
                
                <div class="col-12">
                    
                    <textarea name="response" class="form-control"  cols="50" rows="10" placeholder="write your response here ..." required></textarea>
                </div>
                <div class="col-12">
                    <input type="submit" value="save" class=" btn btn-primary mt-2 float-right">
                </div> 
            </form>

			`);
    }


    function responseDetails(id)
    {
        $('#responseDetail').html('');
			let details = table_data.find(o => o.id === id);  
                    
			let row=``;            			
           
            $.each(details.response,function(key,value){
                row+=`<div class="row">
                <div class="col-12">
                    <p> <strong>Response : </strong>${value.response} </p>
                </div>
                <div class="col-12">
                    <p> <strong>Responed By : </strong>${value.responed_by.name} </p>
                </div>
                <div class="col-12">
                    <p> <strong>Responed On : </strong>${value.created_at} </p>
                </div>
            </div><hr>`;
            });
            $('#responseDetail').html(row);

            
            

			
    }

$(document).ready(function () {            

$('#myForm').validate({ // initialize the plugin
    rules: {
        response: {
            required: true,
        
        }, 
                 
    }
});

});

</script>
@endsection
