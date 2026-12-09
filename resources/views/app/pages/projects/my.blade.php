{{--
|НЕКСУС ЛК 2026-12-07 Мои проекты инициатора (тёмная тема НЕКСУС).
| Маршрут: lk.projects.my → App\Http\Controllers\App\ProjectsController::my
|          (view заменён на эту версию)
| Переменные: $projects — пагинатор App\Models\Project.
| Используемые поля модели: id, name, pitch, status, statusLabel(), target_amount,
| min_investment, duration_months, industry, region, moderation_comment,
| updated_at, submitted_at, canEdit(), canSubmit().
| Прогресс сбора — placeholder до подключения агрегатов инвестиций.
--}}
@extends('layouts.nexus.lk')

@section('nkTitle', 'Мои проекты')

@section('nkContent')
    <x-nexus-page-header
        title="{{ __('Мои проекты') }}"
        subtitle="{{ __('Черновики, заявки на модерации и проекты в сборе средств.') }}"
        :crumbs="[['Личный кабинет', route('lk')], ['Инициатор'], ['Мои проекты']]">
        <x-slot:actions>
            <a href="{{ route('lk.projects.create') }}" class="nk-btn primary"><x-nexus-icon name="plus" :size="16" /> {{ __('Новый проект') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    @forelse ($projects as $project)
        <div class="nk-card nk-mb-2">
            <div class="nk-flex nk-wrap" style="align-items:flex-start">
                <x-nexus-ico-tile icon="building" @if($project->isApproved()) tone="lime" @elseif($project->isModeration()) tone="purple" @elseif($project->isRejected()) tone="purple" @endif />
                <div class="nk-grow">
                    <h3 style="font-size:16px">{{ $project->name }}</h3>
                    @if ($project->pitch)
                        <p class="nk-muted" style="font-size:13.5px;margin:6px 0 0">{{ \Illuminate\Support\Str::limit($project->pitch, 140) }}</p>
                    @endif
                    <div class="nk-row-meta nk-mt-1">
                        @if ($project->industry)<span>{{ $project->industry }}</span><span>·</span>@endif
                        @if ($project->region)<span>{{ $project->region }}</span><span>·</span>@endif
                        @if ($project->target_amount)<span>{{ number_format($project->target_amount, 0, ',', ' ') }} ₽</span><span>·</span>@endif
                        @if ($project->duration_months)<span>{{ $project->duration_months }} {{ __('мес.') }}</span><span>·</span>@endif
                        <span>{{ __('обновлён') }} {{ $project->updated_at?->format('d.m.Y') }}</span>
                    </div>
                    @if ($project->isRejected() && $project->moderation_comment)
                        <div class="nk-card nk-mt-2" role="status">
                            <x-nexus-icon name="alert" :size="16" />
                            <span><strong>{{ __('Причина отклонения:') }}</strong> {{ $project->moderation_comment }}</span>
                        </div>
                    @endif
                </div>
                <div class="nk-row-side">
                    <x-nexus-badge :status="$project->status" :label="\App\Models\Project::statusLabel($project->status)" />
                </div>
            </div>

            <div class="nk-flex nk-mt-3" style="gap:8px">
                <a href="{{ route('lk.projects.show', $project) }}" class="nk-btn outline sm"><x-nexus-icon name="eye" :size="14" /> {{ __('Подробнее') }}</a>
                @if ($project->canEdit())
                    <a href="{{ route('lk.projects.edit', $project) }}" class="nk-btn primary sm"><x-nexus-icon name="edit" :size="14" /> {{ __('Продолжить редактирование') }}</a>
                @endif
                @if ($project->canEdit() && $project->canSubmit())
                    <form method="POST" action="{{ route('lk.projects.submit', $project) }}">
                        @csrf
                        <button type="submit" class="nk-btn outline sm">{{ __('Отправить на модерацию') }}</button>
                    </form>
                @endif
                @if (!$project->canEdit())
                    <span class="nk-chip"><x-nexus-icon name="lock" :size="13" /> {{ __('Редактирование недоступно') }}</span>
                @endif
            </div>
        </div>
    @empty
        <x-nexus-empty
            title="{{ __('Пока нет проектов') }}"
            desc="{{ __('Создайте первый проект: пошаговая форма проведёт от описания до отправки на модерацию.') }}">
            <a href="{{ route('lk.projects.create') }}" class="nk-btn primary"><x-nexus-icon name="plus" :size="16" /> {{ __('Создать проект') }}</a>
            @if (config('lk.messenger_enabled'))
                <a href="{{ route('lk.messenger') }}" class="nk-btn outline">{{ __('Задать вопрос в Nmess') }}</a>
            @endif
        </x-nexus-empty>
    @endforelse

    @if ($projects->hasPages())
        <div class="nk-pager">
            {{ $projects->links() }}
        </div>
    @endif
@endsection
