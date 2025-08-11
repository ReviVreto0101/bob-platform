<?php

namespace App\Http\Controllers\Business;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use App\Models\Business;
use Exception;
use Illuminate\Http\Request;

class BusinessController extends Controller
{

    public function update(Request $request)
    {

        try {

            $business = Business::find($request->id);
            $business->name = $request->name;
            $business->email = $request->email;
            $business->phone = $request->phone;
            $business->location = $request->location;

            $business->save();
            return redirect()->back()->withNotify(MessageHelper::notify('success', 'Business has been updated successfully'));
        } catch (Exception $e) {
            return redirect()->back()->withNotify(MessageHelper::notify('erorr'));
        }
    }
}
