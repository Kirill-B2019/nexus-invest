{{--
|НЕКСУС ЛК 2026-12-07 Дашборд покупателя.
| Маршрут: lk.dashboard.buyer → App\Http\Controllers\App\DashboardController::buyer
| Переменные: $stats, $ordersShort (id/item/sum/status/date)
| Подключение: заказы (модель заказов), реестр токенов эффекта.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Дашборд покупателя')

@section('nkContent')
    <x-nexus-demo />

    <x-nexus-page-header
        title="Добрый день, {{ auth()->user()?->name ?? __('покупатель') }}"
        subtitle="Закупка эффектов, токены и «зелёные» цели вашей организации."
        :crumbs="[['Личный кабинет', route('lk')], ['Покупатель']]">
        <x-slot:actions>
            <a href="{{ route('lk.marketplace') }}" class="nk-btn primary"><x-nexus-icon name="cart" :size="16" /> {{ __('Маркетплейс') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <div class="nk-grid cols-4 nk-mb-3">
        @foreach ($stats as $stat)
            <x-nexus-stat :label="$stat['label']" :value="$stat['value']" :suffix="$stat['suffix'] ?? null" :delta="$stat['delta'] ?? null" :trend="$stat['trend'] ?? 'flat'" />
        @endforeach
    </div>

    <div class="nk-grid sidebar-2">
        <div class="nk-card">
            <div class="nk-card-title">
                {{ __('Активные заказы') }}
                <a href="{{ route('lk.orders') }}" class="link">{{ __('Все заказы') }}</a>
            </div>
            <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
            <div class="nk-table-wrap" role="region" aria-label="{{ __('Активные заказы; прокручиваемая таблица') }}" tabindex="0" style="border:none">
                <table class="nk-table">
                    <thead>
                        <tr>
                            <th>{{ __('Заказ') }}</th>
                            <th>{{ __('Позиция') }}</th>
                            <th class="nk-right">{{ __('Сумма') }}</th>
                            <th>{{ __('Статус') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ordersShort as $order)
                            <tr>
                                <td class="num">{{ $order['id'] }}<div class="nk-row-meta">{{ $order['date'] }}</div></td>
                                <td class="strong">{{ $order['item'] }}</td>
                                <td class="nk-right num">{{ $order['sum'] }}</td>
                                <td><x-nexus-badge :status="$order['status']" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:14px">
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Цель года') }}</div>
                <div class="nk-flex" style="gap:16px">
                    <div class="nk-donut" role="img" aria-label="{{ __('Доля зелёных закупок 34 процента, годовая цель 40 процентов') }}" style="--v:34"><span class="num">34%</span></div>
                    <div class="nk-grow">
                        <p class="nk-muted" style="font-size:13px;margin:0 0 8px">{{ __('Доля «зелёных» закупок — 34% при цели 40%.') }}</p>
                        <x-nexus-progress :value="85" tone="teal" label="{{ __('Прогресс к цели') }}" />
                    </div>
                </div>
            </div>
            <div class="nk-card">
                <div class="nk-card-title">{{ __('Реестр токенов') }}</div>
                <p class="nk-muted" style="font-size:13.5px;margin:0 0 12px">
                    {{ __('12 400 единиц эффектов на балансе. Проверяйте сроки действия и погашайте в реестре.') }}
                </p>
                <a href="{{ route('lk.tokens') }}" class="nk-btn outline sm">{{ __('Токены эффекта') }}</a>
            </div>
        </div>
    </div>
@endsection
