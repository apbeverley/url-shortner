<?php

declare(strict_types=1);

namespace App;

interface ResponseInterface
{
    public function send(): string;
}
