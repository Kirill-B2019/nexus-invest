<?php

/*
|НЕКСУС ЛК 2026-12-07 Конфигурация закрытой части (личный кабинет).
|
| Назначение:
|  1. Единый источник навигации для сайдбара и топбара (layouts/nexus/partials/sidebar.blade.php).
|  2. Реестр ролей с их дашбордами — используется layout'ом для построения
|     меню по ролям текущего пользователя.
|
| Доступ всё равно проверяется middleware `role:...` на каждом маршруте (routes/lk.php),
| этот конфиг отвечает только за построение меню, а не за авторизацию.
*/

return [
    /*
    |----------------------------------------------------------------------
    | Роли закрытой части
    |----------------------------------------------------------------------
    | key    — slug роли Spatie Permission (должен совпадать с $user->hasRole(key))
    | label  — человекочитаемое название для чипа роли
    | dot    — цветовой тон индикатора (см. .nk-badge[data-tone=…])
    | dash   — имя маршрута дашборда роли
    */
    'roles' => [
        'investor'  => ['label' => 'Инвестор',      'dot' => 'lime',   'dash' => 'lk.dashboard.investor'],
        'initiator' => ['label' => 'Инициатор',     'dot' => 'teal',   'dash' => 'lk.dashboard.initiator'],
        'expert'    => ['label' => 'Эксперт',       'dot' => 'purple', 'dash' => 'lk.dashboard.expert'],
        'esg'       => ['label' => 'ESG-участник',  'dot' => 'teal',   'dash' => 'lk.dashboard.esg'],
        'analyst'   => ['label' => 'Аналитик',      'dot' => 'sky',    'dash' => 'lk.dashboard.analyst'],
        'buyer'     => ['label' => 'Покупатель',    'dot' => 'lime',   'dash' => 'lk.dashboard.buyer'],
        'admin'     => ['label' => 'Администратор', 'dot' => 'rose',   'dash' => 'lk.dashboard.admin'],
    ],

    /*
    |----------------------------------------------------------------------
    | Меню по ролям
    |----------------------------------------------------------------------
    | route — имя маршрута Laravel;
    | label — подпись;
    | icon  — ключ иконки x-nexus-icon;
    | match — доп. имена маршрутов, при которых пункт считается активным
    |         (например, страница экспертизы активирует «Задания на оценку»).
    */
    'menu' => [
        'investor' => [
            [
                'group' => 'Обзор',
                'items' => [
                    ['route' => 'lk.dashboard.investor', 'label' => 'Дашборд',      'icon' => 'grid'],
                    ['route' => 'lk.portfolio',          'label' => 'Портфель',     'icon' => 'layers'],
                ],
            ],
            [
                'group' => 'Возможности',
                'items' => [
                    ['route' => 'lk.projects.all', 'label' => 'Каталог проектов', 'icon' => 'search'],
                    ['route' => 'lk.strategy',     'label' => 'Инвест. стратегия', 'icon' => 'target'],
                ],
            ],
            [
                'group' => 'Финансы',
                'items' => [
                    ['route' => 'lk.wallet',  'label' => 'Кошелёк',    'icon' => 'wallet'],
                    ['route' => 'lk.reports', 'label' => 'Отчётность', 'icon' => 'doc'],
                ],
            ],
            [
                'group' => 'Сервисы',
                'items' => [
                    ['route' => 'lk.messenger',            'label' => 'Мессенджер Nmess', 'icon' => 'chat'],
                    ['route' => 'lk.notifications.index',  'label' => 'Уведомления',      'icon' => 'bell'],
                    ['route' => 'lk.profile.kyc',          'label' => 'Профиль и KYC',    'icon' => 'shield'],
                ],
            ],
        ],

        'initiator' => [
            [
                'group' => 'Обзор',
                'items' => [
                    ['route' => 'lk.dashboard.initiator', 'label' => 'Дашборд',   'icon' => 'grid'],
                    ['route' => 'lk.projects.my',         'label' => 'Мои проекты', 'icon' => 'layers'],
                ],
            ],
            [
                'group' => 'Проект',
                'items' => [
                    ['route' => 'lk.projects.create', 'label' => 'Новый проект',  'icon' => 'plus'],
                    ['route' => 'lk.projects.all',    'label' => 'Каталог платформы', 'icon' => 'search'],
                ],
            ],
            [
                'group' => 'Сервисы',
                'items' => [
                    ['route' => 'lk.messenger',           'label' => 'Мессенджер Nmess', 'icon' => 'chat'],
                    ['route' => 'lk.notifications.index', 'label' => 'Уведомления',      'icon' => 'bell'],
                    ['route' => 'lk.profile.kyc',         'label' => 'Профиль и KYC',    'icon' => 'shield'],
                ],
            ],
        ],

        'expert' => [
            [
                'group' => 'Обзор',
                'items' => [
                    ['route' => 'lk.dashboard.expert', 'label' => 'Дашборд',           'icon' => 'grid'],
                    ['route' => 'lk.expert.queue',     'label' => 'Задания на оценку', 'icon' => 'clock', 'match' => 'lk.expert.review'],
                ],
            ],
            [
                'group' => 'Сервисы',
                'items' => [
                    ['route' => 'lk.messenger',           'label' => 'Мессенджер Nmess', 'icon' => 'chat'],
                    ['route' => 'lk.notifications.index', 'label' => 'Уведомления',      'icon' => 'bell'],
                    ['route' => 'lk.profile.kyc',         'label' => 'Профиль и KYC',    'icon' => 'shield'],
                ],
            ],
        ],

        'esg' => [
            [
                'group' => 'Обзор',
                'items' => [
                    ['route' => 'lk.dashboard.esg', 'label' => 'Дашборд',        'icon' => 'grid'],
                    ['route' => 'lk.esg.registry',  'label' => 'Реестр инициатив', 'icon' => 'book'],
                ],
            ],
            [
                'group' => 'Оценка',
                'items' => [
                    ['route' => 'lk.esg.assessment', 'label' => 'Оценка ESG', 'icon' => 'leaf'],
                ],
            ],
            [
                'group' => 'Сервисы',
                'items' => [
                    ['route' => 'lk.messenger',           'label' => 'Мессенджер Nmess', 'icon' => 'chat'],
                    ['route' => 'lk.notifications.index', 'label' => 'Уведомления',      'icon' => 'bell'],
                    ['route' => 'lk.profile.kyc',         'label' => 'Профиль и KYC',    'icon' => 'shield'],
                ],
            ],
        ],

        'analyst' => [
            [
                'group' => 'Обзор',
                'items' => [
                    ['route' => 'lk.dashboard.analyst', 'label' => 'Аналитика рынка', 'icon' => 'chart'],
                    ['route' => 'lk.projects.all',      'label' => 'Каталог проектов', 'icon' => 'search'],
                ],
            ],
            [
                'group' => 'Сервисы',
                'items' => [
                    ['route' => 'lk.messenger',           'label' => 'Мессенджер Nmess', 'icon' => 'chat'],
                    ['route' => 'lk.notifications.index', 'label' => 'Уведомления',      'icon' => 'bell'],
                    ['route' => 'lk.profile.kyc',         'label' => 'Профиль и KYC',    'icon' => 'shield'],
                ],
            ],
        ],

        'buyer' => [
            [
                'group' => 'Обзор',
                'items' => [
                    ['route' => 'lk.dashboard.buyer', 'label' => 'Дашборд',     'icon' => 'grid'],
                    ['route' => 'lk.marketplace',     'label' => 'Маркетплейс', 'icon' => 'cart'],
                ],
            ],
            [
                'group' => 'Сделки',
                'items' => [
                    ['route' => 'lk.orders', 'label' => 'Мои заказы',     'icon' => 'check'],
                    ['route' => 'lk.tokens', 'label' => 'Токены эффекта', 'icon' => 'coin'],
                ],
            ],
            [
                'group' => 'Сервисы',
                'items' => [
                    ['route' => 'lk.messenger',           'label' => 'Мессенджер Nmess', 'icon' => 'chat'],
                    ['route' => 'lk.notifications.index', 'label' => 'Уведомления',      'icon' => 'bell'],
                    ['route' => 'lk.profile.kyc',         'label' => 'Профиль и KYC',    'icon' => 'shield'],
                ],
            ],
        ],

        'admin' => [
            [
                'group' => 'Обзор',
                'items' => [
                    ['route' => 'lk.dashboard.admin', 'label' => 'Дашборд платформы', 'icon' => 'grid'],
                    ['route' => 'lk.admin.users',     'label' => 'Пользователи и роли', 'icon' => 'users'],
                ],
            ],
            [
                'group' => 'Управление',
                'items' => [
                    ['route' => 'lk.admin.moderation', 'label' => 'Модерация проектов',  'icon' => 'shield'],
                    ['route' => 'lk.admin.settings',   'label' => 'Настройки платформы', 'icon' => 'settings'],
                ],
            ],
            [
                'group' => 'Сервисы',
                'items' => [
                    ['route' => 'lk.messenger',           'label' => 'Мессенджер Nmess', 'icon' => 'chat'],
                    ['route' => 'lk.notifications.index', 'label' => 'Уведомления',      'icon' => 'bell'],
                ],
            ],
        ],
    ],

    /*
    |----------------------------------------------------------------------
    | Карта статусов проектов/заявок → тон бейджа
    |----------------------------------------------------------------------
    | Используется x-nexus-badge: status → [подпись, tone].
    | Подписи дублируют App\Models\Project::statusLabel().
    */
    'statuses' => [
        'draft'      => ['Черновик',        'muted'],
        'moderation' => ['На модерации',    'amber'],
        'approved'   => ['Одобрен',         'lime'],
        'rejected'   => ['Отклонён',        'rose'],
        'funding'    => ['Сбор средств',    'teal'],
        'active'     => ['Реализация',      'teal'],
        'done'       => ['Завершён',        'sky'],
        'new'        => ['Новое',           'sky'],
        'in_progress'=> ['В работе',        'amber'],
        'completed'  => ['Выполнено',       'lime'],
        'overdue'    => ['Просрочено',      'rose'],
        'paid'       => ['Оплачен',         'lime'],
        'pending'    => ['Ожидает оплаты',  'amber'],
    ],
];
