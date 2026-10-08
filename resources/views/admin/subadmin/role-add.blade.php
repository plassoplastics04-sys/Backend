@extends('admin.layout.app')
@section('content')
<style>
    input[type="checkbox"][readonly] {
        pointer-events: none;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="ibox">
            <div class="ibox-title">
                <h3> <a href="{{route('role')}}">Role</a> / Permission</h3>
            </div>
            <div class="ibox-content  border-left-right">
                <div class=" row ml-4">
                    <form action="{{route('role.permission.add')}}" method="post" id="addForm">
                        @csrf
                        <div class="row">
                            @if ($errors->any())
                            <div class="alert alert-danger col-12">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <!-- select -->
                                <div class="form-group">
                                   <h4> <label>Select Role</label></h4>
                                    <select class="form-control" name="role">
                                        <option value="">Select Role</option>
                                        @foreach($role as $role)

                                        <option value="{{$role->id}}" class="text-capitalize">
                                            {{ ucfirst(str_replace('_',' ',$role->role_name)) }}</option>

                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class=" col-sm-2 mt-4">
                                {{-- <div class="form-group  ml-5 allcheck">
                                    <input type="checkbox" id="checkAll" class="form-check-input">
                                    <b><label class="form-check-label" for="exampleCheck1">Check All</label></b>
                                </div> --}}
                            </div>
                        </div>
                        <div class="row">                           
                            @foreach($module as $key => $module)
                            <div class="col-sm-4">
                                <div class="form-group">
                                   <h4> <label>{{ ucfirst(str_replace('_',' ',$module->name)) }}</label></h4>
                                    {{-- @foreach($access as $key => $value) --}}
                                        <div class="form-check">
                                            <input type="checkbox" name="access[{{$module->id}}][1]"
                                                class="form-check-input" {{$module->name=="dashboard" ?'checked':''}} {{$module->name=="dashboard" ?'readonly':''}} }} />
                                            <label class="form-check-label" for="exampleCheck1">View</label>
                                        </div>
                                   
                                        @if( $module->name=='user_management' ||$module->name=='notification_management'    || $module->name=='product_management' || $module->name=='banner_management' || $module->name=='advertisement_management' || $module->name=='master_data' || $module->name=='FAQ' || $module->name=='subadmin_management' || $module->name=='role_management')
                                        <div class="form-check">
                                            <input type="checkbox" name="access[{{$module->id}}][2]"
                                                class="form-check-input" {{$module->name=="dashboard" ?'checked':''}} {{$module->name=="dashboard" ?'readonly':''}} }} />
                                            <label class="form-check-label" for="exampleCheck1">Create</label>
                                        </div>
                                    @endif
                                    @if($module->name=='user_management' || $module->name=='order_management' ||$module->name=='product_management' || $module->name=='payment_management' || $module->name=='account_request' || $module->name=='user_management' || $module->name=='CMS' || $module->name=='query' || $module->name=='help_&_support')
                                        <div class="form-check">
                                            <input type="checkbox" name="access[{{$module->id}}][3]"
                                                class="form-check-input" {{$module->name=="dashboard" ?'checked':''}} {{$module->name=="dashboard" ?'readonly':''}} }} />
                                            <label class="form-check-label" for="exampleCheck1">Edit</label>
                                        </div> 
                                    @endif
                                    @if($module->name=='master_data' || $module->name=='banner_management' || $module->name=='advertisement_management')
                                        <div class="form-check">
                                            <input type="checkbox" name="access[{{$module->id}}][4]"
                                                class="form-check-input" {{$module->name=="dashboard" ?'checked':''}} {{$module->name=="dashboard" ?'readonly':''}} }} />
                                            <label class="form-check-label" for="exampleCheck1">Delete</label>
                                        </div> 
                                    @endif

                                    {{-- @endforeach --}}
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <input type="submit" class=" btn btn-primary float-right">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    $("#checkAll").click(function () {
        $('input:checkbox').not(this).prop('checked', this.checked);
    });

$(document).ready(function () {           

$('#addForm').validate({ // initialize the plugin
    rules: {
        role: {
            required: true,
        
        },
       
                          
    }
});

});
    
</script>
@endsection
