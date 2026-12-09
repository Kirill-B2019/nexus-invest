@extends('layouts.nexus.lk')

@push('styles')
    <style>
        .nk-dict-search-wrap { position: relative; flex: 1 1 280px; max-width: 520px; }
        .nk-dict-search-results { display: none; position: absolute; z-index: 20; top: calc(100% + 4px); left: 0; right: 0; max-height: 280px; overflow-y: auto; padding: 5px; background: var(--elevated); border: 1px solid var(--line2); border-radius: var(--r-md); box-shadow: var(--shadow); }
        .nk-dict-search-results a { display: block; padding: 9px 11px; border-radius: 8px; color: var(--mist); }
        .nk-dict-search-results a:hover { background: rgba(255,255,255,.06); }
        .nk-dictionaries-admin-table.is-compact th, .nk-dictionaries-admin-table.is-compact td { padding-top: 7px; padding-bottom: 7px; }
    </style>
@endpush

@section('nkTitle', $dictionary->name)

@section('nkContent')
    <x-nexus-page-header
        :title="$dictionary->name"
        :subtitle="$dictionary->description ?: __('Элементы справочника.')"
        :crumbs="[['Личный кабинет', route('lk')], ['Настройки', route('lk.admin.settings.index')], ['Справочники', route('lk.admin.settings.dictionaries.index')], [$dictionary->name]]">
        <x-slot:actions>
            <a href="{{ route('lk.admin.settings.dictionaries.item.create', $dictionary) }}" class="nk-btn primary">{{ __('Добавить элемент') }}</a>
            <a href="{{ route('lk.admin.settings.dictionaries.dictionary.edit', $dictionary) }}" class="nk-btn outline">{{ __('Изменить справочник') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    <section class="nk-card">
        <form method="get" action="{{ route('lk.admin.settings.dictionaries.show', $dictionary) }}" class="nk-toolbar" id="dictionaries-search-form">
            <input type="hidden" name="sort" value="{{ $sortBy }}">
            <input type="hidden" name="dir" value="{{ $sortDir }}">
            <div class="nk-dict-search-wrap" id="dictionaries-search-wrap">
                <input type="search" class="nk-input" name="q" id="dictionaries-search-input" value="{{ $searchQuery }}"
                       placeholder="{{ __('Поиск по коду, названию, описанию…') }}" maxlength="200"
                       aria-label="{{ __('Поиск') }}" autocomplete="off">
                <div class="nk-dict-search-results" id="dictionaries-search-dropdown"></div>
            </div>
            <button type="submit" class="nk-btn outline">{{ __('Искать') }}</button>
            @if ($searchQuery !== '')
                <a href="{{ route('lk.admin.settings.dictionaries.show', $dictionary) }}" class="nk-btn ghost">{{ __('Сбросить') }}</a>
            @endif
            <span class="spacer"></span>
            <span class="nk-muted">{{ __('Плотность:') }}</span>
            <button type="button" class="nk-btn sm outline nk-density-btn" data-density="normal" aria-pressed="true">{{ __('Обычная') }}</button>
            <button type="button" class="nk-btn sm outline nk-density-btn" data-density="compact" aria-pressed="false">{{ __('Компактная') }}</button>
        </form>

        @if ($searchQuery !== '')
            <p class="nk-muted nk-mb-2">{{ __('Найдено записей: :count', ['count' => $items->count()]) }}</p>
        @endif

        @php
            $baseUrl = route('lk.admin.settings.dictionaries.show', $dictionary);
            $params = array_filter(['q' => $searchQuery ?: null]);
            $sortLink = function ($column) use ($baseUrl, $params, $sortBy, $sortDir) {
                $direction = ($sortBy === $column && $sortDir === 'asc') ? 'desc' : 'asc';
                return $baseUrl.'?'.http_build_query(array_merge($params, ['sort' => $column, 'dir' => $direction]));
            };
            $emptyColumns = $dictionary->code === 'regions' ? 8 : ($dictionary->code === 'regulatory_documents' ? 7 : 5);
        @endphp
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Элементы справочника; прокручиваемая таблица') }}" tabindex="0">
            <table class="nk-table nk-dictionaries-admin-table" id="dictionaries-items-table">
                <thead>
                    <tr>
                        <th><a class="nk-link" href="{{ $sortLink('code') }}">{{ __('Код') }}@if ($sortBy === 'code') {{ $sortDir === 'asc' ? ' ↑' : ' ↓' }}@endif</a></th>
                        <th><a class="nk-link" href="{{ $sortLink('name') }}">{{ __('Название') }}@if ($sortBy === 'name') {{ $sortDir === 'asc' ? ' ↑' : ' ↓' }}@endif</a></th>
                        @if ($dictionary->code === 'regions')
                            <th><a class="nk-link" href="{{ $sortLink('item_type') }}">{{ __('Тип') }}@if ($sortBy === 'item_type') {{ $sortDir === 'asc' ? ' ↑' : ' ↓' }}@endif</a></th>
                            <th><a class="nk-link" href="{{ $sortLink('country_code') }}">{{ __('Страна') }}@if ($sortBy === 'country_code') {{ $sortDir === 'asc' ? ' ↑' : ' ↓' }}@endif</a></th>
                            <th><a class="nk-link" href="{{ $sortLink('map_code') }}">{{ __('Код на карте') }}@if ($sortBy === 'map_code') {{ $sortDir === 'asc' ? ' ↑' : ' ↓' }}@endif</a></th>
                        @endif
                        <th>{{ __('Описание') }}</th>
                        <th><a class="nk-link" href="{{ $sortLink('is_active') }}">{{ __('Активен') }}@if ($sortBy === 'is_active') {{ $sortDir === 'asc' ? ' ↑' : ' ↓' }}@endif</a></th>
                        @if ($dictionary->code === 'regulatory_documents')
                            <th>{{ __('Ссылка') }}</th>
                            <th><a class="nk-link" href="{{ $sortLink('is_ru') }}">{{ __('RU') }}@if ($sortBy === 'is_ru') {{ $sortDir === 'asc' ? ' ↑' : ' ↓' }}@endif</a></th>
                        @endif
                        <th>{{ __('Действия') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td class="num">{{ $item->code }}</td>
                            <td class="strong">{{ $item->name }}</td>
                            @if ($dictionary->code === 'regions')
                                <td>
                                    @switch($item->item_type)
                                        @case('country') {{ __('Страна') }} @break
                                        @case('region') {{ __('Регион') }} @break
                                        @case('city') {{ __('Город') }} @break
                                        @default —
                                    @endswitch
                                </td>
                                <td>{{ $item->country_code ?? '—' }}</td>
                                <td class="num">{{ $item->map_code ?? '—' }}</td>
                            @endif
                            <td class="nk-muted">{{ $item->description ? \Illuminate\Support\Str::limit($item->description, 60) : '—' }}</td>
                            <td><x-nexus-badge :tone="$item->is_active ? 'lime' : 'muted'" :label="$item->is_active ? __('Да') : __('Нет')" /></td>
                            @if ($dictionary->code === 'regulatory_documents')
                                <td>
                                    @if ($item->document_url)
                                        <a href="{{ $item->document_url }}" target="_blank" rel="noopener noreferrer" class="nk-link">{{ __('Открыть') }}</a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ ($item->is_ru ?? false) ? __('Да') : __('Нет') }}</td>
                            @endif
                            <td>
                                <div class="nk-dict-actions">
                                    <a href="{{ route('lk.admin.settings.dictionaries.item.edit', [$dictionary, $item]) }}" class="nk-btn sm outline">{{ __('Изменить') }}</a>
                                    <form method="POST" action="{{ route('lk.admin.settings.dictionaries.item.destroy', [$dictionary, $item]) }}"
                                          data-confirm="{{ __('Удалить элемент?') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="nk-btn sm danger">{{ __('Удалить') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ $emptyColumns }}" class="nk-muted">{{ __('Нет элементов. Добавьте первый элемент.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @push('scripts')
        <script>
            (function () {
                var wrap = document.getElementById('dictionaries-search-wrap');
                var input = document.getElementById('dictionaries-search-input');
                var dropdown = document.getElementById('dictionaries-search-dropdown');
                var searchUrl = @json(route('lk.admin.settings.dictionaries.search', $dictionary));
                var timer;

                function hideDropdown() {
                    dropdown.style.display = 'none';
                    dropdown.textContent = '';
                }

                function search() {
                    var query = (input.value || '').trim();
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
                            link.href = item.edit_url || '#';
                            link.textContent = [item.name, item.code].filter(Boolean).join(' · ');
                            dropdown.appendChild(link);
                        });
                        if (!dropdown.childElementCount) dropdown.textContent = @json(__('Совпадений не найдено'));
                        dropdown.style.display = 'block';
                    }).catch(function () {
                        dropdown.textContent = @json(__('Не удалось выполнить поиск. Попробуйте ещё раз.'));
                        dropdown.style.display = 'block';
                    });
                }

                input.addEventListener('input', function () {
                    clearTimeout(timer);
                    timer = setTimeout(search, 300);
                });
                input.addEventListener('focus', search);
                input.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') hideDropdown();
                });
                document.addEventListener('click', function (event) {
                    if (wrap && !wrap.contains(event.target)) hideDropdown();
                });

                var key = 'lk_dictionaries_items_compact';
                var table = document.getElementById('dictionaries-items-table');
                var buttons = document.querySelectorAll('.nk-density-btn');
                function setCompact(compact) {
                    table.classList.toggle('is-compact', compact);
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
