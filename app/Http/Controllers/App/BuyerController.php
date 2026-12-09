<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * |KB 2026-12-07 Кабинет покупателя эффектов (НЕКСУС ЛК): дашборд,
 *               маркетплейс, заказы, токены эффекта.
 *
 * Данные демонстрационные. Точки подключения:
 *  - каталог позиций маркетплейса (эффекты/квоты/объёмы);
 *  - заказы (модель заказов) и реестр токенов эффекта.
 */
class BuyerController extends Controller
{
    /**
     * Дашборд покупателя.
     */
    public function dashboard(): View
    {
        $stats = [
            ['label' => 'Активных заказов', 'value' => '3', 'delta' => '1 — ожидает оплаты', 'trend' => 'flat'],
            ['label' => 'Токенов эффекта', 'value' => '12 400', 'suffix' => 'т CO₂-экв.', 'delta' => '+2 100 за месяц', 'trend' => 'up'],
            ['label' => 'Расходы за квартал', 'value' => '1 860', 'suffix' => 'тыс ₽', 'delta' => '−6% к плану', 'trend' => 'down'],
            ['label' => 'Доля «зелёных» закупок', 'value' => '34', 'suffix' => '%', 'delta' => 'цель 2026 — 40%', 'trend' => 'up'],
        ];

        $ordersShort = [
            ['id' => 'ЭФ-1024', 'item' => 'Солнечная энергия, МВт·ч', 'sum' => '620 000 ₽', 'status' => 'pending', 'date' => '05.12.2026'],
            ['id' => 'ЭФ-1019', 'item' => 'Углеродные кредиты (регион)', 'sum' => '180 000 ₽', 'status' => 'paid', 'date' => '28.11.2026'],
            ['id' => 'ЭФ-1015', 'item' => 'Замещение сетевого газа', 'sum' => '410 000 ₽', 'status' => 'completed', 'date' => '14.11.2026'],
        ];

        return view('app.pages.nexus.buyer.dashboard', compact('stats', 'ordersShort'));
    }

    /**
     * Маркетплейс эффектов.
     */
    public function marketplace(): View
    {
        $items = [
            [
                'name' => 'Солнечная энергия «Заря»', 'org' => 'АО «Энергия Региона»',
                'unit' => 'МВт·ч', 'price' => '3 100 ₽', 'volume' => 'до 500 МВт·ч',
                'meta' => 'Поставка с 01.01.2027 · ESG-рейтинг A', 'status' => 'approved',
            ],
            [
                'name' => 'Углеродные кредиты (лесовосстановление)', 'org' => 'ООО «ЛесФонд»',
                'unit' => 'т CO₂-экв.', 'price' => '1 450 ₽', 'volume' => 'до 2 000 т',
                'meta' => 'Верификация РОО · партия 2026 года', 'status' => 'approved',
            ],
            [
                'name' => 'Замещение сетевого газа', 'org' => 'ООО «Газсервис»',
                'unit' => 'т газа', 'price' => '6 200 ₽', 'volume' => 'до 400 т',
                'meta' => 'Проект «Межпоселковый газопровод» · рейтинг B+', 'status' => 'funding',
            ],
            [
                'name' => 'Вторичные полимеры', 'org' => 'ООО «ЭкоТех»',
                'unit' => 'т сырья', 'price' => '42 000 ₽', 'volume' => 'до 120 т',
                'meta' => 'Отгрузка в течение 14 дней', 'status' => 'active',
            ],
        ];

        return view('app.pages.nexus.buyer.marketplace', compact('items'));
    }

    /**
     * Мои заказы.
     */
    public function orders(): View
    {
        $orders = [
            ['id' => 'ЭФ-1024', 'item' => 'Солнечная энергия, 200 МВт·ч', 'seller' => 'АО «Энергия Региона»', 'sum' => '620 000 ₽', 'status' => 'pending', 'date' => '05.12.2026'],
            ['id' => 'ЭФ-1019', 'item' => 'Углеродные кредиты, 120 т', 'seller' => 'ООО «ЛесФонд»', 'sum' => '180 000 ₽', 'status' => 'paid', 'date' => '28.11.2026'],
            ['id' => 'ЭФ-1015', 'item' => 'Замещение сетевого газа, 60 т', 'seller' => 'ООО «Газсервис»', 'sum' => '410 000 ₽', 'status' => 'completed', 'date' => '14.11.2026'],
            ['id' => 'ЭФ-1008', 'item' => 'Вторичные полимеры, 25 т', 'seller' => 'ООО «ЭкоТех»', 'sum' => '650 000 ₽', 'status' => 'completed', 'date' => '02.11.2026'],
        ];

        return view('app.pages.nexus.buyer.orders', compact('orders'));
    }

    /**
     * Токены эффекта: реестр холдинга покупателя.
     */
    public function tokens(): View
    {
        $total = ['count' => '12 400', 'co2' => '9 860 т CO₂-экв.', 'energy' => '3 120 МВт·ч'];

        $tokens = [
            ['id' => 'TE-2026-0812', 'project' => 'Солнечная станция «Заря»', 'type' => 'МВт·ч', 'volume' => '1 200', 'issued' => '01.10.2026', 'expires' => '31.12.2027', 'status' => 'active'],
            ['id' => 'TE-2026-0794', 'project' => 'Лесовосстановление (РОО)', 'type' => 'т CO₂', 'volume' => '2 100', 'issued' => '18.09.2026', 'expires' => '—', 'status' => 'active'],
            ['id' => 'TE-2026-0651', 'project' => 'Межпоселковый газопровод', 'type' => 'т газа', 'volume' => '660', 'issued' => '02.08.2026', 'expires' => '30.06.2027', 'status' => 'active'],
            ['id' => 'TE-2025-1143', 'project' => 'Вторичные полимеры', 'type' => 'т сырья', 'volume' => '180', 'issued' => '11.03.2025', 'expires' => '10.03.2026', 'status' => 'completed'],
        ];

        return view('app.pages.nexus.buyer.tokens', compact('total', 'tokens'));
    }
}
