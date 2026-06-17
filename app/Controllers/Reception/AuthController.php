<?php
namespace App\Controllers\Reception;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('reception/auth/login');
    }

    public function attempt()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = (new UserModel())
            ->where('email', $email)
            ->where('status', 'active')
            ->first();

        if ($user && password_verify($password, $user['password_hash'])) {
            session()->set('user', [
                'id'    => $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ]);

           
            if ($user['role'] === 'receptionist') {
                return redirect()->to('/reception');
            } else {
                return redirect()->to('/');
            }
        }

        return redirect()->back()->with('error', 'Invalid credentials.');
    }

    public function logout()
    {
        session()->remove('user');
        return redirect()->to('reception/auth/login');
    }
}
