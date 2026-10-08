@extends('admin.layout.app')
@section('content')
<style>
    .img-fluid {
    max-width: 100%;
    height: 160px !important;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3>Profil Details </h3>
            </div>
            <div class="wrapper wrapper-content">
                <div class="row animated fadeInRight">
                    <div class="col-md-4">
                        <div class="ibox">
                            <div class="ibox-title">
                                <h5>Profile Detail</h5>
                            </div>
                            <div class="ibox-content  border-left-right">
                                <img alt="image" class="img-fluid circle-border" src=" {{$admin->image?url($admin->image): asset('admin/profileimage.jpeg')}}" width="160"
                                    height="160">
                            </div>
                            <div class="ibox-content profile-content">
                                <h4>Name : <strong>{{$admin?$admin->name:$admin->name}}</strong></h4>
                                <h4>Mobile No. : <strong>{{$admin?$admin->mobile_no:$admin->mobile_no??'-'}}</strong>
                                </h4>
                                <h4>Email : <strong>{{$admin?$admin->email:$admin->email??'-'}}</strong></h4>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="ibox ">
                            <div class="ibox-title">
                                <h5>Edit Profile Details</h5>
                                <div class="ibox-tools">
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="ibox-content">
                                <div class=" row">
                                    <div class=" col-12">
                                        <form action="{{route('profile.update')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="form-group  row"><label class="col-sm-4 col-form-label">Profile
                                                    image</label>
                                                <div class="col-sm-7"><input type="file" 
                                                        name="profile_image" class="form-control">
                                                    @error('profile_image')
                                                    <p class="text-danger" role="alert">
                                                        <strong id="error">{{ $message }}</strong>
                                                    </p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group  row"><label
                                                    class="col-sm-4 col-form-label">Name</label>
                                                <div class="col-sm-7"><input type="text" value="{{$admin->name}}"
                                                        name="name" class="form-control" placeholder="Enter your name">
                                                    @error('name')
                                                    <p class="text-danger" role="alert">
                                                        <strong id="error">{{ $message }}</strong>
                                                    </p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group  row"><label class="col-sm-4 col-form-label">Mobile
                                                    No.</label>
                                                <div class="col-sm-7"><input type="text" minlength="10" maxlength="10"
                                                        value="{{$admin->mobile_no}}" name="mobile_no"
                                                        class="form-control" placeholder="Enter your mobile no">
                                                    @error('mobile_no')
                                                    <p class="text-danger" role="alert">
                                                        <strong id="error">{{ $message }}</strong>
                                                    </p>
                                                    @enderror
                                                </div>

                                            </div>
                                            <div class="form-group  row">
                                                <div class="col-sm-11">
                                                    <input type="submit" class=" btn btn-primary float-right"
                                                        value="Update">
                                                </div>
                                            </div>
                                        </form>

                                        <hr>
                                        <form action="{{route('password.update')}}" method="POST">
                                            @csrf
                                            <div class="form-group  row"><label class="col-sm-4 col-form-label">Old
                                                    password
                                                </label>
                                                <div class="col-sm-7"><input type="password" minlength="8"
                                                        value="{{old('old_password')}}" name="old_password"
                                                        class="form-control" placeholder="Enter your old password">
                                                    @error('old_password')
                                                    <p class="text-danger" role="alert">
                                                        <strong id="error">{{ $message }}</strong>
                                                    </p>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="form-group  row"><label class="col-sm-4 col-form-label">New
                                                    password
                                                </label>
                                                <div class="col-sm-7"><input type="password" minlength="8"
                                                        value="{{old('password')}}" name="password"
                                                        class="form-control" placeholder="Enter your new password">
                                                    @error('password')
                                                    <p class="text-danger" role="alert">
                                                        <strong id="error">{{ $message }}</strong>
                                                    </p>
                                                    @enderror
                                                </div>

                                            </div>
                                            <div class="form-group  row"><label class="col-sm-4 col-form-label">Confirm
                                                password
                                            </label>
                                            <div class="col-sm-7"><input type="password" minlength="8"
                                                    value="{{old('password_confirmation')}}" name="password_confirmation"
                                                    class="form-control" placeholder="Enter your confirm password">
                                                @error('password_confirmation')
                                                <p class="text-danger" role="alert">
                                                    <strong id="error">{{ $message }}</strong>
                                                </p>
                                                @enderror
                                            </div>

                                        </div>
                                            <div class="form-group  row">
                                                <div class="col-sm-11">
                                                    <input type="submit" class=" btn btn-primary float-right"
                                                        value="Update">
                                                </div>
                                            </div>
                                        </form>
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
