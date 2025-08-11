<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Exception;
use App\Helpers\MessageHelper;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Http\Requests\Admin\User\CreateUserRequest;


class ManageUsersController extends Controller
{


    private $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function index()
    {

        $users = $this->model::paginate(getPaginate(20));

        return view('admin.users.index', compact('users'));
    }


    public function edit($id)
    {

        $user = $this->model::findOrFail($id);
        $roles = Role::all();

        return view('admin.users.edit', compact('user', 'roles'));
    }


    public function update(UpdateUserRequest $request, $id)
    {

        try {
            $user = $this->model::findOrFail($id);
            $user->full_name = $request->full_name;
            $user->email = $request->email;
            $user->save();

            $this->updateUserRole($request->role, $user->id);

            return back()->withNotify(MessageHelper::notify('success', 'User profile has been updated successfully'));
        } catch (Exception $e) {

            return back()->withNotify(MessageHelper::notify('error'));
        }
    }


    public function remove($id)
    {

        $user = $this->model::findOrFail($id);

        $user->delete();

        return back()->withNotify(MessageHelper::notify('success', 'User has been deleted successfully'));
    }


    private function updateUserRole($roleId, $userId)
    {


        $checkRole = $this->model::where("id", $userId)
            ->with("roles")
            ->first();

        if (!empty($checkRole->roles->first()->id)) {
            $role = Sentinel::findRoleById($checkRole->roles->first()->id);
            $role->users()->detach($userId);
        }

        $role = Sentinel::findRoleById($roleId);
        $role->users()->attach($userId);
    }

    public function create()
    {

        return view('admin.users.create');
    }

    public function store(CreateUserRequest $request)
    {

        try {
            $password = temporaryPassword();
            $user = new $this->model;
            $user->full_name = $request->full_name;
            $user->email = $request->email;
            $user->password = Hash::make($password);
            $user->temporary_password = true;
            $user->status = $this->model::ACTIVE;
            $user->save();
            $role = Sentinel::findRoleByName($request->role);
            $role->users()->attach($user->id);


            $activation = activation($user);

            notify($user, 'Create_User_Admin_al' . app()->getLocale(), [
                'temporaryPassword' => $password,
                'name' => $user->full_name,
                'email' => $user->email,
                'url' => route('auth.login'),
                'companyEmail' => 'info@bob.al',
            ], ['email']);

            return redirect()->route('admin.users.all')->withNotify(MessageHelper::notify('success', 'User has been created successfully'));
        } catch (Exception $e) {

            return back()->withNotify(MessageHelper::notify('error'));
        }
    }
}
