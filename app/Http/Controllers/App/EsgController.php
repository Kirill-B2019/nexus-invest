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
            'pending' => 5,
            'avg_rating' => 'B+',
            'green_share' => 38,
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

    /**
     * Демонстрационный реестр токенов ESG-эффекта.
     */
    public function tokens(): View
    {
        $tokens = [
            [
                'id' => 'HUM-WATER-26',
                'type' => 'Гуманитарный',
                'tone' => 'teal',
                'initiative' => '«Чистая вода — Поволжье»',
                'issued' => '4 800',
                'used' => 82,
                'verification' => 'Подтверждено',
                'verification_tone' => 'teal',
            ],
            [
                'id' => 'ECO-SCHOOL-26',
                'type' => 'Экологический',
                'tone' => 'lime',
                'initiative' => '«Солнечные школы»',
                'issued' => '1 900',
                'used' => 34,
                'verification' => 'В процессе',
                'verification_tone' => 'amber',
            ],
            [
                'id' => 'SOC-WARM-26',
                'type' => 'Социальный',
                'tone' => 'purple',
                'initiative' => '«Тёплые окна — детдома»',
                'issued' => '2 400',
                'used' => 71,
                'verification' => 'В процессе',
                'verification_tone' => 'amber',
            ],
        ];

        $events = [
            ['date' => '05.12.2026', 'title' => 'Погашено 380 токенов', 'detail' => 'модули 7–9: акты подтверждены', 'state' => 'done'],
            ['date' => '14.11.2026', 'title' => 'Выпущено 620 токенов', 'detail' => 'поступление донатов 620 000 ₽', 'state' => 'done'],
            ['date' => '02.11.2026', 'title' => 'Погашено 410 токенов', 'detail' => null, 'state' => 'done'],
            ['date' => '07.12.2026', 'title' => 'Ожидает верификации: 120 токенов', 'detail' => null, 'state' => 'active'],
        ];

        return view('app.pages.nexus.esg.tokens', compact('tokens', 'events'));
    }
}
