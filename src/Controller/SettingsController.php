<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';

use App\Http\Request;
use App\Http\Response;
use App\Http\Url;

final class SettingsController extends BaseController
{
    public function uiMode(): void
    {
        $mode = Request::queryString('mode', '');
        if ($mode !== 'compact' && $mode !== 'comfortable') {
            $this->badRequest('Mode UI invalide (compact ou comfortable attendu).');
        }
        Response::setCookieUiMode($mode);
        $return = Request::queryString('return', '');
        if ($return !== '' && str_starts_with($return, '/')) {
            Response::redirect(Url::to($return));
        }
        Response::redirect(Url::to('/agents'));
    }
}
