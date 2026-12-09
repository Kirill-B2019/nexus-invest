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

        $kyc = [
            'level'       => 'Базовый',
            'next'        => 'Расширенный',
            'status'      => 'approved',
            'steps'       => [
                ['title' => 'Регистрация и подтверждение e-mail', 'meta' => 'Выполнено · 12.09.2026', 'state' => 'done'],
                ['title' => 'Паспортные данные', 'meta' => 'Выполнено · 14.09.2026', 'state' => 'done'],
                ['title' => 'Подтверждение телефона', 'meta' => 'Выполнено · 14.09.2026', 'state' => 'done'],
                ['title' => 'Загрузка документов (расширенный KYC)', 'meta' => 'Ожидает загрузки', 'state' => 'active'],
                ['title' => 'Проверка комплаенсом', 'meta' => '1 рабочий день', 'state' => ''],
            ],
            'limits_now'  => 'до 100 000 ₽ в сделке',
            'limits_next' => 'без ограничений',
        ];

        $documents = [
            ['name' => 'Паспорт РФ (разворот)', 'meta' => '14.09.2026', 'size' => '2,3 МБ', 'tone' => 'lime', 'icon' => 'doc'],
            ['name' => 'СНИЛС', 'meta' => '14.09.2026', 'size' => '1,1 МБ', 'tone' => 'teal', 'icon' => 'doc'],
            ['name' => 'Документ юр. лица (если применимо)', 'meta' => '—', 'size' => '', 'tone' => null, 'icon' => 'lock'],
        ];

        return view('app.pages.nexus.common.profile', [
            'user'      => $user,
            'kyc'       => $kyc,
            'documents' => $documents,
        ]);
    }
}
