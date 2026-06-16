<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Database\Database;
use App\Repository\UrlRepository;
use App\Response;
use App\ResponseInterface;
use App\Services\UrlService;
use DateTimeImmutable;
use Exception;
use JsonException;
use Sqids\Sqids;

class UrlController
{
    private UrlService $urlService;

    public function __construct()
    {
        $this->urlService = new UrlService(
            new UrlRepository(new Database()),
            new Sqids()
        );
    }

    public function index(): ResponseInterface
    {
        $body = file_get_contents(__DIR__ . '/../Views/index.html');

        return (new Response(Response::HTTP_OK))->setContent($body);
    }

    /**
     * @throws JsonException
     * @throws Exception
     */
    public function create(): ResponseInterface
    {
        $postData = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);

        if (empty($postData['url']) || !filter_var($postData['url'], FILTER_VALIDATE_URL)) {
            return (new Response(Response::HTTP_UNPROCESSABLE_ENTITY))
                ->setContent('URL is invalid or missing');
        }

        if (
            (!empty($postData['expiry_date'])) &&
            DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $postData['expiry_date']) === false
        ) {
            return (new Response(Response::HTTP_UNPROCESSABLE_ENTITY))
                ->setContent('Invalid expiry date');
        }

        $url = $postData['url'];
        $expiryDate = !empty($postData['expiry_date']) ?
            new DateTimeImmutable($postData['expiry_date']) : null;

        if ($expiryDate !== null && $expiryDate < new DateTimeImmutable()) {
            return (new Response(Response::HTTP_UNPROCESSABLE_ENTITY))->setContent('Expiry date cannot be in the past');
        }

        $urlCode = $this->urlService->create($url, $expiryDate);

        return (new Response(Response::HTTP_CREATED))->json([
            'data' => [
                'url' => $url,
                'short_url' => $urlCode,
                'expiry_datetime' => $expiryDate?->format('d/m/Y H:i')
            ]
        ]);
    }

    /**
     * @throws Exception
     */
    public function redirect(string $code): ResponseInterface
    {
        $url = $this->urlService->getUrlByCode($code);

        if ($url === false) {
            return (new Response(Response::HTTP_NOT_FOUND))->setContent('Code Not Found');
        }

        if (!empty($url['expires_at'])) {
            $now = new DateTimeImmutable();
            $expiresAt = new DateTimeImmutable($url['expires_at']);

            if ($now > $expiresAt) {
                return (new Response(Response::HTTP_NOT_FOUND))->setContent('Redirect expired');
            }
        }

        return (new Response(Response::HTTP_MOVED_PERMANENTLY))->setRedirect($url['url']);
    }
}
