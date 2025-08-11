<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Business\CreateRequest;
use App\Models\Business;
use Illuminate\Http\Request;
use App\Models\User;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class ManageBusinessController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    private $model;

    public function __construct(Business $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        $businesses = $this->model::paginate(getPaginate(20));


        return view('admin.businesses.index', compact('businesses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $users = User::whereHas('roles', function ($query) {
            $query->where('name', 'business');
        })->get();
        return view('admin.businesses.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateRequest $request)
    {
        try {

            $newBusiness = new $this->model;
            $newBusiness->name = $request->business_name;
            $newBusiness->email = $request->email;
            $newBusiness->phone = $request->phone;
            $newBusiness->location = $request->location;
            $newBusiness->status = $request->status;

            $newBusiness->save();

            $user = User::find($request->user_id);
            $user->businesses()->attach($newBusiness->id);
        } catch (\Exception $e) {

            return redirect()->back()->withNotify(MessageHelper::notify('error'));
        }

        return redirect()->route('admin.businesses.all')->withNotify(MessageHelper::notify('success', 'Business created successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $business = $this->model::findOrFail($id);

        $users = User::whereHas('roles', function ($query) {
            $query->where('name', 'business');
        })->get();

        return view('admin.businesses.edit', compact('business', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {

            $business = $this->model::find($id);
            $business->name = $request->business_name;
            $business->email = $request->email;
            $business->phone = $request->phone;
            $business->location = $request->location;
            $business->status = $request->status;

            $business->save();
        } catch (\Exception $e) {

            return redirect()->back()->withNotify(MessageHelper::notify('error'));
        }

        return redirect()->back()->withNotify(MessageHelper::notify('success', 'Business updated successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
        $business = $this->model::find($id)->delete();

        return redirect()->back()->withNotify(MessageHelper::notify('success', 'Business deleted successfully'));
    }
}
