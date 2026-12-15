<?php
class Session {
    public static function set(string $key, $value): void { $_SESSION[$key] = $value; }
    public static function get(string $key, $default = null) { return $_SESSION[$key] ?? $default; }
    public static function isAuth(): bool { return isset($_SESSION['user_id']); }
    public static function isAdmin(): bool { return ($_SESSION['role'] ?? '') === 'admin'; }
    public static function flash(string $key, ?string $msg = null): ?string {
        if ($msg !== null) { $_SESSION['_flash'][$key] = $msg; return null; }
        $v = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $v;
    }
}