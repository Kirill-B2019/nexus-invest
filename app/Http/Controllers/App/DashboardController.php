<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * |KB 2025-03-12 Дашборды по ролям платформы: Инвестор, Инициатор, Эксперт.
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
    public function initiator(Request $request): View
    {
        return view('app.pages.nexus.initiator.dashboard', [
            'projectsCount' => Project::where('user_id', $request->user()->id)->count(),
        ]);
    }

    /**
     * Дашборд эксперта.
     */
    public function expert(): View
    {
        return view('app.pages.nexus.expert.dashboard', [
            'stats' => ['in_work' => 3, 'new' => 2, 'done_month' => 11, 'sla' => 96],
            'tasks' => [
                ['id' => 214, 'name' => 'Мультимодальный логистический хаб М-4/ЦКАД', 'initiator' => 'ООО «Логистика Юг»', 'amount' => '120 млн ₽', 'deadline' => '09.12.2026', 'status' => 'in_progress', 'docs' => 7],
                ['id' => 211, 'name' => 'Солнечная станция «Заря», 2-я очередь', 'initiator' => 'АО «Энергия Региона»', 'amount' => '85 млн ₽', 'deadline' => '12.12.2026', 'status' => 'new', 'docs' => 5],
                ['id' => 205, 'name' => 'Межпоселковый газопровод (14 НП)', 'initiator' => 'ООО «Газсервис»', 'amount' => '310 млн ₽', 'deadline' => '04.12.2026', 'status' => 'overdue', 'docs' => 9],
            ],
        ]);
    }
}
