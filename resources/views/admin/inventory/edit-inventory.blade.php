@extends('admin.layout.app')
@section('style')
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
<link rel="stylesheet" href="{{asset('admin/dropify/css/dropify.min.css')}}">
@endsection
@section('content')


@if ($errors->any())
@foreach ($errors->all() as $error)
<div>{{$error}}</div>
@endforeach
@endif

<!-- Modal -->
<div class="modal fade" id="myBtn" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" style="color: red" id="exampleModalLongTitle">Warning !</h5>
                <button type="button" class="close" data-dismiss="modal" style="color: red" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div style="color: red" class="modal-body">
                Seller Already Assigned
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{route('inventory')}}"> Inventory Product </a>/ Edit Product </h3>
            </div>
            <div class="ibox">
                <div class="ibox-content">
                    <form method="post" action="{{route('product.inventory.update')}}" enctype="multipart/form-data" id="myForm">
                        @csrf
                        <input type="hidden" value="{{$productDetails->id}}" name="id">
                        @if($productDetails->remaining_quantity != null)
                        <div class=" ml-4">
                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Product Code</b></label>

                                <div data-toggle="modal" data-target="#myBtn" class="col-sm-6"><input type="text" value="{{$productDetails->product_code}}" readonly name="product_code" class="form-control" placeholder="Enter product code here">
                                    @error('product_code')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>


                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Scrap For</b></label>
                                @if($productDetails->requested_to==1)
                                <div data-toggle="modal" data-target="#myBtn" class="col-sm-6">
                                    <input type="text" value="Seller" readonly class="form-control">
                                    <input type="hidden" value="1" name="requested_to" class="form-control">
                                    @error('product_code')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                                @endif
                                @if($productDetails->requested_to==2)
                                <div data-toggle="modal" data-target="#myBtn" class="col-sm-6">
                                    <input type="text" value="Buyer" readonly class="form-control">
                                    <input type="hidden" value="2" name="requested_to" class="form-control">
                                    @error('product_code')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                                @endif
                            </div>

                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Scrap Type</b></label>

                                <div class="col-sm-6">
                                    <select class="form-control m-b" data-toggle="modal" data-target="#myBtn" name="scrap_type_id">
                                        @php
                                        $scrapType=\App\Model\ScrapType::select('id','scrap_type_name')->where('status',1)->get();
                                        @endphp
                                        <option value="{{$productDetails->details->scraptype->id}}">{{$productDetails->details->scraptype->scrap_type_name}}</option>
                                        @foreach($scrapType as $key => $value)
                                        <option disabled value="{{$value->id}}">{{$value->scrap_type_name}}</option>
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
                                    <select class="form-control m-b" data-toggle="modal" data-target="#myBtn" name="scrap_form_id">
                                        @php
                                        $scrapForm=\App\Model\ScrapForm::select('id','scrap_form_name')->where('status',1)->get();
                                        @endphp
                                        <option value="{{$productDetails->details->scrapForm->id}}">{{$productDetails->details->scrapForm->scrap_form_name}}</option>
                                        @foreach($scrapForm as $key => $value)
                                        <option disabled value="{{$value->id}}">{{$value->scrap_form_name}}</option>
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
                                    <input type="text" value="{{$productDetails->details->scrap_color}}" data-toggle="modal" data-target="#myBtn" readonly name="scrap_color" class="form-control" placeholder="Enter scrap color here">
                                    @error('scrap_color')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Supply Type</b></label>

                                <div class="col-sm-6">
                                    <input type="text" value="{{$productDetails->details->supply_type}}" data-toggle="modal" data-target="#myBtn" readonly name="supply_type" class="form-control" placeholder="Enter scrap color here">
                                    @error('supply_type')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>




                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Application</b></label>

                                <div class="col-sm-6">
                                    <select class="form-control m-b" data-toggle="modal" data-target="#myBtn" name="application">
                                        @php
                                        $application=\App\Model\Application::select('id','application_name')->get();
                                        @endphp
                                        <option value="{{$productDetails->details->application}}">{{$productDetails->details->application}}</option>
                                        @foreach($application as $key => $value)
                                        <option disabled value="{{$value->id}}">{{$value->application_name}}</option>
                                        @endforeach

                                    </select>
                                    @error('application')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>


                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Wash type</b></label>
                                @if($productDetails->details->wash_type==1)
                                <div data-toggle="modal" data-target="#myBtn" class="col-sm-6">
                                    <input type="text" value="Washed" readonly class="form-control">
                                    <input type="hidden" value="1" name="wash_type" class="form-control">
                                    @error('wash_type')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                                @endif
                                @if($productDetails->details->wash_type==0)
                                <div data-toggle="modal" data-target="#myBtn" class="col-sm-6">
                                    <input type="text" value="Unwashed" readonly class="form-control">
                                    <input type="hidden" value="0" name="wash_type" class="form-control">
                                    @error('wash_type')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                                @endif
                            </div>


                            @if($productDetails->details->wash_type==0)
                            <div class="form-group  row">
                                <label class="col-sm-3 col-form-label"><b>Shortage</b></label>
                                <div class="col-sm-6">
                                    <input type="number" min="0" data-toggle="modal" data-target="#myBtn" readonly name="shortage" value="{{$productDetails->details->shortage}}" placeholder="Enter shortage %" class="form-control">
                                    @error('shortage')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            @endif
                            @if($productDetails->details->wash_type==1)
                            <div class="form-group  row">
                                <label class="col-sm-3 col-form-label"><b>Moisture</b></label>
                                <div class="col-sm-6">
                                    <input type="number" min="0" data-toggle="modal" data-target="#myBtn" readonly name="moisture" value="{{$productDetails->details->moisture}}" placeholder="Enter moisture %" class="form-control">
                                    @error('moisture')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            @endif

                            <!-- <div class="form-group row" id="washValue"> -->


                            <!-- </div> -->
                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Quantity</b></label>
                                <div class="col-sm-6"><input type="number" value="{{$productDetails->quantity}}" name="quantity" min="0" class="form-control" placeholder="Enter quantity here">
                                    @error('quantity')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>


                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Quantity Unit</b></label>
                                <div class="col-sm-6">
                                    <select class="form-control m-b" data-toggle="modal" data-target="#myBtn" name="quantity_unit_id">
                                        @php
                                        $quantityUnit=\App\Model\QuantityUnit::select('id','unit_name')->get();
                                        @endphp
                                        <option value="{{$productDetails->quantityUnit->id}}">{{$productDetails->quantityUnit->unit_name}}</option>
                                        @foreach($quantityUnit as $key => $value)
                                        <option disabled value="{{$value->id}}">{{$value->unit_name}}</option>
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
                                            <input type="text" name="validity" readonly value="{{$productDetails->validity}}" class="form-control" placeholder="validity" onchange="CalculateDay()" id="validity">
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

                                <div class="col-sm-6"><input type="number" min="0" value="{{$productDetails->price}}" name="price" class="form-control" placeholder="Enter price here">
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
                                    {{$productDetails->details->additional_information}}
                                    </textarea>
                                </div>
                            </div>


                            <div class="row form-group multi_image">
                                <div class="col-3">
                                    <label for="image"><b>Upload Image</b></label>
                                </div>
                                <div class="col-6">
                                    <input type="file" multiple name="images[]" data-default-file="{{$productDetails && $productDetails->requestImages?$productDetails->requestImages[0]->image:''}}" class="dropify" />

                                </div>
                                @error('image')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                                @enderror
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
                                    <input type="submit" class=" btn btn-primary float-right" value="Update">
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($productDetails->remaining_quantity == null)
                        <div class=" ml-4">
                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Product Code</b></label>

                                <div class="col-sm-6"><input type="text" value="{{$productDetails->product_code}}" name="product_code" class="form-control" placeholder="Enter product code here">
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
                                        <option value="1" @if($productDetails->requested_to==1) selected @endif>Seller</option>
                                        <option value="2" @if($productDetails->requested_to==2) selected @endif>Buyer</option>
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
                                        <option value="{{$productDetails->details->scraptype->id}}">{{$productDetails->details->scraptype->scrap_type_name}}</option>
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
                                        <option value="{{$productDetails->details->scrapForm->id}}">{{$productDetails->details->scrapForm->scrap_form_name}}</option>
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
                                    <input type="text" value="{{$productDetails->details->scrap_color}}" name="scrap_color" class="form-control" placeholder="Enter scrap color here">
                                    @error('scrap_color')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Supply Type</b></label>

                                <div class="col-sm-6">
                                    <input type="text" value="{{$productDetails->details->supply_type}}" name="supply_type" class="form-control" placeholder="Enter scrap color here">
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
                                        <option value="{{$productDetails->details->application}}">{{$productDetails->details->application}}</option>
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

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><b>Wash type</b></label>
                                <div class="col-sm-6">
                                    <select class="form-control m-b" name="wash_type" id="wash_type">

                                        <option value="1" @if($productDetails->details->wash_type==1) selected @endif>Washed</option>
                                        <option value="0" @if($productDetails->details->wash_type==0) selected @endif>Unwashed</option>

                                    </select>
                                    @error('wash_type')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>

                            </div>
                            @if($productDetails->details->wash_type==0)
                            <div class="form-group  row">
                                <label class="col-sm-3 col-form-label"><b>Shortage</b></label>
                                <div class="col-sm-6">
                                    <input type="number" min="0" name="shortage" value="{{$productDetails->details->shortage}}" placeholder="Enter shortage %" class="form-control">
                                    @error('shortage')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            @endif
                            @if($productDetails->details->wash_type==1)
                            <div class="form-group  row">
                                <label class="col-sm-3 col-form-label"><b>Moisture</b></label>
                                <div class="col-sm-6">
                                    <input type="number" min="0" name="moisture" value="{{$productDetails->details->moisture}}" placeholder="Enter moisture %" class="form-control">
                                    @error('moisture')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>
                            @endif



                            <!-- <div class="form-group row" id="washValue">


                            </div> -->
                            <div class="form-group  row"><label class="col-sm-3 col-form-label"><b>Quantity</b></label>
                                <div class="col-sm-6"><input type="number" value="{{$productDetails->quantity}}" name="quantity" min="0" class="form-control" placeholder="Enter quantity here">
                                    @error('quantity')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                            </div>


                            <div class="form-group row"><label class="col-sm-3 col-form-label"><b>Quantity Unit</b></label>
                                <div class="col-sm-6">
                                    <select class="form-control m-b" name="quantity_unit_id">
                                        @php
                                        $quantityUnit=\App\Model\QuantityUnit::select('id','unit_name')->get();
                                        @endphp
                                        <option value="{{$productDetails->quantityUnit->id}}">{{$productDetails->quantityUnit->unit_name}}</option>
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
                                            <input type="text" name="validity" readonly value="{{$productDetails->validity}}" class="form-control" placeholder="validity" onchange="CalculateDay()" id="validity">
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

                                <div class="col-sm-6"><input type="number" min="0" value="{{$productDetails->price}}" name="price" class="form-control" placeholder="Enter price here">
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
                                    {{$productDetails->details->additional_information}}
                                    </textarea>
                                </div>
                            </div>



                            <div class="row form-group multi_image">
                                <div class="col-3">
                                    <label for="image"><b>Upload Image</b></label>
                                </div>

                                <div class="col-6">
                                    <input type="file" multiple name="images[]" data-default-file="{{$productDetails->requestImages[0]->image}}" class="dropify" />

                                </div>
                                @error('image')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                                @enderror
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
                                    <input type="submit" class=" btn btn-primary float-right" value="Update">
                                </div>
                            </div>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{asset('admin/dropify/js/dropify.min.js')}}"></script>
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
            <div class="col-sm-5"><input type="number" min="0" name="shortage" value="{{$productDetails->details->shortage}}" placeholder="Enter shortage %" class="form-control">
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
            <div class="col-sm-5"><input type="number" min="0" value="{{$productDetails->details->moisture}}" name="moisture" placeholder="Enter moisture %" class="form-control">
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
        key: "{{ env('MAP_APP_KEY') }}",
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
        // get_data()
        $('.dropify').dropify();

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
                    required: false,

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
                    required: false,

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
