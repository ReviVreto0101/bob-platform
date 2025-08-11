<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminNotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{

    protected $adminNotifications;


    public function __construct(AdminNotificationService $adminNotifications)
    {
        $this->adminNotifications = $adminNotifications;
    }
    

    public function notificationRead($id){

       return $this->adminNotifications->notificationRead($id);
    }

    public function readAllNotifications(){

        return $this->adminNotifications->readAllNotifications();
     }
}
