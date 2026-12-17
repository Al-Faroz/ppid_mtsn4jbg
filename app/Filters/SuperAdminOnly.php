<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Return an actual HTTP 403 for authenticated users outside the Super Admin group.
 */
class SuperAdminOnly implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (auth()->loggedIn() && auth()->user()->inGroup('superadmin')) {
            return null;
        }

        return service('response')
            ->setStatusCode(403)
            ->setBody(view('errors/html/error_403'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
