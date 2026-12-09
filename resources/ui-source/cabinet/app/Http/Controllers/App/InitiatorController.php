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
}
