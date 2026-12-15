<?php
class User extends Model {
    /**
     * Em produção: INSERT com password_hash().
     * Protótipo: usa $_SESSION como store temporário.
     */
    public function create(string $name, string $email, string $password): bool {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        // TODO: INSERT INTO users (name, email, password_hash, role) VALUES (?,?,?,'client')
        $_SESSION['users'][$email] = ['id' => count($_SESSION['users'] ?? []) + 1,
            'name' => $name, 'email' => $email, 'hash' => $hash, 'role' => 'client'];
        return true;
    }

    public function findByEmail(string $email): ?array {
        return $_SESSION['users'][$email] ?? null;
    }

    public function verify(string $email, string $password): ?array {
        $u = $this->findByEmail($email);
        return ($u && password_verify($password, $u['hash'])) ? $u : null;
    }
}