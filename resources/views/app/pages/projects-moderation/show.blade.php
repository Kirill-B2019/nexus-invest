@extends('layouts.nexus.lk')

@section('nkTitle', 'Модерация проекта')

@section('nkContent')
    <x-nexus-page-header
        :title="$project->name ?: __('Проект без названия')"
        :subtitle="__('Изучите заявку, документы и параметры перед принятием решения.')"
        :crumbs="[['Личный кабинет', route('lk')], ['Модерация', route('lk.admin.projects.moderation.index')], [$project->name ?: __('Проект')]]">
        <x-slot:actions>
            <x-nexus-badge :status="$project->status" :label="\App\Models\Project::statusLabel($project->status)" />
        </x-slot:actions>
    </x-nexus-page-header>

    @if ($project->status === \App\Models\Project::STATUS_MODERATION)
        <div class="nk-card nk-mb-2">
            <div class="nk-card-title">{{ __('Решение модератора') }}</div>
            <p class="nk-muted">{{ __('При отклонении укажите инициатору причину решения.') }}</p>
            <form method="POST" action="{{ route('lk.admin.projects.moderation.moderate', $project) }}">
                @csrf
                <div class="nk-field">
                    <label class="nk-label" for="moderation_comment">{{ __('Комментарий (обязателен при отклонении)') }}</label>
                    <textarea class="nk-textarea" id="moderation_comment" name="moderation_comment" rows="4" maxlength="1000">{{ old('moderation_comment') }}</textarea>
                    @error('moderation_comment')
                        <span class="nk-muted" role="alert">{{ $message }}</span>
                    @enderror
                </div>
                @error('action')
                    <p class="nk-muted" role="alert">{{ $message }}</p>
                @enderror
                <div class="nk-flex nk-wrap nk-mt-2">
                    <button type="submit" name="action" value="approve" class="nk-btn primary">
                        <x-nexus-icon name="check" :size="16" /> {{ __('Одобрить проект') }}
                    </button>
                    <button type="submit" name="action" value="reject" class="nk-btn danger">
                        <x-nexus-icon name="x" :size="16" /> {{ __('Отклонить проект') }}
                    </button>
                    <a href="{{ route('lk.admin.projects.moderation.index') }}" class="nk-btn outline">{{ __('Назад к списку') }}</a>
                </div>
            </form>
        </div>
    @else
        <div class="nk-card nk-mb-2">
            <p class="nk-muted">{{ __('Проект уже рассмотрен.') }}
                @if ($project->moderation_comment)
                    {{ __('Комментарий модератора:') }} {{ $project->moderation_comment }}
                @endif
            </p>
            <a href="{{ route('lk.admin.projects.moderation.index') }}" class="nk-btn outline">{{ __('К списку проектов') }}</a>
        </div>
    @endif

    <div class="nk-grid cols-2 nk-mb-2">
        <section class="nk-card">
            <h2 class="nk-card-title">{{ __('Основные сведения') }}</h2>
            <p><strong>{{ __('Инициатор') }}:</strong> {{ $project->user?->name ?? '—' }} ({{ $project->user?->email ?? '—' }})</p>
            <p><strong>{{ __('Дата отправки') }}:</strong> {{ $project->submitted_at?->format('d.m.Y H:i') ?? '—' }}</p>
            <p><strong>{{ __('Краткое описание') }}:</strong><br>{{ $project->pitch ?: '—' }}</p>
            <p><strong>{{ __('Полное описание') }}:</strong><br>{{ $project->description ?: '—' }}</p>
            <p class="mb-0"><strong>{{ __('Регион / сектор / отрасль / тип / категория / стадия') }}:</strong><br>
                {{ \App\Models\RefDictionaryItem::labelByCode('regions', $project->region) ?: $project->region ?: '—' }} /
                {{ \App\Models\RefDictionaryItem::labelByCode('sector_directions', $project->sector_direction) ?: $project->sector_direction ?: '—' }} /
                {{ \App\Models\RefDictionaryItem::labelByCode('industries', $project->industry) ?: $project->industry ?: '—' }} /
                {{ \App\Models\RefDictionaryItem::labelByCode('project_types', $project->project_type) ?: $project->project_type ?: '—' }} /
                {{ \App\Models\RefDictionaryItem::labelByCode('project_categories', $project->category) ?: $project->category ?: '—' }} /
                {{ \App\Models\RefDictionaryItem::labelByCode('project_statuses', $project->stage) ?: $project->stage ?: '—' }}
            </p>
        </section>

        <section class="nk-card">
            <h2 class="nk-card-title">{{ __('Финансы и заявитель') }}</h2>
            <p><strong>{{ __('Требуемый объём') }}:</strong> {{ $project->target_amount ? number_format($project->target_amount, 0, ',', ' ').' ₽' : '—' }}</p>
            <p><strong>{{ __('Минимальная сумма входа') }}:</strong> {{ $project->min_investment ? number_format($project->min_investment, 0, ',', ' ').' ₽' : '—' }}</p>
            <p><strong>{{ __('Срок реализации') }}:</strong> {{ $project->duration_months ? $project->duration_months.' мес.' : '—' }}</p>
            <p><strong>{{ __('Форма участия') }}:</strong> {{ $project->investment_form ?: '—' }}</p>
            <hr>
            <p><strong>{{ __('Организация') }}:</strong> {{ $project->company_name ?: '—' }}</p>
            <p><strong>{{ __('ИНН') }}:</strong> {{ $project->inn ?: '—' }}</p>
            <p><strong>{{ __('Контактное лицо') }}:</strong> {{ $project->contact_person ?: '—' }}</p>
            <p><strong>{{ __('Телефон / e-mail') }}:</strong> {{ $project->phone ?: '—' }} / {{ $project->email ?: '—' }}</p>
            <p class="mb-0"><strong>{{ __('Сайт') }}:</strong>
                @if ($project->website)
                    <a href="{{ $project->website }}" target="_blank" rel="noopener noreferrer">{{ $project->website }}</a>
                @else
                    —
                @endif
            </p>
        </section>
    </div>

    @if ($project->images->isNotEmpty())
        <section class="nk-card nk-mb-2">
            <h2 class="nk-card-title">{{ __('Изображения проекта') }}</h2>
            <div class="nk-grid cols-2">
                @foreach ($project->images as $image)
                    <figure>
                        <figcaption class="nk-muted">{{ $image->type === \App\Models\ProjectImage::TYPE_COVER ? __('Обложка 1:1') : __('Карточка 16:9') }}</figcaption>
                        <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $project->name }}" loading="lazy" style="max-width:100%;max-height:280px;object-fit:contain">
                    </figure>
                @endforeach
            </div>
        </section>
    @endif

    @if ($project->documents->isNotEmpty())
        <section class="nk-card">
            <h2 class="nk-card-title">{{ __('Документы') }}</h2>
            <ul>
                @foreach ($project->documents as $document)
                    <li>
                        <a href="{{ route('lk.admin.projects.moderation.document.download', [$project, $document]) }}">
                            {{ \App\Models\ProjectDocument::typeLabel($document->type) }}: {{ $document->original_name ?? basename($document->path) }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
