<?php

class AdminAuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view('admin/login');
    }

    public function login(): void
    {
        CsrfMiddleware::handle();
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $this->rateLimit();
        if (Auth::attempt($email, $password)) {
            $_SESSION['login_attempts'] = 0;
            Helpers::redirect('/admin');
        }
        $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
        $error = 'Giriş başarısız';
        $this->view('admin/login', compact('error'));
    }

    public function logout(): void
    {
        Auth::logout();
        Helpers::redirect('/admin/login');
    }

    private function rateLimit(): void
    {
        $attempts = $_SESSION['login_attempts'] ?? 0;
        $lastAttempt = $_SESSION['last_login_attempt'] ?? 0;
        if ($attempts >= 5 && (time() - $lastAttempt) < 300) {
            http_response_code(429);
            echo 'Çok fazla deneme. Lütfen 5 dakika sonra tekrar deneyin.';
            exit;
        }
        $_SESSION['last_login_attempt'] = time();
    }
}
