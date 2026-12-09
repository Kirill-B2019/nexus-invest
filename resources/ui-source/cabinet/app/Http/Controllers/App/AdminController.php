<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * |KB 2026-12-07 Кабинет администратора платформы (НЕКСУС ЛК):
 *               дашборд платформы, пользователи и роли, модерация, настройки.
 *
 * Данные демонстрационные. Точки подключения:
 *  - User + Spatie Role/Permission (участки «Пользователи и роли»);
 *  - Project::STATUS_MODERATION (очередь модерации — см. ProjectsController);
 *  - системные настройки платформы (config/БД).
 */
class AdminController extends Controller
{
    /**
     * Дашборд платформы.
     */
    public function dashboard(): View
    {
        $kpis = [
            ['label' => 'Пользователи (30 дней)', 'value' => '412', 'delta' => '+9,1%', 'trend' => 'up'],
            ['label' => 'Проектов на модерации', 'value' => '7', 'delta' => 'SLA 98%', 'trend' => 'flat'],
            ['label' => 'Объём сделок (месяц)', 'value' => '184', 'suffix' => 'млрд ₽', 'delta' => '+8,2%', 'trend' => 'up'],
            ['label' => 'Инциденты безопасности', 'value' => '0', 'delta' => 'за 30 дней', 'trend' => 'flat'],
        ];

        $queues = [
            ['name' => 'Модерация проектов', 'count' => 7, 'sla' => 'до 3 раб. дней', 'route' => 'lk.admin.moderation'],
            ['name' => 'Заявки на верификацию KYC', 'count' => 12, 'sla' => 'до 2 раб. дней', 'route' => 'lk.admin.users'],
            ['name' => 'Разбор обращений', 'count' => 4, 'sla' => 'до 24 часов', 'route' => 'lk.messenger'],
        ];

        $health = [
            ['k' => 'Очередь заданий (horizon)', 'v' => 'OK · 0 ошибок'],
            ['k' => 'Последний indicators:refresh', 'v' => '03.12.2026 04:00'],
            ['k' => 'Резервная копия БД', 'v' => '06.12.2026 03:00 · OK'],
            ['k' => 'Версия платформы', 'v' => config('app.name') . ' ЛК 2.0'],
        ];

        return view('app.pages.nexus.admin.dashboard', compact('kpis', 'queues', 'health'));
    }

    /**
     * Пользователи и роли.
     */
    public function users(): View
    {
        $users = [
            ['name' => 'Кирилл Б.', 'email' => 'k***@nexus-invest.fund', 'roles' => ['super-admin'], 'kyc' => 'approved', 'last' => 'сегодня, 14:02', 'status' => 'approved'],
            ['name' => 'Анна Смирнова', 'email' => 'a***@mail.ru', 'roles' => ['investor'], 'kyc' => 'approved', 'last' => 'вчера, 19:44', 'status' => 'approved'],
            ['name' => 'ООО «Газсервис»', 'email' => 'info@g***.ru', 'roles' => ['initiator'], 'kyc' => 'moderation', 'last' => 'вчера, 12:10', 'status' => 'moderation'],
            ['name' => 'Пётр Ковалёв', 'email' => 'p***@yandex.ru', 'roles' => ['expert'], 'kyc' => 'approved', 'last' => '03.12.2026', 'status' => 'approved'],
            ['name' => 'АО «ЭкоТех»', 'email' => 'esg@e***.ru', 'roles' => ['esg', 'buyer'], 'kyc' => 'approved', 'last' => '01.12.2026', 'status' => 'approved'],
            ['name' => 'Мария Л.', 'email' => 'm***@gmail.com', 'roles' => ['investor', 'buyer'], 'kyc' => 'pending', 'last' => '30.11.2026', 'status' => 'pending'],
        ];

        $roles = [
            ['name' => 'investor', 'label' => 'Инвестор', 'users' => 218, 'desc' => 'Портфель, кошелёк, каталог, отчётность'],
            ['name' => 'initiator', 'label' => 'Инициатор', 'users' => 64, 'desc' => 'Проекты, пошаговая форма, модерация'],
            ['name' => 'expert', 'label' => 'Эксперт', 'users' => 12, 'desc' => 'Задания на оценку, чек-листы'],
            ['name' => 'esg', 'label' => 'ESG-участник', 'users' => 8, 'desc' => 'Реестр инициатив, ESG-оценки'],
            ['name' => 'analyst', 'label' => 'Аналитик', 'users' => 3, 'desc' => 'Аналитика рынка, индикаторы'],
            ['name' => 'buyer', 'label' => 'Покупатель', 'users' => 96, 'desc' => 'Маркетплейс, заказы, токены эффекта'],
            ['name' => 'super-admin', 'label' => 'Супер-админ', 'users' => 2, 'desc' => 'Полный доступ, переключение ролей'],
        ];

        return view('app.pages.nexus.admin.users', compact('users', 'roles'));
    }

    /**
     * Модерация проектов.
     */
    public function moderation(): View
    {
        $queue = [
            ['id' => 217, 'name' => 'Модернизация мельзавода «Колос»', 'org' => 'КФХ «Колос»', 'amount' => '46 млн ₽', 'submitted' => '06.12.2026', 'docs' => 4, 'status' => 'new'],
            ['id' => 216, 'name' => 'Логистический хаб М-4/ЦКАД', 'org' => 'ООО «Логистика Юг»', 'amount' => '120 млн ₽', 'submitted' => '04.12.2026', 'docs' => 7, 'status' => 'moderation'],
            ['id' => 215, 'name' => 'Солнечная станция «Заря», 2-я очередь', 'org' => 'АО «Энергия Региона»', 'amount' => '85 млн ₽', 'submitted' => '02.12.2026', 'docs' => 5, 'status' => 'moderation'],
            ['id' => 212, 'name' => 'Ферма КРС «Придонье»', 'org' => 'ООО «Придонье»', 'amount' => '95 млн ₽', 'submitted' => '28.11.2026', 'docs' => 3, 'status' => 'rejected'],
        ];

        return view('app.pages.nexus.admin.moderation', compact('queue'));
    }

    /**
     * Настройки платформы.
     */
    public function settings(): View
    {
        $groups = [
            ['title' => 'Общие', 'items' => [
                ['k' => 'Название платформы', 'v' => config('app.name', 'НЕКСУС'), 'type' => 'text'],
                ['k' => 'Язык интерфейса по умолчанию', 'v' => 'Русский', 'type' => 'select'],
                ['k' => 'Часовой пояс операций', 'v' => 'Europe/Moscow', 'type' => 'select'],
            ]],
            ['title' => 'Доступы и роли', 'items' => [
                ['k' => 'Доступ к ЛК (access-lk)', 'v' => 'Только верифицированные', 'type' => 'select'],
                ['k' => 'Переключение ролей super-admin', 'v' => 'Включено', 'type' => 'toggle'],
                ['k' => 'Автовыход из ЛК', 'v' => '30 минут', 'type' => 'select'],
            ]],
            ['title' => 'Интеграции', 'items' => [
                ['k' => 'Nmess (мессенджер)', 'v' => 'Включён', 'type' => 'toggle'],
                ['k' => 'Индикаторы рынка (indicators:refresh)', 'v' => 'По расписанию', 'type' => 'toggle'],
                ['k' => 'Яндекс.Метрика', 'v' => 'Подключена', 'type' => 'toggle'],
            ]],
        ];

        return view('app.pages.nexus.admin.settings', compact('groups'));
    }
}
