@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Buyer Edit Profile Request</h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Buyer Profile Edit Request : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        <a href="{{route('buyer.existing.export')}}">  <button type="button" class="btn  btn-primary">
                              <i class="fa fa-download mr-2"></i>Export
                          </button></a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <input type="text" id="search" class="form-control"
                            placeholder="Search by name,email,company name" onkeyup="get_data()">
                    </div>
                    {{-- <div class=" col-4">
                        <select name="state" id="state" onchange="getCity()" data-placeholder="Select State"
                            class="chosen-select">
                            <option value="">Select state</option>
                            @foreach($states as $key => $state)
                            <option value="{{$state->id}}">{{$state->state_name}}</option>
                    @endforeach
                    </select>
                </div>
                <div class=" col-4">
                    <select name="city" id="city" data-placeholder="Select city" class="chosen-select">

                    </select>
                </div> --}}
                <div class="col-4">
                    <div class="form-group" id="data_1">
                        <div class="input-group date">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            <input type="text" id="from_date" class="form-control" placeholder="From">
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="form-group" id="data_2">
                        <div class="input-group date">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            <input type="text" id="to_date" class="form-control" placeholder="To">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th># </th>
                            <th>Name </th>
                            <th>Company name</th>
                            <th>Email</th>
                            <th>Contact No.</th>
                            <th>Pan No.</th>
                            <th>Gst No.</th>
                            <th>User type</th>
                            <th>Status</th>
                            <th>Requested On</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="new-request-data">

                        {{-- new-request Data --}}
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

        // let from_date = $('#from_date').val();
        // let to_date = $('#to_date').val();
        let search = $('#search').val();
        let state_id = $('#state').val();
        let city_id = $('#city').val();
        let from_date = $('#from_date').val();
        let to_date = $('#to_date').val();


        let row = `
        <tr>
            <td colspan="7"> Loading... </td>
        </tr>
    `;
        $('#new-request-data').html(row);
        $('#pagination').html('');

        $.ajax({
            url: link ? link : "{{ route('account.request.buyer.existing') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                from_date: from_date,
                to_date: to_date,
                search: search,
                state_id: state_id,
                city_id: city_id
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
                    $('#new-request-data').html('');
                    $.each(res.data.data, function (key, value) {
                        console.log(value);
                        let row = `
                        <tr>
                            <td> ${res.data.from++} </td>                           
                            <td> ${value.user.name ? value.user.name : '-'} </td>
                            <td> ${value.user.company_name ? value.user.company_name : '-'} </td>
                            <td> ${value.user.email ? value.user.email : '-'} </td>
                            <td> ${value.user.mobile_no ? value.user.mobile_no : '-'} </td>
                            <td> ${value.user.pan_no ? value.user.pan_no : '-'} </td>
                            <td> ${value.user.gst_no ? value.user.gst_no : '-'} </td>
                            <td>  Buyer </td>
                            <td>
                                <span class="badge ${value.status==0?'bg-info':value.status==1?'bg-success':'bg-danger'} ">${value.status==0?'Pending':value.status==1?'Approved':'Rejected'}</span>
                            </td>
                        
                            <td> ${value.created_on} </td>                            
                            <td class="text-capitalize">
                                <div class="pull-right">                                    
                                   <a href="{{route('account.request.buyer.existing.details')}}/${value.id}"> <button class="btn btn-xs btn-success"><i class="fa fa-eye"></i>View</button></a>
                                <div>
                            </td> 
                        </tr>
                    `;
                        $('#new-request-data').append(row);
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
                    $('#new-request-data').html(row);
                }
            },
            error: function (err) {
                console.log(err);
            }
        });
    }

    function changeStatus(id, user_type, request_type) {

        if (request_type == "{{REJECTED}}") {
            swal({
                    title: "Are you sure?",
                    text: "You will not be able to recover this record!",
                    type: "input",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, change it!",
                    closeOnConfirm: false,
                    animation: "slide-from-top",
                    inputPlaceholder: "Write some rejection reason"
                },
                function (inputValue) {
                    if (inputValue === false) return false;

                    if (inputValue === "") {
                        swal.showInputError("You need to write some rejection reason !");
                        return false
                    }
                    $.ajax({
                        url: "{{route('change.account.request.status')}}",
                        type: "post",
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: id,
                            user_type: user_type,
                            request_type: request_type,
                            rejection_reason: inputValue
                        },
                        success: function (res) {
                            swal({
                                title: "Deleted!",
                                text: "Rejected .",
                                type: "success",
                                timer: 10
                            });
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
        } else {

            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this record!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, change it!",
                closeOnConfirm: true,
                content: 'input'
            }, function (value) {

                $.ajax({
                    url: "{{route('change.account.request.status')}}",
                    type: "post",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id,
                        user_type: user_type,
                        request_type: request_type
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
    }

</script>
@endsection
