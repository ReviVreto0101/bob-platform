<?php

use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Cache;
use App\Notify\Notify;
use App\Lib\ClientInfo;
use App\Lib\FileManager;
use App\Models\Beach;
use App\Models\Business;
use App\Models\BusinessRole;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Cartalyst\Sentinel\Laravel\Facades\Activation;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

function gs()
{
    $general = Cache::get('GeneralSetting');
    if (!$general) {
        $general = GeneralSetting::first();
        Cache::put('GeneralSetting', $general);
    }
    return $general;
}


function notify($user, $templateName, $shortCodes = null, $sendVia = null, $createLog = false, $pdfFilePath = null)
{

    $general = GeneralSetting::first();
    $globalShortCodes = [
        'site_name' => $general->site_name,
        'site_currency' => $general->cur_text,
        'currency_symbol' => $general->cur_sym,
    ];

    if (gettype($user) == 'array') {
        $user = (object) $user;
    }

    $shortCodes = array_merge($shortCodes ?? [], $globalShortCodes);

    $notify = new Notify($sendVia);
    $notify->templateName = $templateName;
    $notify->shortCodes = $shortCodes;
    $notify->user = $user;
    $notify->createLog = $createLog;
    $notify->userColumn = getColumnName($user);
    if ($pdfFilePath !== null) {
        $notify->setPdfFilePath($pdfFilePath);
    }
    $notify->send();
}

function getColumnName($user)
{
    $array = explode("\\", get_class($user));
    return strtolower(end($array)) . '_id';
}

function getIpInfo()
{
    $ipInfo = ClientInfo::ipInfo();
    return $ipInfo;
}


function osBrowser()
{
    $osBrowser = ClientInfo::osBrowser();
    return $osBrowser;
}

function getRealIP()
{
    $ip = $_SERVER["REMOTE_ADDR"];
    //Deep detect ip
    if (filter_var(@$_SERVER['HTTP_FORWARDED'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED'];
    }
    if (filter_var(@$_SERVER['HTTP_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED_FOR'];
    }
    if (filter_var(@$_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    if (filter_var(@$_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    if (filter_var(@$_SERVER['HTTP_X_REAL_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    }
    if (filter_var(@$_SERVER['HTTP_CF_CONNECTING_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    if ($ip == '::1') {
        $ip = '127.0.0.1';
    }

    return $ip;
}

function verificationCode($length)
{
    if ($length == 0)
        return 0;
    $min = pow(10, $length - 1);
    $max = (int) ($min - 1) . '9';
    return random_int($min, $max);
}

function maskEmail($email)
{
    $emailParts = explode("@", $email);
    $emailName = $emailParts[0];
    $maskedEmailName = substr($emailName, 0, 1) . '***';
    return $maskedEmailName . '@' . $emailParts[1];
}

function notification($type, $message)
{
    $flashMessages = session()->get('notification', []);
    $flashMessages[] = [$type, $message];
    session()->flash('notification', $flashMessages);
}


if (!function_exists('format_price')) {
    function format_price($price)
    {
        return number_format($price, 0, ',', '.');
    }
}


function getPaginate($paginate = 20)
{
    return $paginate;
}

function paginateLinks($data)
{
    return $data->appends(request()->all())->links('admin/components/pagination');
}

function roles()
{

    return Role::all();
}

function fileManager()
{
    return new FileManager();
}

function menuActive($routeName, $type = null, $param = null)
{
    if ($type == 1)
        $class = 'mm-show';
    elseif ($type == 2)
        $class = 'mm-active';
    else
        $class = 'active';

    if (is_array($routeName)) {
        foreach ($routeName as $key => $value) {
            if (request()->routeIs($value))
                return $class;
        }
    } elseif (request()->routeIs($routeName)) {
        if ($param) {
            if (request()->route(@$param[0]) == @$param[1])
                return $class;
            else
                return;
        }
        return $class;
    }
}

function formatDate($date)
{

    return Carbon::parse($date)->format('d/m/Y');
}

function temporaryPassword()
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!$%<.>""\|/&*?';
    $password = '';
    $length = 15;

    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[rand(0, strlen($characters) - 1)];
    }

    return $password;
}


function activation($user)
{

    $activation = Activation::create($user);

    Activation::complete($user, $activation->code);
}

function userData()
{

    $userId = Sentinel::getUser()->id;
    $user = User::find($userId);

    return $user;
}


function beach()
{


    $business = Business::where('id', getBusinessId())->first();
    $beach = Beach::where('business_id', $business->id)->first();



    if ($beach) {
        return '
                    <a href="' . route('business.beaches.edit', $beach->id) . '" class="nav_link">
                        <img src="' . asset('assets/images/umbrella.png') . '" alt="umbrella">
                        <span class="nav_name">' . __('Beach') . '</span>
                    </a>
                ';
    } else {
        return '
                   <a href="' . route('business.beaches.create') . '" class="nav_link">
                        <img src="' . asset('assets/images/umbrella.png') . '" alt="umbrella">
                        <span class="nav_name">' . __('Create The Beach') . '</span>
                    </a>
                ';
    }
}

function businessRoles()
{

    return BusinessRole::all();
}


function getBusinessId()
{

    if (Sentinel::check()) {

        $user = userData();

        if ($user->inRole('business')) {

            $business = $user->businesses()->first();


            if ($business) {
                return $business->id;
            }
        }
    }


    return null;
}

function getBeachId(){

    return Beach::where('business_id',getBusinessId())->value('id');
}

function getBusinessBeaches()
{

    $businessId = getBusinessId();
    $beach = Beach::where('business_id', $businessId)->first();

    return $beach;
}

function getUserBusinessRole()
{

    $user = userData();

    $role = $user->businesses->first()->pivot->role;

    return $role;
}


function userfavoriteBeaches($beach, $user)
{
    $user = userData();
    return $user && $user->favorites()->where('beach_id', $beach->id)->exists();
}