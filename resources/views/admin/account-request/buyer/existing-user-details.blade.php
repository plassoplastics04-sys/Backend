@extends('admin.layout.app')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="ibox ">
            <div class="ibox-title">
                <h3> <a href="{{route('account.request.buyer.existing')}}"> Buyer Edit Profile Request</a> / Edit profile request details</h3>

            </div>
            <div class="wrapper wrapper-content">
                <div class="row animated fadeInRight">
                    <div class="col-md-6">
                        <div class="ibox">
                            <div class="ibox-title">
                                <h5>Existing Profile Detail</h5>
                            </div>
                           
                            <div class="ibox-content border-left-right">
                                <img alt="image" class="img-fluid circle-border" src=" {{$buyer->user->image?url($buyer->user->image):''}}"
                                    width="150" height="250">
                            </div>
                            <div class="ibox-content profile-content">
                                <h4>Name : <strong>{{$buyer->user->name}}</strong></h4>
                                <h4>Mobile No. : <strong>{{$buyer->user->mobile_no}}</strong></h4>
                                <h4>Email : <strong>{{$buyer->user->email}}</strong></h4>
                                <h4>Company Name : <strong>{{$buyer->user->company_name}}</strong></h4>
                                <h4>GST No. <strong>{{$buyer->user->gst_no}}</strong></h4>
                                <!-- <h4>PAN No. <strong>{{$buyer->user->pan_no}}</strong></h4> -->
                                <h4><i class="fa fa-map-marker mr-1"></i>{{$buyer->user->address}}</h4>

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
                                    <img alt="image" class="img-fluid circle-border" src="{{$buyer->image?url($buyer->image):''}}"
                                        width="150" height="250">
                                    <h4>Name : <strong>{{$buyer->name}}</strong></h4>
                                    <h4>Mobile No. : <strong>{{$buyer->mobile_no}}</strong></h4>
                                    <h4>Email : <strong>{{$buyer->email}}</strong></h4>
                                    <h4>Company Name : <strong>{{$buyer->company_name}}</strong></h4>
                                    <h4>GST No. <strong>{{$buyer->gst_no}}</strong></h4>
                                    <!-- <h4>PAN No. <strong>{{$buyer->pan_no}}</strong></h4> -->

                                    <hr>
                                    @if($buyer->action_taken_by)
                                    <h4>Action Taken By :  <strong>{{$buyer->actionTakenBy->name}}</strong></h4>
                                    @endif                                 
                                    @if($buyer->accepted_at)
                                    <h4>Approved At :  <strong>{{$buyer->accepted_at}}</strong></h4>
                                    @endif
                                    @if($buyer->rejected_at)
                                    <h4>Rejected At :  <strong>{{$buyer->rejected_at}}</strong></h4>
                                    @endif
                                    @if($buyer->reason)
                                    <h4>Reason :  <strong>{{$buyer->reason}}</strong></h4>

                                    @endif
                                    @if($buyer->status=="{{INACTIVE}}")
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
                    <input type="hidden" name="user_type" value="{{BUYER}}">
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
                    <input type="hidden" name="user_type" value="{{BUYER}}">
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
