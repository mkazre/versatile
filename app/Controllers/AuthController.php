<?php

namespace App\Controllers;

use App\Libraries\Auth;
use App\Libraries\Mailer;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->to('account');
        }
        // ?next= only accepts internal relative paths (no open redirects)
        $next = (string) $this->request->getGet('next');
        if ($next !== '' && preg_match('#^[a-z0-9/_-]+$#i', $next)) {
            session()->set('intended', site_url($next));
        }
        return $this->page('account/login', ['meta_title' => 'Sign in | ' . setting('store_name')]);
    }

    public function attempt()
    {
        $res = Auth::attempt((string) $this->request->getPost('email'), (string) $this->request->getPost('password'));
        if (is_string($res)) {
            return redirect()->back()->withInput()->with('error', $res);
        }
        Auth::login($res);
        $to = session()->get('intended') ?: site_url('account');
        session()->remove('intended');
        return redirect()->to($to)->with('success', 'Welcome back, ' . $res['first_name'] . '.');
    }

    public function register()
    {
        if (Auth::check()) {
            return redirect()->to('account');
        }
        return $this->page('account/register', ['meta_title' => 'Create an account | ' . setting('store_name')]);
    }

    public function store()
    {
        $rules = [
            'first_name' => 'required|max_length[80]',
            'last_name'  => 'required|max_length[80]',
            'email'      => 'required|valid_email|is_unique[users.email]',
            'phone'      => 'permit_empty|max_length[40]',
            'company'    => 'permit_empty|max_length[150]',
            'vat_number' => 'permit_empty|regex_match[/^4\d{9}$/]',
            'password'   => 'required|min_length[8]|regex_match[/(?=.*[A-Za-z])(?=.*\d)/]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'email' => ['is_unique' => 'An account with this email already exists — try signing in.'],
            'password' => ['regex_match' => 'Your password needs at least one letter and one number.'],
            'vat_number' => ['regex_match' => 'SA VAT numbers are 10 digits starting with 4.'],
        ];
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $d = $this->validator->getValidated();
        $id = model(UserModel::class)->insert([
            'role' => 'customer', 'first_name' => $d['first_name'], 'last_name' => $d['last_name'],
            'email' => strtolower($d['email']), 'phone' => $d['phone'] ?? null, 'company' => $d['company'] ?? null,
            'vat_number' => $d['vat_number'] ?? null, 'password_hash' => password_hash($d['password'], PASSWORD_DEFAULT),
            'account_status' => $this->request->getPost('apply_account') ? 'pending' : 'none',
            'marketing_opt_in' => $this->request->getPost('marketing') ? 1 : 0, 'is_active' => 1,
        ], true);
        $user = model(UserModel::class)->find($id);
        Auth::login($user);
        Mailer::send($user['email'], 'Welcome to ' . setting('store_name'), 'welcome', ['user' => $user]);
        if ($user['account_status'] === 'pending') {
            Mailer::admin('Business account application: ' . ($user['company'] ?: $user['first_name']), 'admin_account_application', ['user' => $user]);
        }
        $to = session()->get('intended') ?: site_url('account');
        session()->remove('intended');
        return redirect()->to($to)->with('success', 'Your account has been created. Welcome, ' . $user['first_name'] . '!');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->to('/')->with('success', 'You have been signed out.');
    }

    public function forgot()
    {
        return $this->page('account/forgot', ['meta_title' => 'Reset your password | ' . setting('store_name')]);
    }

    public function sendReset()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $user  = model(UserModel::class)->where('email', $email)->where('is_active', 1)->first();
        if ($user) {
            $token = bin2hex(random_bytes(32));
            model(UserModel::class)->update($user['id'], ['reset_token' => hash('sha256', $token), 'reset_expires' => date('Y-m-d H:i:s', time() + 3600)]);
            Mailer::send($user['email'], 'Reset your password', 'password_reset', ['user' => $user, 'url' => site_url('account/reset/' . $token)]);
        }
        // Same message either way to avoid account enumeration
        return redirect()->to('account/login')->with('success', 'If an account exists for that email, a reset link is on its way. It expires in 1 hour.');
    }

    private function userForToken(string $token): ?array
    {
        $u = model(UserModel::class)->where('reset_token', hash('sha256', $token))->first();
        return ($u && $u['reset_expires'] && strtotime($u['reset_expires']) > time()) ? $u : null;
    }

    public function reset(string $token)
    {
        if (! $this->userForToken($token)) {
            return redirect()->to('account/forgot')->with('error', 'That reset link is invalid or has expired. Please request a new one.');
        }
        return $this->page('account/reset', ['token' => $token, 'meta_title' => 'Choose a new password']);
    }

    public function doReset(string $token)
    {
        $user = $this->userForToken($token);
        if (! $user) {
            return redirect()->to('account/forgot')->with('error', 'That reset link is invalid or has expired.');
        }
        if (! $this->validate(['password' => 'required|min_length[8]', 'password_confirm' => 'required|matches[password]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        model(UserModel::class)->update($user['id'], [
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'reset_token' => null, 'reset_expires' => null,
        ]);
        return redirect()->to('account/login')->with('success', 'Your password has been updated. Please sign in.');
    }
}
