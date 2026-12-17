<?php

namespace App\Filters;

use App\Libraries\Auth;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Staff-only area. Roles: admin (everything) and manager (everything except
 * settings, staff and imports). Pass 'admin' as an argument to require full admin.
 */
class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! Auth::isStaff()) {
            session()->set('admin_intended', current_url());
            return redirect()->to(site_url('admin/login'));
        }
        if ($arguments && in_array('admin', $arguments, true) && ! Auth::isAdmin()) {
            return redirect()->to(site_url('admin'))->with('error', 'Only administrators can access that area.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('X-Robots-Tag', 'noindex, nofollow');
        $response->setHeader('Cache-Control', 'no-store');
    }
}
