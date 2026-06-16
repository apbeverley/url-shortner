<?php

declare(strict_types=1);

namespace App;

use JsonException;

class Response implements ResponseInterface
{
    public const HTTP_OK = 200;

    public const HTTP_CREATED = 201;

    public const HTTP_MOVED_PERMANENTLY = 301;

    public const HTTP_NOT_FOUND = 404;

    public const HTTP_UNPROCESSABLE_ENTITY = 422;

    public const HTTP_INTERNAL_SERVER_ERROR = 500;

    private string $content = '';

    public function __construct(private readonly int $status = 200, private array $headers = [])
    {
    }

    public function send(): string
    {
        http_response_code($this->status);
        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }

        return $this->content;
    }

    /**
     * @throws JsonException
     */
    public function json(array $data): static
    {
        //set json headers
        $this->headers['Content-Type'] = 'application/json; charset=utf-8';

        $this->setContent(json_encode($data, JSON_THROW_ON_ERROR));

        return $this;
    }

    public function setContent(string $string): static
    {
        $this->content = $string;

        return $this;
    }

    public function setRedirect(string $url): static
    {
        $this->headers['Location'] = $url;

        return $this;
    }
}
