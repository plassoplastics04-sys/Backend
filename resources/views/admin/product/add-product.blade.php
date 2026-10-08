@extends('admin.layout.app')
@section('content')
<style>
    .gallery {

        margin-left: 12rem !important;
    }

    .gallery>img {
        height: 200px;
        width: 200px;
        margin-right: 5px;

    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{route('product')}}"> Product </a>/ Add New Product </h3>
            </div>
            <div class="ibox">
                <div class="ibox-content">
                    <form method="post" action="{{route('product.new.add')}}" enctype="multipart/form-data" id="myForm">
                        @csrf
                        <div class=" ml-4">
                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Product Code</b></label>

                                <div class="col-sm-6"><input type="text" value="{{old('product_code')}}" name="product_code" class="form-control" placeholder="Enter product code here">
                                    @error('product_code')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Scrap For</b></label>

                                <div class="col-sm-6">
                                    <select class="form-control m-b" name="requested_to">                                        
                                        <option value="">Select scrap for</option>
                                       
                                        <option value="1">Seller</option>
                                        <option value="2">Buyer</option>
                                        
                                    </select>
                                    @error('scrap_for')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Scrap Type</b></label>

                                <div class="col-sm-6">
                                    <select class="form-control m-b" name="scrap_type_id">
                                        @php
                                        $scrapType=\App\Model\ScrapType::select('id','scrap_type_name')->where('status',1)->get();
                                        @endphp
                                        <option value="">Select scrap type</option>
                                        @foreach($scrapType as $key => $value)
                                        <option value="{{$value->id}}">{{$value->scrap_type_name}}</option>
                                        @endforeach
                                    </select>
                                    @error('scrap_type_id')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>


                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Scrap Form</b></label>

                                <div class="col-sm-6">
                                    <select class="form-control m-b" name="scrap_form_id">
                                        @php
                                        $scrapForm=\App\Model\ScrapForm::select('id','scrap_form_name')->where('status',1)->get();
                                        @endphp
                                        <option value="">Select scrap form</option>
                                        @foreach($scrapForm as $key => $value)
                                        <option value="{{$value->id}}">{{$value->scrap_form_name}}</option>
                                        @endforeach
                                    </select>
                                    @error('scrap_form_id')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Scrap Color</b></label>

                                <div class="col-sm-6">
                                    <input type="text" value="{{old('scrap_color')}}" name="scrap_color" class="form-control" placeholder="Enter scrap color here">
                                    @error('scrap_color')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Supply Type</b></label>

                                <div class="col-sm-6">
                                    <input type="text" value="{{old('supply_type')}}" name="supply_type" class="form-control" placeholder="Enter supply type here">
                                    @error('supply_type')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Application</b></label>

                                <div class="col-sm-6">
                                    <select class="form-control m-b" name="application">
                                        @php
                                        $application=\App\Model\Application::select('id','application_name')->get();
                                        @endphp
                                        <option value="">Select Application</option>
                                        @foreach($application as $key => $value)
                                        <option value="{{$value->application_name}}">{{$value->application_name}}</option>
                                        @endforeach

                                    </select>
                                    @error('application')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Wash type</b></label>

                                <div class="col-sm-6">
                                    <select class="form-control m-b" name="wash_type" id="wash_type" onchange="getWashValue()">
                                        <option value="">Select wash type</option>
                                        <option value="0">Unwashed</option>
                                        <option value="1">Washed</option>

                                    </select>
                                    @error('wash_type')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row" id="washValue">


                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Quantity</b></label>
                                <div class="col-sm-6"><input type="number" value="{{old('quantity')}}" name="quantity" min="0" class="form-control" placeholder="Enter quantity here">
                                    @error('quantity')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Quantity Unity</b></label>
                                <div class="col-sm-6">
                                    <select class="form-control m-b" name="quantity_unit_id">
                                        @php
                                        $quantityUnit=\App\Model\QuantityUnit::select('id','unit_name')->get();
                                        @endphp
                                        <option value="">Select quantity unit</option>
                                        @foreach($quantityUnit as $key => $value)
                                        <option value="{{$value->id}}">{{$value->unit_name}}</option>
                                        @endforeach
                                    </select>
                                    @error('quantity_unit_id')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Validity</b></label>
                                <div class="col-sm-6">
                                    <div class="form-group" id="data_1">
                                        <div class="input-group date">
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            <input type="text" name="validity" class="form-control" placeholder="validity" onchange="CalculateDay()" id="validity">
                                        </div>
                                    </div>
                                    <h4 id="validityDay"></h4>
                                    @error('validity')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>





                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Price</b></label>

                                <div class="col-sm-6"><input type="number" min="0" value="{{old('price')}}" name="price" class="form-control" placeholder="Enter price here">
                                    @error('price')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Additional
                                        Information</b></label>

                                <div class="col-sm-6"><textarea name="additional_information" class="form-control" placeholder="write here ...">
                                    {{old('additional_information')}}
                                    </textarea>
                                </div>
                            </div>                            
                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Product Image</b></label>

                                <div class="col-sm-6">

                                    <input name="images[]" type="file" class="custom-file-input" multiple id="gallery-photo-add">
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
                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Location</b></label>

                                <div class="col-sm-6">

                                    <input type="text" class="form-control pickup_country" name="location" id="location" value="{{ old('location') }}" placeholder="select location" readonly>

                                    @error('latitude')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>

                            </div>
                            <input type="hidden" name="latitude" id="latitude">
                            <input type="hidden" name="longitude" id="longitude">
                            <div class="form-group  row">
                                <div class="col-sm-9">
                                    <input type="submit" class=" btn btn-primary float-right" value="save">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{asset('js/googlemap.js')}}"></script>

<script>
    function getColor() {
        let scrapId = $('#scrap_type').val();

        $.ajax({
            url: "{{ route('scraptype.color') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                scrapId: scrapId

            },
            success: function(res) {
                console.log(res);
                let option = '<option>Select scrap color </option>';
                $.each(res, function(key, value) {
                    option += `
                    <option value="${value.id}">${value.color_name}</option>
                    `;

                })
                $('#scrap_type_color').html(option);
            },
            error: function(err) {

            }
        });

    }

    function getWashValue() {
        let wash = $('#wash_type').val();
        let wv = ``;
        if (wash == 0) {
            wv += `
            <label class="col-sm-3 col-form-label">Shortage</label>
            <div class="col-sm-5"><input type="number" min="0" name="shortage" value="{{old('shortage')}}" placeholder="Enter shortage %" class="form-control">
            @error('shortage')
            <p class="text-danger" role="alert">
                <strong id="error">{{ $message }}</strong>
            </p>
            @enderror
            </div>
            <div class="col-sm-1"><input type="text" value="%" readonly class="form-control"></div>
            `;

        } else if (wash == 1) {
            wv += `
            <label class="col-sm-3 col-form-label">Moisture</label>
            <div class="col-sm-5"><input type="number" min="0" value="{{old('moisture')}}" name="moisture" placeholder="Enter moisture %" class="form-control">
                @error('moisture')
                <p class="text-danger" role="alert">
                    <strong id="error">{{ $message }}</strong>
                </p>
                @enderror
            </div>
            <div class="col-sm-1"><input type="text" value="%" readonly class="form-control"></div>
            `;

        }
        $('#washValue').html(wv);
    }





    $(".pickup_country").PlacePicker({
        btnClass: "btn btn-secondary btn-sm",
        key: "AIzaSyCT5SkwCBOitCRX1fNO9FSHa3jMdpDmOEc",
	// key: "{{ env('MAP_APP_KEY') }}",
        center: {
            lat: 36.778259,
            lng: -119.417931
        },
        title: "Select Location",
        success: function(data, address, showId) {
            // const index = location_data.indexOf(data.formatted_address);
            // if (index > -1) {
            // location_data.splice(index, 1);
            // } else {
            // location_data.push(data.formatted_address);

            // }

            $("#latitude" + showId).val(data.latitude);
            $("#longitude" + showId).val(data.longitude);
            $("#country" + showId).val(data.country);
            $("#state" + showId).val(data.administrative_area_level_1)
            $("#city" + showId).val(data.locality);
            $("#postal_code" + showId).val(data.postal_code);
            $("#" + showId).val(data.formatted_address);
            // location_id++;

            $('#latitude').val(data.latitude);
            $('#longitude').val(data.longitude);



        }
    });


    var date = new Date();
    date.setDate(date.getDate());
    $('#data_1 .input-group.date').datepicker({
        todayBtn: "linked",
        keyboardNavigation: false,
        forceParse: false,
        calendarWeeks: true,
        autoclose: true,
        startDate: date
    });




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

    function CalculateDay() {
        let validity = $('#validity').val();
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
        var yyyy = today.getFullYear();

        let currentDate = mm + '/' + dd + '/' + yyyy;
        var Difference_In_Time = new Date(validity).getTime() - new Date(currentDate).getTime();

        // To calculate the no. of days between two dates
        var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24);

        Difference_In_Days ? $('#validityDay').html(`<p class=" text-danger ml-4" >${Difference_In_Days + ' Days'}</p>`) : '';

    }
    //validation
    $(document).ready(function() {

        $('#myForm').validate({ // initialize the plugin
            rules: {
                product_code: {
                    required: true,

                },
                scrap_type_id: {
                    required: true,

                },
                scrap_color: {
                    required: true,

                },
                application: {
                    required: true,

                },
                wash_type: {
                    required: true,

                },
                quantity: {
                    required: true,

                },
                quantity_unit_id: {
                    required: true,

                },
                validity: {
                    required: true,

                },
                price: {
                    required: true,

                },
                "images[]": {
                    required: true,

                },
                additional_information: {
                    required: true,

                },
                reason: {
                    required: true,

                },
                location: {
                    required: true,
                },
                supply_type: {
                    required: true,

                },




            }
        });

    });
</script>
@endsection
