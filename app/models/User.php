<?php

declare(strict_types=1);

namespace App\Models;

final class User extends Model
{
    public function all(): array
    {
        if ($this->usingDatabase()) {
            return $this->db->select('SELECT id, name, email, role, status FROM users ORDER BY name');
        }

        return $this->demoRows('users');
    }

    public function findByEmail(string $email): ?array
    {
        if ($this->usingDatabase()) {
            return $this->db->first('SELECT * FROM users WHERE email = ?', [$email]);
        }

        foreach ($this->demoRows('users') as $user) {
            if (strcasecmp((string) ($user['email'] ?? ''), $email) === 0) {
                return $user;
            }
        }

        return null;
    }

    public function findById(int $id): ?array
    {
        if ($this->usingDatabase()) {
            return $this->db->first('SELECT * FROM users WHERE id = ?', [$id]);
        }

        foreach ($this->demoRows('users') as $user) {
            if ((int) ($user['id'] ?? 0) === $id) {
                return $user;
            }
        }

        return null;
    }

    public function createCommentUser(string $name, string $email): int
    {
        $existing = $this->findByEmail($email);
        if ($existing) {
            return (int) $existing['id'];
        }

        if ($this->usingDatabase()) {
            $this->db->execute(
                'INSERT INTO users (name, email, password, role, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
                [$name, $email, password_hash(bin2hex(random_bytes(12)), PASSWORD_BCRYPT), 'author', 'active']
            );

            return (int) ($this->db->pdo()?->lastInsertId() ?? 0);
        }

        $rows = $this->demoRows('users');
        $id = $this->nextDemoId('users');
        $rows[] = [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'password' => '',
            'role' => 'author',
            'status' => 'active',
        ];
        $this->persistDemoRows('users', $rows);

        return $id;
    }

    public function register(string $name, string $email, string $password): int
    {
        if ($this->usingDatabase()) {
            $this->db->execute(
                'INSERT INTO users (name, email, password, role, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
                [$name, $email, password_hash($password, PASSWORD_BCRYPT), 'author', 'active']
            );

            return (int) ($this->db->pdo()?->lastInsertId() ?? 0);
        }

        $rows = $this->demoRows('users');
        $id = $this->nextDemoId('users');
        $rows[] = [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'author',
            'status' => 'active',
        ];
        $this->persistDemoRows('users', $rows);

        return $id;
    }

    public function authenticate(string $email, string $password): ?array
    {
        if ($this->usingDatabase()) {
            $user = $this->db->first('SELECT * FROM users WHERE email = ? AND status = ?', [$email, 'active']);
            if ($user && password_verify($password, (string) $user['password'])) {
                return $user;
            }
            return null;
        }

        foreach ($this->demoRows('users') as $user) {
            if (($user['email'] ?? '') === $email && ($user['password'] ?? '') === $password && ($user['status'] ?? 'inactive') === 'active') {
                return $user;
            }
        }

        return null;
    }
}
