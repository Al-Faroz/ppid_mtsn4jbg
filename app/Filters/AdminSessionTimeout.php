<?php
namespace App\Filters;
use App\Libraries\AdminSessionPolicy;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
class AdminSessionTimeout implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! auth()->loggedIn()) {
            session()->remove(['ppid_auth_started_at', 'ppid_last_activity_at']);
            return null;
        }
        $now = time();
        $started = (int) (session()->get('ppid_auth_started_at') ?? 0);
        $last = (int) (session()->get('ppid_last_activity_at') ?? 0);
        if ($started === 0 || $last === 0) {
            session()->set(['ppid_auth_started_at' => $now, 'ppid_last_activity_at' => $now]);
            return null;
        }
        if ((new AdminSessionPolicy())->isExpired($started, $last, $now)) {
            auth()->logout();
            return redirect()->to(url_to('login'))->with('error', 'Sesi administrasi berakhir. Silakan masuk kembali.');
        }
        session()->set('ppid_last_activity_at', $now);
        return null;
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): void {}
}
