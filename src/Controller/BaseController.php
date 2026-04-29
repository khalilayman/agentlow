<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/View/helpers.php';

use App\Http\Request;
use App\Http\Response;
use App\Http\Url;

abstract class BaseController
{
    protected function view(string $name, array $data = []): void
    {
        $root = dirname(__DIR__);
        $uiMode = Response::getUiMode();
        $layout = $root . '/View/layout.php';
        $tpl = $root . '/View/' . $name . '.php';
        if (!is_readable($tpl)) {
            throw new RuntimeException('View missing: ' . $name);
        }
        ob_start();
        render($tpl, array_merge($data, ['uiMode' => $uiMode]));
        $content = ob_get_clean();
        render($layout, array_merge($data, [
            'content' => $content,
            'uiMode' => $uiMode,
        ]));
    }

    protected function redirectToPath(string $path, array $query = []): never
    {
        Response::redirect(Url::to($path, $query));
    }

    protected function notFound(string $message = 'Ressource introuvable.'): never
    {
        Response::status(404);
        $this->view('errors/404', ['message' => $message]);
        exit;
    }

    protected function badRequest(string $message = 'Requête invalide.'): never
    {
        Response::status(400);
        $this->view('errors/400', ['message' => $message]);
        exit;
    }
}
