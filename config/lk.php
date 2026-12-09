<?php

return [
    'require_email_verification' => (bool) env('LK_REQUIRE_EMAIL_VERIFICATION', false),
    'messenger_enabled' => (bool) env('LK_MESSENGER_ENABLED', false),
    // Меню описывает доступные пользователю разделы, но не заменяет проверку прав на маршрутах.
    'roles' => [
        'super-admin' => ['label' => 'Супер-администратор', 'dot' => 'rose', 'dash' => 'lk.admin.settings.index'],
        'investor' => ['label' => 'Инвестор', 'dot' => 'lime', 'dash' => 'lk.dashboard.investor'],
        'initiator' => ['label' => 'Инициатор', 'dot' => 'teal', 'dash' => 'lk.dashboard.initiator'],
        'expert' => ['label' => 'Эксперт', 'dot' => 'purple', 'dash' => 'lk.dashboard.expert'],
        'esg' => ['label' => 'ESG-участник · демо', 'dot' => 'teal', 'dash' => 'lk.dashboard.esg'],
        'analyst' => ['label' => 'Аналитик · демо', 'dot' => 'sky', 'dash' => 'lk.dashboard.analyst'],
        'buyer' => ['label' => 'Покупатель · демо', 'dot' => 'lime', 'dash' => 'lk.dashboard.buyer'],
        'admin' => ['label' => 'Администратор · демо', 'dot' => 'rose', 'dash' => 'lk.dashboard.admin'],
        'cabinet-user' => ['label' => 'Личный кабинет', 'dot' => 'teal', 'dash' => 'lk'],
        'roles-admin' => ['label' => 'Управление ролями', 'dot' => 'amber', 'dash' => 'lk.admin.roles.index'],
        'messenger-admin' => ['label' => 'Администратор мессенджера', 'dot' => 'teal', 'dash' => 'lk.admin.messenger'],
    ],
    'menu' => [
        'super-admin' => [
            ['group' => 'Управление', 'items' => [
                ['label' => 'Настройки кабинета', 'route' => 'lk.admin.settings.index', 'icon' => 'settings'],
                ['label' => 'Демо-обзор платформы', 'route' => 'lk.dashboard.admin', 'icon' => 'grid'],
                ['label' => 'Модерация проектов', 'route' => 'lk.admin.projects.moderation.index', 'icon' => 'check'],
                ['label' => 'Роли и права', 'route' => 'lk.admin.roles.index', 'icon' => 'users'],
                ['label' => 'Уведомления', 'route' => 'lk.admin.notifications.index', 'icon' => 'bell'],
                ['label' => 'Новости', 'route' => 'lk.admin.news-feed.index', 'icon' => 'doc'],
                ['label' => 'Мессенджер', 'route' => 'lk.admin.messenger', 'icon' => 'chat', 'feature' => 'messenger_enabled'],
            ]],
        ],
        'investor' => [
            ['group' => 'Инвестиции', 'items' => [
                ['label' => 'Обзор', 'route' => 'lk.dashboard.investor', 'icon' => 'grid'],
                ['label' => 'Портфель', 'route' => 'lk.portfolio', 'icon' => 'chart'],
                ['label' => 'Каталог проектов', 'route' => 'lk.projects.all', 'icon' => 'building'],
                ['label' => 'Инвестиционная стратегия', 'route' => 'lk.strategy', 'icon' => 'target'],
                ['label' => 'Кошелёк · демо', 'route' => 'lk.wallet', 'icon' => 'wallet'],
                ['label' => 'Отчётность · демо', 'route' => 'lk.reports', 'icon' => 'doc'],
            ]],
        ],
        'initiator' => [
            ['group' => 'Проекты', 'items' => [
                ['label' => 'Обзор', 'route' => 'lk.dashboard.initiator', 'icon' => 'grid'],
                ['label' => 'Мои проекты', 'route' => 'lk.projects.my', 'icon' => 'building'],
                ['label' => 'Создать проект', 'route' => 'lk.projects.create', 'icon' => 'plus'],
                ['label' => 'Мастер проекта · демо', 'route' => 'lk.project.wizard', 'icon' => 'edit'],
                ['label' => 'Кошелёк · демо', 'route' => 'lk.wallet', 'icon' => 'wallet'],
                ['label' => 'Отчётность · демо', 'route' => 'lk.initiator.reports', 'icon' => 'doc'],
            ]],
        ],
        'expert' => [
            ['group' => 'Экспертиза', 'items' => [
                ['label' => 'Обзор', 'route' => 'lk.dashboard.expert', 'icon' => 'grid'],
                ['label' => 'Задания на оценку · демо', 'route' => 'lk.expert.queue', 'icon' => 'clock'],
            ]],
        ],
        'esg' => [
            ['group' => 'ESG · демо', 'items' => [
                ['label' => 'Обзор', 'route' => 'lk.dashboard.esg', 'icon' => 'grid'],
                ['label' => 'Реестр инициатив', 'route' => 'lk.esg.registry', 'icon' => 'book'],
                ['label' => 'Оценка инициативы', 'route' => 'lk.esg.assessment', 'icon' => 'leaf'],
                ['label' => 'Токены эффекта · демо', 'route' => 'lk.esg.tokens', 'icon' => 'coin'],
            ]],
        ],
        'analyst' => [
            ['group' => 'Аналитика · демо', 'items' => [
                ['label' => 'Обзор рынка', 'route' => 'lk.dashboard.analyst', 'icon' => 'chart'],
                ['label' => 'Каталог проектов', 'route' => 'lk.projects.all', 'icon' => 'building'],
            ]],
        ],
        'buyer' => [
            ['group' => 'Покупатель · демо', 'items' => [
                ['label' => 'Обзор', 'route' => 'lk.dashboard.buyer', 'icon' => 'grid'],
                ['label' => 'Маркетплейс эффектов', 'route' => 'lk.marketplace', 'icon' => 'cart'],
                ['label' => 'Мои заказы', 'route' => 'lk.orders', 'icon' => 'check'],
                ['label' => 'Токены эффекта', 'route' => 'lk.tokens', 'icon' => 'coin'],
            ]],
        ],
        'admin' => [
            ['group' => 'Администратор · демо и рабочие разделы', 'items' => [
                ['label' => 'Обзор платформы · демо', 'route' => 'lk.dashboard.admin', 'icon' => 'grid'],
                ['label' => 'Настройки кабинета', 'route' => 'lk.admin.settings.index', 'icon' => 'settings'],
                ['label' => 'Модерация проектов', 'route' => 'lk.admin.projects.moderation.index', 'icon' => 'check'],
                ['label' => 'Роли и права', 'route' => 'lk.admin.roles.index', 'icon' => 'users'],
                ['label' => 'Новости', 'route' => 'lk.admin.news-feed.index', 'icon' => 'doc'],
            ]],
        ],
        'cabinet-user' => [],
        'roles-admin' => [
            ['group' => 'Управление доступом', 'items' => [
                ['label' => 'Роли и права', 'route' => 'lk.admin.roles.index', 'icon' => 'users'],
            ]],
        ],
        'messenger-admin' => [
            ['group' => 'Мессенджер', 'items' => [
                ['label' => 'Доступ к мессенджеру', 'route' => 'lk.admin.messenger', 'icon' => 'chat', 'feature' => 'messenger_enabled'],
            ]],
        ],
    ],
    'statuses' => [
        'draft' => ['Черновик', 'muted'],
        'moderation' => ['На модерации', 'amber'],
        'approved' => ['Одобрен', 'lime'],
        'rejected' => ['Отклонён', 'rose'],
        'funding' => ['Сбор средств', 'teal'],
        'active' => ['Реализация', 'teal'],
        'done' => ['Завершён', 'sky'],
        'new' => ['Новое', 'sky'],
        'in_progress' => ['В работе', 'amber'],
        'completed' => ['Выполнено', 'lime'],
        'overdue' => ['Просрочено', 'rose'],
        'paid' => ['Оплачен', 'lime'],
        'pending' => ['Ожидает оплаты', 'amber'],
    ],
];
