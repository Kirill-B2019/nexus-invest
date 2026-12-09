@extends('layouts.nexus.lk')

@push('styles')
    <link rel="stylesheet" href="{{ asset('app/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('app/css/vendor/cropper.min.css') }}">
    <style>
    .nk-project-form-shell { container-type:inline-size; width:100%; min-width:0; }
    .nk-project-wizard-grid { display:grid; grid-template-columns:minmax(0,1fr) 340px; align-items:start; gap:16px; }
    .nk-project-wizard-main,.nk-project-wizard-aside { min-width:0; }
    .nk-project-wizard-main,.nk-project-wizard-main > .card { width:100%; }
    .nk-project-wizard-aside { display:grid; gap:14px; }
    .nk-project-wizard-main > .card { min-width:0; overflow:hidden; color:#e8ebee; background:linear-gradient(180deg,rgba(255,255,255,.025),transparent),var(--charcoal); border:1px solid var(--line); border-radius:var(--r-lg); }
    .nk-project-form-shell .card-body { padding:clamp(16px,2.4vw,24px); }
    .nk-project-card-head { display:flex; align-items:center; justify-content:space-between; gap:12px; padding-bottom:14px; margin-bottom:18px; border-bottom:1px solid var(--line); }
    .nk-project-card-head h2 { margin:0; color:#fff; font-size:17px; font-weight:800; }
    .nk-project-card-hint { flex:0 0 auto; color:var(--muted); font-size:12px; }
    .nk-project-form-shell .form-group { display:flex; flex-direction:column; gap:7px; margin-bottom:16px; }
    .nk-project-form-shell label { color:#eceef2; font-size:13px; font-weight:600; }
    .nk-project-form-shell .form-control { min-height:42px; padding:10px 12px; color:#eceef2; background:var(--elevated); border:1px solid var(--line2); border-radius:var(--r-sm); }
    .nk-project-form-shell textarea.form-control { min-height:100px; resize:vertical; }
    .nk-project-form-shell .form-control:focus { color:#fff; background:var(--elevated); border-color:var(--lime); box-shadow:0 0 0 3px rgba(197,255,65,.12); }
    .nk-project-form-shell .form-control:disabled,.nk-project-form-shell .form-control[readonly] { color:var(--muted); background:var(--charcoal); }
    .nk-project-form-shell .text-muted,.nk-project-form-shell small { color:var(--muted)!important; }
    .nk-project-form-shell .row { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:0 14px; margin:0; }
    .nk-project-form-shell [class^="col-"],.nk-project-form-shell [class*=" col-"] { width:auto; max-width:none; padding:0; }
    .nk-project-form-shell .project-cropper-row { grid-template-columns:minmax(0,2fr) minmax(140px,1fr); }
    .nk-project-form-stepper { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; margin:0 0 16px; }
    .nk-project-form-shell .project-step-link { display:block; min-width:0; color:var(--muted); text-decoration:none; }
    .nk-project-form-shell .project-step-bar { display:block; height:4px; margin-bottom:8px; border-radius:99px; background:rgba(255,255,255,.12); }
    .nk-project-form-shell .project-step-caption { display:block; overflow:hidden; font-size:12px; text-overflow:ellipsis; white-space:nowrap; }
    .nk-project-form-shell .project-step-link.active { color:#fff; }
    .nk-project-form-shell .project-step-link.active .project-step-bar { background:var(--lime); }
    .nk-project-form-shell .project-step-link.completed .project-step-bar { background:rgba(197,255,65,.45); }
    .nk-project-form-shell h5,.nk-project-form-shell h6 { color:#fff; font-weight:700; }
    .nk-project-form-shell .project-advanced-toggle { color:var(--lime); cursor:pointer; }
    .nk-project-form-shell .project-advanced-box { padding:14px; border:1px dashed var(--line2); border-radius:var(--r-md); }
    .nk-project-form-shell .alert { padding:12px 14px; color:#f0d99c; background:rgba(232,182,64,.08); border:1px solid rgba(232,182,64,.25); border-radius:var(--r-md); }
    .nk-project-form-shell .alert-danger { color:#ffaaa6; background:rgba(242,99,95,.08); border-color:rgba(242,99,95,.25); }
    .nk-project-form-shell .btn { display:inline-flex; align-items:center; justify-content:center; min-height:38px; gap:7px; padding:8px 13px; border:1px solid var(--line2); border-radius:var(--r-sm); font-size:13px; font-weight:700; }
    .nk-project-form-shell .btn-primary,.nk-project-form-shell .btn-success { color:#171a1f; background:var(--lime); border-color:var(--lime); }
    .nk-project-form-shell .btn-outline-primary,.nk-project-form-shell .btn-outline-secondary { color:#eceef2; background:transparent; }
    .nk-project-form-shell .btn-link { color:var(--muted); }
    .nk-project-form-shell .nk-project-form-actions { display:flex; flex-wrap:wrap; align-items:center; justify-content:flex-start; gap:10px; padding-top:18px; margin-top:20px; border-top:1px solid var(--line); }
    .nk-project-form-shell .nk-project-form-actions > .text-muted { flex:1 1 100%; }
    .nk-project-form-shell .nk-project-form-actions .btn[disabled] { opacity:.45; cursor:not-allowed; }
    .nk-project-economic-note { display:flex; align-items:flex-start; gap:10px; margin-top:14px; padding:12px 14px; color:#f0d99c; background:rgba(232,182,64,.08); border:1px solid rgba(232,182,64,.25); border-radius:var(--r-md); font-size:12.5px; }
    .nk-project-section-head { display:flex; align-items:center; justify-content:space-between; gap:12px; margin:18px 0 12px; }
    .nk-project-section-head h3 { margin:0; color:#fff; font-size:14px; font-weight:700; }
    .nk-project-stage-table { margin-top:12px; }
    .nk-project-stage-table table { min-width:580px; }
    .nk-project-publish-alert { display:flex; align-items:flex-start; gap:9px; margin-top:12px; padding:12px; color:#c9e8d9; background:rgba(82,184,170,.08); border:1px solid rgba(82,184,170,.24); border-radius:var(--r-md); font-size:12.5px; }
    .nk-project-form-shell .modal-content { color:#e8ebee; background:#171a1f; border:1px solid rgba(255,255,255,.12); border-radius:var(--r-lg); }
    .nk-project-form-shell .modal-header,.nk-project-form-shell .modal-footer { border-color:rgba(255,255,255,.12); }
    .nk-project-form-shell .close { color:#e8ebee; text-shadow:none; }
    .nk-project-advice-row { display:flex; align-items:flex-start; gap:10px; padding:10px 0; color:var(--muted3); font-size:12.5px; }
    .nk-project-advice-row + .nk-project-advice-row { border-top:1px solid var(--line); }
    .nk-project-advice-icon { flex:0 0 auto; color:var(--amber); }
    .nk-project-advice-icon.is-ready { color:var(--teal); }
    .nk-project-readonly-state { margin-bottom:16px; }
    .nk-project-form-shell .project-image-item { display:inline-block; }
    .nk-project-form-shell .project-image-item .project-image-delete-btn { position:absolute; top:4px; right:4px; z-index:2; width:22px; height:22px; padding:0; border-radius:50%; font-size:16px; line-height:1; opacity:.9; }
    .nk-project-form-shell .project-image-item .project-image-delete-btn:hover { opacity:1; }
    .nk-project-form-shell #projectCropperContainer.project-cropper-container { min-height:300px; max-height:400px; overflow:hidden; background:#000; }
    .nk-project-form-shell .project-cropper-preview { width:100%; max-width:160px; aspect-ratio:16/9; background:#eee; }
    .nk-project-ai-demo { padding:16px; border:1px solid rgba(187,151,255,.25); border-radius:var(--r-md); background:linear-gradient(145deg,rgba(187,151,255,.08),rgba(255,255,255,.015)); }
    .nk-project-ai-demo-head { display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:14px; }
    .nk-project-ai-demo-title { display:flex; align-items:center; gap:9px; color:#fff; font-size:15px; font-weight:800; }
    .nk-project-ai-demo-note { margin:12px 0 0; color:var(--muted); font-size:11.5px; line-height:1.5; }
    @container (max-width:860px) {
        .nk-project-wizard-grid { grid-template-columns:minmax(0,1fr); }
        .nk-project-wizard-aside { grid-template-columns:repeat(2,minmax(0,1fr)); }
    }
    @container (max-width:680px) {
        .nk-project-form-shell .row,.nk-project-form-shell .project-cropper-row { grid-template-columns:minmax(0,1fr); }
        .nk-project-form-stepper { gap:8px; }
        .nk-project-form-shell .project-step-caption { font-size:11px; }
        .nk-project-wizard-aside { grid-template-columns:minmax(0,1fr); }
    }
    @container (max-width:460px) {
        .nk-project-form-stepper { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
        .nk-project-form-shell .nk-project-form-actions { justify-content:flex-start; }
        .nk-project-form-shell .nk-project-form-actions > .btn { min-width:0; flex:1 1 auto; white-space:normal; }
        .nk-project-form-shell .nk-project-form-actions > .text-muted { flex:1 0 100%; }
    }
    </style>
@endpush

@section('nkTitle', $project->exists ? ($project->canEdit() ? __('Редактирование проекта') : __('Просмотр проекта')) : __('Новый проект'))

@section('nkContent')
    <x-nexus-page-header
        :title="$project->exists ? ($project->canEdit() ? __('Редактирование проекта') : __('Просмотр проекта')) : __('Новый проект')"
        :subtitle="__('Пошаговая форма: основное → экономика и этапы → документы → публикация. Сохраняйте черновик по мере заполнения.')"
        :crumbs="[['Личный кабинет', route('lk')], ['Мои проекты', route('lk.projects.my')], [$project->exists ? __('Редактирование') : __('Новый проект')]]">
        <x-slot:actions>
            <a href="{{ route('lk.projects.my') }}" class="nk-btn outline">{{ __('К списку проектов') }}</a>
        </x-slot:actions>
    </x-nexus-page-header>

    @php
        $isReadOnly = $project->exists && !$project->canEdit();
        $projectData = $project->toArray();
        $initialStep = min(4, max(1, (int) (session('project_form_step') ?? 1)));
    @endphp
    <div class="nk-project-form-shell" x-data="projectForm({{ $project->exists ? 'true' : 'false' }}, {{ json_encode($projectData) }}, {{ $isReadOnly ? 'true' : 'false' }}, {{ $initialStep }})">
      <nav class="project-form-stepper nk-project-form-stepper" aria-label="{{ __('Шаги создания проекта') }}">
          <a class="project-step-link" :class="{ active: step === 1, completed: step > 1 }" href="#" @click.prevent="goToStep(1)" :aria-current="step === 1 ? 'step' : null">
              <span class="project-step-bar"></span><span class="project-step-caption">1 · {{ __('Основное') }}</span>
          </a>
          <a class="project-step-link" :class="{ active: step === 2, completed: step > 2 }" href="#" @click.prevent="goToStep(2)" :aria-current="step === 2 ? 'step' : null">
              <span class="project-step-bar"></span><span class="project-step-caption">2 · {{ __('Экономика и этапы') }}</span>
          </a>
          <a class="project-step-link" :class="{ active: step === 3, completed: step > 3 }" href="#" @click.prevent="goToStep(3)" :aria-current="step === 3 ? 'step' : null">
              <span class="project-step-bar"></span><span class="project-step-caption">3 · {{ __('Документы') }}</span>
          </a>
          <a class="project-step-link" :class="{ active: step === 4 }" href="#" @click.prevent="goToStep(4)" :aria-current="step === 4 ? 'step' : null">
              <span class="project-step-bar"></span><span class="project-step-caption">4 · {{ __('Публикация') }}</span>
          </a>
      </nav>
      <div class="nk-project-wizard-grid">
       <div class="nk-project-wizard-main">
      <div class="card">
        <div class="card-body">
            <div class="nk-project-card-head">
                <h2>
                    <span x-show="step === 1">{{ __('Основные сведения о проекте') }}</span>
                    <span x-show="step === 2">{{ __('Экономическая модель') }}</span>
                    <span x-show="step === 3">{{ __('Контакты и документы') }}</span>
                    <span x-show="step === 4">{{ __('Проверка и публикация') }}</span>
                </h2>
                <span class="nk-project-card-hint">{{ __('Шаг') }} <span x-text="step"></span> {{ __('из') }} 4</span>
            </div>
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>{{ __('Проверьте заполненные данные:') }}</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if($isReadOnly)
                <div class="mb-3">
                    <span class="badge {{ $project->status === 'moderation' ? 'badge-warning' : ($project->status === 'approved' ? 'badge-success' : 'badge-danger') }}">
                        {{ \App\Models\Project::statusLabel($project->status) }}
                    </span>
                    @if($project->moderation_comment)
                        <div class="alert alert-warning mt-2 mb-0">{{ __('Комментарий модератора:') }} {{ $project->moderation_comment }}</div>
                    @endif
                </div>
            @endif
            <form method="post" action="{{ $project->exists ? route('lk.projects.update', $project) : route('lk.projects.store') }}" id="project-form" enctype="multipart/form-data">
                @csrf
                @if($project->exists)
                    @method('PATCH')
                @endif
                <input type="hidden" name="step" :value="step">

                {{-- Шаг 1 --}}
                <div x-show="step === 1" x-cloak>
                    <p class="text-muted small mb-3">{{ __('Сначала заполните обязательные поля и загрузите изображения. Детальные классификаторы можно открыть ниже.') }}</p>
                    <div class="form-group">
                        <label for="name">{{ __('Название проекта') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" maxlength="200" x-model="form.name" :readonly="readOnly" required>
                        @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="pitch">{{ __('Краткое описание (питч)') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="pitch" name="pitch" rows="3" maxlength="500" x-model="form.pitch" :readonly="readOnly" required></textarea>
                        <small class="text-muted">{{ __('2–3 предложения о сути проекта') }}</small>
                        @error('pitch')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="description">{{ __('Полное описание') }} <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="5" maxlength="5000" x-model="form.description" :readonly="readOnly" required></textarea>
                        @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <button type="button"
                                class="btn btn-link p-0 project-advanced-toggle"
                                @click="showAdvanced = !showAdvanced"
                                :aria-expanded="showAdvanced ? 'true' : 'false'">
                            <span x-show="!showAdvanced">{{ __('Показать дополнительные параметры') }}</span>
                            <span x-show="showAdvanced">{{ __('Скрыть дополнительные параметры') }}</span>
                        </button>
                    </div>

                    <div class="project-advanced-box mb-3" x-show="showAdvanced" x-cloak>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="region">{{ __('Регион') }}</label>
                                    <select class="form-control" id="region" name="region" x-model="form.region" :disabled="readOnly">
                                        <option value="">{{ __('— Выберите —') }}</option>
                                        @foreach($regions ?? [] as $item)
                                            <option value="{{ $item->code }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sector_direction">{{ __('Сектор направления') }}</label>
                                    <select class="form-control" id="sector_direction" name="sector_direction" x-model="form.sector_direction" :disabled="readOnly">
                                        <option value="">{{ __('— Выберите —') }}</option>
                                        @foreach($sector_directions ?? [] as $item)
                                            <option value="{{ $item->code }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="industry">{{ __('Отрасль') }}</label>
                                    <select class="form-control" id="industry" name="industry" x-model="form.industry" :disabled="readOnly">
                                        <option value="">{{ __('— Выберите —') }}</option>
                                        @foreach($industries ?? [] as $item)
                                            <option value="{{ $item->code }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="project_type">{{ __('Тип проекта') }}</label>
                                    <select class="form-control" id="project_type" name="project_type" x-model="form.project_type" :disabled="readOnly">
                                        <option value="">{{ __('— Выберите —') }}</option>
                                        @foreach($project_types ?? [] as $item)
                                            <option value="{{ $item->code }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="category">{{ __('Категория') }}</label>
                                    <select class="form-control" id="category" name="category" x-model="form.category" :disabled="readOnly">
                                        <option value="">{{ __('— Выберите —') }}</option>
                                        @foreach($project_categories ?? [] as $item)
                                            <option value="{{ $item->code }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="stage">{{ __('Стадия проекта') }}</label>
                                    <select class="form-control" id="stage" name="stage" x-model="form.stage" :disabled="readOnly">
                                        <option value="">{{ __('— Выберите —') }}</option>
                                        @foreach($project_statuses ?? [] as $item)
                                            <option value="{{ $item->code }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Картинки: загрузка через модальное окно с кроппером и водяным знаком --}}
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Обложка каталога (1:1)') }} <span class="text-danger">*</span></label>
                                <small class="d-block text-muted mb-2">{{ __('Квадратные изображения, не менее 300×300 px. JPG, PNG, WebP, до 5 МБ. Можно добавить несколько.') }}</small>
                                <div class="mb-2">
                                    <div id="project-cover-previews" class="d-flex flex-wrap">
                                        @foreach($project->exists ? $project->coverImages : [] as $img)
                                            <div class="project-image-item project-image-item-server mr-2 mb-2 position-relative" data-id="{{ $img->id }}" data-type="cover" data-delete-url="{{ url('/lk/projects/' . $project->id . '/images/' . $img->id) }}">
                                                <img src="{{ asset('storage/'.$img->path) }}" alt="" class="img-thumbnail d-block" style="max-width:80px;aspect-ratio:1;object-fit:cover">
                                                @if(!$isReadOnly)
                                                    <button type="button" class="project-image-delete-btn btn btn-danger btn-sm" title="{{ __('Удалить') }}" aria-label="{{ __('Удалить') }}">×</button>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @if(!$isReadOnly)
                                    <input type="file" class="d-none" id="image_cover" name="image_cover[]" accept="image/jpeg,image/png,image/webp" multiple>
                                    <button type="button" class="btn btn-outline-primary btn-upload" data-toggle="modal" data-target="#projectImageCropperModal" data-aspect="1" data-input="image_cover" data-preview-container="#project-cover-previews" data-type="cover">
                                        {{ __('Добавить изображение') }}
                                    </button>
                                @endif
                                @error('image_cover')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>{{ __('Карточка проекта (16:9)') }} <span class="text-danger">*</span></label>
                                <small class="d-block text-muted mb-2">{{ __('Широкие изображения, не менее 550×300 px. JPG, PNG, WebP, до 5 МБ. Можно добавить несколько.') }}</small>
                                <div class="mb-2">
                                    <div id="project-card-previews" class="d-flex flex-wrap">
                                        @foreach($project->exists ? $project->cardImages : [] as $img)
                                            <div class="project-image-item project-image-item-server mr-2 mb-2 position-relative" data-id="{{ $img->id }}" data-type="card" data-delete-url="{{ url('/lk/projects/' . $project->id . '/images/' . $img->id) }}">
                                                <img src="{{ asset('storage/'.$img->path) }}" alt="" class="img-thumbnail d-block" style="max-width:120px;aspect-ratio:16/9;object-fit:cover">
                                                @if(!$isReadOnly)
                                                    <button type="button" class="project-image-delete-btn btn btn-danger btn-sm" title="{{ __('Удалить') }}" aria-label="{{ __('Удалить') }}">×</button>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                @if(!$isReadOnly)
                                    <input type="file" class="d-none" id="image_card" name="image_card[]" accept="image/jpeg,image/png,image/webp" multiple>
                                    <button type="button" class="btn btn-outline-primary btn-upload" data-toggle="modal" data-target="#projectImageCropperModal" data-aspect="16/9" data-input="image_card" data-preview-container="#project-card-previews" data-type="card">
                                        {{ __('Добавить изображение') }}
                                    </button>
                                @endif
                                @error('image_card')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Шаг 3: Контакты и документы --}}
                <div x-show="step === 3" x-cloak>
                    <p class="text-muted small mb-3">{{ __('Контакты нужны для обратной связи. Документы можно добавить сразу или вернуться к ним позже.') }}</p>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="contact_person">{{ __('Контактное лицо') }}</label>
                                <input type="text" class="form-control" id="contact_person" name="contact_person" maxlength="255" x-model="form.contact_person" :readonly="readOnly">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">{{ __('Телефон') }}</label>
                                <input type="text" class="form-control" id="phone" name="phone" maxlength="50" x-model="form.phone" :readonly="readOnly">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">{{ __('Email') }}</label>
                                <input type="email" class="form-control" id="email" name="email" maxlength="255" x-model="form.email" :readonly="readOnly">
                                @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="website">{{ __('Сайт проекта') }}</label>
                                <input type="url" class="form-control" id="website" name="website" maxlength="500" x-model="form.website" :readonly="readOnly" placeholder="https://">
                                @error('website')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <hr class="my-4">
                    <h6 class="mb-3">{{ __('Документы') }}</h6>
                    @if($project->exists && $project->documents->isNotEmpty())
                        <div class="mb-3">
                            @foreach($project->documents as $doc)
                                <div class="small mb-1 d-flex align-items-center">
                                    <a href="{{ route('lk.projects.document.download', [$project, $doc]) }}">{{ \App\Models\ProjectDocument::typeLabel($doc->type) }}: {{ $doc->original_name ?? basename($doc->path) }}</a>
                                    @if(!$isReadOnly)
                                        <form method="post" action="{{ url('/lk/projects/' . $project->id . '/documents/' . $doc->id) }}" class="d-inline ml-2" data-swal-confirm="{{ __('Удалить файл?') }}" data-swal-title="{{ __('Подтверждение') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link btn-sm p-0 text-danger">{{ __('Удалить') }}</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if(!$isReadOnly)
                    <div class="form-group">
                        <label class="form-label d-block">{{ __('Презентация') }}</label>
                        <small class="d-block text-muted mb-1">{{ __('PDF, PPT, PPTX, до 20 МБ') }}</small>
                        <label class="btn btn-outline-primary btn-upload" for="document_presentation">
                            <input type="file" class="sr-only" id="document_presentation" name="document_presentation" accept=".pdf,.ppt,.pptx">
                            {{ __('Выбрать файл') }}
                        </label>
                        @error('document_presentation')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label d-block">{{ __('Бизнес-план') }}</label>
                        <small class="d-block text-muted mb-1">{{ __('PDF, DOC, DOCX, XLS, XLSX, до 20 МБ') }}</small>
                        <label class="btn btn-outline-primary btn-upload" for="document_business_plan">
                            <input type="file" class="sr-only" id="document_business_plan" name="document_business_plan" accept=".pdf,.doc,.docx,.xls,.xlsx">
                            {{ __('Выбрать файл') }}
                        </label>
                        @error('document_business_plan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label d-block">{{ __('Финансовая модель') }}</label>
                        <small class="d-block text-muted mb-1">{{ __('PDF, XLS, XLSX, до 20 МБ') }}</small>
                        <label class="btn btn-outline-primary btn-upload" for="document_financial_model">
                            <input type="file" class="sr-only" id="document_financial_model" name="document_financial_model" accept=".pdf,.xls,.xlsx">
                            {{ __('Выбрать файл') }}
                        </label>
                        @error('document_financial_model')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    @endif
                </div>

                {{-- Шаг 2: Экономика и этапы --}}
                <div x-show="step === 2" x-cloak>
                    <p class="text-muted small mb-3">{{ __('Укажите целевой объём привлечения, минимальную сумму участия и срок реализации проекта.') }}</p>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="target_amount">{{ __('Требуемый объём инвестиций (руб.)') }}</label>
                                <input type="number" class="form-control" id="target_amount" name="target_amount" min="0" step="1" x-model.number="form.target_amount" :readonly="readOnly">
                                @error('target_amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="min_investment">{{ __('Минимальная сумма входа (руб.)') }}</label>
                                <input type="number" class="form-control" id="min_investment" name="min_investment" min="0" step="1" x-model.number="form.min_investment" :readonly="readOnly">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="duration_months">{{ __('Срок реализации (мес.)') }}</label>
                                <input type="number" class="form-control" id="duration_months" name="duration_months" min="1" max="600" x-model.number="form.duration_months" :readonly="readOnly">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="investment_form">{{ __('Форма участия инвестора') }}</label>
                                <select class="form-control" id="investment_form" name="investment_form" x-model="form.investment_form" :disabled="readOnly">
                                    <option value="">{{ __('— Выберите —') }}</option>
                                    <option value="equity">{{ __('Долевое участие') }}</option>
                                    <option value="loan">{{ __('Займ') }}</option>
                                    <option value="convertible">{{ __('Конвертируемый займ') }}</option>
                                    <option value="tokenization">{{ __('Токенизация (RWA)') }}</option>
                                    <option value="other">{{ __('Другое') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="nk-project-economic-note">
                        <x-nexus-icon name="info" :size="17" />
                        <span>{{ __('Выручка, EBITDA и текстовое экономическое обоснование пока не сохраняются в карточке проекта. Добавим их после подключения соответствующих полей модели.') }}</span>
                    </div>
                    <div class="nk-project-section-head">
                        <h3>{{ __('Этапы финансирования и целевое использование') }}</h3>
                        <button type="button" class="btn btn-outline-primary btn-sm" disabled aria-disabled="true">
                            <x-nexus-icon name="plus" :size="14" />
                            {{ __('Добавить этап') }}
                        </button>
                    </div>
                    <div class="nk-table-wrap nk-project-stage-table" role="region" aria-label="{{ __('Этапы финансирования') }}" tabindex="0">
                        <table class="nk-table">
                            <thead>
                                <tr>
                                    <th>{{ __('№') }}</th>
                                    <th>{{ __('Этап') }}</th>
                                    <th>{{ __('Сумма') }}</th>
                                    <th>{{ __('Срок') }}</th>
                                    <th>{{ __('Целевое использование') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="5" class="nk-muted">{{ __('Этапы не добавлены. Структура этапов финансирования пока не подключена к сохранению проекта.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="nk-muted nk-mt-1" style="font-size:12px">{{ __('Демо-суммы не показываем как план проекта.') }}</p>
                </div>

                {{-- Шаг 4: Проверка и публикация --}}
                <div x-show="step === 4" x-cloak>
                    <p class="text-muted mb-4">{{ __('Проверьте сведения о заявителе и комплектность проекта перед сохранением и отправкой на модерацию.') }}</p>
                    <div class="form-group">
                        <label for="company_name">{{ __('Наименование организации / ИП') }}</label>
                        <input type="text" class="form-control" id="company_name" name="company_name" maxlength="255" x-model="form.company_name" :readonly="readOnly">
                    </div>
                    <div class="form-group">
                        <label for="inn">{{ __('ИНН') }}</label>
                        <input type="text" class="form-control" id="inn" name="inn" maxlength="12" x-model="form.inn" :readonly="readOnly">
                    </div>
                    <div class="alert mt-3">
                        {{ __('Для отправки нужны название, краткое и полное описание проекта, а также обложка и изображение карточки.') }}
                    </div>
                </div>

                <div class="nk-project-form-actions" x-show="!readOnly">
                    <button type="button" class="btn btn-outline-secondary" @click="previousStep()" :disabled="step === 1">{{ __('← Назад') }}</button>
                    <button type="button" class="btn btn-primary" @click="nextStep()" x-show="step < 4">
                        <span x-show="step === 1">{{ __('Далее: экономика и этапы →') }}</span>
                        <span x-show="step === 2">{{ __('Далее: документы →') }}</span>
                        <span x-show="step === 3">{{ __('Далее: публикация →') }}</span>
                    </button>
                    <button type="button" class="btn btn-outline-primary" @click="saveDraft()">{{ __('Сохранить черновик') }}</button>
                    <button type="button" class="btn btn-success" x-show="step === 4 && hasSavedProject" x-cloak @click="submitForModeration()">{{ __('Отправить на модерацию') }}</button>
                    <span class="text-muted small" x-show="step === 4 && !hasSavedProject" x-cloak>{{ __('Сохраните черновик, чтобы отправить проект на модерацию.') }}</span>
                </div>
                @if($isReadOnly)
                <div class="nk-project-form-actions">
                    <a href="{{ route('lk.projects.my') }}" class="btn btn-outline-secondary">{{ __('К списку проектов') }}</a>
                </div>
                @endif
            </form>

            {{-- Модальное окно загрузки и обрезки изображения (компонент app) --}}
            @if(!$isReadOnly)
                <x-app.project-image-cropper-modal />
            @endif

            @if(!$isReadOnly)
            <form method="post" action="{{ $project->exists ? route('lk.projects.submit', $project) : '#' }}" id="submit-form" class="d-none">
                @csrf
                <input type="hidden" name="name" :value="form.name">
                <input type="hidden" name="pitch" :value="form.pitch">
                <input type="hidden" name="description" :value="form.description">
            </form>
            @endif
        </div>
    </div>
       </div>
       <aside class="nk-project-wizard-aside" aria-label="{{ __('Подсказки по подготовке проекта') }}">
           <section class="nk-project-ai-demo" aria-labelledby="project-ai-demo-title">
               <div class="nk-project-ai-demo-head">
                   <div class="nk-project-ai-demo-title" id="project-ai-demo-title">
                       <x-nexus-icon name="info" :size="18" />
                       {{ __('ИИ-помощник') }}
                   </div>
                   <x-nexus-badge tone="purple" label="{{ __('Бета · демо') }}" :dot="false" />
               </div>
               <div class="nk-kpi"><span class="k">{{ __('Скоринг черновика') }}</span><span class="v" style="color:var(--lime)">7,8 / 10 · {{ __('пример') }}</span></div>
               <div class="nk-kpi"><span class="k">{{ __('Полнота модели') }}</span><span class="v">72% · {{ __('пример') }}</span></div>
               <div class="nk-kpi"><span class="k">{{ __('Проверка 282-ФЗ') }}</span><span class="v" style="color:var(--teal)">{{ __('Не выполнялась') }}</span></div>
               <div class="nk-project-advice-row"><span class="nk-project-advice-icon"><x-nexus-icon name="alert" :size="16" /></span><span>{{ __('Проверьте соответствие графика финансирования экономической модели.') }}</span></div>
               <div class="nk-project-advice-row"><span class="nk-project-advice-icon"><x-nexus-icon name="alert" :size="16" /></span><span>{{ __('Приложите подтверждающие документы по проекту.') }}</span></div>
               <div class="nk-project-advice-row"><span class="nk-project-advice-icon is-ready"><x-nexus-icon name="check" :size="16" /></span><span>{{ __('Укажите целевой объём и срок реализации.') }}</span></div>
               <button type="button" class="btn btn-outline-primary btn-sm mt-3 w-100" disabled aria-disabled="true">{{ __('Заполнить по проектной документации') }}</button>
               <p class="nk-project-ai-demo-note">{{ __('Рекомендации и показатели демонстрационные; ИИ-анализ проекта не подключён.') }}</p>
           </section>
           <section class="nk-card is-elevated">
               <div class="nk-card-title">
                   <x-nexus-icon name="info" :size="18" />
                   {{ __('Подготовка проекта') }}
               </div>
               <p class="nk-muted" style="font-size:13px">{{ __('Сохранение черновика доступно на любом шаге. Заполненные данные и добавленные файлы сохраняются вместе.') }}</p>
               <div class="nk-label nk-mb-1">{{ __('Рекомендации') }}</div>
               <div class="nk-project-advice-row">
                   <span class="nk-project-advice-icon"><x-nexus-icon name="alert" :size="16" /></span>
                   <span>{{ __('Сверьте цель привлечения и минимальную сумму участия с финансовой моделью.') }}</span>
               </div>
               <div class="nk-project-advice-row">
                   <span class="nk-project-advice-icon"><x-nexus-icon name="alert" :size="16" /></span>
                   <span>{{ __('Добавьте презентацию, бизнес-план и финансовую модель, если они подготовлены.') }}</span>
               </div>
               <div class="nk-project-advice-row">
                   <span class="nk-project-advice-icon is-ready"><x-nexus-icon name="check" :size="16" /></span>
                   <span>{{ __('Проверяйте название, описание и комплект изображений перед отправкой.') }}</span>
               </div>
           </section>
           <section class="nk-card">
               <div class="nk-card-title">{{ __('Перед публикацией') }}</div>
               <div class="nk-kpi"><span class="k">{{ __('Модерация платформы') }}</span><span class="v">{{ __('Обязательна') }}</span></div>
               <div class="nk-kpi"><span class="k">{{ __('Экспертная оценка') }}</span><span class="v">{{ __('После модерации') }}</span></div>
               <div class="nk-kpi"><span class="k">{{ __('Комиссия за выпуск') }}</span><span class="v">{{ __('Не рассчитана') }}</span></div>
               <div class="nk-project-publish-alert">
                   <x-nexus-icon name="info" :size="17" />
                   <span>{{ __('Публикация возможна после проверки документов и заключения эксперта.') }}</span>
               </div>
           </section>
       </aside>
      </div>

    @push('scripts')
    <script>
        window.PROJECT_WATERMARK_URL = "{{ asset('assets/imgs/template/logo-head.svg') }}";
        window.PROJECT_FORM_MESSAGES = {
            fillRequired: "{{ __('Заполните обязательные поля: название, краткое и полное описание.') }}",
            fillRequiredShort: "{{ __('Заполните обязательные поля.') }}",
            addImages: "{{ __('Добавьте хотя бы одно изображение обложки (1:1) и одно изображение карточки (16:9).') }}",
            addImagesShort: "{{ __('Добавьте изображения обложки и карточки.') }}",
            deleteError: "{{ __('Не удалось удалить изображение.') }}",
            delete: "{{ __('Удалить') }}",
            draftSaved: "{{ __('Черновик сохранён.') }}",
            saveError: "{{ __('Не удалось сохранить.') }}"
        };
    </script>
    <script src="{{ asset('app/js/vendor/jquery-3.3.1.min.js') }}" defer></script>
    <script src="{{ asset('app/js/vendor/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('app/js/vendor/cropper.min.js') }}" defer></script>
    <script src="{{ asset('app/js/project-form.js') }}?v=1.0.5" defer></script>
    @if(!$isReadOnly)
    <script src="{{ asset('app/js/project-image-cropper.js') }}" defer></script>
    @endif
    @endpush
      </div>
@endsection
