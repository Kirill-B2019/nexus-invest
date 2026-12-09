<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * |KB 2026-12-07 Профиль и KYC (НЕКСУС ЛК): персональные данные,
 *               верификация, безопасность.
 *
 * Данные демонстрационные. Точки подключения:
 *  - App\Http\Controllers\ProfileController (основной профиль, route profile.edit);
 *  - KYC-статус пользователя, документы верификации.
 */
class LkProfileController extends Controller
{
    /**
     * Профиль и KYC.
     */
    public function kyc(Request $request): View
    {
        $user = $request->user();
        $roleLabels = config('lk.roles', []);

        $roles = $user->getRoleNames()
            ->map(fn (string $role) => $roleLabels[$role]['label'] ?? $role)
            ->values();

        return view('app.pages.nexus.common.profile', [
            'user' => $user,
            'roles' => $roles,
        ]);
    }
}
