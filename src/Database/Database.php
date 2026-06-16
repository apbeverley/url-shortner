<?php

declare(strict_types=1);

namespace App\Database;

use PDO;

class Database
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = new PDO('sqlite:' . __DIR__ . '/../../db.sqlite');
    }

    public function find(string $sql, array $params = []): array|false
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetch();
    }

    public function insert(string $query, array $params): false|string
    {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);

        return $this->pdo->lastInsertId();
    }

    public function update(string $query, array $params): bool
    {
        $stmt = $this->pdo->prepare($query);

        return $stmt->execute($params);
    }
}
