@extends('layouts.nexus.lk')

@section('nkTitle', 'Модерация проектов')

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Модерация проектов') }}"
        subtitle="{{ __('Просматривайте заявки и открывайте карточку проекта для принятия решения.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Модерация проектов']]">
    </x-nexus-page-header>

    <div class="nk-card">
        <div class="nk-card-title">
            {{ __('Заявки проектов') }}
            <span class="nk-chip">{{ __('На рассмотрении: :count', ['count' => $pendingCount]) }}</span>
        </div>
        <p class="nk-muted">{{ __('Выберите проект, чтобы изучить сведения и одобрить его или отклонить с комментарием.') }}</p>
        <p class="nk-mobile-scroll-hint">{{ __('На узком экране таблицу можно прокручивать по горизонтали.') }}</p>
        <div class="nk-table-wrap" role="region" aria-label="{{ __('Заявки проектов; прокручиваемая таблица') }}" tabindex="0">
            <table class="nk-table">
                <thead>
                    <tr>
                        <th>{{ __('Проект') }}</th>
                        <th>{{ __('Инициатор') }}</th>
                        <th>{{ __('Статус') }}</th>
                        <th>{{ __('Дата отправки') }}</th>
                        <th class="nk-right">{{ __('Действие') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td class="strong">{{ $project->name ?: __('Без названия') }}</td>
                            <td>{{ $project->user?->name ?? '—' }}</td>
                            <td><x-nexus-badge :status="$project->status" :label="\App\Models\Project::statusLabel($project->status)" /></td>
                            <td class="num">{{ $project->submitted_at?->format('d.m.Y H:i') ?? '—' }}</td>
                            <td class="nk-right">
                                <a href="{{ route('lk.admin.projects.moderation.show', $project) }}" class="nk-btn outline sm">
                                    <x-nexus-icon name="eye" :size="14" /> {{ __('Просмотреть') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="nk-muted">{{ __('Нет проектов для отображения.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($projects->hasPages())
            <div class="nk-pager">{{ $projects->links() }}</div>
        @endif
    </div>
@endsection
