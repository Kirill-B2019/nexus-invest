@extends('layouts.nexus.lk')

@section('nkTitle', 'Уведомления')

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Уведомления') }}"
        subtitle="{{ __('Сообщения о событиях в вашем личном кабинете.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Уведомления']]">
        @if ($filter !== 'expired')
            <x-slot:actions>
                <form method="POST" action="{{ route('lk.notifications.mark-all-read') }}">
                    @csrf
                    <button type="submit" class="nk-btn outline">{{ __('Отметить все прочитанными') }}</button>
                </form>
            </x-slot:actions>
        @endif
    </x-nexus-page-header>

    <div class="nk-flex nk-wrap nk-mb-2" role="navigation" aria-label="{{ __('Фильтр уведомлений') }}">
        @foreach (['active' => __('Активные'), 'unread' => __('Непрочитанные'), 'expired' => __('Истёкшие')] as $value => $label)
            <a href="{{ route('lk.notifications.index', ['filter' => $value, 'category' => $category]) }}"
               class="nk-btn {{ $filter === $value ? 'primary' : 'outline' }}"
               @if ($filter === $value) aria-current="page" @endif>
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="nk-flex nk-wrap nk-mb-2" role="navigation" aria-label="{{ __('Категория уведомлений') }}">
        @foreach (['all' => __('Все категории'), 'finance' => __('Финансы'), 'projects' => __('Проекты'), 'security' => __('Безопасность')] as $value => $label)
            <a href="{{ route('lk.notifications.index', ['filter' => $filter, 'category' => $value]) }}"
               class="nk-btn sm {{ $category === $value ? 'primary' : 'outline' }}"
               @if ($category === $value) aria-current="page" @endif>
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="nk-card nk-mb-2">
        <div class="nk-flex nk-wrap nk-align-center nk-justify-between">
            <div>
                <strong>{{ __('Каналы доставки') }}</strong>
                <p class="nk-muted nk-mt-1">{{ __('Настройка email и push-уведомлений пока не подключена.') }}</p>
            </div>
            <button type="button" class="nk-btn outline" disabled aria-disabled="true">{{ __('Настройки каналов') }}</button>
        </div>
    </div>

    <div class="nk-card">
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Уведомления; прокручиваемая таблица') }}" tabindex="0">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('Тип') }}</th>
                        <th>{{ __('Важность') }}</th>
                        <th>{{ __('Уведомление') }}</th>
                        <th>{{ __('Дата') }}</th>
                        <th class="nk-right">{{ __('Состояние') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notifications as $notification)
                        @php
                            $data = $notification->data ?? [];
                            $importance = $data['importance'] ?? 'normal';
                            $importanceTone = match ($importance) {
                                'urgent' => 'rose',
                                'high' => 'amber',
                                'low' => 'muted',
                                default => 'teal',
                            };
                            $importanceLabel = [
                                'low' => __('Низкая'),
                                'normal' => __('Обычная'),
                                'high' => __('Высокая'),
                                'urgent' => __('Срочная'),
                            ][$importance] ?? $importance;
                        @endphp
                        <tr>
                            <td>{{ ($data['type'] ?? '') === 'system' ? __('Системное') : __('Ручное') }}</td>
                            <td><x-nexus-badge :tone="$importanceTone" :label="$importanceLabel" /></td>
                            <td>
                                <strong>{{ $data['title'] ?? '—' }}</strong>
                                @if (!empty($data['body']))
                                    <p class="nk-muted nk-mt-1">{{ \Illuminate\Support\Str::limit($data['body'], 160) }}</p>
                                @endif
                                @if (!empty($data['link']) && \Illuminate\Support\Str::startsWith($data['link'], ['https://', 'http://', '/']))
                                    <a href="{{ $data['link'] }}" target="_blank" rel="noopener noreferrer" class="nk-link">{{ __('Открыть ссылку') }}</a>
                                @endif
                            </td>
                            <td class="num">{{ $notification->created_at?->format('d.m.Y H:i') }}</td>
                            <td class="nk-right">
                                @if ($notification->read_at)
                                    <span class="nk-muted">{{ __('Прочитано') }}</span>
                                @else
                                    <form method="POST" action="{{ route('lk.notifications.mark-read', $notification->id) }}">
                                        @csrf
                                        <button type="submit" class="nk-btn outline sm">{{ __('Прочитано') }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="nk-muted">{{ __('Нет уведомлений.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($notifications->hasPages())
            <div class="nk-pager">{{ $notifications->links() }}</div>
        @endif
    </div>
@endsection
