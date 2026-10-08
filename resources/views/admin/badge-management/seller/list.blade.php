@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Seller Alloted Badge </h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-6 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Badge Alloted: <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>                    
                    <div class=" col-md-2 float-right">
                        <a href="{{route('seller.badge.add')}}">  <button type="button" class="btn  btn-primary">
                              <i class="fa fa-plus mr-2"></i>New Badge
                          </button></a>
                    </div>
                    <div class=" col-md-2 float-right">
                        <a href="{{route('seller.badge.allote')}}">  <button type="button" class="btn  btn-primary">
                              <i class="fa fa-plus mr-2"></i>Allote Badge
                          </button></a>
                    </div>
                    {{-- <div class=" col-md-2 float-right">
                        <a href="#">  <button type="button" class="btn  btn-primary">
                              <i class="fa fa-download mr-2"></i>Export
                          </button></a>
                    </div> --}}
                </div>
                <div class="row">
                    <div class="col-3">
                        <input type="text" id="search" class="form-control" placeholder="Search by name,email,company name" onkeyup="get_data()">
                    </div>                                            
                    <div class="col-3">
                        <div class="form-group" id="data_1">
                            <div class="input-group date">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                <input type="text" id="from_date" class="form-control"  placeholder="From">
                            </div>
                        </div>
                    </div>
                    <div class="col-3">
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
                                <th>Badge</th>
                                <th>Name </th>
                                <th>Company name</th>
                                <th>Email</th>
                                <th>Contact No.</th>                   
                               
                                {{-- <th class="text-right">Action</th> --}}
                            </tr>
                        </thead>
                        <tbody id="table_data">

                            {{--  Data --}}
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
    $(document).ready(function () {
        get_data()



    });

    function get_data(link = null) {       
        let search = $('#search').val();       
        let from_date=$('#from_date').val();
        let to_date=$('#to_date').val();
        let status=$('#status').val();
       

        let row = `
        <tr>
            <td colspan="7"> Loading... </td>
        </tr>
    `;
        $('#table_data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('seller.badge') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
                search: search,
                status:status                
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
                            <td>${value.badge.badge_name ? value.badge.badge_name : '-'}</td>                        
                            <td> ${value.seller.name ? value.seller.name : '-'} </td>
                            <td> ${value.seller.company_name ? value.seller.company_name : '-'} </td>
                            <td> ${value.seller.email ? value.seller.email : '-'} </td>
                            <td> ${value.seller.mobile_no ? value.seller.mobile_no : '-'} </td>`;
                                                  
                            
                       
                                

                        
                        if(value.isAdmin && value.account_log.length)
                        {
                            row+=` <li><a onclick="details(${value.id},2)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye  mr-3"></i>Log</a></li>`;

                        }
                                               
                        row += ` <li><a  class="btn btn-light dropdown-item" href="{{route('usermanagement.buyer.profile')}}/${value.id}"><i class="fa fa-eye  mr-3"></i>View</a></li>                               
                                            
                                        </ul>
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
            error: function (err) {
                console.log(err);
            }
        });
    }

   

    

</script>
@endsection
