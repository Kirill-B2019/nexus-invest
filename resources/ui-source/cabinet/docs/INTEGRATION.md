# Интеграция НЕКСУС ЛК в nexus-invest

Пошаговое подключение пакета к репозиторию. Порядок шагов важен.

## Шаг 0. Резервная копия

```bash
git checkout -b feat/nexus-lk
```

## Шаг 1. Скопировать файлы пакета

Все пути пакета соответствуют путям репозитория. Конфликтов с существующими
файлами нет, кроме трёх замен:

| Файл пакета | Действие в репо |
|---|---|
| `routes/lk.php` | заменить (все прежние маршруты сохранены 1:1, добавлены новые) |
| `vite.config.js` | заменить (добавлен `resources/css/nexus-lk.css` в input) |
| `resources/js/app.js` | заменить (добавлен `import './lk';`) |
| `app/Http/Controllers/App/DashboardController.php` | заменить (7 дашбордов вместо 3; сигнатуры методов прежние) |
| `resources/views/app/pages/projects/portfolio.blade.php` | заменить view (тёмная тема) |
| `resources/views/app/pages/projects/all.blade.php` | заменить view (тёмная тема) |
| `resources/views/app/pages/projects/my.blade.php` | заменить view (тёмная тема, работает с пагинатором `$projects`) |

Остальное — новые файлы: `config/lk.php`, контроллеры, `resources/css/nexus-lk.css`,
`resources/js/lk/*`, `resources/views/layouts/nexus/**`, `resources/views/components/nexus/**`,
`resources/views/app/pages/nexus/**`.

## Шаг 2. Кэш конфига

```bash
php artisan config:clear
php artisan optimize:clear
```

## Шаг 3. Сборка ассетов

```bash
npm install        # если не установлено
npm run dev        # режим разработки
# или
npm run build      # production
```

Пакет уже содержит обновлённые `vite.config.js` и `resources/js/app.js`.
Если ваш `app.js` отличается — достаточно добавить одну строку после импорта audiences:

```js
import './lk'; // НЕКСУС ЛК: Alpine-модули закрытой части
```

## Шаг 4. Проверка ролей

Меню строится из `config/lk.php` по ролям Spatie (`$user->hasRole(key)`).
Ключи ролей в конфиге: `investor`, `initiator`, `expert`, `esg`, `analyst`,
`buyer`, `admin` (в репо используется `super-admin` — он видит все разделы).

Если роль ESG/аналитика/покупателя ещё не заведена:

```bash
php artisan tinker
>>> $r = \Spatie\Permission\Models\Role::create(['name' => 'esg']);
>>> $user = \App\Models\User::find(1);
>>> $user->assignRole('esg');
```

## Шаг 5. Проверка маршрутов

```bash
php artisan route:list --path=lk
```

Новые маршруты:

| Маршрут | Имя | Роль |
|---|---|---|
| `/lk` | `lk` | `access-lk`; общий обзор аккаунта |
| `/lk/projects` | `lk.projects.all` | super-admin\|investor\|analyst |
| `/lk/projects/demo/{slug}` | `lk.projects.demo` | super-admin\|investor\|analyst |
| `/lk/esg` | `lk.dashboard.esg` | super-admin\|esg |
| `/lk/analyst` | `lk.dashboard.analyst` | super-admin\|analyst |
| `/lk/buyer` | `lk.dashboard.buyer` | super-admin\|buyer |
| `/lk/admin` | `lk.dashboard.admin` | super-admin |
| `/lk/wallet` | `lk.wallet` | super-admin\|investor |
| `/lk/reports` | `lk.reports` | super-admin\|investor |
| `/lk/strategy` | `lk.strategy` | super-admin\|investor |
| `/lk/expert/queue` | `lk.expert.queue` | super-admin\|expert |
| `/lk/expert/review/{id?}` | `lk.expert.review` | super-admin\|expert |
| `/lk/esg/registry` | `lk.esg.registry` | super-admin\|esg |
| `/lk/esg/assessment/{id?}` | `lk.esg.assessment` | super-admin\|esg |
| `/lk/marketplace` | `lk.marketplace` | super-admin\|buyer |
| `/lk/orders` | `lk.orders` | super-admin\|buyer |
| `/lk/tokens` | `lk.tokens` | super-admin\|buyer |
| `/lk/admin/users` | `lk.admin.users` | super-admin |
| `/lk/admin/moderation` | `lk.admin.moderation` | super-admin |
| `/lk/admin/settings` | `lk.admin.settings` | super-admin |
| `/lk/profile/kyc` | `lk.profile.kyc` | все верифицированные |
| `/lk/initiator/wizard` | `lk.project.wizard` | super-admin\|initiator (демо) |

## Шаг 6. Подключение боевых данных

Общий `/lk`-обзор использует реальные проекты инициатора, непрочитанные уведомления,
последние события и назначенные роли. Рыночные показатели в нём остаются демо.
На ряде ролевых экранов данные и операции также остаются демонстрационными
(помечены `<x-nexus-demo />`). Поэтапно:

1. **Инвестор** — позиции портфеля: суммы/доли/статусы передать в
   `app/pages/projects/portfolio.blade.php` (структура данных — в комментарии
   к компоненту `x-nexus-project-card`); кошелёк — `WalletController::wallet`
   (списки операций из модели транзакций).
2. **Инициатор** — уже подключено: `app/pages/projects/my.blade.php` работает
   с пагинатором `Project` (поля: name, status, target_amount, min_investment,
   duration_months, industry, region, moderation_comment, canEdit()).
   Прогресс сбора — после появления агрегата инвестиций по проекту.
3. **Эксперт** — `ExpertController::queue/review`: заменить массив `$tasks`
   и `$checklist` заявками (модель заявок на экспертизу); вердикт — POST
   в `lk-api.php`.
4. **ESG** — `EsgController`: реестр инициатив и критерии методики.
5. **Покупатель** — `BuyerController`: каталог маркетплейса, заказы, реестр токенов.
6. **Админ** — `AdminController::users`: `$users` из `User::with('roles')`,
   `$roles` из `Role::withCount('users')`; очередь модерации —
   `Project::where('status', Project::STATUS_MODERATION)`.

После подключения данных удалите тег `<x-nexus-demo />` из соответствующего view.

## Шаг 7. Мессенджер и уведомления

Уведомления подключены к `NotificationsController` и отображаются в тёмной теме.
Список сохраняет фильтры активных/непрочитанных/истёкших, категории Финансы,
Проекты и Безопасность определяются по метаданным или содержимому события.
Настройки email/push-каналов не подключены и показаны как недоступные.

`NmessPageController` сохраняет действующую интеграцию iframe внутри тёмной
оболочки. Демо-макет `app.pages.nexus.common.messenger` не подключён, так как
его статические беседы нельзя выдавать за реальные сообщения.

## Соглашения пакета

- **Меню** — только `config/lk.php` (menu + roles). Добавляя раздел: маршрут в
  `routes/lk.php` → пункт в `config/lk.php` → view в `app/pages/nexus/…`.
- **Статусы** — `config/lk.php` → `statuses`: `[подпись, tone]`;
  компонент `x-nexus-badge status="approved"` берёт данные оттуда.
- **Alpine** — один модуль = один файл в `resources/js/lk/`, регистрация
  `Alpine.data(...)` внутри `alpine:init` (как в `audiences.js` репо).
- **Стили** — только классы `.nk-*` из `resources/css/nexus-lk.css`;
  Tailwind-утилиты использовать нельзя (страницы НЕКСУС не зависят от версии Tailwind).
- **Иконки** — только `x-nexus-icon name="…"`. Новая иконка — элемент массива
  `$nkIcons` в `resources/views/components/nexus/icon.blade.php`.

## Откат

```bash
git checkout main -- routes/lk.php vite.config.js resources/js/app.js \
  app/Http/Controllers/App/DashboardController.php \
  resources/views/app/pages/projects
php artisan optimize:clear && npm run build
```

Новые файлы можно оставить в ветке — они не активируются без маршрутов.
