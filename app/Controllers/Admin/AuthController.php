<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Auth;

class AuthController extends BaseController
{
    public function login()
    {
        if (Auth::isStaff()) {
            return redirect()->to('admin');
        }
        return view('admin/login');
    }

    public function attempt()
    {
        $res = Auth::attempt((string) $this->request->getPost('email'), (string) $this->request->getPost('password'));
        if (is_string($res)) {
            return redirect()->back()->withInput()->with('error', $res);
        }
        if (! in_array($res['role'], ['admin', 'manager'], true)) {
            return redirect()->back()->withInput()->with('error', 'This account does not have admin access.');
        }
        Auth::login($res);
        log_activity('admin.login', 'user', (int) $res['id']);
        $to = session()->get('admin_intended') ?: site_url('admin');
        session()->remove('admin_intended');
        return redirect()->to($to);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->to('admin/login')->with('success', 'Signed out.');
    }
}
