@extends('layouts.nexus.lk')

@section('nkTitle', 'Управление лентой новостей')

@section('nkContent')
    @php
        $user = auth()->user();
        $canUpdateFeed = $user->hasRole('super-admin') || $user->can('update-news-feed');
        $canManageEditorial = $user->hasRole('super-admin') || $user->can('manage-news');
        $canManageExternal = $canUpdateFeed;
    @endphp

    <x-nexus-page-header
        title="{{ __('Управление лентой новостей') }}"
        subtitle="{{ __('Редакционные статьи и материалы подключённых источников.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Настройки', route('lk.admin.settings.index')], ['Новости']]">
        <x-slot:actions>
            @if ($canManageEditorial)
                <a href="{{ route('lk.admin.news-feed.create') }}" class="nk-btn primary">
                    <x-nexus-icon name="plus" :size="16" /> {{ __('Добавить статью') }}
                </a>
            @endif
        </x-slot:actions>
    </x-nexus-page-header>

    <section class="nk-card nk-mb-2">
        <p class="nk-muted nk-mb-2">
            {{ __('Публичные материалы отображаются на странице «Новости».') }}
            <a href="{{ route('news.index') }}" target="_blank" rel="noopener noreferrer" class="nk-link">{{ __('Открыть страницу новостей') }}</a>
        </p>

        <div class="nk-flex nk-wrap nk-mb-2">
            @if ($canUpdateFeed)
                <form method="POST" action="{{ route('lk.admin.news-feed.update') }}">
                    @csrf
                    <button type="submit" class="nk-btn primary">{{ __('Обновить Дзен') }}</button>
                </form>
                @if ($agencyEnabled)
                    <form method="POST" action="{{ route('lk.admin.news-feed.agency-sync') }}">
                        @csrf
                        <button type="submit" class="nk-btn outline">{{ __('Обновить агентство') }}</button>
                    </form>
                @else
                    <button type="button" class="nk-btn outline" disabled title="{{ __('Источник агентства пока не включён.') }}">
                        {{ __('Обновить агентство') }}
                    </button>
                @endif
            @endif
        </div>
        <p class="nk-hint">
            {{ __('Канал Дзен:') }}
            <a href="{{ $channelUrl }}" target="_blank" rel="noopener noreferrer" class="nk-link">{{ $channelUrl }}</a>
        </p>
    </section>

    <section class="nk-card">
        <form method="GET" action="{{ route('lk.admin.news-feed.index') }}" class="nk-toolbar">
            <label class="nk-field">
                <span class="nk-label">{{ __('Источник') }}</span>
                <select name="source" id="filter-source" class="nk-select">
                    <option value="">{{ __('Все источники') }}</option>
                    <option value="dzen" @selected(($filters['source'] ?? '') === 'dzen')>{{ __('Дзен') }}</option>
                    <option value="editorial" @selected(($filters['source'] ?? '') === 'editorial')>{{ __('Редакция') }}</option>
                    <option value="agency" @selected(($filters['source'] ?? '') === 'agency')>{{ __('Агентство') }}</option>
                </select>
            </label>
            <label class="nk-field">
                <span class="nk-label">{{ __('Статус') }}</span>
                <select name="status" id="filter-status" class="nk-select">
                    <option value="">{{ __('Все статусы') }}</option>
                    <option value="published" @selected(($filters['status'] ?? '') === 'published')>{{ __('Опубликовано') }}</option>
                    <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>{{ __('Черновик') }}</option>
                    <option value="hidden" @selected(($filters['status'] ?? '') === 'hidden')>{{ __('Скрыто') }}</option>
                </select>
            </label>
            <button type="submit" class="nk-btn outline">{{ __('Применить') }}</button>
            @if (($filters['source'] ?? '') !== '' || ($filters['status'] ?? '') !== '')
                <a href="{{ route('lk.admin.news-feed.index') }}" class="nk-btn ghost">{{ __('Сбросить') }}</a>
            @endif
        </form>

        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Внутренняя лента новостей; прокручиваемая таблица') }}" tabindex="0">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('ID') }}</th>
                        <th>{{ __('Дата') }}</th>
                        <th>{{ __('Источник') }}</th>
                        <th>{{ __('Статус') }}</th>
                        <th>{{ __('Заголовок') }}</th>
                        <th class="nk-right">{{ __('Действия') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $newsItem)
                        @php
                            $canAct = $newsItem->source === 'editorial' ? $canManageEditorial : $canManageExternal;
                            $statusTone = match ($newsItem->status) {
                                'published' => 'lime',
                                'draft' => 'muted',
                                default => 'amber',
                            };
                            $statusLabel = match ($newsItem->status) {
                                'published' => __('Опубликовано'),
                                'draft' => __('Черновик'),
                                default => __('Скрыто'),
                            };
                            $externalUrl = $newsItem->getRawOriginal('url');
                        @endphp
                        <tr>
                            <td class="nk-mono">{{ $newsItem->getKey() }}</td>
                            <td class="num">{{ ($newsItem->published_at ?? $newsItem->created_at)?->format('d.m.Y H:i') ?? '—' }}</td>
                            <td>{{ $newsItem->source_label }}</td>
                            <td><x-nexus-badge :tone="$statusTone" :label="$statusLabel" /></td>
                            <td>
                                <strong>{{ \Illuminate\Support\Str::limit($newsItem->title, 90) }}</strong>
                                @if ($newsItem->source === 'editorial' && $newsItem->status === 'published' && $newsItem->slug)
                                    <div class="nk-mt-1">
                                        <a class="nk-link" href="{{ route('news.show', $newsItem->slug) }}" target="_blank" rel="noopener noreferrer">{{ __('Открыть на сайте') }}</a>
                                    </div>
                                @elseif ($externalUrl)
                                    <div class="nk-mt-1">
                                        <a class="nk-link" href="{{ $externalUrl }}" target="_blank" rel="noopener noreferrer">{{ __('Внешняя ссылка') }}</a>
                                    </div>
                                @endif
                            </td>
                            <td class="nk-right">
                                <div class="nk-flex nk-wrap" style="justify-content:flex-end">
                                    @if ($newsItem->source === 'editorial' && $canManageEditorial)
                                        <a href="{{ route('lk.admin.news-feed.edit', $newsItem) }}" class="nk-btn outline sm">{{ __('Изменить') }}</a>
                                    @endif
                                    @if ($canAct && $newsItem->status !== 'hidden')
                                        <form method="POST" action="{{ route('lk.admin.news-feed.hide', $newsItem) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="nk-btn ghost sm">{{ __('Скрыть') }}</button>
                                        </form>
                                    @endif
                                    @if ($canAct)
                                        <form method="POST" action="{{ route('lk.admin.news-feed.destroy', $newsItem) }}" data-confirm="{{ __('Удалить запись?') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nk-btn danger sm">{{ __('Удалить') }}</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="nk-muted">{{ __('Нет записей.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())
            <div class="nk-pager">{{ $items->links() }}</div>
        @endif
    </section>

    @push('scripts')
        <script>
            document.addEventListener('submit', function (event) {
                var form = event.target;
                if (form.matches('form[data-confirm]') && !window.confirm(form.dataset.confirm)) {
                    event.preventDefault();
                }
            });
        </script>
    @endpush
@endsection
