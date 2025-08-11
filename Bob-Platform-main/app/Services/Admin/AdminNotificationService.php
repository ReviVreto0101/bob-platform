<?php

namespace App\Services\Admin;

use App\Models\AdminNotification;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class AdminNotificationService
{
  private $model;
 


  public function __construct(AdminNotification $model)
  {
    $this->model = $model;
    
  }


  public function sendAdminNotification($title, $url)
  {
    $notification = new $this->model();
    $notification->user_id = Sentinel::check() ? Sentinel::getUser()->id : null;
    $notification->title = $title;
    $notification->click_url = $url;
    $notification->save();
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

  public function readAllNotifications()
  {
    $this->model::where('read_status', $this->model::UNREAD)
        ->update(['read_status' => $this->model::READ]);

        return  redirect(url()->previous());
      }
}
