<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Faq\FaqRequest;
use App\Models\Faq;
use Exception;
use Illuminate\Http\Request;

class FaqController extends Controller
{


    public function index()
    {

        $faqs = Faq::all();

        return view('admin.faqs.index', compact('faqs'));
    }

    public function update(FaqRequest $request, $id)
    {

        try {

            $faq = Faq::find($id);
            $faq->question = $request->question;
            $faq->answer = $request->answer;
            $faq->save();

            return redirect()->back()->withNotify(MessageHelper::notify('success', 'Faq has been updated successfully'));
        } catch (Exception $e) {

            return redirect()->back()->withNotify(MessageHelper::notify('error'));
        }
    }

    public function destroy($id)
    {

        try {
            $faq = Faq::find($id);
            $faq->delete();
            return redirect()->back()->withNotify(MessageHelper::notify('success', 'Faq has been deleted successfully'));
        } catch (Exception $e) {

            return redirect()->back()->withNotify(MessageHelper::notify('error'));
        }
    }

    public function create(Request $request)
    {

        $new = new Faq();
        $new->question = $request->question;
        $new->answer = $request->answer;
        $new->save();

        return redirect()->back()->withNotify(MessageHelper::notify('success', 'Faq has been created successfully'));
    }
}
