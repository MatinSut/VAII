<?php

namespace App\Auth;

use Framework\Auth\SessionAuthenticator;
use Framework\Core\App;
use Framework\Core\IIdentity;
use Framework\DB\Connection;

class DbAuthenticator extends SessionAuthenticator
{
    public function __construct(App $app)
    {
        parent::__construct($app);
    }

    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $stmt = Connection::getInstance()->prepare(
            'SELECT * FROM users WHERE username = :username LIMIT 1'
        );
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        $passwordHash = $row['password_hash'] ?? $row['password'] ?? null;
        if (!is_string($passwordHash) || !password_verify($password, $passwordHash)) {
            return null;
        }

        return new UserIdentity(
            (int)$row['id'],
            (string)($row['name'] ?? $row['username']),
            (string)$row['username'],
            (string)($row['role'] ?? 'user')
        );
    }
}
