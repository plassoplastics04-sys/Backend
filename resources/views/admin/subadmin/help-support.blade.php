@extends('admin.layout.app')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Help & Support </h3>
            </div>

            <div class="ibox-content">
                <div class="row">
                    <div class=" col-5">
                        <form action="{{route('help-support.save')}}" method="POST" id="myForm">
                            @csrf
                            <input type="hidden" name="id" value="{{$help->id??''}}">
                            <div class=" form-group">
                                <div class="col-sm-12  mt-2">
                                    <input type="text" value="{{$help->email??''}}" name="email"
                                        placeholder="Enter support email" class="form-control">
                                </div>
                                @error('email')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                                @enderror
                                <div class="col-sm-12  mt-2">
                                    <input type="number" value="{{$help->mobile_no??''}}" min="0" name="mobile_no"
                                        placeholder="Enter support mobile no" class="form-control">
                                </div>
                                @error('mobile_no')
                                <p class="text-danger" role="alert">
                                    <strong id="error">{{ $message }}</strong>
                                </p>
                                @enderror
                                <div class="col-sm-12  mt-2">
                                    <input type="submit" value="Save" class="btn btn-primary float-right">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    $(document).ready(function () {           

$('#myForm').validate({ // initialize the plugin
    rules: {
        email: {
            required: true,
        
        },
        mobile_no: {
            required: true,
        
        },
                          
    }
});

});
</script>
@endsection
