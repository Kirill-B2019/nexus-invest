<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * |KB 2026-12-07 Дашборды по ролям НЕКСУС ЛК: инвестор, инициатор, эксперт,
 *               ESG-участник, аналитик, покупатель, администратор.
 *
 * Заменяет прежний DashboardController (3 дашборда). Представления
 * app.pages.nexus.* используют демо-данные до подключения моделей.
 */
class DashboardController extends Controller
{
    /**
     * Дашборд инвестора.
     */
    public function investor(): View
    {
        return view('app.pages.nexus.investor.dashboard');
    }

    /**
     * Дашборд инициатора.
     */
    public function initiator(): View
    {
        return view('app.pages.nexus.initiator.dashboard');
    }

    /**
     * Дашборд эксперта.
     */
    public function expert(): View
    {
        return view('app.pages.nexus.expert.dashboard');
    }

    /**
     * Дашборд ESG-участника.
     */
    public function esg(): View
    {
        return view('app.pages.nexus.esg.dashboard');
    }

    /**
     * Аналитика рынка (дашборд аналитика).
     */
    public function analyst(): View
    {
        return view('app.pages.nexus.analyst.dashboard');
    }

    /**
     * Дашборд покупателя.
     */
    public function buyer(): View
    {
        return view('app.pages.nexus.buyer.dashboard');
    }

    /**
     * Дашборд платформы (администратор).
     */
    public function admin(): View
    {
        return view('app.pages.nexus.admin.dashboard');
    }
}
