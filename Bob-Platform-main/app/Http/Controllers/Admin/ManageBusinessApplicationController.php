<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;
use App\Models\BusinessApplication;
use App\Models\User;
use Cartalyst\Sentinel\Laravel\Facades\Activation;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ManageBusinessApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    private $model;

    public function __construct(BusinessApplication $model)
    {
        $this->model = $model;
    }

    public function index()
    {

        $applications = $this->model::where('status', '!=', $this->model::ACCEPTED)->paginate(getPaginate(20));


        return view('admin.applications.index', compact('applications'));
    }


    public function edit(string $id)
    {
        $application = $this->model::findOrFail($id);
        return view('admin.applications.edit', compact('application'));
    }



    public function update(Request $request, $id)
    {

        $application = $this->model::findOrFail($id);


        DB::beginTransaction();

        try {

            $application->status = $request->status;
            $application->save();

            if ($application->status == $this->model::ACCEPTED) {
                $business = new Business();
                $business->name = $request->business_name;
                $business->email = $request->business_email;
                $business->phone = $request->phone;
                $business->location = $request->business_location;
                $business->save();

                $password = temporaryPassword();
                $user = new User();
                $user->full_name = $request->full_name;
                $user->email = $request->email;
                $user->password = Hash::make($password);
                $user->status = User::ACTIVE;
                $user->temporary_password = true;
                $user->save();
                $activation = Activation::create($user);

                $role = Sentinel::findRoleByName('Business');
                $role->users()->attach($user->id);


                Activation::complete($user, $activation->code);
                notify($user, 'Accept_Bussiness_Aplication_' . app()->getLocale(), [
                    'temporaryPassword' => $password,
                    'name' => $user->full_name,
                    'email' => $user->email,
                    'business_name' => $business->name,
                    'business_email' => $business->email,
                    'url' => route('auth.login'),
                    'companyEmail' => 'info@bob.al',
                ], ['email']);
            }



            DB::commit();

            return redirect()->route('admin.applications.all')->withNotify(MessageHelper::notify('success', 'Application updated successfully'));
        } catch (\Exception $e) {

            dd($e);

            DB::rollBack();


            $application->status = $application->getOriginal('status');
            $application->save();

            return redirect()->back()->withNotify(MessageHelper::notify('error'));
        }
    }



    public function remove($id)
    {

        $service = BusinessApplication::findOrFail($id);
        $service->delete();

        return back()->withNotify(MessageHelper::notify('success', 'Application deleted successfully.'));;
    }
}
