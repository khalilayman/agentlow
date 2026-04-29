<?php

declare(strict_types=1);

$root = dirname(__DIR__);

require_once $root . '/src/View/helpers.php';
require_once $root . '/src/Controller/BaseController.php';
require_once $root . '/src/Controller/AgentController.php';
require_once $root . '/src/Controller/RunController.php';
require_once $root . '/src/Controller/SettingsController.php';

use App\Http\Request;
use App\Http\Response;
use App\Http\Url;

$path = Request::path();
$method = Request::method();

if ($path === '/' && $method === 'GET') {
    Response::redirect(Url::to('/agents'));
}

if ($path === '/agents' && $method === 'GET') {
    (new AgentController())->index();
    exit;
}

if ($path === '/agents/new' && $method === 'GET') {
    (new AgentController())->newForm();
    exit;
}

if ($path === '/agents/create' && $method === 'POST') {
    (new AgentController())->create();
    exit;
}

if ($path === '/agents/show' && $method === 'GET') {
    (new AgentController())->show();
    exit;
}

if ($path === '/runs' && $method === 'GET') {
    (new RunController())->index();
    exit;
}

if ($path === '/runs/create' && $method === 'POST') {
    (new RunController())->create();
    exit;
}

if ($path === '/runs/show' && $method === 'GET') {
    (new RunController())->show();
    exit;
}

if ($path === '/settings/ui-mode' && $method === 'GET') {
    (new SettingsController())->uiMode();
    exit;
}

$fallback = new class () extends BaseController {
    public function missing(): never
    {
        $this->notFound('Page non trouvée.');
    }
};
$fallback->missing();
