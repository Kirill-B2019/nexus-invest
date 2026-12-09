<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Страница мессенджера в ЛК. При настроенном TrueConf — веб-клиент TrueConf, иначе iframe Nmess.
 * Доступ: messenger-admin или (use-messenger + messenger_access).
 */
class NmessPageController extends Controller
{
    public function __invoke(): View
    {
        $useTrueConf = (bool) config('trueconf.client_id');

        return view('app.pages.messenger', ['use_trueconf' => $useTrueConf]);
    }
}
