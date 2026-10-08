@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3> <a href="{{route('seller.rating',['id' => $sellerId])}}"> Seller Rated By Admin </a> / Details</h3>
            </div>
            <input type="hidden" name="sellerId" id="sellerId" value="{{$sellerId}}">
            <div class="ibox-content">                
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th># </th>
                                <th>Requested On</th>
                                <th>Completed On </th>
                                <th>Scrap Type</th>
                                <th>Scrap Type Color</th>
                                <th>Quantity</th>
                               <th>Rating</th>
                                <th>Review</th>                                
                            </tr>
                        </thead>
                        <tbody id="table_data">
                           
                           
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

@section('script')

<script>
    $(document).ready(function(){
        get_data();
    });

    function get_data(link = null) {

// let from_date = $('#from_date').val();
// let to_date = $('#to_date').val();
// let search = $('#search').val();
// let rating = $('#rating').val();
let sellerId=$('#sellerId').val();



let row = `
<tr>
    <td colspan="12"> Loading... </td>
</tr>
`;
$('#table_data').html(row);
$('#pagination').html('');

$.ajax({
    url: link ? link : "{{ route('seller.rating.details.data') }}",
    type: 'get',
    data: {
        _token: "{{ csrf_token() }}",
        // from_date: from_date,
        // to_date: to_date,
        // search: search,
        // rating:rating
        sellerId:sellerId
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
                    <td> ${value ? value.requested_on:'-'} </td>
                    <td> ${value ? value.completed_on: '-'} </td>
                    <td> ${value.scrap_type ? value.scrap_type.scrap_type_name : '-'} </td>
                    <td> ${value.scrap_type_color ? value.scrap_type_color.color_name :'-'} </td>
                    <td> ${value ? value.quantity :'-'} </td>                   

                    <td> ${value.rating ? value.rating.rating :'-'} </td>                   
                    <td> ${value.rating ? value.rating.review :'-'} </td>      
                  
                                                                       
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
</script>
@endsection
