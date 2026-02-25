<?php

namespace App\Controllers;
use App\Models\M_umum;
class Login extends BaseController
{
    public function Login()
    {
        echo view('login/login');
    }


    public function aksi_login()
    {
        $recaptcha_secret = "6LdVpKQrAAAAADJL_zIfiuTRfSMASME2VMSggSis";
        $recaptcha_response = $this->request->getPost('g-recaptcha-response');

        if (!$recaptcha_response) {
            return redirect()->to('login/login')->with('error', 'Mohon isi reCAPTCHA.');
        }

        $verify_url = "https://www.google.com/recaptcha/api/siteverify";
        $response = file_get_contents($verify_url . "?secret=" . $recaptcha_secret . "&response=" . $recaptcha_response);
        $response_keys = json_decode($response, true);

        if (!isset($response_keys["success"]) || $response_keys["success"] !== true) {
            return redirect()->to('login/login')->with('error', 'Verifikasi reCAPTCHA gagal.');
        }

    // =====================
    // INPUT LOGIN
    // =====================

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('pass');

        $San = new M_umum();

        $user = $San->getWhere('tb_user', ['email' => $email]);

        if (!$user) {
            return redirect()->back()->with('error', 'Email tidak ditemukan');
        }

    // =====================
    // CEK PASSWORD MD5
    // =====================

        if (md5($password) !== $user->password) {
            return redirect()->back()->with('error', 'Password salah');
        }

    // =====================
    // SESSION
    // =====================

        session()->set([
            'id_user' => $user->id_user,
            'role' => $user->role,
            'login'      => true,
            'login_time' => time()

        ]);

    // =====================
    // REDIRECT ROLE
    // =====================

        switch ($user->role) {

            case 'admin':
            return redirect()->to('admin/dashboard');
            case 'petugas':
            return redirect()->to('petugas/dashboard/index');


            default:
            return redirect()->to('/logout');
        }
    }

}
