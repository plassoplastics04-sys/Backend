@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Sales History </h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-md-10 float-left">
                        <div class="ibox float-e-margins no-border">
                            <div class="ibox-content" style="border: none;">
                                <h2 class="no-margins">Total Sale History : <span id="data_count">0</span></h2>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-2 float-right">
                        <a href="{{route('sale.history.export')}}">  <button type="button" class="btn  btn-primary">
                              <i class="fa fa-download mr-2"></i>Export
                          </button></a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 ">
                        <input type="text" id="search" onkeyup="get_data()"
                            placeholder="Search by name, email ,company name" class="form-control">
                    </div>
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
                                <th>Name</th>
                                <th>Company Name </th>
                                <th>Email</th>
                                <th>Contact No.</th>
                                <th>Pan No.</th>
                                <th>Scrap Tyep</th>
                                <th>Scrap Color</th>
                                <th>Order Id</th>
                                <th>Quantity</th>
                                <th>Quantity Unit</th>
                                <th>Price</th>
                                <th>Recieved Amount</th>
                                <th>Remaining Amount</th>
                                <th>Rating</th>
                                <th>Requested On</th>
                                <th>Payment Status</th>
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
<div class="modal fade" id="payment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Payment Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('sale.payment.recieve')}}" method="POST">
                @csrf
                <div class="modal-body" id="paymentData">

                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Payment History</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="details">

                


                
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    var table_data=[];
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
            url: link ? link : "{{ route('sale.history') }}",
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
                            <td> ${value.seller ? value.seller.name : '-'} </td>
                            <td> ${value.seller ? value.seller.company_name : '-'} </td>
                            <td> ${value.seller ? value.seller.email : '-'} </td>
                            <td> ${value.seller ? value.seller.mobile_no : '-'} </td>
                            <td> ${value.seller ? value.seller.pan_no : '-'} </td>
                            <td> ${value.scrap_type.scrap_type_name ? value.scrap_type.scrap_type_name : '-'} </td>
                            <td> ${value.scrap_color ??  '-'} </td>
                            <td> ${value ? value.id  : '-'} </td>
                            <td> ${value.quantity ? value.quantity  : '-'} </td>
                            <td> ${value.quantity ? value.quantity_unit.unit_name : '-'} </td>
                            <td> ${value.price ? value.price : '-'} </td>
                            <td> ${value.paid_amount ? value.paid_amount : '-'} </td>
                            <td> ${value.remaining_amount ? value.remaining_amount : '-'} </td>
                            <td> ${value.rating ? value.rating.rating : '-'} </td>                   
                           <td> ${value.created_on} </td> 
                           <td>  <span class="badge ${value.payment_status=="{{INACTIVE}}"?'bg-info':(value.payment_status=="{{ACTIVE}}"?'bg-success':'bg-danger')}">${value.payment_status=="{{INACTIVE}}"?'Pending':(value.payment_status=="{{ACTIVE}}"?'Recieved':'Partial')}</span> </td> 
                           <td class="text-capitalize"> 
                                <div class="pull-right">                                    
                                    <button class=" btn btn-success" data-toggle="dropdown"><i class="fa fa-ellipsis-v"></i></button>
                                        <ul class="dropdown-menu animated fadeInLeft">`;
                        if (value.payment_status == 0 ||  value.payment_status ==2 && value.remaining_amount!=0) {
                            row +=
                                ` <li><a onclick="changeStatus(${value.id},1)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#payment"><i class="fa fa-check  mr-3"></i>Recieved</a></li>                        
                                <li><a onclick="changeStatus(${value.id},2)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#payment"><i class="fa fa-times  mr-3"></i>Partial</a></li>`;
                        }
                        if(value.payment.length)
                        {
                            row+=` <li><a onclick="details(${value.id},2)" class="btn btn-light  dropdown-item" href="javascript:void(0)" data-toggle="modal" data-target="#detailsModal"><i class="fa fa-eye  mr-3"></i>Log</a></li>`;
                           
                        }
                        row+=`</td>                   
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

        function changeStatus(id,request_type) {

            let row=`<div class="form-group row">
                        <input type="hidden" name="seller_product_id" value="${id}">                        
                <input type="hidden" name="payment_type" value="${request_type}">                        
                <div class="col-sm-12  mt-2">
                    <input type="number" min="0" step="any" value="{{old('amount')}}" name="amount" placeholder="Enter amount"
                        class="form-control" required>
                </div>
                @error('amount')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class=" col-sm-12 mt-2">
                            <select name="sold_by" class=" form-control">
                                <option value="">Select payer</option>
                                <option value="Shakti Olevin Compounds">Shakti Olevin Compounds</option>
                                <option value="Plasso">Plasso</option>
                                <option value=" Plaszzo"> Plaszzo</option>
                            </select>

                        </div>
                        @error('user_type')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror
                    </div>
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('receiver_bank_name')}}" name="receiver_bank_name" placeholder="Enter receiver bank name"
                        class="form-control" required>
                </div>
                @error('receiver_bank_name')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('receiver_account_holder_name')}}" name="receiver_account_holder_name" placeholder="Enter receiver account holder  name"
                        class="form-control" required>
                </div>
                @error('receiver_account_holder_name')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('receiver_account_number')}}" name="receiver_account_number" placeholder="Enter receiver account number"
                        class="form-control" required>
                </div>
                @error('receiver_account_number')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('receiver_bank_ifsc')}}" name="receiver_bank_ifsc" placeholder="Enter receiver bank ifsc"
                        class="form-control" required>
                </div>
                @error('receiver_bank_ifsc')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('payer_bank_name')}}" name="payer_bank_name" placeholder="Enter payer bank name"
                        class="form-control" required>
                </div>
                @error('payer_bank_name')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('payer_account_holder_name')}}" name="payer_account_holder_name" placeholder="Enter payer account holder  name"
                        class="form-control" required>
                </div>
                @error('payer_account_holder_name')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('payer_account_number')}}" name="payer_account_number" placeholder="Enter payer account number"
                        class="form-control" required>
                </div>
                @error('payer_account_number')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('payer_bank_ifsc')}}" name="payer_bank_ifsc" placeholder="Enter payer bank ifsc"
                        class="form-control" required>
                </div>
                @error('payer_bank_ifsc')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('billing_address')}}" name="billing_address" placeholder="Enter billing address"
                        class="form-control" required>
                </div>
                @error('billing_address')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('shipping_address')}}" name="shipping_address" placeholder="Enter shipping address"
                        class="form-control" required>
                </div>
                @error('shipping_address')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <div class="form-group" id="data_1">
                        <div class="input-group date">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            <input type="text" name="payment_date" class="form-control"
                                placeholder="payment date" required>
                        </div>
                    </div>
                </div>
                @error('payment_date')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('payment_method')}}" name="payment_method" placeholder="Enter payment method"
                        class="form-control" required>
                </div>
                @error('payment_method')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                <div class="col-sm-12  mt-2">
                    <input type="text" value="{{old('transaction_id')}}" name="transaction_id" placeholder="Enter transaction id"
                        class="form-control" >
                </div>
                @error('transaction_id')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
                
                <div class="col-sm-12 mt-2">
                    <input type="submit" class=" btn btn-primary float-right" value="save">
                </div>
                            
            </div>
                    `;
            $('#paymentData').html(row);
            $('#data_1 .input-group.date').datepicker({
                todayBtn: "linked",
                keyboardNavigation: false,
                forceParse: false,
                calendarWeeks: true,
                autoclose: true,
               
            });

       
                        


        }

        @if(count($errors) > 0)
        $('#payment').modal('show');
        get_data();
        @endif

        function details(id) {
            $('#details').html('');
            let details = table_data.find(o => o.id === id);
            var row=``;
            $.each(details.payment,function(key,value){
            row+=`
            <div class="form-group row">
                <div class="col-12">
                <p> <strong>Payment Date : </strong> ${value.payment_date}</p>
                </div>
                <div class="col-12">
                <p> <strong>Amount : </strong>${value.amount} </p>
                </div>
                <div class="col-12">
                <p> <strong>Sold By : </strong>${value.sold_by} </p>
                </div>
                <hr>
                <div class="col-12">
                <p> <strong> Bank Account Credited  </strong></p>
                </div>
                <div class="col-12">
                <p> <strong> Bank Name : </strong>${value.receiver_bank_name} </p>
                </div>
                <div class="col-12">
                <p> <strong> Account Name : </strong>${value.receiver_account_holder_name} </p>
                </div>
                <div class="col-12">
                <p> <strong> Account No. : </strong>${value.receiver_account_number} </p>
                </div>
                <div class="col-12">
                <p> <strong> IFSC : </strong>${value.receiver_bank_ifsc} </p>
                </div>
                <hr>
                <div class="col-12">
                <p> <strong> Bank Account Debit  </strong></p>
                </div>
                <div class="col-12">
                <p> <strong> Bank Name : </strong>${value.payer_bank_name} </p>
                </div>
                <div class="col-12">
                <p> <strong> Account Name : </strong>${value.payer_account_holder_name} </p>
                </div>
                <div class="col-12">
                <p> <strong> Account No. : </strong>${value.payer_account_number} </p>
                </div>
                <div class="col-12">
                <p> <strong> IFSC : </strong>${value.payer_bank_ifsc} </p>
                </div>
                <div class="col-12">
                <p> <strong>Payment Method : </strong> ${value.payment_method} </p>
                </div>
                <div class="col-12">
                <p> <strong>Transaction Id : </strong>${value.transaction_id?value.transaction_id:'Not available'} </p>
                </div>
                <div class="col-12">
                    <p> <strong>Payment Accepted By : </strong>${value.payment_recieved_by.name} </p>
                </div>
                <div class="col-12">
                    <p> <strong>Payment Status Updated On  : </strong>${value.created_at} </p>
                </div>
            </div>
            <hr>
            
			`;
        });

            $('#details').html(row);
        }

</script>
@endsection