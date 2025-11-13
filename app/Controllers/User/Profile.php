<?php namespace App\Controllers\User;

use App\Controllers\BaseController;

class Profile extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard User',
        ];
        return view('user/dashboard', $data);
    }
}