<?php

namespace App\Http\Controllers\App;

use App\Application\Projects\SaveProjectDraftAction;
use App\Application\Projects\SubmitProjectForModerationAction;
use App\Application\Projects\UpdateProjectDraftAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\SubmitProjectRequest;
use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\ProjectImage;
use App\Services\ProjectFormDictionaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * |KB 2026-03-13 Проекты инициатора: пошаговая форма, черновики, модерация.
 */
class ProjectsController extends Controller
{
    public function __construct(
        private readonly SaveProjectDraftAction $saveProjectDraftAction,
        private readonly UpdateProjectDraftAction $updateProjectDraftAction,
        private readonly SubmitProjectForModerationAction $submitProjectForModerationAction,
        private readonly ProjectFormDictionaryService $projectFormDictionaryService
    ) {}

    /**
     * Мой портфель (инвестор).
     */
    public function portfolio(): View
    {
        return view('app.pages.projects.portfolio');
    }

    /**
     * Все проекты (инвестор).
     */
    public function all(): View
    {
        return view('app.pages.projects.all');
    }

    /**
     * Read-only detailed project card for the investor demo catalog.
     */
    public function demoShow(string $slug): View
    {
        $projects = [
            'logistics-hub' => [
                'reference' => 'NX-PR-0142',
                'name' => 'Мультимодальный логистический хаб на пересечении М-4 и ЦКАД',
                'industry' => 'Логистика',
                'region' => 'Московская область',
                'amount' => '80 млн ₽',
                'amount_mln' => 80,
                'yield' => '16,0%',
                'progress' => 78,
                'status' => 'funding',
                'term' => '18 месяцев',
                'minimum' => '50 000 ₽',
                'description' => 'Терминально-складской комплекс с автоматизированной сортировкой и доходом от аренды и операционных сервисов. Привлечение средств разбито на этапы с целевым использованием и независимой проверкой.',
                'investors' => 214,
                'days_left' => 14,
                'stage' => 4,
                'stages' => 6,
                'stage_progress' => 42,
                'instrument' => 'ЦФА',
                'risk' => 'Умеренный',
                'payment_schedule' => 'Ежеквартально',
                'security' => 'Залог и гарантии',
                'coverage' => '92%',
                'expert_score' => '8,1 / 10',
                'issuer' => 'ООО «Южный Порт Девелопмент»',
                'verifier' => 'АО «Нексус Верифика»',
                'legal_regime' => '282-ФЗ · ЦФА',
                'revenue' => '940 млн ₽',
                'ebitda' => '34%',
                'npv' => '+128 млн ₽',
                'break_even' => 'Загрузка 61%',
                'last_audit' => '28.11.2026',
                'risk_notes' => [
                    'Доходность зависит от загрузки комплекса арендаторами; точка безубыточности — 61%.',
                    'Сдвиг строительных этапов может повлиять на график запуска; предусмотрен резерв сроков.',
                ],
            ],
            'solar-zarya' => [
                'reference' => 'NX-PR-0176',
                'name' => 'Солнечная станция «Заря», 2-я очередь',
                'industry' => 'Энергетика / ESG',
                'region' => 'Ростовская область',
                'amount' => '85 млн ₽',
                'yield' => '15,2%',
                'progress' => 72,
                'status' => 'funding',
                'term' => '24 месяца',
                'minimum' => '50 000 ₽',
                'description' => 'Демонстрационная карточка проекта возобновляемой энергетики.',
                'amount_mln' => 85,
                'investors' => 138,
                'days_left' => 21,
                'stage' => 3,
                'stages' => 5,
                'stage_progress' => 60,
                'instrument' => 'ЦФА',
                'risk' => 'Умеренный',
                'payment_schedule' => 'Ежеквартально',
                'security' => 'Оборудование и гарантия',
                'coverage' => '86%',
                'expert_score' => '7,9 / 10',
                'issuer' => 'ООО «Заря Энерго»',
                'verifier' => 'Независимый верификатор проекта',
                'legal_regime' => '282-ФЗ · ЦФА',
                'revenue' => 'По модели проекта',
                'ebitda' => 'По модели проекта',
                'npv' => 'По модели проекта',
                'break_even' => 'По модели проекта',
                'last_audit' => 'Демо-данные',
                'risk_notes' => [
                    'Выработка зависит от погодных условий и фактической инсоляции.',
                    'График доходов зависит от сроков ввода оборудования и подключения к сети.',
                ],
            ],
            'gas-pipeline' => [
                'reference' => 'NX-PR-0087',
                'name' => 'Межпоселковый газопровод для 14 населённых пунктов',
                'industry' => 'Инфраструктура',
                'region' => 'Воронежская область',
                'amount' => '310 млн ₽',
                'yield' => '12,0%',
                'progress' => 54,
                'status' => 'active',
                'term' => '60 месяцев',
                'minimum' => '100 000 ₽',
                'description' => 'Демонстрационная карточка инфраструктурного проекта.',
                'amount_mln' => 310,
                'investors' => 87,
                'days_left' => 0,
                'stage' => 2,
                'stages' => 3,
                'stage_progress' => 58,
                'instrument' => 'ЦФА · ГЧП',
                'risk' => 'Низкий',
                'payment_schedule' => 'Раз в полгода',
                'security' => 'Контрактные гарантии',
                'coverage' => 'По условиям проекта',
                'expert_score' => '8,0 / 10',
                'issuer' => 'Оператор инфраструктурного проекта',
                'verifier' => 'Независимый верификатор проекта',
                'legal_regime' => 'ГЧП · ЦФА',
                'revenue' => 'По модели проекта',
                'ebitda' => 'По модели проекта',
                'npv' => 'По модели проекта',
                'break_even' => 'По модели проекта',
                'last_audit' => 'Демо-данные',
                'risk_notes' => [
                    'Сроки строительно-монтажных работ могут меняться из-за погодных условий.',
                    'Поступления зависят от исполнения долгосрочных договоров ресурсоснабжения.',
                ],
            ],
            'mill-kolos' => [
                'reference' => 'NX-PR-0113',
                'name' => 'Модернизация мельзавода «Колос»',
                'industry' => 'АПК',
                'region' => 'Белгородская область',
                'amount' => '46 млн ₽',
                'yield' => '13,0%',
                'progress' => 100,
                'status' => 'done',
                'term' => '24 месяца',
                'minimum' => '50 000 ₽',
                'description' => 'Демонстрационная карточка завершённого проекта.',
                'amount_mln' => 46,
                'investors' => 96,
                'days_left' => 0,
                'stage' => 3,
                'stages' => 3,
                'stage_progress' => 100,
                'instrument' => 'ЦФА',
                'risk' => 'Низкий',
                'payment_schedule' => 'Выплаты завершены',
                'security' => 'Активы предприятия',
                'coverage' => 'Не применяется',
                'expert_score' => '8,3 / 10',
                'issuer' => 'ООО «Мельзавод Колос»',
                'verifier' => 'Независимый верификатор проекта',
                'legal_regime' => '282-ФЗ · ЦФА',
                'revenue' => 'Финальные данные не представлены',
                'ebitda' => 'Финальные данные не представлены',
                'npv' => 'Финальные данные не представлены',
                'break_even' => 'Проект завершён',
                'last_audit' => 'Демо-данные',
                'risk_notes' => [
                    'Демонстрационный проект завершён; показатели не являются инвестиционной рекомендацией.',
                ],
            ],
            'farm-pridonie' => [
                'reference' => 'NX-PR-0198',
                'name' => 'Молочно-товарная ферма «Придонье»',
                'industry' => 'АПК',
                'region' => 'Волгоградская область',
                'amount' => '95 млн ₽',
                'yield' => '13,4%',
                'progress' => 18,
                'status' => 'funding',
                'term' => '48 месяцев',
                'minimum' => '100 000 ₽',
                'description' => 'Демонстрационная карточка агропромышленного проекта.',
                'amount_mln' => 95,
                'investors' => 64,
                'days_left' => 33,
                'stage' => 1,
                'stages' => 4,
                'stage_progress' => 18,
                'instrument' => 'ЦФА',
                'risk' => 'Умеренный',
                'payment_schedule' => 'Ежеквартально',
                'security' => 'Активы предприятия',
                'coverage' => 'По условиям проекта',
                'expert_score' => '7,6 / 10',
                'issuer' => 'ООО «Ферма Придонье»',
                'verifier' => 'Независимый верификатор проекта',
                'legal_regime' => '282-ФЗ · ЦФА',
                'revenue' => 'По модели проекта',
                'ebitda' => 'По модели проекта',
                'npv' => 'По модели проекта',
                'break_even' => 'По модели проекта',
                'last_audit' => 'Демо-данные',
                'risk_notes' => [
                    'Результаты зависят от цен на корма, ветеринарных затрат и закупочных цен на молоко.',
                    'Срок выхода на проектную мощность зависит от поставки и адаптации поголовья.',
                ],
            ],
            'recycled-polymers' => [
                'reference' => 'NX-PR-0214',
                'name' => 'Завод переработки вторичных полимеров',
                'industry' => 'Промышленность',
                'region' => 'Тульская область',
                'amount' => '62 млн ₽',
                'yield' => '16,0%',
                'progress' => 9,
                'status' => 'funding',
                'term' => '36 месяцев',
                'minimum' => '25 000 ₽',
                'description' => 'Демонстрационная карточка проекта переработки вторсырья.',
                'amount_mln' => 62,
                'investors' => 42,
                'days_left' => 27,
                'stage' => 1,
                'stages' => 4,
                'stage_progress' => 9,
                'instrument' => 'ЦФА',
                'risk' => 'Повышенный',
                'payment_schedule' => 'Ежеквартально',
                'security' => 'Оборудование проекта',
                'coverage' => 'По условиям проекта',
                'expert_score' => '7,4 / 10',
                'issuer' => 'Оператор проекта переработки',
                'verifier' => 'Независимый верификатор проекта',
                'legal_regime' => '282-ФЗ · ЦФА',
                'revenue' => 'По модели проекта',
                'ebitda' => 'По модели проекта',
                'npv' => 'По модели проекта',
                'break_even' => 'По модели проекта',
                'last_audit' => 'Демо-данные',
                'risk_notes' => [
                    'Доходность зависит от цен и доступности вторичного сырья.',
                    'Сроки запуска зависят от монтажа оборудования и получения разрешений.',
                ],
            ],
        ];

        abort_unless(isset($projects[$slug]), 404);

        $project = $projects[$slug];
        $project['raised_mln'] = round($project['amount_mln'] * $project['progress'] / 100, 1);
        $project['remaining_mln'] = max(0, round($project['amount_mln'] - $project['raised_mln'], 1));

        return view('app.pages.projects.demo-show', compact('project'));
    }

    /**
     * Мои проекты (инициатор).
     */
    public function my(Request $request): View
    {
        $projects = Project::where('user_id', $request->user()->id)
            ->orderByDesc('updated_at')
            ->paginate(15);

        return view('app.pages.projects.my', compact('projects'));
    }

    public function show(Project $project): View
    {
        $this->authorize('view', $project);
        $project->load('documents', 'images');

        return view('app.pages.projects.show', compact('project'));
    }

    /**
     * Форма создания нового проекта.
     */
    public function create(Request $request): View
    {
        $project = new Project(['user_id' => $request->user()->id, 'status' => Project::STATUS_DRAFT]);

        return view('app.pages.projects.create', [
            'project' => $project,
            ...$this->projectFormDictionaryService->getDictionaries(),
        ]);
    }

    /**
     * Сохранение черновика (создание или обновление).
     */
    public function store(StoreProjectRequest $request): RedirectResponse|JsonResponse
    {
        $result = $this->saveProjectDraftAction->handle($request, $request->validated());
        /** @var Project $project */
        $project = $result['project'];
        $createdImages = $result['created_images'];

        $step = (int) $request->input('step', 1);
        if ($step < 1 || $step > 4) {
            $step = 1;
        }

        if ($request->expectsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'step' => $step,
                'form_action' => route('lk.projects.update', $project),
                'submit_action' => route('lk.projects.submit', $project),
                'created_images' => $createdImages,
            ]);
        }

        return redirect()
            ->route('lk.projects.edit', $project)
            ->with('status', __('Черновик сохранён.'))
            ->with('project_form_step', $step);
    }

    /**
     * Форма редактирования проекта (только черновик).
     */
    public function edit(Project $project): View|RedirectResponse
    {
        $this->authorize('update', $project);

        if (! $project->canEdit()) {
            return redirect()
                ->route('lk.projects.my')
                ->with('alert_warning', __('Редактирование недоступно: проект на модерации или уже рассмотрен.'));
        }

        $project->load('documents', 'images');

        return view('app.pages.projects.create', [
            'project' => $project,
            ...$this->projectFormDictionaryService->getDictionaries(),
        ]);
    }

    /**
     * Обновление черновика.
     */
    public function update(StoreProjectRequest $request, Project $project): RedirectResponse|JsonResponse
    {
        $this->authorize('update', $project);
        $result = $this->updateProjectDraftAction->handle($request, $project, $request->validated());
        $createdImages = $result['created_images'];

        $step = (int) $request->input('step', 1);
        if ($step < 1 || $step > 4) {
            $step = 1;
        }

        if ($request->expectsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'success' => true,
                'step' => $step,
                'submit_action' => route('lk.projects.submit', $project),
                'created_images' => $createdImages,
            ]);
        }

        return back()
            ->with('status', __('Черновик сохранён.'))
            ->with('project_form_step', $step);
    }

    /**
     * Удаление изображения проекта (AJAX — без перезагрузки).
     */
    public function deleteImage(Request $request, Project $project, ProjectImage $image): \Illuminate\Http\JsonResponse|RedirectResponse
    {
        $this->authorize('deleteImage', [$project, $image]);
        $image->deleteFile();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('status', __('Изображение удалено.'));
    }

    /**
     * Удаление документа проекта.
     */
    public function deleteDocument(Project $project, ProjectDocument $document): RedirectResponse
    {
        $this->authorize('deleteDocument', [$project, $document]);
        $document->deleteFile();

        return back()->with('status', __('Документ удалён.'));
    }

    /**
     * Отправка на модерацию.
     */
    public function submit(SubmitProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('submit', $project);

        if ($project->coverImages()->count() < 1 || $project->cardImages()->count() < 1) {
            return back()
                ->with('alert_error', __('Для отправки на модерацию добавьте хотя бы одно изображение обложки (1:1) и одно изображение карточки (16:9).'))
                ->with('project_form_step', 1);
        }

        $this->submitProjectForModerationAction->handle($project, $request->validated());

        return redirect()
            ->route('lk.projects.my')
            ->with('alert_success', __('Проект отправлен на модерацию. Вы получите уведомление о результате.'));
    }
}
