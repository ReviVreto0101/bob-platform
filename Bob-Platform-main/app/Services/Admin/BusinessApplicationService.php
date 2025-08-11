<?php

namespace App\Services\Admin;

use App\Models\AdminNotification;
use App\Models\BusinessApplication;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class BusinessApplicationService
{
  private $model;
  protected $notificationService;


  public function __construct(BusinessApplication $model, AdminNotificationService $notificationService)
  {
    $this->model = $model;

    $this->notificationService = $notificationService;
  }


  public function storeApplication($data)
  {
    try {

      $applicationType = $data->type;
      $newApplication = new $this->model();
      $newApplication->first_name = $data->first_name;
      $newApplication->last_name = $data->last_name;
      $newApplication->phone = $data->phone;
      $newApplication->email = $data->email;
      $newApplication->business_name = $data->business_name;
      $newApplication->business_location = $data->business_location;
      $newApplication->status = $this->model::PENDIG;
      $newApplication->phone = $data->phone;
      $newApplication->type = $applicationType;
      $newApplication->save();

      $this->notificationService->sendAdminNotification(
        'New Application Form Request',
        route('admin.applications.edit', [$newApplication->id])
    );

      if ($newApplication->type == $this->model::FORM) {

        notify($newApplication, 'Business_Application_Notification', [
          'first_name' => $newApplication->first_name,
        ], ['email']);
      }

      return true;
    } catch (\Exception $e) {

      return false;
    }
  }

  public function notificationRead($id)
  {
    $notification = $this->model::findOrFail($id);
    $notification->read_status = 1;
    $notification->save();
    $url = $notification->click_url;

    if ($url == '#') {
      $url = url()->previous();
    }

    return redirect($url);
  }
}
