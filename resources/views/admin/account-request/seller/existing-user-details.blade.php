@extends('admin.layout.app')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="ibox ">
            <div class="ibox-title">
                <h3> <a href="{{route('account.request.seller.existing')}}"> Seller Edit Profile Request</a> / Edit profile request details</h3>
            </div>
            <div class="wrapper wrapper-content">
                <div class="row animated fadeInRight">
                    <div class="col-md-6">
                        <div class="ibox">
                            <div class="ibox-title">
                                <h5>Existing Profile Detail</h5>
                            </div>
                            <div class="ibox-content border-left-right">
                                <img alt="image" class="img-fluid circle-border" src=" {{$seller->seller->image}}"
                                    width="150" height="250">
                            </div>
                            
                            <div class="ibox-content profile-content">
                                <h4>Name : <strong>{{$seller->seller->name}}</strong></h4>
                                <h4>Mobile No. : <strong>{{$seller->seller->mobile_no}}</strong></h4>
                                <h4>Email : <strong>{{$seller->seller->email}}</strong></h4>
                                <h4>Company Name : <strong>{{$seller->seller->company_name}}</strong></h4>
                                <h4>GST No. <strong>{{$seller->seller->gst_no??''}}</strong></h4>
                                <!-- <h4>PAN No. <strong>{{$seller->seller->pan_no??''}}</strong></h4> -->
                                <h4><i class="fa fa-map-marker mr-1"></i>{{$seller->seller->address}}</h4>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="ibox ">
                            <div class="ibox-title">
                                <h5>Edit request details</h5>
                                <div class="ibox-tools">
                                    <a class="collapse-link">
                                        <i class="fa fa-chevron-up"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="ibox-content">
                                <div class="ibox-content profile-content">
                                    <img alt="image" class="img-fluid circle-border" src="{{ $seller->image?url($seller->image):''}}"
                                        width="150" height="250">
                                    <h4>Name : <strong>{{$seller->name}}</strong></h4>
                                    <h4>Mobile No. : <strong>{{$seller->mobile_no}}</strong></h4>
                                    <h4>Email : <strong>{{$seller->email}}</strong></h4>
                                    <h4>Company Name : <strong>{{$seller->company_name}}</strong></h4>
                                    <h4>GST No. <strong>{{$seller->gst_no??''}}</strong></h4>
                                    <!-- <h4>PAN No. <strong>{{$seller->pan_no??''}}</strong></h4> -->
                                    

                                    <hr>  
                                    @if($seller->action_taken_by)
                                    <h4>Action Taken By :  <strong>{{$seller->actionTakenBy->name}}</strong></h4>
                                    @endif                                 
                                    @if($seller->accepted_at)
                                    <h4>Accepted At :  <strong>{{$seller->accepted_at}}</strong></h4>
                                    @endif
                                    @if($seller->rejected_at)
                                    <h4>Rejected At :  <strong>{{$seller->rejected_at}}</strong></h4>
                                    @endif
                                    @if($seller->reason)
                                    <h4>Reason :  <strong>{{$seller->reason}}</strong></h4>
                                    @endif
                                    @if($seller->status=="{{INACTIVE}}")
                                    <div class=" row">
                                        <div class=" col-2">
                                           
                                               
                                                   <button class=" btn btn-danger" data-toggle="modal" data-target="#myModal">Reject </button>
                                            
                                        </div>
                                        <div class=" col-2">                                           
                                               
                                                <button class=" btn btn-primary" data-toggle="modal" data-target="#myModal1">Approve </button>

                                                
                                        </div>
                                    </div>
                                    @endif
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
                <h5 class="modal-title" id="exampleModalLabel">Add Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('account.request.verify')}}" method="post">
                 <div class="modal-body">
                    @csrf
                    <input type="hidden" name="reject" value="{{REJECTED}}">
                    <input type="hidden" name="user_type" value="{{SELLER}}">
                    <input type="hidden" name="id" value="{{$id}}">

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input type="text" value="{{old('reason')}}" name="reason" placeholder="Enter reason"
                                class="form-control" required>
                        </div>
                        @error('reason')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror                      

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{route('account.request.verify')}}" method="post">
                 <div class="modal-body">
                    @csrf
                    <input type="hidden" name="accept" value="{{ACTIVE}}">
                    <input type="hidden" name="user_type" value="{{SELLER}}">
                    <input type="hidden" name="id" value="{{$id}}">

                    <div class="form-group row">
                        <div class="col-sm-12">
                            <input type="text" value="{{old('reason')}}" name="reason" placeholder="Enter reason"
                                class="form-control" required>
                        </div>
                        @error('reason')
                        <p class="text-danger" role="alert">
                            <strong id="error">{{ $message }}</strong>
                        </p>
                        @enderror                      

                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection