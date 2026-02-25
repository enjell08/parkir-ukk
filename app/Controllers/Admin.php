<?php

namespace App\Controllers;
use App\Models\UserModel;
class Admin extends BaseController
{
    public function dashboard()
    {
        return view('admin/dashboard');
    }


    public function logout()
    {
    session()->destroy(); // hapus semua session
    return redirect()->to(base_url('login/login'));
    }
}
