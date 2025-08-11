<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Support\Facades\Route;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Http\Request;
use App\Helpers\MessageHelper;

class ManageRoleController extends Controller
{

    private $model;

    public function __construct(Role $model)
    {
        $this->model = $model;
    }

    public function roles()
    {

        $roles = Sentinel::getRoleRepository()->all();
        return view("admin.roles.index", compact("roles"));
    }

    public function create()
    {

        $modules = $this->getPermissions();
        return view("admin.roles.create", compact("modules"));
    }

    public function store(Request $request)
    {
        try {
            $roleData = $request->all();
            $roleBySlug = Sentinel::findRoleBySlug($roleData["slug"]);
            $role = Sentinel::getRoleRepository()
                ->createModel()
                ->create([
                    "name" => ucfirst($roleData["name"]),
                    "slug" => ucfirst($roleData["slug"]),
                ]);

            $modules = $this->getPermissions();
            foreach ($modules as $key => $module) {
                foreach ($module as $index => $permission) {
                    $role->addPermission($permission, false);
                }
            }

            foreach ($roleData as $key => $data) {
                $key = str_replace("_", ".", $key);

                if ($key !== "name" && $key !== "slug") {
                    $role->updatePermission($key);
                }
            }
            $role->save();
        } catch (\Exception $exp) {
            return back()->withNotify(MessageHelper::notify('error'));
        }

        return redirect()->route('admin.roles.all')->withNotify(MessageHelper::notify('success', 'Role has been created successfully'));
    }

    public function edit($id)
    {
        $role = Sentinel::findRoleById($id);
        $modules = $this->getPermissions();
        return view(
            "admin.roles.edit",
            compact("modules", "role")
        );
    }

    public function update(Request $request, $roleId)
    {


        try {
            $roleData = $request->all();
            $role = Sentinel::findRoleById($roleId);


            if (
                $roleData["name"] !== $role->name ||
                $roleData["slug"] !== $role->slug
            ) {
                $role->update([
                    "name" => ucfirst($roleData["name"]),
                    "slug" => ucfirst($roleData["slug"]),
                ]);
            }


            $rolePermissions = $role->permissions ?? [];


            foreach ($rolePermissions as $key => $permission) {
                $formattedKey = str_replace("_", ".", $key);
                if (!array_key_exists($formattedKey, $roleData)) {
                    $role->updatePermission($formattedKey, false, true);
                }
            }


            foreach ($roleData as $key => $data) {
                $formattedKey = str_replace("_", ".", $key);

                if ($formattedKey !== "roleId" && $key !== "name" && $key !== "slug") {
                    if (array_key_exists($formattedKey, $rolePermissions)) {

                        $role->updatePermission($formattedKey);
                    } else {

                        $role->addPermission($formattedKey);
                    }
                }
            }

            $role->save();
        } catch (\Exception $e) {


            return back()->withNotify(MessageHelper::notify('error'));
        }

        return back()->withNotify(MessageHelper::notify('success', 'The role has been updated successfully'));
    }



    public function remove($id)
    {
        $roleId = Sentinel::findRoleById($id);
        $roleId->delete();

        return back()->withNotify(MessageHelper::notify('success', 'The role has been deleted successfully'));
    }



    public function getPermissions(): array
    {

        $routes = Route::getRoutes()->getRoutes();
        $modules = [];


        $modulesToHide = ['auth', 'sanctum', 'ignition', 'sites','do','reserve','reservation'];

        foreach ($routes as $route) {

            $routeName = $route->getName();


            if ($routeName && strstr($routeName, ".")) {

                $module = explode(".", $routeName);
                $title = $module[0];


                if (in_array($title, $modulesToHide)) {
                    continue;
                }


                if (!isset($modules[$title])) {
                    $modules[$title] = [];
                }


                $modules[$title][] = $routeName;
            }
        }

        return $modules;
    }
}
