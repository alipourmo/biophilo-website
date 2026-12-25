<?php

declare(strict_types=1);

final class Auth
{
    private Database $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function check(): bool
    {
        $id = $_SESSION['admin_id'] ?? null;
        $username = $_SESSION['admin_username'] ?? null;
        if (!is_scalar($id) || !is_string($username) || !ctype_digit((string) $id) || (int) $id < 1 || $username === '') {
            unset($_SESSION['admin_id'], $_SESSION['admin_username']);
            return false;
        }
        $admin = $this->db->fetch(
            'SELECT id FROM administrators WHERE id = ? AND username = ?',
            [(int) $id, $username]
        );
        if (!$admin) {
            unset($_SESSION['admin_id'], $_SESSION['admin_username']);
            return false;
        }
        return true;
    }

    public function user(): ?array
    {
        if (!$this->check()) {
            return null;
        }
        return $this->db->fetch('SELECT id, username, display_name, last_login_at FROM administrators WHERE id = ?', [$_SESSION['admin_id']]);
    }

    public function login(string $username, string $password): bool
    {
        $ip = Security::clientIp();
        $since = time() - 900;
        $attempts = (int) $this->db->value(
            'SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at >= ?',
            [$ip, $since]
        );
        if ($attempts >= 5) {
            return false;
        }

        $admin = $this->db->fetch('SELECT * FROM administrators WHERE username = ?', [$username]);
        $valid = $admin && password_verify($password, $admin['password_hash']);
        if (!$valid) {
            $this->db->insert('login_attempts', [
                'ip' => $ip,
                'username' => function_exists('mb_substr') ? mb_substr($username, 0, 190) : substr($username, 0, 190),
                'attempted_at' => time(),
            ]);
            return false;
        }

        $this->db->delete('login_attempts', ['ip' => $ip]);
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $this->db->update('administrators', ['last_login_at' => date('Y-m-d H:i:s')], ['id' => $admin['id']]);
        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
    }

    public function require(): void
    {
        if (!$this->check()) {
            redirect('admin/login');
        }
    }
}
