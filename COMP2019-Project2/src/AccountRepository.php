<?php
declare(strict_types=1);

class AccountRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function register(string $email, string $password): int
    {
        $email = strtolower(trim($email));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Email is not valid.');
        }

        if (strlen($password) < 8) {
            throw new InvalidArgumentException('Password must be at least 8 characters.');
        }

        $statement = $this->pdo->prepare(
            'SELECT id FROM account WHERE email = :email'
        );

        $statement->execute([
            'email' => $email
        ]);

        if ($statement->fetch() !== false) {
            throw new InvalidArgumentException(
                'An account with that email already exists.'
            );
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $statement = $this->pdo->prepare(
            'INSERT INTO account (email, password_hash)
             VALUES (:email, :password_hash)'
        );

        $statement->execute([
            'email' => $email,
            'password_hash' => $passwordHash
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function authenticate(string $email, string $password): ?int
    {
        $email = strtolower(trim($email));

        $statement = $this->pdo->prepare(
            'SELECT id, password_hash FROM account WHERE email = :email'
        );

        $statement->execute([
            'email' => $email
        ]);

        $account = $statement->fetch();

        if ($account === false) {
            return null;
        }

        if (!password_verify($password, $account['password_hash'])) {
            return null;
        }

        return (int) $account['id'];
    }
}
