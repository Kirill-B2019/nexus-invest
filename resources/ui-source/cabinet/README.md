# НЕКСУС ЛК — Laravel + AlpineJS (закрытая часть)

Переработка HTML-прототипа личного кабинета nexus-invest.fund в код для репозитория
**Kirill-B2019/nexus-invest** (Laravel + Blade + Tailwind + Vite + Alpine 3 + Spatie Permission).

- Тёмная тема НЕКСУС и токены из общего бренд-кита `../brand-kit/tokens.css`
- Шрифт Manrope для заголовков и текста — через fonts.bunny.net
- Логотип `public/assets/imgs/template/logo-only.svg`; роли отображаются селектором
- Всё взаимодействие — Alpine 3 в стиле репо (`alpine:init` + `Alpine.data`), без jQuery
- Стили автономны (`resources/css/nexus-lk.css`, префикс `.nk-`) и не конфликтуют с Dore-темой старых страниц

## Что внутри

```
nexus-lk/
├── routes/lk.php                     # ЗАМЕНА: все прежние маршруты + новые по ролям
├── config/lk.php                     # НОВЫЙ: меню по ролям, реестр ролей, карта статусов
├── vite.config.js                    # ЗАМЕНА: + resources/css/nexus-lk.css в input
├── docs/INTEGRATION.md               # пошаговое подключение (7 шагов)
├── app/Http/Controllers/App/
│   ├── DashboardController.php       # ЗАМЕНА: 7 дашбордов (было 3)
│   ├── WalletController.php          # кошелёк, отчётность, стратегия
│   ├── ExpertController.php          # очередь заданий, рабочее место экспертизы
│   ├── EsgController.php             # дашборд ESG, реестр инициатив, форма оценки
│   ├── AnalystController.php         # аналитика рынка
│   ├── BuyerController.php           # дашборд, маркетплейс, заказы, токены
│   ├── AdminController.php           # дашборд платформы, пользователи, модерация, настройки
│   ├── InitiatorController.php       # демо-визард «Новый проект»
│   └── LkProfileController.php       # профиль и KYC
├── resources/css/nexus-lk.css        # дизайн-токены НЕКСУС + компоненты (.nk-*)
├── resources/js/lk/                  # Alpine-модули: index, nkShell, nkDropdown,
│                                     # nkTabs, nkFilter, nkModal, nkWizard, nkCalc
├── resources/js/app.js               # ЗАМЕНА: + строка import './lk';
└── resources/views/
    ├── layouts/nexus/                # мастер-layout lk.blade.php + partials (sidebar/topbar/footer/flash)
    ├── components/nexus/             # x-nexus-*: icon, badge, stat, progress, page-header,
    │                                 # project-card, kpi, timeline, doc-row, empty, demo, ico-tile
    └── app/pages/
        ├── nexus/                    # 19 новых экранов по ролям (investor/initiator/expert/
        │                             # esg/analyst/buyer/admin/common)
        └── projects/                 # ЗАМЕНЫ view: portfolio, all, my (тёмная тема)
```

## Экраны (7 ролей)

| Роль | Экраны |
|---|---|
| Инвестор | Дашборд, Портфель*, Каталог*, Кошелёк, Отчётность, Инвест. стратегия |
| Инициатор | Дашборд, Мои проекты* (реальные `$projects`), Демо-визард «Новый проект» |
| Эксперт | Дашборд, Очередь заданий, Рабочее место экспертизы |
| ESG-участник | Дашборд, Реестр инициатив, Форма ESG-оценки |
| Аналитик | Аналитика рынка |
| Покупатель | Дашборд, Маркетплейс, Мои заказы, Токены эффекта |
| Администратор | Дашборд платформы, Пользователи и роли, Модерация, Настройки |
| Общие | Мессенджер Nmess (оболочка), Уведомления (оболочка), Профиль и KYC |

`*` — маршруты `lk.portfolio`, `lk.projects.all`, `lk.projects.my` сохранены;
заменены только их view-файлы, имена маршрутов и контроллеры не менялись.

## Быстрый старт

1. Скопируйте файлы поверх репозитория (конфликтов нет: все новые пути, замены перечислены выше).
2. Выполните шаги `docs/INTEGRATION.md` (vite-конфиг, app.js, меню — уже включены в пакет).
3. `npm run dev` (или `npm run build`) и перейдите на `/lk`.

Подробная инструкция, карта маршрутов и план подключения моделей — в `docs/INTEGRATION.md`.
