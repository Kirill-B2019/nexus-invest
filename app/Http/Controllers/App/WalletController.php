<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * |KB 2026-12-07 Финансовый блок инвестора (НЕКСУС ЛК): кошелёк,
 *               отчётность, инвестиционная стратегия.
 *
 * Данные демонстрационные. Точки подключения моделей:
 *  - wallet:  счета пользователя (Wallet/Balance), транзакции (Transaction);
 *  - reports: документы отчётности по портфелю;
 *  - strategy: параметры риск-профиля инвестора.
 */
class WalletController extends Controller
{
    /**
     * Кошелёк: баланс, операции, пополнение/вывод.
     */
    public function wallet(): View
    {
        $wallet = [
            'balance'        => '1 240 500',
            'frozen'         => '180 000',
            'income_month'   => '64 200',
            'currency'       => '₽',
            'requisites_ok'  => true,
        ];

        $operations = [
            ['date' => '01.12.2026', 'type' => 'Дивиденды', 'project' => 'Межпоселковый газопровод', 'sum' => '+64 200 ₽', 'status' => 'completed', 'sum_class' => 'up'],
            ['date' => '28.11.2026', 'type' => 'Пополнение', 'project' => 'СБП · Т-Банк', 'sum' => '+300 000 ₽', 'status' => 'completed', 'sum_class' => 'up'],
            ['date' => '20.11.2026', 'type' => 'Инвестиция', 'project' => 'Логистический хаб М-4/ЦКАД', 'sum' => '−180 000 ₽', 'status' => 'completed', 'sum_class' => 'down'],
            ['date' => '15.11.2026', 'type' => 'Комиссия', 'project' => 'Вывод средств', 'sum' => '−2 450 ₽', 'status' => 'pending', 'sum_class' => 'down'],
            ['date' => '10.11.2026', 'type' => 'Дивиденды', 'project' => 'Солнечная станция «Заря»', 'sum' => '+41 900 ₽', 'status' => 'completed', 'sum_class' => 'up'],
        ];

        return view('app.pages.nexus.investor.wallet', compact('wallet', 'operations'));
    }

    /**
     * Отчётность: документы по портфелю и сделкам.
     */
    public function reports(): View
    {
        $reports = [
            ['name' => 'Брокерский отчёт — ноябрь 2026', 'meta' => '05.12.2026', 'size' => '1,8 МБ', 'tone' => 'lime', 'icon' => 'doc'],
            ['name' => 'Справка о доходах по дивидендам (за 9 мес.)', 'meta' => '28.11.2026', 'size' => '420 КБ', 'tone' => 'lime', 'icon' => 'doc'],
            ['name' => 'Отчёт проекта: Межпоселковый газопровод, Q3', 'meta' => '15.11.2026', 'size' => '6,2 МБ', 'tone' => 'teal', 'icon' => 'building'],
            ['name' => 'Отчёт проекта: Солнечная станция «Заря», Q3', 'meta' => '12.11.2026', 'size' => '4,9 МБ', 'tone' => 'teal', 'icon' => 'building'],
            ['name' => 'Налоговый расчёт (форма 2-НДФЛ, черновик)', 'meta' => '01.11.2026', 'size' => '310 КБ', 'tone' => 'purple', 'icon' => 'doc'],
        ];

        $summary = [
            ['k' => 'Документов за год', 'v' => '24'],
            ['k' => 'Ожидают подписи', 'v' => '1'],
            ['k' => 'Период хранения', 'v' => '5 лет'],
        ];

        return view('app.pages.nexus.investor.reports', compact('reports', 'summary'));
    }

    /**
     * Инвестиционная стратегия: риск-профиль и аллокация портфеля.
     */
    public function strategy(): View
    {
        $profile = [
            'name'      => 'Сбалансированный',
            'updated'   => '12.10.2026',
            'questionnaire_version' => 'v2.1',
        ];

        $allocation = [
            ['label' => 'Инфраструктура', 'value' => 45, 'tone' => 'lime'],
            ['label' => 'Энергетика и ESG', 'value' => 25, 'tone' => 'teal'],
            ['label' => 'Логистика', 'value' => 18, 'tone' => 'purple'],
            ['label' => 'Свободные средства', 'value' => 12, 'tone' => 'muted'],
        ];

        $limits = [
            ['k' => 'Макс. доля одного проекта', 'v' => '20%'],
            ['k' => 'Мин. диверсификация', 'v' => '5 проектов'],
            ['k' => 'Допустимый риск (СКО)', 'v' => '12%'],
            ['k' => 'Горизонт', 'v' => '36 мес.'],
        ];

        return view('app.pages.nexus.investor.strategy', compact('profile', 'allocation', 'limits'));
    }
}
