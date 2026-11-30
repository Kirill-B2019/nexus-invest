<?php

namespace App\Http\Controllers;

/**
 * |KB 2026-11-28 Страница «Лаборатория НЕКСУС» (публичная часть).
 */
class NexusLabController extends Controller
{
    /**
     * Display the nexus lab page.
     */
    public function __invoke()
    {
        return view('public-sections.nexus-lab', [
            'title' => __('Лаборатория НЕКСУС'),
            'description' => __('Лаборатория НЕКСУС для исследования, проектирования и запуска цифровых продуктов: архитектура, код, финансы и право в одном проектном потоке.'),
        ]);
    }
}
