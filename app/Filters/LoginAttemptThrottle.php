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
        $attempts = db_connect()->table($table)->select('date')
            ->where('ip_address', $request->getIPAddress())
            ->where('id_type', 'email_password')->where('success', 0)
            ->where('date >=', $since)->orderBy('date', 'DESC')
            ->limit(LoginAttemptPolicy::MAX_FAILED_ATTEMPTS)->get()->getResultArray();
        $policy = new LoginAttemptPolicy();
        if ($policy->isLockedOut(count($attempts))) {
            $lastFailure = strtotime((string) $attempts[0]['date']) ?: time();
            $remaining = max(1, $lastFailure + LoginAttemptPolicy::LOCKOUT_SECONDS - time());
            return service('response')->setStatusCode(429)->setBody(view('auth/throttled', [
                'retryMinutes' => (int) ceil($remaining / 60),
            ]));
        }
        return null;
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): void {}
}
