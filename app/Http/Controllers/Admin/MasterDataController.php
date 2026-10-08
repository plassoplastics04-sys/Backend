<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Application;
use App\Model\ApplicationLog;
use App\Model\QuantityUnit;
use App\Model\QuantityUnitLog;
use App\Model\ScrapRate;
use App\Model\ScrapRateLog;
use App\Model\ScrapType;
use App\Model\ScrapForm;
use App\Model\Scrap;
use App\Model\ScrapTypeColor;
use App\Model\ScrapTypeImage;
use App\Model\ScrapTypeLog;
use App\ScrapFormLog;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class MasterDataController extends Controller
{


    public function scrapType(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $scrapType = ScrapType::where(function ($query) use ($search) {
                    $query->where('scrap_type_name', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $scrapType = $scrapType->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $scrapType = $scrapType->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }

                $scrapType = $scrapType->with('scrapTypeImage','log.admin')->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);



                foreach ($scrapType as $key => $item) {

                    $scrapType[$key]->created_on = $item->created_at->format('d M Y');
                    
                }

                $count = ScrapType::count();
                return response()->json(['data' => $scrapType, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        return view('admin.masterdata.scrap-type');
    }

    // Scrap Form

    public function scrapForm(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;
                $scrapForm = ScrapForm::where(function ($query) use ($search) {
                    $query->where('scrap_form_name', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $scrapForm = $scrapForm->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $scrapForm = $scrapForm->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }

                $scrapForm = $scrapForm->with('log.admin')->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);



                foreach ($scrapForm as $key => $item) {

                    $scrapForm[$key]->created_on = $item->created_at->format('d M Y');
                    
                }

                $count = ScrapForm::count();
                return response()->json(['data' => $scrapForm, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }
        return view('admin.masterdata.scrap-form');
    }

    // Add Scrap From

    public function addScrapForm(Request $request)
    {
        
        if ($request->scrap_form_id) {
        
            $valid = $request->validate([
                'scrap_form_name' => 'required|string',
                'description' => 'required|string',
            ]);

            

            $scrap=ScrapForm::where('id', $request->scrap_form_id)->first();
            $log=[
                'scrap_form_id'=>$request->scrap_form_id,
                'admin_id'=>Auth::user()->id,
                'scrap_form_name'=>$scrap->scrap_form_name,
                // 'old_description'=>$scrap->description,
                'action_type'=>2
            ];
            ScrapFormLog::create($log);
            ScrapForm::where('id', $request->scrap_type_id)->update($valid);

            if ($request->hasFile('images')) {
                foreach ($request->images as $image) {
                    $name = time() . $image->getClientOriginalName();
                    $destination_path = "scrap_form";
                    $path = $image->storeAs($destination_path, $name, 'public');
                    // $insert['image'] = Storage::url($path);
                    // $res = ScrapTypeImage::where('scrap_form_id', $request->scrap_type_id)->update($insert);
                }
            }
            return redirect()->route('scrap.form')->with(['message' => 'Scrap Form updated successfully !', 'type' => 'success']);
        } else {

            $valid = $request->validate([
                'scrap_form_name' => 'required|string|unique:scrap_forms',
                'description' => 'required|string',
                // "images"    =>  'required',
            ]);

            
            if ($valid) {
                $scrapId = ScrapForm::create($valid)->id;
                if ($request->hasFile('images')) {
                    foreach ($request->images as $image) {
                        $name = time() . $image->getClientOriginalName();
                        $destination_path = "scrap_type";
                        $path = $image->storeAs($destination_path, $name, 'public');
                        $insert['scrap_type_id'] = $scrapId;
                        $insert['image'] = Storage::url($path);
                        $res = ScrapTypeImage::create($insert);
                    }
                }

                $log=[
                    'scrap_form_id'=>$scrapId,
                    'admin_id'=>Auth::user()->id,
                    'old_scrap_form_name'=>$request->scrap_form_name,
                    'old_description'=>$request->description,
                    'action_type'=>1
                ];
                ScrapFormLog::create($log);
                return redirect()->back()->with(['message' => 'Scrap Form added successfully !', 'type' => 'success']);
            }
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    // Scrap Type
    public function addScrapType(Request $request)
    {
        if ($request->scrap_type_id) {
            $valid = $request->validate([
                'scrap_type_name' => 'required|string',
                'description' => 'required|string',
            ]);

            

            $scrap=ScrapType::where('id', $request->scrap_type_id)->first();
            $log=[
                'scrap_type_id'=>$request->scrap_type_id,
                'admin_id'=>Auth::user()->id,
                'old_scrap_type_name'=>$scrap->scrap_type_name,
                'old_description'=>$scrap->description,
                'action_type'=>2
            ];
            ScrapTypeLog::create($log);
            ScrapType::where('id', $request->scrap_type_id)->update($valid);

            if ($request->hasFile('images')) {
                foreach ($request->images as $image) {
                    $name = time() . $image->getClientOriginalName();
                    $destination_path = "scrap_type";
                    $path = $image->storeAs($destination_path, $name, 'public');
                    $insert['image'] = Storage::url($path);
                    $res = ScrapTypeImage::where('scrap_type_id', $request->scrap_type_id)->update($insert);
                }
            }
            return redirect()->route('scrap.type')->with(['message' => 'Scrap type updated successfully !', 'type' => 'success']);
        } else {
            $valid = $request->validate([
                'scrap_type_name' => 'required|string|unique:scrap_types',
                'description' => 'required|string',
                "images"    =>  'required',
            ]);

            if ($valid) {
                $scrapId = ScrapType::create($valid)->id;
                if ($request->hasFile('images')) {
                    foreach ($request->images as $image) {
                        $name = time() . $image->getClientOriginalName();
                        $destination_path = "scrap_type";
                        $path = $image->storeAs($destination_path, $name, 'public');
                        $insert['scrap_type_id'] = $scrapId;
                        $insert['image'] = Storage::url($path);
                        $res = ScrapTypeImage::create($insert);
                    }
                }

                $log=[
                    'scrap_type_id'=>$scrapId,
                    'admin_id'=>Auth::user()->id,
                    'old_scrap_type_name'=>$request->scrap_type_name,
                    'old_description'=>$request->description,
                    'action_type'=>1
                ];
                ScrapTypeLog::create($log);
                return redirect()->back()->with(['message' => 'Scrap type added successfully !', 'type' => 'success']);
            }
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }
    
    public function editScrapType($id)
    {
        $scrapType = ScrapType::where('id', $id)->with('scrapTypeImage')->first();
        return view('admin.masterdata.edit-scrap-type', ['scrap' => $scrapType]);
    }
    public function changeStatusScrapType(Request $request)
    {

        $status = $request->status == 1 ? 0 : 1;
        if (ScrapType::where('id', $request->scrap_type_id)->update(['status' => $status])) {
            return response()->json(['message' => 'Scrap type status changed successfully !', 'status' => SUCCESS], SUCCESS);
        }
        return response()->json(['message' => trans('message.tryAgain'), 'status' => FAIL], FAIL);
    }

    function scrapColor()
    {


        return view('admin.masterdata.scrap-color');
    }

    public function getScrapColor(Request $request)
    {
        try {
            $search = $request->search;

            $scrapColor = ScrapTypeColor::where(function ($query) use ($search) {
                $query->where('color_name', 'LIKE', '%' . $search . '%');
            });
            if ($request->from_date) {
                $scrapColor = $scrapColor->whereDate('created_at', '>=', Carbon::parse($request->from_date));
            }
            if ($request->to_date) {
                $scrapColor = $scrapColor->whereDate('created_at', '<=', Carbon::parse($request->to_date));
            }

            $scrapColor = $scrapColor->orderBy('id', 'DESC')->with('scrapType')->paginate(ITEM_PER_PAGE);



            foreach ($scrapColor as $key => $item) {

                $scrapColor[$key]->created_on = $item->created_at->format('d M Y');
            }

            $count = ScrapTypeColor::count();
            return response()->json(['data' => $scrapColor, 'count' => $count], SUCCESS);
        } catch (Exception $ex) {
            return $ex->getMessage();
        }
    }

    public function addScrapColor(Request $request)
    {

        $valid = $request->validate([
            'color_name' => 'required|unique:scrap_type_colors'


        ]);

        if ($valid) {
            ScrapTypeColor::create($valid);
            return redirect()->back()->with(['message' => 'Scrap type color added successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    public function deleteScrapColor(Request $request)
    {

        if (ScrapTypeColor::where('id', $request->scrap_type_color_id)->delete()) {
            return response()->json(['message' => 'Scrap type color deleted successfully !', 'status' => SUCCESS], SUCCESS);
        }
        return response()->json(['message' => trans('message.tryAgain'), 'status' => FAIL], FAIL);
    }


    // public function scrapTypeColor(Request $request)
    // {
    //     $color = ScrapTypeColor::where('scrap_type_id', $request->scrapId)->get();
    //     return $color;
    // }

    public function getQuantityUnit(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;

                $quantityUunit = QuantityUnit::where(function ($query) use ($search) {
                    $query->where('unit_name', 'LIKE', '%' . $search . '%');
                });
                $quantityUunit = $quantityUunit->with('log.admin')->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);
                foreach ($quantityUunit as $key => $item) {

                    $quantityUunit[$key]->created_on = $item->created_at->format('d M Y');
                }
                $count = QuantityUnit::count();
                return response()->json(['data' =>  $quantityUunit, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        return view('admin.masterdata.quantity-unit');
    }

    public function addQuantityUnit(Request $request)
    {
        if ($request->unit_id) {
            
            $exist =  QuantityUnit::where('unit_name', $request->unit_name)->first();
            if ($exist) {
                return redirect()->back()->with(['message' => 'Unit name already exists !', 'type' => 'failed']);
            }
            $unit =  QuantityUnit::where('id', $request->unit_id)->first();

            $log=[
                'quantity_unit_id'=>$request->unit_id,
                'admin_id'=>Auth::user()->id,
                'old_unit_name'=>$unit->unit_name,
                'action_type'=>2
            ];
            QuantityUnitLog::create($log);
            $res = QuantityUnit::where('id', $request->unit_id)->update(['unit_name' => $request->unit_name]);
            if ($res) {
                return redirect()->route('quantity.unit')->with(['message' => 'Unit updated successfully !', 'type' => 'success']);
            }
        } else {
           

            $exist =  QuantityUnit::where('unit_name', $request->unit_name)->first();
            if ($exist) {
                return redirect()->back()->with(['message' => 'Unit name already exists !', 'type' => 'failed']);
            }
           
            $valid = [
                'unit_name' => $request->unit_name
            ];
            if ($valid) {

                
                $res =  QuantityUnit::create($valid)->id;
                $log=[
                    'quantity_unit_id'=>$res,
                    'admin_id'=>Auth::user()->id,
                    'old_unit_name'=>$request->unit_name,
                    'action_type'=>1
                ];
                QuantityUnitLog::create($log);


                if ($res) {
                    return redirect()->back()->with(['message' => 'Unit added successfully !', 'type' => 'success']);
                }
            }
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    public function deleteQuantityUnit(Request $request)
    {

        if (QuantityUnit::where('id', $request->quantity_unit_id)->delete()) {
            return response()->json(['message' => 'Quantity unit deleted successfully !', 'status' => SUCCESS], SUCCESS);
        }
        return response()->json(['message' => trans('message.tryAgain'), 'status' => FAIL], FAIL);
    }



    public function getScrapRate(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;

                $scrapRate = ScrapRate::where(function ($query) use ($search) {
                    $query->where('application', 'LIKE', '%' . $search . '%');
                });
                if ($request->from_date) {
                    $scrapRate = $scrapRate->whereDate('created_at', '>=', Carbon::parse($request->from_date));
                }
                if ($request->to_date) {
                    $scrapRate = $scrapRate->whereDate('created_at', '<=', Carbon::parse($request->to_date));
                }

                $scrapRate = $scrapRate->orderBy('id', 'DESC')->with('scrapType', 'unit','log.admin','log.scrapType','log.unit')->paginate(ITEM_PER_PAGE);



                foreach ($scrapRate as $key => $item) {

                    $scrapRate[$key]->created_on = $item->created_at->format('d M Y');
                }

                $count = ScrapRate::count();
                return response()->json(['data' => $scrapRate, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        $scrapType = ScrapType::get();
        $quantityUunit = QuantityUnit::get();
        return view('admin.masterdata.scrap-rate', ['scrapType' => $scrapType, 'units' => $quantityUunit]);
    }

    public function addUpdateScrapRate(Request $request)
    {

        $valid = $request->validate([
            'scrap_type_id' => 'required',
            'application' => 'required',
            'plasso_rate' => 'required',
            'international_rate' => 'required',
            'unit' => 'required'
        ]);

        if ($request->scrap_rate_id) {
            $scrapRate=ScrapRate::where('id', $request->scrap_rate_id)->first();
            
            $log=[
                'scrap_rate_id'=>$request->scrap_rate_id,
                'admin_id'=>Auth::user()->id,
                'old_unit_id'=>$scrapRate->unit,
                'old_scrap_type_id'=>$scrapRate->scrap_type_id,
                'old_application'=>$scrapRate->application,
                'old_plasso_rate'=>$scrapRate->plasso_rate,
                'old_international_rate'=>$scrapRate->international_rate,
                'action_type'=>2
            ];
            ScrapRateLog::create($log);
            $res = ScrapRate::where('id', $request->scrap_rate_id)->update($valid);
            if ($res) {
                return redirect()->back()->with(['message' => 'Scrap rate updated successfully !', 'type' => 'success']);
            }
            return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
        }

        $res = ScrapRate::create($valid)->id;
        if ($res) {
            $log=[
                'scrap_rate_id'=>$res,
                'admin_id'=>Auth::user()->id,
                'old_unit_id'=>$request->unit,
                'old_scrap_type_id'=>$request->scrap_type_id,
                'old_application'=>$request->application,
                'old_plasso_rate'=>$request->plasso_rate,
                'old_international_rate'=>$request->international_rate,
                'action_type'=>1
            ];
            ScrapRateLog::create($log);
            return redirect()->back()->with(['message' => 'Scrap rate added successfully !', 'type' => 'success']);
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }



    public function getApplication(Request $request)
    {
        if ($request->ajax()) {
            try {
                $search = $request->search;

                $applications = Application::where(function ($query) use ($search) {
                    $query->where('application_name', 'LIKE', '%' . $search . '%');
                });
                $applications = $applications->with('log.admin')->orderBy('id', 'DESC')->paginate(ITEM_PER_PAGE);
                foreach ($applications as $key => $item) {

                    $applications[$key]->created_on = $item->created_at->format('d M Y');
                }
                $count = Application::count();
                return response()->json(['data' =>  $applications, 'count' => $count], SUCCESS);
            } catch (Exception $ex) {
                return $ex->getMessage();
            }
        }

        return view('admin.masterdata.application');
    }

    public function addApplication(Request $request)
    {
        if ($request->application_id) {
            $exist =  Application::where('application_name', $request->application_name)->first();
            if ($exist) {
                return redirect()->back()->with(['message' => 'Application name already exists !', 'type' => 'failed']);
            }
            $app =  Application::where('id', $request->application_id)->first();
            $log=[
                'application_id'=>$request->application_id,
                'admin_id'=>Auth::user()->id,
                'old_application_name'=>$app->application_name,
                'action_type'=>2
            ];
            ApplicationLog::create($log);

            $res = Application::where('id', $request->application_id)->update(['application_name' => $request->application_name]);
            if ($res) {
                return redirect()->route('application.list')->with(['message' => 'Application updated successfully !', 'type' => 'success']);
            }
        } else {

            $exist =  Application::where('application_name', $request->application_name)->first();
            if ($exist) {
                return redirect()->back()->with(['message' => 'Application name already exists !', 'type' => 'failed']);
            }
            $valid = [
                'application_name' => $request->application_name
            ];
            if ($valid) {
                $res =  Application::create($valid)->id;
                $log=[
                    'application_id'=>$res,
                    'admin_id'=>Auth::user()->id,
                    'old_application_name'=>$request->application_name,
                    'action_type'=>1
                ];
                ApplicationLog::create($log);

                if ($res) {
                    return redirect()->back()->with(['message' => 'Application added successfully !', 'type' => 'success']);
                }
            }
        }
        return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
    }

    public function deleteApplication(Request $request)
    {

        if (Application::where('id', $request->application_id)->delete()) {
            return response()->json(['message' => 'Application deleted successfully !', 'status' => SUCCESS], SUCCESS);
        }
        return response()->json(['message' => trans('message.tryAgain'), 'status' => FAIL], FAIL);
    }
}
