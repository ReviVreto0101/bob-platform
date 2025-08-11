<?php

namespace App\Services;

use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserRegisterService
{
    public function registerUser($data, $provider = null, $role = 'User')
    {

        if ($provider) {

            $credentials = [
                'email' => $data->getEmail(),
                'full_name' => $data->getName(),
                'password' => Hash::make($data->id),
                'provider_type' => $provider,
                'provider_id' => $data->id,
                'provider_token' => $data->token,
            ];

            $user = Sentinel::registerAndActivate($credentials);
        } else {

            $credentials = $data->only(['email', 'full_name', 'password', 'phone', 'address']);


            $user = Sentinel::register($credentials);
        }


        $role = Sentinel::findRoleByName($role);
        $role->users()->attach($user);

        return $user;
    }


    public function loginUser($user)
    {
        Sentinel::login($user);
    }
}
