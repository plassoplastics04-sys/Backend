@extends('admin.layout.app')
@section('content')
<style>
    .gallery {

        margin-left: 10rem !important;
    }

    .gallery>img {
        height: 100px;
        width: 100px;
        margin-right: 5px;

    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3> <a href="{{route('scrap.type')}}">Scrap Type</a> / Edit Scrap Type</h3>
            </div>
            <div class="ibox-content">
                <div class="row">
                    <div class="col-8">
                        <form action="{{route('scraptype.add')}}" method="POST" id="addForm"
                            enctype="multipart/form-data">
                            <div class="modal-body">
                                @csrf
                                <input type="hidden" name="scrap_type_id" value="{{$scrap->id}}">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Scrap Type
                                        Name</label>
                                    <div class="col-sm-8">
                                        <input type="text" name="scrap_type_name" placeholder="Enter scrap type here "
                                            class="form-control"
                                            value="{{@old('scrap_type_name')??$scrap->scrap_type_name}}">
                                    </div>
                                    @error('scrap_type_name')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>


                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">Scrap Type
                                        Description</label>
                                    <div class="col-sm-8">
                                        <textarea name="description" class=" form-control" id="description" cols="42"
                                            rows="3"
                                            placeholder="Enter some content here ...">{{ old('description')??$scrap->description }}</textarea>

                                    </div>
                                    @error('description')
                                    <p class="text-danger" role="alert">
                                        <strong id="error">{{ $message }}</strong>
                                    </p>
                                    @enderror
                                </div>
                                <div class="form-group  row"><label class="col-sm-4  col-form-label">Scrap Type
                                        Image</label>

                                    <div class="col-sm-8">

                                        <input name="images[]" type="file" class="custom-file-input" multiple
                                            id="gallery-photo-add">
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
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="col-4">
                        @if(count($scrap->scrapTypeImage))
                            @foreach($scrap->scrapTypeImage as $key => $value)
                                <img src="{{$value->image}}" alt="img" height="200px" width="200px">
                            @endforeach
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
    @endsection
    @section('script')
    <script>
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




    //validation
$(document).ready(function () {            

    $('#addForm').validate({ // initialize the plugin
        rules: {
            scrap_type_name: {
                required: true,
            
            }, 
        
            description: {
                required: true,
            
            },
            
            
            
                        
        }
    });
});
    </script>
    @endsection