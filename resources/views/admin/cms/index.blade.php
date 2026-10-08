@extends('admin.layout.app')
@section('style')
<link href="{{asset('admin/css/plugins/summernote/summernote-bs4.css')}}" rel="stylesheet">
@endsection
@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>CMS </h3>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="tabs-container">
                        <ul class="nav nav-tabs">
                            <li><a class="nav-link active" data-toggle="tab" href="#buyer"> Buyer</a></li>
                            <li><a class="nav-link" data-toggle="tab" href="#seller"> Seller</a></li>

                        </ul>
                        <div class="tab-content">
                            <div id="buyer" class="tab-pane active">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="tabs-container">
                                                <ul class="nav nav-tabs">
                                                    <li><a class="nav-link active" data-toggle="tab"
                                                            href="#buyer-about"> About Us</a></li>
                                                    <li><a class="nav-link" data-toggle="tab" href="#buyer-privacy">
                                                            Privacy policy</a></li>
                                                    <li><a class="nav-link" data-toggle="tab" href="#buyer-terms"> Terms
                                                            & condition</a></li>

                                                </ul>
                                                <div class="tab-content">
                                                    <div id="buyer-about" class="tab-pane active">
                                                        <div class="panel-body">                                                            
                                                            <fieldset>
                                                                <form action="{{route('cms.save')}}" method="post" >
                                                                    @csrf
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <input type="hidden" name="user_type"
                                                                                value="{{BUYER}}">
                                                                            <input type="hidden" name="type"
                                                                                value="{{config('constants.CONTENTTYPE.ABOUTUS')}}">
                                                                            <textarea name="content" id="buyerAbout"  cols="30" rows="10"
                                                                                class="summernote"  required>{{$buyerAbout}}</textarea>
                                                                        </div>
                                                                        
                                                                        <p class="text-danger" role="alert">
                                                                            <strong id="babouterror"></strong>
                                                                        </p>
                                                                    </div>
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            
                                                                            <button
                                                                                class=" btn btn-primary float-right" onclick="bAbout()">Save</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </fieldset>

                                                        </div>
                                                    </div>
                                                    <div id="buyer-privacy" class="tab-pane">
                                                        <div class="panel-body">
                                                            <fieldset>
                                                                <form action="{{route('cms.save')}}" method="post" >
                                                                    @csrf
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <input type="hidden" name="user_type"
                                                                                value="{{BUYER}}">
                                                                            <input type="hidden" name="type"
                                                                                value="{{config('constants.CONTENTTYPE.PRIVACYPOLICY')}}">
                                                                            <textarea name="content" cols="30" rows="10" id="buyerPrivacy"
                                                                                class="summernote" required>{{$buyerPrivacy}}</textarea>
                                                                        </div>
                                                                        <p class="text-danger" role="alert">
                                                                            <strong id="bprivacyerror"></strong>
                                                                        </p>
                                                                    </div>
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <button
                                                                                class=" btn btn-primary float-right" onclick="bPrivacy()">Save</button>
                                                                        </div>
                                                                    </div>
                                                                </form>

                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <div id="buyer-terms" class="tab-pane">
                                                        <div class="panel-body">
                                                            <fieldset>
                                                                <form action="{{route('cms.save')}}" method="post" >
                                                                    @csrf
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <input type="hidden" name="user_type"
                                                                                value="{{BUYER}}">
                                                                            <input type="hidden" name="type"
                                                                                value="{{config('constants.CONTENTTYPE.TERMSCONDITION')}}">
                                                                            <textarea name="content" cols="30" rows="10" id="buyerTerms"
                                                                                class="summernote" required>{{$buyerTerms}}</textarea>
                                                                        </div>
                                                                        <p class="text-danger" role="alert">
                                                                            <strong id="bTermserror"></strong>
                                                                        </p>
                                                                    </div>
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <button
                                                                                class=" btn btn-primary float-right" onclick="bTerms()">Save</button>
                                                                        </div>
                                                                    </div>
                                                                </form>

                                                            </fieldset>
                                                        </div>
                                                    </div>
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
                                                <ul class="nav nav-tabs">
                                                    <li><a class="nav-link active" data-toggle="tab"
                                                            href="#seller-about"> About Us</a></li>
                                                    <li><a class="nav-link" data-toggle="tab" href="#seller-privacy">
                                                            Privacy policy</a></li>
                                                    <li><a class="nav-link" data-toggle="tab" href="#seller-terms">
                                                            Terms & condition</a></li>

                                                </ul>
                                                <div class="tab-content">
                                                    <div id="seller-about" class="tab-pane active">
                                                        <div class="panel-body">
                                                            <fieldset>
                                                                <form action="{{route('cms.save')}}" method="post">
                                                                    @csrf
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <input type="hidden" name="user_type"
                                                                                value="{{SELLER}}">
                                                                            <input type="hidden" name="type"
                                                                                value="{{config('constants.CONTENTTYPE.ABOUTUS')}}">
                                                                            <textarea name="content" cols="30" rows="10" id="sellerAbout"
                                                                                class="summernote" required>{{$sellerAbout}}</textarea>
                                                                        </div>
                                                                        <p class="text-danger" role="alert">
                                                                            <strong id="sabouterror"></strong>
                                                                        </p>
                                                                    </div>
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <button
                                                                                class=" btn btn-primary float-right" onclick="sAbout()">Save</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </fieldset>

                                                        </div>
                                                    </div>
                                                    <div id="seller-privacy" class="tab-pane">
                                                        <div class="panel-body">
                                                            <fieldset>
                                                                <form action="{{route('cms.save')}}" method="post">
                                                                    @csrf
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <input type="hidden" name="user_type"
                                                                                value="{{SELLER}}">
                                                                            <input type="hidden" name="type"
                                                                                value="{{config('constants.CONTENTTYPE.PRIVACYPOLICY')}}">
                                                                            <textarea name="content" cols="30" rows="10" id="sellerPrivacy"
                                                                                class="summernote" required>{{$sellerPrivacy}}</textarea>
                                                                        </div>
                                                                        <p class="text-danger" role="alert">
                                                                            <strong id="sprivacyerror"></strong>
                                                                        </p>
                                                                    </div>
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <button
                                                                                class=" btn btn-primary float-right" onclick="sPrivacy()">Save</button>
                                                                        </div>
                                                                    </div>
                                                                </form>

                                                            </fieldset>
                                                        </div>
                                                    </div>
                                                    <div id="seller-terms" class="tab-pane">
                                                        <div class="panel-body">
                                                            <fieldset>
                                                                <form action="{{route('cms.save')}}" method="post">
                                                                    @csrf
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <input type="hidden" name="user_type"
                                                                                value="{{SELLER}}">
                                                                            <input type="hidden" name="type"
                                                                                value="{{config('constants.CONTENTTYPE.TERMSCONDITION')}}">
                                                                            <textarea name="content" cols="30" rows="10" id="sellerTerms"
                                                                                class="summernote" required>{{$sellerTerms}}</textarea>
                                                                        </div>
                                                                        <p class="text-danger" role="alert">
                                                                            <strong id="sTermserror"></strong>
                                                                        </p>
                                                                    </div>
                                                                    <div class="form-group row">
                                                                        <div class="col-sm-12">
                                                                            <button
                                                                                class=" btn btn-primary float-right"  onclick="sTerms()">Save</button>
                                                                        </div>
                                                                    </div>
                                                                </form>

                                                            </fieldset>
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
    </div>
</div>
@endsection
@section('script')
<script src="{{asset('admin/js/plugins/summernote/summernote-bs4.js')}}"></script>
<script>
    $(document).ready(function () {

        $('.summernote').summernote({
            height: 150,
            width: 950
        });

    });

    function bAbout()
    {
       var babout= $('#buyerAbout').val();
        if(babout==''  )
        {
            $('#babouterror').text('Please enter buyer aboutUs');
        }
       
    }
    function bPrivacy()
    {
        
       var bprivacy= $('#buyerPrivacy').val();
      
        if(bprivacy=='')
        {
           
            $('#bprivacyerror').text('Please enter Buyer Privacy Policy');
        }
        
       
    }
    function bTerms()
    {
        
       var bTerms= $('#buyerTerms').val();
      
        if(bTerms=='')
        {
           
            $('#bTermserror').text('Please enter Buyer Terms & Condition');
        }
        
       
    }

    function sAbout()
    {
       var babout= $('#sellerAbout').val();
        if(babout==''  )
        {
            $('#sabouterror').text('Please enter Seller AboutUs');
        }
       
    }
    function sPrivacy()
    {
        
       var sprivacy= $('#sellerPrivacy').val();
      
        if(sprivacy=='')
        {
           
            $('#sprivacyerror').text('Please enter Seller Privacy Policy');
        }
        
       
    }
    function sTerms()
    {
        
       var sTerms= $('#sellerTerms').val();
      
        if(sTerms=='')
        {
           
            $('#sTermserror').text('Please enter Seller Terms & Condition');
        }
        
       
    }

    

// $(document).ready(function () {           

//     $('#buyerAbout').validate({ // initialize the plugin
//         rules: {
//             content: {
//                 required: true,
            
//             },                   
//         }
//     });

// });

</script>
@endsection
