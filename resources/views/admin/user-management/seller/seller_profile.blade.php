@extends('admin.layout.app')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h3><a href="{{ route('usermanagement.seller') }}"> Seller </a>/Profile </h3>
                </div>
                <div class="wrapper wrapper-content">
                    <div class="row animated fadeInRight">
                        <div class="col-md-3">
                            <div class="ibox">
                                <div class="ibox-title">
                                    <h5>Profile Detail</h5>
                                </div>
                                <div class="ibox-content border-left-right">
                                    <img alt="image" class="img-fluid" src=" {{ $sellerDetails->image }}" width="150"
                                        height="150">
                                </div>
                                <div class="ibox-content profile-content">
                                    <h4>Name : <strong>{{ $sellerDetails->name }}</strong></h4>
                                    <h4>Mobile No. : <strong>{{ $sellerDetails->mobile_no }}</strong></h4>
                                    <h4>Email : <strong>{{ $sellerDetails->email }}</strong></h4>
                                    <h4>Company Name : <strong>{{ $sellerDetails->company_name }}</strong></h4>
                                    <h4>GST No. <strong>{{ $sellerDetails->gst_no }}</strong></h4>
                                    <h4>PAN No. <strong>{{ $sellerDetails->pan_no }}</strong></h4>
                                    <h4>City : <strong>{{ $sellerDetails->city ?? '' }}</strong></h4>
                                    <h4>State : <strong>{{ $sellerDetails->state ?? '' }}</strong></h4>
                                    <h4>Pincode : <strong>{{ $sellerDetails->pincode ?? '' }}</strong></h4>
                                    <h4><i class="fa fa-map-marker mr-1"></i>{{ $sellerDetails->address }}</h4>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="ibox ">
                                <div class="ibox-title">
                                    <div class="row">
                                        <div class=" col-md-10">
                                            <h5>Order List</h5>
                                        </div>
                                        <div class=" col-md-2">
                                            <a
                                                href="{{ route('usermanagement.seller.export-order', ['sellerId' => $sellerDetails->id]) }}">
                                                <button type="button" class="btn  btn-primary">
                                                    <i class="fa fa-download mr-2 "></i>Export
                                                </button></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="ibox-content">
                                    <div class="row">
                                        <div class="col-4 ">
                                            <input type="text" id="search" onkeyup="get_data()"
                                                placeholder="Search by name, email ,company name" class="form-control">
                                        </div>
                                        <div class=" col-12">
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th># </th>
                                                            <th>Requested On </th>
                                                            <th>Completed On</th>
                                                            <th>Scrap Type</th>
                                                            <th>Scrap Color</th>
                                                            <th>Price</th>
                                                            <th>Quantity</th>
                                                            <th>Quantity Unit</th>
                                                            <th>Status</th>
                                                            <th class="text-right">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="table_data">

                                                        {{-- new-request Data --}}
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="pull-left" id="meta_data"></div>
                                            <div class="btn-group pull-right" id="pagination">
                                                {{-- Pagination --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" value="{{ $sellerDetails->id }}" id="sellerId">
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            get_data()
        });

        function get_data(link = null) {


            let search = $('#search').val();
            // let status = $('#status').val();
            // let from_date = $('#from_date').val();
            // let to_date = $('#to_date').val();
            let sellerId = $('#sellerId').val();


            let row = `
                    <tr>
                        <td colspan="7"> Loading... </td>
                    </tr>
                `;
            $('#table_data').html(row);
            $('#pagination').html('');

            $.ajax({
                url: link ? link : "{{ route('usermanagement.seller.order') }}",
                type: 'get',
                data: {
                    _token: "{{ csrf_token() }}",
                    sellerId: sellerId,
                    // from_date: from_date,
                    // to_date: to_date,
                    search: search
                    // status: status,

                },
                success: function(res) {

                    console.log(res);
                    $('#data_count').text(res.count);
                    $('#meta_data').text('');
                    if (res.data.data.length) {
                        table_data = res.data.data;
                        $('#meta_data').text(
                            `Showing results ${res.data.from} to ${res.data.to} of ${res.data.total}`
                        );
                        $('#table_data').html('');
                        $.each(res.data.data, function(key, value) {
                            let row = `
                        <tr>
                            <td> ${res.data.from++} </td>                           
                            <td> ${value.requested_on ? value.requested_on : '-'} </td>
                            <td> ${value.completed_on? value.completed_on: '-'} </td>
                            <td> ${value.details.scrap_type.scrap_type_name ? value.details.scrap_type.scrap_type_name : '-'} </td>
                            <td> ${value.details.scrap_color ? value.details.scrap_color : '-'} </td>
                            <td> ${value.price ? value.price : '-'} </td>
                            <td> ${value.quantity ? value.quantity : '-'} </td>                           
                            <td> ${value.quantity_unit ? value.quantity_unit.unit_name : '-'} </td>                           
                            <td>
                                <span class="badge ${value.request_status==1?'bg-info':'bg-success'}">${value.request_status==2?'ACCEPT':(value.request_status==3?'Initial Sample':(value.request_status==4?'Sample Status':(value.request_status==5?'Negotiation Status':(value.request_status==6?'Create PO':(value.request_status==7?'PO Status':(value.request_status==8?'Pick up status':(value.request_status==9?'Payment Status':'-')))))))}</span>                            



                            </td>
                        
                            
                            <td class="text-capitalize">
                                <div class="pull-right">                                    
                                   <a href="{{ route('usermanagement.seller.order.details') }}/${value.id}"> <button class="btn btn-xs btn-success"><i class="fa fa-eye"></i>View</button></a>
                                <div>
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
                error: function(err) {
                    console.log(err);
                }
            });
        }
    </script>
@endsection
