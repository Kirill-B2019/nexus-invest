<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * |KB 2026-12-07 Кабинет эксперта (НЕКСУС ЛК): очередь заданий на оценку,
 *               рабочее место экспертизы.
 *
 * Данные демонстрационные. Точки подключения:
 *  - заявки на экспертизу (модель заявок/проектов со статусом на экспертизе);
 *  - чек-листы критериев, вердикты и документы по заявке.
 */
class ExpertController extends Controller
{
    /**
     * Очередь заданий на оценку.
     */
    public function queue(): View
    {
        $tasks = [
            [
                'id' => 214, 'name' => 'Мультимодальный логистический хаб М-4/ЦКАД',
                'initiator' => 'ООО «Логистика Юг»', 'amount' => '120 млн ₽', 'deadline' => '09.12.2026',
                'status' => 'in_progress', 'priority' => 'Высокий', 'docs' => 7,
            ],
            [
                'id' => 211, 'name' => 'Солнечная станция «Заря», 2-я очередь',
                'initiator' => 'АО «Энергия Региона»', 'amount' => '85 млн ₽', 'deadline' => '12.12.2026',
                'status' => 'new', 'priority' => 'Обычный', 'docs' => 5,
            ],
            [
                'id' => 205, 'name' => 'Межпоселковый газопровод (14 НП)',
                'initiator' => 'ООО «Газсервис»', 'amount' => '310 млн ₽', 'deadline' => '04.12.2026',
                'status' => 'overdue', 'priority' => 'Высокий', 'docs' => 9,
            ],
            [
                'id' => 198, 'name' => 'Модернизация мельзавода «Колос»',
                'initiator' => 'КФХ «Колос»', 'amount' => '46 млн ₽', 'deadline' => '20.12.2026',
                'status' => 'new', 'priority' => 'Обычный', 'docs' => 4,
            ],
        ];

        $stats = [
            'in_work' => 3, 'new' => 2, 'done_month' => 11, 'sla' => 96,
        ];

        return view('app.pages.nexus.expert.queue', compact('tasks', 'stats'));
    }

    /**
     * Рабочее место экспертизы: материалы заявки и чек-лист оценки.
     */
    public function review(int $applicationId = 214): View
    {
        $application = [
            'id' => $applicationId,
            'name' => 'Мультимодальный логистический хаб на пересечении М-4 и ЦКАД',
            'initiator' => 'ООО «Логистика Юг»',
            'region' => 'Московская область',
            'industry' => 'Логистика и склады',
            'amount' => '120 000 000 ₽',
            'duration' => '36 мес.',
            'yield' => '14,5%',
            'submitted' => '27.11.2026',
            'deadline' => '09.12.2026',
        ];

        $checklist = [
            ['criterion' => 'Юридическая структура сделки', 'score' => 4, 'note' => 'СПК оформлен корректно'],
            ['criterion' => 'Финансовая модель (NPV/IRR)', 'score' => 3, 'note' => 'Ставка дисконтирования завышена'],
            ['criterion' => 'Обеспечение и гарантии', 'score' => 4, 'note' => 'Залог земельного участка 2,1 га'],
            ['criterion' => 'Рынок и конкуренция', 'score' => 5, 'note' => 'Трафик М-4 подтверждён данными Автодора'],
            ['criterion' => 'Команда инициатора', 'score' => 3, 'note' => 'Опыт подтверждён частично'],
        ];

        $documents = [
            ['name' => 'Финансовая модель v4.xlsx', 'meta' => '27.11.2026', 'size' => '2,4 МБ', 'tone' => 'lime', 'icon' => 'doc'],
            ['name' => 'Технико-экономическое обоснование.pdf', 'meta' => '26.11.2026', 'size' => '8,1 МБ', 'tone' => 'lime', 'icon' => 'doc'],
            ['name' => 'Выписка ЕГРЮЛ.pdf', 'meta' => '25.11.2026', 'size' => '380 КБ', 'tone' => 'teal', 'icon' => 'building'],
            ['name' => 'Предварительный договор аренды.pdf', 'meta' => '20.11.2026', 'size' => '1,2 МБ', 'tone' => 'purple', 'icon' => 'doc'],
        ];

        return view('app.pages.nexus.expert.review', compact('application', 'checklist', 'documents'));
    }
}
