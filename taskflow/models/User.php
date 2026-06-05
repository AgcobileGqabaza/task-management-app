<?php

class User
{
    public int $id;
    public string $full_name;
    public string $email;
    public string $password;
    public string $created_at;

    public function __construct(array $data)
    {
        $this->id = (int)$data['id'];
        $this->full_name = $data['full_name'];
        $this->email = $data['email'];
        $this->password = $data['password'];
        $this->created_at = $data['created_at'];
    }

    public static function findByEmail(string $email): ?self
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $data = $stmt->fetch();

        return $data ? new self($data) : null;
    }

    public static function findById(int $id): ?self
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();

        return $data ? new self($data) : null;
    }

    public static function create(array $data): self
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password, created_at) VALUES (:full_name, :email, :password, NOW())');
        $stmt->execute([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);

        return self::findById((int)$pdo->lastInsertId());
    }

    public static function authenticate(string $email, string $password): ?self
    {
        $user = self::findByEmail($email);

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }

        return null;
    }
}
