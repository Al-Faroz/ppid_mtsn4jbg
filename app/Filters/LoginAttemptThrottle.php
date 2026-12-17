<?php
namespace App\Filters;
use App\Libraries\LoginAttemptPolicy;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
class LoginAttemptThrottle implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $since = date('Y-m-d H:i:s', time() - LoginAttemptPolicy::WINDOW_SECONDS);
        $table = setting('Auth.tables')['logins'];
        $count = db_connect()->table($table)
            ->where('ip_address', $request->getIPAddress())
            ->where('id_type', 'email_password')->where('success', 0)
            ->where('date >=', $since)->countAllResults();
        if ((new LoginAttemptPolicy())->isLockedOut($count)) {
            return service('response')->setStatusCode(429)->setBody(view('auth/throttled', [
                'retryMinutes' => (int) (LoginAttemptPolicy::LOCKOUT_SECONDS / 60),
            ]));
        }
        return null;
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): void {}
}
