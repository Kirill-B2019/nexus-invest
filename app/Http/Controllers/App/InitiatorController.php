<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * |KB 2026-12-07 Демонстрационный мастер «Новый проект» (НЕКСУС ЛК).
 *
 * Страница показывает целевой UX пошаговой формы (5 шагов) на Alpine (nkWizard).
 * Рабочая форма создания/редактирования остаётся на прежних маршрутах
 * lk.projects.create / lk.projects.edit (ProjectsController) до миграции.
 *
 * После валидации UX перенесите разметку шагов в app.pages.projects.create,
 * сохранив имена полей, экшены и dictionaries из ProjectFormDictionaryService.
 */
class InitiatorController extends Controller
{
    /**
     * Демо-мастер создания проекта (без записи в БД).
     */
    public function wizard(): View
    {
        return view('app.pages.nexus.initiator.project-create');
    }

    /**
     * Демонстрационная отчётность инициатора; отправка и файлы пока не сохраняются.
     */
    public function reports(): View
    {
        $reports = [
            [
                'name' => 'Целевое использование — этап 2',
                'detail' => 'освоение 58% · 2 файла приложено',
                'project' => 'Приволжье-2',
                'period' => '11.2026',
                'status' => 'Черновик · дедлайн 09.12',
                'tone' => 'amber',
                'action' => 'Дозаполнить',
            ],
            [
                'name' => 'Целевое использование — этап 1',
                'detail' => 'освоение 100%',
                'project' => 'Приволжье-2',
                'period' => '09.2026',
                'status' => 'Верифицировано',
                'tone' => 'teal',
                'action' => null,
            ],
            [
                'name' => 'Операционная отчётность',
                'detail' => '39,4 км из 68 км · фотофиксация',
                'project' => 'Приволжье-2',
                'period' => '11.2026',
                'status' => 'На верификации',
                'tone' => 'purple',
                'action' => null,
            ],
            [
                'name' => 'Целевое использование — этап 3',
                'detail' => 'освоение 74%',
                'project' => 'Сызрань-Терминал',
                'period' => '11.2026',
                'status' => 'Возвращено: нет актов',
                'tone' => 'rose',
                'action' => 'Исправить',
            ],
            [
                'name' => 'Целевое использование — этап 2',
                'detail' => 'освоение 100%',
                'project' => 'Сызрань-Терминал',
                'period' => '08.2026',
                'status' => 'Верифицировано',
                'tone' => 'teal',
                'action' => null,
            ],
        ];

        return view('app.pages.nexus.initiator.reports', compact('reports'));
    }
}
