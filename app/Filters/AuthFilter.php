<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');

        if (!$user) {
            return redirect()->to('/login');
        }

        
        if ($arguments && isset($arguments[0])) {
            $role = $arguments[0];
            if ($user['role'] !== $role) {
                return redirect()->to('/login')->with('error','Unauthorized');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
