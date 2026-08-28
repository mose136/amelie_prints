<?php
require_once __DIR__ . '/../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

function login_user(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => $user['id'],
        'username' => $user['username'],
        'full_name' => $user['full_name'],
        'role' => $user['role']
    ];
    $_SESSION['last_activity'] = time();
}

function logout_user(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function check_session_timeout(): void {
    if (!empty($_SESSION['user'])) {
        if (time() - ($_SESSION['last_activity'] ?? 0) > SESSION_TIMEOUT) {
            logout_user();
            header('Location: ' . BASE_URL . '/login.php?timeout=1');
            exit;
        }
        $_SESSION['last_activity'] = time();
    }
}

function require_login(): void {
    check_session_timeout();
    if (empty($_SESSION['user'])) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function current_user(): ?array { return $_SESSION['user'] ?? null; }

function has_role(array $roles): bool {
    return !empty($_SESSION['user']) && in_array($_SESSION['user']['role'], $roles, true);
}

function require_roles(array $roles): void {
    require_login();
    if (!has_role($roles)) {
        http_response_code(403);
        exit('Access denied.');
    }
}
