@extends('layouts.nexus.lk')

@push('styles')
    <style>
        .nk-dict-search-wrap { position: relative; flex: 1 1 280px; max-width: 520px; }
        .nk-dict-search-results { display: none; position: absolute; z-index: 20; top: calc(100% + 4px); left: 0; right: 0; max-height: 280px; overflow-y: auto; padding: 5px; background: var(--elevated); border: 1px solid var(--line2); border-radius: var(--r-md); box-shadow: var(--shadow); }
        .nk-dict-search-results a { display: block; padding: 9px 11px; border-radius: 8px; color: var(--mist); }
        .nk-dict-search-results a:hover { background: rgba(255,255,255,.06); }
        .nk-dict-search-results small { display: block; color: var(--muted); }
        .nk-dictionaries-admin-table.is-compact th, .nk-dictionaries-admin-table.is-compact td { padding-top: 7px; padding-bottom: 7px; }
        .nk-dict-actions { display: flex; flex-wrap: wrap; gap: 7px; }
        .nk-dict-actions form { display: inline-flex; }
    </style>
@endpush

@section('nkTitle', 'Справочники')

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Справочники') }}"
        subtitle="{{ __('Управление группами и справочными значениями, используемыми платформой.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Настройки', route('lk.admin.settings.index')], ['Справочники']]">
        <x-slot:actions>
            <a href="{{ route('lk.admin.settings.dictionaries.group.create') }}" class="nk-btn outline">{{ __('Добавить группу') }}</a>
            <a href="{{ route('lk.admin.settings.dictionaries.dictionary.create') }}" class="nk-btn primary">{{ __('Добавить справочник') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <section class="nk-card nk-mb-2">
        <div class="nk-toolbar">
            <form method="get" action="{{ route('lk.admin.settings.dictionaries.index') }}" class="nk-toolbar" id="dictionaries-index-search-form" style="flex:1;margin:0">
                <input type="hidden" name="sort" value="{{ $sortBy ?? 'sort_order' }}">
                <input type="hidden" name="dir" value="{{ $sortDir ?? 'asc' }}">
                <div class="nk-dict-search-wrap" id="dictionaries-index-search-wrap">
                    <input type="search" class="nk-input" name="q" id="dictionaries-index-search-input"
                           value="{{ $searchQuery ?? '' }}" placeholder="{{ __('Поиск по группе и справочникам…') }}"
                           maxlength="200" aria-label="{{ __('Поиск') }}" autocomplete="off">
                    <div class="nk-dict-search-results" id="dictionaries-index-search-dropdown"></div>
                </div>
                <button type="submit" class="nk-btn outline">{{ __('Искать') }}</button>
                @if (!empty($searchQuery))
                    <a href="{{ route('lk.admin.settings.dictionaries.index') }}" class="nk-btn ghost">{{ __('Сбросить') }}</a>
                @endif
            </form>
        </div>
        @if (!empty($searchQuery))
            <p class="nk-muted">{{ __('Найдено групп: :count', ['count' => $groups->count()]) }}</p>
        @endif

        @php
            $indexSortBy = $sortBy ?? 'sort_order';
            $indexSortDir = $sortDir ?? 'asc';
            $indexParams = array_filter(['q' => $searchQuery ?? '']);
            $indexSortLink = function ($column) use ($indexParams, $indexSortBy, $indexSortDir) {
                $direction = ($indexSortBy === $column && $indexSortDir === 'asc') ? 'desc' : 'asc';
                return route('lk.admin.settings.dictionaries.index', array_merge($indexParams, ['sort' => $column, 'dir' => $direction]));
            };
        @endphp
        <div class="nk-toolbar">
            <span class="nk-muted">{{ __('Сортировка групп:') }}</span>
            <a href="{{ $indexSortLink('sort_order') }}" class="nk-btn sm {{ $indexSortBy === 'sort_order' ? 'primary' : 'outline' }}">
                {{ __('По порядку') }}{{ $indexSortBy === 'sort_order' ? ($indexSortDir === 'asc' ? ' ↑' : ' ↓') : '' }}
            </a>
            <a href="{{ $indexSortLink('name') }}" class="nk-btn sm {{ $indexSortBy === 'name' ? 'primary' : 'outline' }}">
                {{ __('По названию') }}{{ $indexSortBy === 'name' ? ($indexSortDir === 'asc' ? ' ↑' : ' ↓') : '' }}
            </a>
            <span class="spacer"></span>
            <span class="nk-muted">{{ __('Плотность таблицы:') }}</span>
            <button type="button" class="nk-btn sm outline nk-density-btn" data-density="normal" aria-pressed="true">{{ __('Обычная') }}</button>
            <button type="button" class="nk-btn sm outline nk-density-btn" data-density="compact" aria-pressed="false">{{ __('Компактная') }}</button>
        </div>
    </section>

    @forelse ($groups as $group)
        <section class="nk-card nk-mb-2">
            <div class="nk-card-title">
                <span>{{ $group->name }}</span>
                <x-nexus-badge tone="sky" :label="$group->code" />
                <span class="spacer"></span>
                <div class="nk-dict-actions">
                    <a href="{{ route('lk.admin.settings.dictionaries.group.edit', $group) }}" class="nk-btn sm outline">{{ __('Изменить группу') }}</a>
                    <form method="POST" action="{{ route('lk.admin.settings.dictionaries.group.destroy', $group) }}"
                          data-confirm="{{ __('Удалить группу и все её справочники?') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="nk-btn sm danger">{{ __('Удалить') }}</button>
                    </form>
                </div>
            </div>
            @if ($group->description)
                <p class="nk-muted nk-mb-2">{{ $group->description }}</p>
            @endif
            <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
            <div class="nk-table-wrap" role="region" aria-label="{{ __('Справочники; прокручиваемая таблица') }}" tabindex="0">
                <table class="nk-table nk-dictionaries-admin-table">
                    <thead>
                        <tr>
                            <th>{{ __('Справочник') }}</th>
                            <th>{{ __('Код') }}</th>
                            <th>{{ __('Действия') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($group->dictionaries as $dictionary)
                            <tr>
                                <td><a class="nk-link" href="{{ route('lk.admin.settings.dictionaries.show', $dictionary) }}">{{ $dictionary->name }}</a></td>
                                <td class="num">{{ $dictionary->code }}</td>
                                <td>
                                    <div class="nk-dict-actions">
                                        <a href="{{ route('lk.admin.settings.dictionaries.dictionary.edit', $dictionary) }}" class="nk-btn sm outline">{{ __('Изменить') }}</a>
                                        <form method="POST" action="{{ route('lk.admin.settings.dictionaries.dictionary.destroy', $dictionary) }}"
                                              data-confirm="{{ __('Удалить справочник?') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="nk-btn sm danger">{{ __('Удалить') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="nk-muted">{{ __('Нет справочников в группе.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <x-nexus-empty :title="__('Группы справочников не найдены')"
                       :desc="__('Добавьте группу, чтобы начать собирать справочники.')"
                       icon="▤">
            <a href="{{ route('lk.admin.settings.dictionaries.group.create') }}" class="nk-btn primary">{{ __('Добавить группу') }}</a>
        </x-nexus-empty>
    @endforelse

    @push('scripts')
        <script>
            (function () {
                var wrap = document.getElementById('dictionaries-index-search-wrap');
                var input = document.getElementById('dictionaries-index-search-input');
                var dropdown = document.getElementById('dictionaries-index-search-dropdown');
                var searchUrl = @json(route('lk.admin.settings.dictionaries.search.index'));
                var timer;

                function hideDropdown() {
                    if (dropdown) {
                        dropdown.style.display = 'none';
                        dropdown.textContent = '';
                    }
                }

                function search() {
                    var query = (input && input.value ? input.value : '').trim();
                    if (query.length < 2) {
                        hideDropdown();
                        return;
                    }
                    fetch(searchUrl + '?q=' + encodeURIComponent(query), {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    }).then(function (response) {
                        if (!response.ok) throw new Error('Search request failed');
                        return response.json();
                    }).then(function (data) {
                        dropdown.textContent = '';
                        (data.items || []).forEach(function (item) {
                            var link = document.createElement('a');
                            link.href = item.url || '#';
                            link.textContent = item.name || '';
                            if (item.code || item.group_name) {
                                var detail = document.createElement('small');
                                detail.textContent = [item.code, item.group_name].filter(Boolean).join(' · ');
                                link.appendChild(detail);
                            }
                            dropdown.appendChild(link);
                        });
                        if (!dropdown.childElementCount) dropdown.textContent = @json(__('Совпадений не найдено'));
                        dropdown.style.display = 'block';
                    }).catch(function () {
                        dropdown.textContent = @json(__('Не удалось выполнить поиск. Попробуйте ещё раз.'));
                        dropdown.style.display = 'block';
                    });
                }

                if (input) {
                    input.addEventListener('input', function () {
                        clearTimeout(timer);
                        timer = setTimeout(search, 300);
                    });
                    input.addEventListener('focus', search);
                    input.addEventListener('keydown', function (event) {
                        if (event.key === 'Escape') hideDropdown();
                    });
                }
                document.addEventListener('click', function (event) {
                    if (wrap && !wrap.contains(event.target)) hideDropdown();
                });

                var key = 'lk_dictionaries_index_compact';
                var tables = document.querySelectorAll('.nk-dictionaries-admin-table');
                var buttons = document.querySelectorAll('.nk-density-btn');
                function setCompact(compact) {
                    tables.forEach(function (table) { table.classList.toggle('is-compact', compact); });
                    buttons.forEach(function (button) {
                        var selected = (button.dataset.density === 'compact') === compact;
                        button.classList.toggle('primary', selected);
                        button.classList.toggle('outline', !selected);
                        button.setAttribute('aria-pressed', selected ? 'true' : 'false');
                    });
                    try { localStorage.setItem(key, compact ? '1' : '0'); } catch (error) {}
                }
                var stored;
                try { stored = localStorage.getItem(key); } catch (error) {}
                setCompact(stored === '1');
                buttons.forEach(function (button) {
                    button.addEventListener('click', function () { setCompact(button.dataset.density === 'compact'); });
                });

                document.addEventListener('submit', function (event) {
                    var form = event.target;
                    if (form.matches('form[data-confirm]') && !window.confirm(form.dataset.confirm)) event.preventDefault();
                });
            })();
        </script>
    @endpush
@endsection
