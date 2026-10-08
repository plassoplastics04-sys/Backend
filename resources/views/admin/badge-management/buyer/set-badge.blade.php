@extends('admin.layout.app')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3><a href="{{route('buyer.badge')}}"> Buyer Alloted Badge </a>/ Allot Badge </h3>
            </div>
            <div class="ibox">
                <div class="ibox-content">
                    <form method="post" action="{{route('buyer.badge.allote.save')}}">
                        @csrf
                        <div class=" ml-4">
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Buyer</label>

                                <div class="col-sm-6">
                                    <select data-placeholder="Choose a buyer..." class="chosen-select" name="user_id"
                                        tabindex="2">
                                        <option value="">Select buyer</option>
                                        @foreach($buyer as $key => $value)
                                        <option value="{{$value->id}}">{{$value->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('buyer_id')
                                        <p class="text-danger" role="alert">
                                            <strong id="error">{{ $message }}</strong>
                                        </p>
                                    @enderror                                   
                                </div>
                            </div>                 
                        </div>
                       
                        <div class=" ml-4">
                            <div class="form-group  row"><label class="col-sm-3 col-form-label">Badge</label>

                                <div class="col-sm-6">
                                    <select data-placeholder="Choose a buyer badge..." class="chosen-select" name="buyer_badge_id"
                                        tabindex="2">
                                        <option value="">Select buyer badge </option>
                                        @foreach($buyerBadge as $key => $badge)
                                        <option value="{{$badge->id}}">{{$badge->badge_name}}</option>
                                        @endforeach
                                    </select>
                                    @error('buyer_badge_id')
                                        <p class="text-danger" role="alert">
                                            <strong id="error">{{ $message }}</strong>
                                        </p>
                                    @enderror                                   
                                </div>
                            </div>                 
                        </div>
                        <div class="form-group  row">
                                <div class="col-sm-9">
                                    <input type="submit" class=" btn btn-primary float-right" value="save">
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


