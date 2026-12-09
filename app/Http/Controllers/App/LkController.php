<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\LkRoleSwitchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * |KB 2025-02-18 Главная страница личного кабинета (/lk). Требует verified.
 * |KB 2025-03-12 Редирект на дашборд по роли: Инвестор, Инициатор, Эксперт.
 * |KB 2025-03-12 Супер-админ: редирект по выбранной роли в сессии.
 */
class LkController extends Controller
{
    public function __invoke(Request $request, LkRoleSwitchService $roleSwitch): View
    {
        $user = $request->user();
        $effectiveRole = $roleSwitch->getEffectiveRole($user);
        $roleConfig = config('lk.roles', []);
        $availableRoles = $effectiveRole !== null
            ? collect(array_keys(LkRoleSwitchService::SWITCHABLE_ROLES))
            : $user->getRoleNames()->filter(fn (string $role) => isset($roleConfig[$role]));

        $roles = $availableRoles
            ->filter(fn (string $role) => isset($roleConfig[$role]['dash']) && \Illuminate\Support\Facades\Route::has($roleConfig[$role]['dash']))
            ->map(fn (string $role) => [
                'key' => $role,
                'label' => $roleConfig[$role]['label'],
                'route' => route($roleConfig[$role]['dash']),
                'current' => $role === ($effectiveRole ?? $availableRoles->first()),
            ])
            ->values();

        $projects = Project::query()->where('user_id', $user->id);
        $attentionProjects = (clone $projects)
            ->where('status', Project::STATUS_REJECTED)
            ->latest('updated_at')
            ->take(3)
            ->get(['id', 'name', 'moderation_comment', 'updated_at']);

        $recentNotifications = $user->notifications()
            ->latest()
            ->take(5)
            ->get();

        return view('app.pages.lk', [
            'roles' => $roles,
            'projectsCount' => (clone $projects)->count(),
            'attentionProjects' => $attentionProjects,
            'unreadNotificationsCount' => $user->unreadNotifications()->count(),
            'recentNotifications' => $recentNotifications,
            'effectiveRole' => $effectiveRole,
            'hasInvestor' => $roleSwitch->hasEffectiveRole($user, 'investor'),
            'hasInitiator' => $roleSwitch->hasEffectiveRole($user, 'initiator'),
            'hasExpert' => $roleSwitch->hasEffectiveRole($user, 'expert'),
            'hasMessengerAccess' => $roleSwitch->hasEffectiveMessengerAccess($user),
            'hasManagementAccess' => $roleSwitch->hasEffectiveManagementAccess($user),
        ]);
    }
}
