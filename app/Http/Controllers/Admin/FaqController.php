<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Model\Faq;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {


            $search = $request->search;
            $faq = Faq::where('user_type', $request->user_type)
                ->where(function ($query) use ($search) {
                    $query->where('question', 'LIKE', '%' . $search . '%');
                })->paginate(ITEM_PER_PAGE);
            $count = Faq::count();
            return response()->json(['data' => $faq, 'count' => $count], SUCCESS);
        }
        return view('admin.faq.index');
    }

    public function addFaq(Request $request)
    {
        $user_type = $request->user_type;
        $valid = $request->validate([
            'user_type' => 'required',
            'question' => [
                'required', Rule::unique('faqs')->where(function ($query) use ($user_type) {
                    $query->where('user_type', '=', $user_type);
                })
            ],
            'answer' => 'required|string'
        ]);
        try {
            if ($valid) {
                $res = Faq::create($valid);
                if ($res) {
                    return redirect()->back()->with(['message' => 'Faq added successfully !', 'type' => 'success']);
                }
                return redirect()->back()->with(['message' => trans('message.tryAgain'), 'type' => 'failed']);
            }
        } catch (Exception $ex) {
            return res_exception($ex->getMessage());
        }
    }
}
