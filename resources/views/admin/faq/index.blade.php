@extends('admin.layout.app')
@section('style')
<link href="{{asset('admin/css/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3 class=" float-left">FAQ </h3>
            </div>
            <div class="ibox-title">
                <div class=" row">
                    <div class=" col-4 float-left">
                        <input type="text" id="search" placeholder="Search by question " onkeyup="get_data()"
                            class="form-control">

                    </div>
                    <div class=" col-8">
                        <button type="button" class="btn btn-primary float-right" data-toggle="modal"
                            data-target="#myModal">

                            <i class="fa fa-plus mr-2"></i>New Faq
                        </button>
                    </div>

                </div>

            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="tabs-container">
                        <ul class="nav nav-tabs">
                            <li><a class="nav-link active" data-toggle="tab" href="#buyer"
                                    onclick="getFaq('{{BUYER}}')"> Buyer</a></li>
                            <li><a class="nav-link" data-toggle="tab" href="#seller" onclick="getFaq('{{SELLER}}')">
                                    Seller</a></li>
                        </ul>
                        <div class="tab-content">
                            <div id="buyer" class="tab-pane active">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="tabs-container">
                                                <div class="table-responsive">
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th># </th>
                                                                <th> </th>
                                                                <th>Question </th>
                                                                <th>Answer</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="table_data">

                                                            {{-- table Data --}}
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="seller" class="tab-pane">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="tabs-container">
                                                <div class="table-responsive">
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <tr>
                                                                <th># </th>
                                                                <th> </th>
                                                                <th>Question </th>
                                                                <th>Answer</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="table_data1">

                                                            {{-- table Data --}}
                                                        </tbody>
                                                    </table>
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
    </div>
</div>
@endsection
@section('modal')
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Faq</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('faq.add')}}" method="POST" id="addForm">
                <div class="modal-body">
                    @csrf

                    <div class="form-group">                        
                        <div>
                            <input type="text" name="question" placeholder="Enter question here ... " class="form-control" value="{{@old('question')??''}}">
                        </div>
                        @error('question')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                        @enderror
                    </div>
                    <div class="form-group">                        
                        <div>
                            <textarea name="answer"  class=" form-control" id="answer" cols="42" rows="3" placeholder="Enter some content here ...">{{ old('answer') }}</textarea>
                           
                        </div>
                        @error('answer')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                        @enderror
                    </div>
                    <div class=" form-group">
                        <select name="user_type"   class=" form-control">
                            <option value="">Select recipients</option>
                            @foreach(config('constants.USERTYPEVALUES') as $key => $value)

                                <option value="{{$key}}">{{$value}}</option>
                            @endforeach
                        </select>

                    </div>
                    @error('user_type')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                    @enderror
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    let table_data = [];
    var user_type = '';

    function getFaq(type) {
        user_type = type;
        get_data();
    }

    $(document).ready(function () {
        user_type = "{{BUYER}}";
        get_data();


    });

    function get_data(link = null) {

        let search = $('#search').val();

        let row = `
            <tr>
                <td colspan="12"> Loading... </td>
            </tr>
        `;
        if (user_type == 2) {
            $('#table_data').html(row);
        } else {
            $('#table_data1').html(row);
        }
        $('#pagination').html('');

        $.ajax({

            url: link ? link : "{{ route('faq') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                search: search,
                user_type: user_type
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
                    if (user_type == 2) {
                        $('#table_data').html('');
                    } else {
                        $('#table_data1').html('');

                    }
                    $.each(res.data.data, function (key, value) {
                        let row = `
                            <tr>
                                <td> ${res.data.from++} </td>
                                <td>  </td>
                                <td> ${value.question} </td>	    	                        
                               <td> ${value.answer} </td>                                
                            </tr>
                        `;
                        if (user_type == 2) {
                            $('#table_data').append(row);
                        } else {
                            $('#table_data1').append(row);

                        }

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
                    if (user_type == 2) {
                        $('#table_data').html(row);
                    } else {
                        $('#table_data1').html(row);
                    }
                }
            },
            error: function (err) {
                console.log(err);
            }
        });
    }

    @if(count($errors) > 0)
    $('#myModal').modal('show');
    get_data();
    @endif


    $(document).ready(function () {           

    $('#addForm').validate({ // initialize the plugin
        rules: {
            question: {
                required: true,
            
            },
            answer: {
                required: true,
            
            },
            user_type: {
                required: true,
            
            },                   
        }
    });

});

</script>
@endsection
