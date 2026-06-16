<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database\Database;

final readonly class UrlRepository
{
    private const TABLE_NAME = 'urls';

    public function __construct(private Database $db)
    {
    }

    public function create(string $url, ?\DateTimeImmutable $date): false|string
    {
        return $this->db->insert(
            "INSERT into `".self::TABLE_NAME."` (`url`, `expires_at`) values (?, ?)",
            [$url, $date?->format('Y-m-d H:i:s')]
        );
    }

    public function addCodeToUrl(int $id, string $code): bool
    {
        return $this->db->update(
            "update `".self::TABLE_NAME."` set short_code = ? where id = ?",
            [$code, $id]
        );
    }

    public function findById(int $id): array|false
    {
        return $this->db->find(
            "select * from `urls` where `id` = ?",
            [
                $id,
            ]
        );
    }
}
