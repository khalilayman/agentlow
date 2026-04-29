<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/Http/Request.php';

use App\Http\Url;

function e(?string $s): string
{
    if ($s === null) {
        return '';
    }
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url_path(string $path, array $query = []): string
{
    return Url::to($path, $query);
}

function render(string $__file, array $__data = []): void
{
    extract($__data, EXTR_SKIP);
    require $__file;
}
