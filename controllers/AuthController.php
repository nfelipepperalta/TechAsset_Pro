<?php
// ============================================================
//  controllers/AuthController.php
//  Login, logout
// ============================================================

namespace Controllers;

use Services\AuthService;
use Core\Auth;
use Core\Response;
use Core\Session;

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    // GET /auth/login
    public function loginForm(): void
    {
        // Si ya está autenticado redirigir al dashboard
        if (Session::isLoggedIn()) {
            Response::redirect('/dashboard');
        }

        Response::view('auth/login', [
            'title' => 'Iniciar Sesión',
            'error' => Session::getFlash('error'),
        ]);
    }

    // POST /auth/login
    public function login(): void
    {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        $result = $this->authService->login($email, $password);

        if (!$result['success']) {
            Session::flash('error', $result['message']);
            Response::redirect('/auth/login');
        }

        Response::redirect('/dashboard');
    }

    // GET /auth/logout
    public function logout(): void
    {
        $this->authService->logout();
    }
}
