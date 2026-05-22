<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    protected $session;
    protected $userModel;

    public function __construct()
    {
        $this->session = session();
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    public function login()
    {
        if ($this->session->get('isLoggedIn')) {
            return redirect()->to(base_url('admin/dashboard'));
        }

        $data = [
            'title' => 'Login Admin',
            'validation' => \Config\Services::validation(),
        ];
        return view('auth/login', $data);
    }

    public function processLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Username tidak terdaftar')->withInput();
        }

        if ($password === $user['password'] && $user['role'] === 'admin') {
            $this->session->set([
                'id'         => $user['id'],
                'username'   => $user['username'],
                'role'       => $user['role'],
                'isLoggedIn' => true,
            ]);
            return redirect()->to(base_url('admin/dashboard'))->with('success', 'Selamat datang Admin!');
        }

        return redirect()->back()->with('error', 'Password salah atau Anda bukan admin')->withInput();
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('login'))->with('success', 'Anda telah logout');
    }
}
