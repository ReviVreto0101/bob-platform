<?php

namespace App\Services\Business;

use App\Models\AdminNotification;
use App\Models\BusinessApplication;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Route;

class PermissionsService
{




  public function getPermissions(): array
  {

    $routes = Route::getRoutes()->getRoutes();
    $modules = [];


    $modulesToHide = ['auth', 'sanctum', 'ignition', 'sites', 'admin', 'user', 'reservation', 'reserve', 'do'];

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

  public function storePermissions($dataPermissions)
  {
      $modules = $this->getPermissions();
      $permissions = [];
      foreach ($modules as $module) {
        foreach ($module as $permission) {
          $permissions[$permission] = false;
        }
      }
      foreach ($dataPermissions->permissions as $key => $value) {
        $key = str_replace("_", ".", $key);
        $permissions[$key] = true;
      }

      return $permissions;
  }



  public function updateUserPermissions($request)
  {
    $modules = $this->getPermissions();
    $permissions = [];

    foreach ($modules as $module) {
      if (!is_array($module)) {
        continue;
      }

      foreach ($module as $permission) {

        $permissionKey = str_replace('.', '_', $permission);


        $permissions[$permission] = $request->has($permissionKey);
      }
    }



    return $permissions;
  }
}
