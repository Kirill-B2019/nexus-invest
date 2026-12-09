<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * |KB 2026-12-07 Аналитика рынка (НЕКСУС ЛК): макро-индикаторы платформы,
 *               динамика сегментов, лидеры и тренды.
 *
 * Данные демонстрационные. Точки подключения:
 *  - App\Models\IndicatorSource / CfaMarketRu / RwaGlobal / SmeFinance;
 *  - периодические отчёты indicators:refresh (см. bootstrap/app.php).
 */
class AnalystController extends Controller
{
    /**
     * Аналитика рынка.
     */
    public function dashboard(): View
    {
        $kpis = [
            ['label' => 'Объём рынка ЦФА РФ', 'value' => '184', 'suffix' => 'млрд ₽', 'delta' => '+8,2% м/м', 'trend' => 'up'],
            ['label' => 'Активных проектов', 'value' => '37', 'delta' => '+4 за месяц', 'trend' => 'up'],
            ['label' => 'Средняя доходность', 'value' => '13,8', 'suffix' => '%', 'delta' => '−0,4 п.п.', 'trend' => 'down'],
            ['label' => 'Горизонт сделок', 'value' => '26', 'suffix' => 'мес.', 'delta' => 'стабильно', 'trend' => 'flat'],
        ];

        $volumeByMonth = [
            ['m' => 'Июн', 'v' => 142], ['m' => 'Июл', 'v' => 151], ['m' => 'Авг', 'v' => 148],
            ['m' => 'Сен', 'v' => 161], ['m' => 'Окт', 'v' => 170], ['m' => 'Ноя', 'v' => 184],
        ];

        $segments = [
            ['label' => 'Инфраструктура', 'value' => 38, 'tone' => 'lime'],
            ['label' => 'Энергетика', 'value' => 22, 'tone' => 'teal'],
            ['label' => 'АПК и переработка', 'value' => 17, 'tone' => 'purple'],
            ['label' => 'Логистика', 'value' => 14, 'tone' => 'sky'],
            ['label' => 'Прочее', 'value' => 9, 'tone' => 'muted'],
        ];

        $topProjects = [
            ['name' => 'Логистический хаб М-4/ЦКАД', 'segment' => 'Логистика', 'amount' => '120 млн ₽', 'yield' => '14,5%', 'progress' => 68],
            ['name' => 'Межпоселковый газопровод (14 НП)', 'segment' => 'Инфраструктура', 'amount' => '310 млн ₽', 'yield' => '12,0%', 'progress' => 54],
            ['name' => 'Солнечная станция «Заря», 2-я очередь', 'segment' => 'Энергетика', 'amount' => '85 млн ₽', 'yield' => '15,2%', 'progress' => 41],
            ['name' => 'Модернизация мельзавода «Колос»', 'segment' => 'АПК', 'amount' => '46 млн ₽', 'yield' => '13,0%', 'progress' => 27],
        ];

        return view('app.pages.nexus.analyst.dashboard', compact('kpis', 'volumeByMonth', 'segments', 'topProjects'));
    }
}
