<?php

declare(strict_types=1);

namespace App\Services;

use App\Repository\UrlRepository;
use DateTimeImmutable;
use Sqids\Sqids;

final readonly class UrlService
{
    public function __construct(
        private UrlRepository $urlRepository,
        private Sqids         $sqids
    )
    {
    }

    public function create(string $url, ?DateTimeImmutable $date = null): string
    {
        $urlId = (int)$this->urlRepository->create($url, $date);

        $urlCode = $this->sqids->encode([$urlId]);

        if ($this->urlRepository->addCodeToUrl($urlId, $urlCode) === false) {
            throw new \RuntimeException('Unable to add code to url');
        }

        return $urlCode;
    }

    public function getUrlByCode(string $code): false|array
    {
        $urlIds = $this->sqids->decode($code);

        if (empty($urlIds)) {
            return false;
        }

        return $this->urlRepository->findById(current($urlIds));
    }
}
