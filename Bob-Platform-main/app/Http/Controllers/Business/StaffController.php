<?php

namespace App\Http\Controllers\Business;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use App\Models\Beach;
use App\Models\Business;
use App\Models\User;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Services\Business\PermissionsService;

class StaffController extends Controller
{

    private $permissionService;

    public function __construct(PermissionsService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    public function addUser()
    {
        $modules = $this->permissionService->getPermissions();
        $roles = businessRoles();
        $businesId = getBusinessId();
        $beach = getBusinessBeaches();

        return view('business.staff.add', compact('beach', 'businesId', 'roles', 'modules'));
    }

    public function store(Request $request)
    {
       
        try {
            $password = temporaryPassword();
            $user = new User();
            $user->full_name = $request->full_name;
            $user->email = $request->email;
            $user->password = Hash::make($password);
            $user->temporary_password = true;
            $user->status = User::ACTIVE;
            $user->phone = $request->phone;
            $user->save();
            $role = Sentinel::findRoleByName('business');
            $role->users()->attach($user->id);
            $activation = activation($user);
            $business = Business::findOrFail($request->business_id);
            $this->permissionService->getPermissions();
            $permissions =  $this->permissionService->storePermissions($request);

            $businessUsers = $business->users()->attach($user->id, [
                'beach_id' => $request->beach_id,
                'image' => null,
                'permissions' => json_encode($permissions),
                'role' => $request->role,

            ]);

            $businessWithSpecificUser = Business::with(['users' => function ($query) use ($user) {
                $query->where('user_id', $user->id);
            }])->find($business->id);

            notify($user, 'Create_Bussiness_Staff_' . app()->getLocale(), [
                'temporaryPassword' => $password,
                'name' => $user->full_name,
                'email' => $user->email,
                'role' => $business->users->first()->pivot->role,
                'beach' => $businessWithSpecificUser->users->first()->beaches->first()->name,
                'url' => route('auth.login'),
                'companyEmail' => 'info@bob.al',
            ], ['email']);

            return redirect()->route('business.staff')->withNotify(MessageHelper::notify('success', 'New member staff has been created successfully'));
        } catch (Exception $e) {

            return back()->withNotify(MessageHelper::notify('error'));
        }
    }

    public function edit($userId)
    {

        $modules = $this->permissionService->getPermissions();
        $roles = businessRoles();
        $businesId = getBusinessId();
        $beach = getBusinessBeaches();
        $user = User::find($userId);

        return view('business.staff.edit', compact('businesId', 'user', 'beach', 'roles', 'modules'));
    }


    public function update(Request $request, $userId)
    {

        try {

            $user = User::find($userId);
            $user->full_name = $request->full_name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->save();
            $this->permissionService->getPermissions();
            $permissions =  $this->permissionService->updateUserPermissions($request);
            $business = Business::findOrFail($request->business_id);

            $business->users()->updateExistingPivot($user->id, [
                'beach_id' => $request->beach_id,
                'image' => null,
                'position' => $request->position,
                'permissions' => json_encode($permissions),
                'role' => $request->role,
            ]);

            return redirect()->back()->withNotify(MessageHelper::notify('success', 'Member staff has been updated successfully'));
        } catch (Exception $e) {
            return back()->withNotify(MessageHelper::notify('error'));
        }
    }

    public function remove($userId)
    {
        $user = User::find($userId);
        $user->delete();
        return redirect()->route('business.staff')->withNotify(MessageHelper::notify('success', 'Member staff has been deleted successfully'));
    }
}
