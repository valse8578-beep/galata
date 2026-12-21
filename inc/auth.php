<?php
declare(strict_types=1);

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool {
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function current_user(): ?array {
    if (empty($_SESSION['user_id'])) { return null; }
    $users = json_read('users.json', []);
    foreach ($users as $u) {
        if ((int)$u['id'] === (int)$_SESSION['user_id'] && !empty($u['active'])) {
            return $u;
        }
    }
    return null;
}

function is_logged_in(): bool { return current_user() !== null; }

function is_admin(): bool {
    $u = current_user();
    return $u !== null && ($u['role'] ?? '') === 'admin';
}

function has_perm(string $perm): bool {
    $u = current_user();
    if ($u === null) { return false; }
    if (($u['role'] ?? '') === 'admin') { return true; }
    $perms = $u['permissions'] ?? [];
    return is_array($perms) && in_array($perm, $perms, true);
}

function require_auth(): void {
    if (!is_logged_in()) { redirect('yonetim/login.php'); }
}

function require_perm(string $perm): void {
    require_auth();
    if (!has_perm($perm)) {
        flash('toast', 'Bu işlem için yetkiniz bulunmuyor (' . $perm . ').', 'error');
        redirect('yonetim/index.php');
    }
}

function require_admin(): void {
    require_auth();
    if (!is_admin()) {
        flash('toast', 'Bu sayfaya erişim için Yönetici (Admin) yetkisi gereklidir.', 'error');
        redirect('yonetim/index.php');
    }
}

function attempt_login(string $username, string $password): bool {
    $users = json_read('users.json', []);
    foreach ($users as $idx => $u) {
        if (strcasecmp($u['username'], trim($username)) === 0 || strcasecmp($u['email'], trim($username)) === 0) {
            if (empty($u['active'])) { return false; }
            if (password_verify($password, $u['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$u['id'];
                $users[$idx]['last_login'] = date('Y-m-d H:i:s');
                json_write('users.json', $users);
                return true;
            }
        }
    }
    return false;
}

function logout_user(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
