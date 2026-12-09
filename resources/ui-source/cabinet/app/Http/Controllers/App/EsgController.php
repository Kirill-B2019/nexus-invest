<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * |KB 2026-12-07 Кабинет ESG-участника (НЕКСУС ЛК): дашборд,
 *               реестр инициатив, форма ESG-оценки.
 *
 * Данные демонстрационные. Точки подключения:
 *  - инициативы/проекты, ожидающие ESG-оценки;
 *  - методика оценки (критерии E/S/G), результаты и сертификаты.
 */
class EsgController extends Controller
{
    /**
     * Дашборд ESG-участника.
     */
    public function dashboard(): View
    {
        $stats = [
            'assessed_month' => 14,
            'pending'        => 5,
            'avg_rating'     => 'B+',
            'green_share'    => 38,
        ];

        $ratingTrend = [
            ['m' => 'Июн', 'v' => 42], ['m' => 'Июл', 'v' => 45], ['m' => 'Авг', 'v' => 41],
            ['m' => 'Сен', 'v' => 48], ['m' => 'Окт', 'v' => 52], ['m' => 'Ноя', 'v' => 55],
        ];

        return view('app.pages.nexus.esg.dashboard', compact('stats', 'ratingTrend'));
    }

    /**
     * Реестр инициатив на ESG-оценку.
     */
    public function registry(): View
    {
        $initiatives = [
            [
                'name' => 'Солнечная станция «Заря», 2-я очередь', 'org' => 'АО «Энергия Региона»',
                'category' => 'E — Возобновляемая энергия', 'rating' => 'A', 'status' => 'completed',
                'date' => '28.11.2026',
            ],
            [
                'name' => 'Межпоселковый газопровод (14 НП)', 'org' => 'ООО «Газсервис»',
                'category' => 'S — Инфраструктура для населения', 'rating' => 'B+', 'status' => 'in_progress',
                'date' => '02.12.2026',
            ],
            [
                'name' => 'Модернизация мельзавода «Колос»', 'org' => 'КФХ «Колос»',
                'category' => 'G — Корпоративное управление', 'rating' => '—', 'status' => 'new',
                'date' => '05.12.2026',
            ],
            [
                'name' => 'Логистический хаб М-4/ЦКАД', 'org' => 'ООО «Логистика Юг»',
                'category' => 'E — Снижение выбросов', 'rating' => '—', 'status' => 'pending',
                'date' => '06.12.2026',
            ],
        ];

        return view('app.pages.nexus.esg.registry', compact('initiatives'));
    }

    /**
     * Форма ESG-оценки инициативы.
     */
    public function assessment(int $initiativeId = 205): View
    {
        $initiative = [
            'id' => $initiativeId,
            'name' => 'Межпоселковый газопровод для 14 населённых пунктов',
            'org' => 'ООО «Газсервис»',
            'category' => 'S — Социальная инфраструктура',
            'amount' => '310 000 000 ₽',
        ];

        $criteria = [
            ['group' => 'E — Экология', 'items' => [
                ['name' => 'Снижение выбросов CO₂', 'score' => 4, 'max' => 5],
                ['name' => 'Влияние на экосистемы трассы', 'score' => 3, 'max' => 5],
            ]],
            ['group' => 'S — Социальная сфера', 'items' => [
                ['name' => 'Доступность энергоресурсов для населения', 'score' => 5, 'max' => 5],
                ['name' => 'Рабочие места в регионе', 'score' => 4, 'max' => 5],
            ]],
            ['group' => 'G — Управление', 'items' => [
                ['name' => 'Прозрачность отчётности', 'score' => 4, 'max' => 5],
                ['name' => 'Устойчивость структуры владения', 'score' => 3, 'max' => 5],
            ]],
        ];

        return view('app.pages.nexus.esg.assessment', compact('initiative', 'criteria'));
    }
}
