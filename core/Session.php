<?php
// ============================================================
//  core/Session.php
//  Gestión centralizada de sesiones PHP
// ============================================================

namespace Core;

class Session
{
    private static bool $started = false;

    // Inicia la sesión con configuración segura
    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_name(SESSION_NAME);

        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'secure'   => APP_ENV === 'production',
            'httponly' => true,
            'samesite' => 'Strict',
        ]);

        session_start();
        self::$started = true;

        // Regenerar ID si la sesión es nueva (previene session fixation)
        if (empty($_SESSION['_initiated'])) {
            session_regenerate_id(true);
            $_SESSION['_initiated'] = true;
        }
    }

    // Guardar un valor en sesión
    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    // Obtener un valor de sesión
    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    // Verificar si existe una clave en sesión
    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    // Eliminar una clave de sesión
    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    // Destruir toda la sesión (logout)
    public static function destroy(): void
    {
        session_unset();
        session_destroy();

        // Eliminar cookie de sesión
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        self::$started = false;
    }

    // Mensajes flash (se muestran una sola vez)
    public static function flash(string $key, string $message): void
    {
        $_SESSION['_flash'][$key] = $message;
    }

    public static function getFlash(string $key): ?string
    {
        $message = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $message;
    }

    public static function hasFlash(string $key): bool
    {
        return isset($_SESSION['_flash'][$key]);
    }

    // Usuario autenticado en sesión
    public static function setUser(array $user): void
    {
        self::set('auth_user', $user);
    }

    public static function getUser(): ?array
    {
        return self::get('auth_user');
    }

    public static function isLoggedIn(): bool
    {
        return self::has('auth_user');
    }
}
