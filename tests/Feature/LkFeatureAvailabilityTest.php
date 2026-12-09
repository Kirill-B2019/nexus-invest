<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\ProjectImage;
use App\Models\RefDictionary;
use App\Models\RefDictionaryGroup;
use App\Models\RefDictionaryItem;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LkFeatureAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_is_optional_by_default_and_can_be_required(): void
    {
        config(['lk.require_email_verification' => false]);
        $user = $this->makeUser(verified: false);
        $this->grantLkAccess($user);

        $this->actingAs($user)->get('/lk')->assertOk();

        config(['lk.require_email_verification' => true]);
        $this->actingAs($user)->get('/lk')->assertRedirect(route('verification.notice'));
    }

    public function test_registration_sends_verification_email_only_when_required(): void
    {
        Notification::fake();
        config(['lk.require_email_verification' => false]);

        $this->post('/register', $this->registrationData('optional@example.com'))->assertRedirect(route('lk', absolute: false));
        Notification::assertNothingSent();

        auth()->logout();
        config(['lk.require_email_verification' => true]);

        $this->post('/register', $this->registrationData('required@example.com'))->assertRedirect(route('lk', absolute: false));
        Notification::assertSentTo(User::where('email', 'required@example.com')->first(), VerifyEmail::class);
    }

    public function test_required_email_verification_accepts_a_valid_signed_link(): void
    {
        config(['lk.require_email_verification' => true]);
        $user = $this->makeUser(verified: false);
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $this->actingAs($user)
            ->get($verificationUrl)
            ->assertRedirect(route('lk', absolute: false).'?verified=1');

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_messenger_is_disabled_by_default_and_checks_user_access_when_enabled(): void
    {
        $user = $this->makeUser();
        $this->grantLkAccess($user);

        $this->actingAs($user)->get('/lk/messenger')->assertNotFound();
        $this->actingAs($user)->getJson('/api/nmess/token')->assertNotFound();

        config(['lk.messenger_enabled' => true]);
        $this->actingAs($user)->getJson('/api/nmess/token')->assertForbidden();

        $permission = Permission::firstOrCreate([
            'name' => 'use-messenger',
            'guard_name' => 'web',
        ]);
        $user->givePermissionTo($permission);
        $user->update(['messenger_access' => true]);

        $this->actingAs($user)->getJson('/api/nmess/token')->assertOk()->assertJsonStructure(['token', 'user_id', 'name', 'ws_url']);
        $this->actingAs($user)->getJson('/api/nmess/contacts')->assertOk()->assertJsonStructure(['contacts']);

        config(['trueconf.client_id' => '']);
        $this->actingAs($user)
            ->get(route('lk.messenger'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('id="nk-cabinet-sidebar"', false)
            ->assertSee('iframe src="'.asset('nmess/index.html').'"', false)
            ->assertDontSee('Документы KYC приняты');

        config(['trueconf.client_id' => 'test-client']);
        $this->actingAs($user)
            ->get(route('lk.messenger'))
            ->assertOk()
            ->assertSee('Мессенджер TrueConf')
            ->assertSee('trueconf-token')
            ->assertSee('Открыть в новом окне');
    }

    public function test_initiator_pages_use_the_new_shell_and_keep_role_restrictions(): void
    {
        $user = $this->makeUser();
        $this->grantLkAccess($user);
        $user->assignRole(Role::firstOrCreate(['name' => 'initiator', 'guard_name' => 'web']));

        $this->actingAs($user)
            ->get(route('lk.dashboard.initiator'))
            ->assertOk()
            ->assertSee('Добрый день')
            ->assertSee('Мои реальные проекты')
            ->assertSee('Мои проекты')
            ->assertDontSee('Мессенджер Nmess');

        $this->actingAs($user)
            ->get(route('lk.projects.my'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('Пока нет проектов');

        Project::create([
            'user_id' => $user->id,
            'status' => Project::STATUS_DRAFT,
            'name' => 'Черновой проект',
        ]);
        $this->actingAs($user)
            ->get(route('lk.projects.my'))
            ->assertOk()
            ->assertSee('Черновой проект')
            ->assertSee('Черновик');

        $this->actingAs($user)
            ->get(route('lk.initiator.reports'))
            ->assertOk()
            ->assertSee('Отчёты по проектам')
            ->assertSee('Отправка недоступна в демо');

        $this->actingAs($user)
            ->get(route('lk.wallet'))
            ->assertOk()
            ->assertSee('Кошелёк');

        $this->actingAs($user)
            ->get(route('lk.dashboard.investor'))
            ->assertRedirect(route('lk'))
            ->assertSessionHas('alert_error');

        $user->assignRole(Role::firstOrCreate(['name' => 'investor', 'guard_name' => 'web']));
        $this->actingAs($user)->get(route('lk.dashboard.investor'))
            ->assertOk()
            ->assertSee('Дашборд инвестора')
            ->assertSee('Оценка портфеля')
            ->assertSee('Распределение по отраслям')
            ->assertSee('Ближайшие выплаты и действия')
            ->assertSee('Мои позиции')
            ->assertSee('Южный порт');
        $this->actingAs($user)->get(route('lk.projects.all'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('Мультимодальный логистический хаб')
            ->assertSee('Проекты и показатели демонстрационные');
        $this->actingAs($user)->get(route('lk.projects.demo', 'logistics-hub'))
            ->assertOk()
            ->assertSee('Инвестиционное предложение NX-PR-0142')
            ->assertSee('Этапы и финансы')
            ->assertSee('Экономическая модель')
            ->assertSee('Инвестирование недоступно в демо')
            ->assertSee('Факторы риска')
            ->assertSee('файл не прикреплён');
        $this->actingAs($user)->get(route('lk.portfolio'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('Позиции портфеля')
            ->assertSee('демонстрационные');
        $this->actingAs($user)->get(route('lk.projects.demo', 'solar-zarya'))
            ->assertOk()
            ->assertSee('Солнечная станция «Заря»')
            ->assertSee('инвестиция и финансовые операции недоступны');
        $this->actingAs($user)->get(route('lk.projects.demo', 'unknown-project'))->assertNotFound();

        $user->assignRole(Role::firstOrCreate(['name' => 'expert', 'guard_name' => 'web']));
        $this->actingAs($user)->get(route('lk.dashboard.expert'))
            ->assertOk()
            ->assertSee('Актуальные задания')
            ->assertSee('Качество экспертизы');

        $expertOnly = $this->makeUser();
        $this->grantLkAccess($expertOnly);
        $expertOnly->assignRole(Role::firstOrCreate(['name' => 'expert', 'guard_name' => 'web']));
        $this->actingAs($expertOnly)->get(route('lk.portfolio'))
            ->assertRedirect(route('lk'))
            ->assertSessionHas('alert_error');
        $this->actingAs($expertOnly)->get(route('lk.wallet'))
            ->assertRedirect(route('lk'))
            ->assertSessionHas('alert_error');

        $analyst = $this->makeUser();
        $this->grantLkAccess($analyst);
        $analyst->assignRole(Role::firstOrCreate(['name' => 'analyst', 'guard_name' => 'web']));
        $this->actingAs($analyst)->get(route('lk.projects.all'))
            ->assertOk()
            ->assertSee('Каталог проектов')
            ->assertSee('Проекты и показатели демонстрационные');
        $this->actingAs($analyst)->get(route('lk.projects.demo', 'logistics-hub'))
            ->assertOk()
            ->assertSee('Инвестиционное предложение NX-PR-0142');
        $this->actingAs($analyst)->get(route('lk.portfolio'))
            ->assertRedirect(route('lk'))
            ->assertSessionHas('alert_error');
    }

    public function test_demo_screens_render_for_super_admin_without_creating_real_role_assignments(): void
    {
        $superAdmin = $this->makeUser();
        $this->grantLkAccess($superAdmin);
        $superAdmin->assignRole(Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']));

        $routes = [
            'lk.wallet',
            'lk.reports',
            'lk.strategy',
            'lk.project.wizard',
            'lk.expert.queue',
            'lk.expert.review',
            'lk.dashboard.esg',
            'lk.esg.registry',
            'lk.esg.assessment',
            'lk.esg.tokens',
            'lk.initiator.reports',
            'lk.dashboard.analyst',
            'lk.dashboard.buyer',
            'lk.marketplace',
            'lk.orders',
            'lk.tokens',
            'lk.dashboard.admin',
            'lk.profile.kyc',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($superAdmin)->get(route($routeName))->assertOk();
        }

        $wallet = $this->actingAs($superAdmin)->get(route('lk.wallet'));
        $wallet->assertOk()
            ->assertSee('role="dialog"', false)
            ->assertSee('aria-modal="true"', false);
        $this->actingAs($superAdmin)->get(route('lk.dashboard.investor'))
            ->assertOk()
            ->assertSee('nk-portfolio-chart', false)
            ->assertSee('12 мес.')
            ->assertSee('Октябрь — декабрь');

        $this->actingAs($superAdmin)->get(route('lk.esg.tokens'))
            ->assertOk()
            ->assertSee('HUM-WATER-26')
            ->assertSee('Выпуск токенов не подключён');
        $this->actingAs($superAdmin)->get(route('lk.initiator.reports'))
            ->assertOk()
            ->assertSee('Приволжье-2')
            ->assertSee('Отправка недоступна в демо');

        $this->assertFalse($superAdmin->fresh()->hasRole('esg'));
        $this->assertFalse($superAdmin->fresh()->hasRole('analyst'));
        $this->assertFalse($superAdmin->fresh()->hasRole('buyer'));
        $this->assertFalse($superAdmin->fresh()->hasRole('admin'));

        $this->post(route('lk.switch-role'), ['role' => 'esg'])->assertRedirect(route('lk'));
        $this->get(route('lk'))->assertOk()
            ->assertSee('Обзор кабинета')
            ->assertSee('Доступные кабинеты')
            ->assertSee('ESG-участник · демо');

        $adminDashboard = $this->withSession([\App\Services\LkRoleSwitchService::SESSION_KEY => 'admin'])
            ->get(route('lk.dashboard.admin'))
            ->assertOk();
        $adminDashboard->assertSee('id="nk-role-select"', false)
            ->assertSee('<option value="admin" selected', false)
            ->assertSee('Администратор · демо')
            ->assertSee('assets/imgs/template/logo-only.svg');

        $unauthorized = $this->makeUser();
        $this->grantLkAccess($unauthorized);
        $this->actingAs($unauthorized)->get(route('lk.dashboard.esg'))
            ->assertRedirect(route('lk'))
            ->assertSessionHas('alert_error');
    }

    public function test_management_navigation_matches_each_permission_and_super_admin_role(): void
    {
        $superAdmin = $this->makeUser();
        $this->grantLkAccess($superAdmin);
        $superAdmin->assignRole(Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']));

        $this->actingAs($superAdmin)
            ->get(route('lk.admin.settings.index'))
            ->assertOk()
            ->assertSee(route('lk.admin.settings.dictionaries.index'), false)
            ->assertSee(route('lk.admin.roles.index'), false)
            ->assertSee(route('lk.admin.news-feed.index'), false);

        $this->withSession([\App\Services\LkRoleSwitchService::SESSION_KEY => 'investor'])
            ->get(route('lk.dashboard.investor'))
            ->assertOk()
            ->assertSee(route('lk.admin.settings.dictionaries.index'), false)
            ->assertSee(route('lk.admin.news-feed.index'), false)
            ->assertSee('<option value="investor" selected', false);

        $this->withSession([\App\Services\LkRoleSwitchService::SESSION_KEY => 'investor'])
            ->get(route('lk.admin.roles.users'))
            ->assertOk()
            ->assertSee(route('lk.dashboard.investor'), false)
            ->assertSee(route('lk.admin.settings.dictionaries.index'), false)
            ->assertSee('<option value="investor" selected', false);

        $dictionaryManager = $this->makeUser();
        $this->grantLkAccess($dictionaryManager);
        $this->grantPermission($dictionaryManager, 'manage-dictionaries');

        $this->actingAs($dictionaryManager)
            ->get(route('lk.admin.settings.index'))
            ->assertOk()
            ->assertSee(route('lk.admin.settings.dictionaries.index'), false)
            ->assertDontSee(route('lk.admin.news-feed.index'), false);

        $this->actingAs($dictionaryManager)
            ->get(route('lk.admin.settings.dictionaries.index'))
            ->assertOk()
            ->assertSee('Справочники');
    }

    public function test_messenger_navigation_is_hidden_without_effective_access(): void
    {
        config(['lk.messenger_enabled' => true]);
        $user = $this->makeUser();
        $this->grantLkAccess($user);

        $this->actingAs($user)
            ->get(route('lk'))
            ->assertOk()
            ->assertDontSee('aria-label="Мессенджер Nmess"', false)
            ->assertDontSee('href="'.route('lk.messenger').'"', false);

        $this->grantPermission($user, 'use-messenger');
        $user->update(['messenger_access' => true]);

        $this->actingAs($user)
            ->get(route('lk'))
            ->assertOk()
            ->assertSee('aria-label="Мессенджер Nmess"', false)
            ->assertSee('href="'.route('lk.messenger').'"', false)
            ->assertSee('<span class="nk-nav-label">Мессенджер</span>', false);
    }

    public function test_prototype_menu_links_are_registered_and_unavailable_messenger_actions_are_disabled(): void
    {
        foreach (config('lk.menu', []) as $groups) {
            foreach ($groups as $group) {
                foreach ($group['items'] ?? [] as $item) {
                    $this->assertTrue(
                        Route::has($item['route']),
                        sprintf('Menu item "%s" points to missing route "%s".', $item['label'], $item['route'])
                    );
                }
            }
        }

        config(['lk.messenger_enabled' => false]);
        $initiator = $this->makeUser();
        $this->grantLkAccess($initiator);
        $initiator->assignRole(Role::firstOrCreate(['name' => 'initiator', 'guard_name' => 'web']));

        $this->actingAs($initiator)
            ->get(route('lk.dashboard.initiator'))
            ->assertOk()
            ->assertSee('Nmess пока недоступен')
            ->assertDontSee('href="'.route('lk.messenger', absolute: false).'"', false);

        $this->actingAs($initiator)
            ->get(route('lk.wallet'))
            ->assertOk()
            ->assertSee(route('lk.dashboard.initiator'), false)
            ->assertDontSee(route('lk.dashboard.investor'), false);

        $expert = $this->makeUser();
        $this->grantLkAccess($expert);
        $expert->assignRole(Role::firstOrCreate(['name' => 'expert', 'guard_name' => 'web']));

        $this->actingAs($expert)
            ->get(route('lk.expert.review'))
            ->assertOk()
            ->assertSee('Nmess пока недоступен')
            ->assertDontSee('href="'.route('lk.messenger', absolute: false).'"', false);
    }

    public function test_admin_demo_moderation_links_to_the_real_queue_without_fake_decision_controls(): void
    {
        $html = view('app.pages.nexus.admin.moderation', [
            'queue' => [[
                'id' => 217,
                'name' => 'Демо-проект',
                'org' => 'Демо-организация',
                'amount' => '46 млн ₽',
                'submitted' => '06.12.2026',
                'docs' => 4,
                'status' => 'new',
            ]],
        ])->render();

        $this->assertStringContainsString(route('lk.admin.projects.moderation.index'), $html);
        $this->assertStringContainsString('Открыть рабочую очередь', $html);
        $this->assertStringNotContainsString('Одобрить', $html);
        $this->assertStringNotContainsString('Отклонить', $html);
        $this->assertStringNotContainsString('name="action"', $html);
    }

    public function test_roles_admin_cannot_grant_privileged_roles_or_manage_role_definitions(): void
    {
        $operator = $this->makeUser();
        $this->grantLkAccess($operator);
        $operator->assignRole(Role::firstOrCreate(['name' => 'roles-admin', 'guard_name' => 'web']));

        $target = $this->makeUser();
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);

        $this->actingAs($operator)
            ->get(route('lk.admin.roles.roles'))
            ->assertRedirect(route('lk'));

        $this->actingAs($operator)
            ->patch(route('lk.admin.roles.user.update', $target), ['roles' => ['super-admin']])
            ->assertRedirect(route('lk'));
        $this->assertFalse($target->fresh()->hasRole('super-admin'));

        $this->actingAs($operator)
            ->get(route('lk.admin.roles.user.edit', $this->makeUser()))
            ->assertOk()
            ->assertDontSee('name="permissions[]"', false)
            ->assertDontSee('value="super-admin"', false);

        $admin = $this->makeUser();
        $this->grantLkAccess($admin);
        $admin->assignRole($superAdminRole);
        $this->actingAs($admin)
            ->get(route('lk.admin.roles.users'))
            ->assertOk()
            ->assertSee('nk-shell', false);
        $this->actingAs($admin)
            ->get(route('lk.admin.roles.roles'))
            ->assertOk()
            ->assertSee('nk-shell', false);
        $this->actingAs($admin)
            ->get(route('lk.admin.roles.permissions'))
            ->assertOk()
            ->assertSee('nk-shell', false);
        $this->actingAs($admin)
            ->get(route('lk.admin.roles.role.create'))
            ->assertOk()
            ->assertSee('nk-shell', false);
        $this->actingAs($admin)
            ->get(route('lk.admin.roles.permission.create'))
            ->assertOk()
            ->assertSee('nk-shell', false);
        $this->actingAs($admin)
            ->get(route('lk.admin.roles.user.edit', $target))
            ->assertOk()
            ->assertSee('nk-shell', false);
        $this->actingAs($admin)
            ->get(route('lk.admin.roles.role.edit', $superAdminRole))
            ->assertRedirect(route('lk'));
    }

    public function test_platform_admin_can_manage_standard_users_but_not_privileged_accounts_or_role_definitions(): void
    {
        $admin = $this->makeUser();
        $this->grantLkAccess($admin);
        $admin->assignRole(Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']));

        $target = $this->makeUser();
        Role::firstOrCreate(['name' => 'investor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $this->actingAs($admin)
            ->get(route('lk.admin.roles.users'))
            ->assertOk()
            ->assertSee($target->email);
        $this->actingAs($admin)
            ->get(route('lk'))
            ->assertOk()
            ->assertSee('Обзор кабинета')
            ->assertSee('Админ-настройки');
        $this->actingAs($admin)
            ->get(route('lk.dashboard.admin'))
            ->assertOk()
            ->assertSee('Обзор платформы');

        $this->actingAs($admin)
            ->get(route('lk.admin.roles.user.edit', $target))
            ->assertOk()
            ->assertDontSee('name="permissions[]"', false)
            ->assertDontSee('value="super-admin"', false)
            ->assertDontSee('value="admin"', false);

        $this->actingAs($admin)
            ->patch(route('lk.admin.roles.user.update', $target), ['roles' => ['investor']])
            ->assertRedirect(route('lk.admin.roles.users'));
        $this->assertTrue($target->fresh()->hasRole('investor'));

        $this->actingAs($admin)
            ->patch(route('lk.admin.roles.user.update', $target), ['roles' => ['super-admin']])
            ->assertRedirect(route('lk'));
        $this->assertFalse($target->fresh()->hasRole('super-admin'));

        $protectedAdmin = $this->makeUser();
        $protectedAdmin->assignRole(Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']));
        $this->actingAs($admin)
            ->get(route('lk.admin.roles.user.edit', $protectedAdmin))
            ->assertRedirect(route('lk'));

        $this->actingAs($admin)
            ->get(route('lk.admin.roles.roles'))
            ->assertRedirect(route('lk'));
        $this->actingAs($admin)
            ->get(route('lk.admin.settings.index'))
            ->assertOk()
            ->assertSee(route('lk.admin.roles.users'), false)
            ->assertDontSee(route('lk.admin.roles.roles'), false);
    }

    public function test_super_admin_cannot_select_an_unknown_workspace(): void
    {
        $superAdmin = $this->makeUser();
        $this->grantLkAccess($superAdmin);
        $superAdmin->assignRole(Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']));

        $this->actingAs($superAdmin)
            ->from(route('lk'))
            ->post(route('lk.switch-role'), ['role' => 'unknown-workspace'])
            ->assertRedirect(route('lk'))
            ->assertSessionHasErrors('role');
    }

    public function test_project_documents_are_private_and_authorized_by_project(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $owner = $this->makeUser();
        $this->grantLkAccess($owner);
        $owner->assignRole(Role::firstOrCreate(['name' => 'initiator', 'guard_name' => 'web']));
        $project = Project::create([
            'user_id' => $owner->id,
            'status' => Project::STATUS_DRAFT,
            'name' => 'Частный проект',
        ]);
        $document = ProjectDocument::create([
            'project_id' => $project->id,
            'type' => ProjectDocument::TYPE_BUSINESS_PLAN,
            'path' => "projects/{$project->id}/documents/plan.pdf",
            'original_name' => 'business-plan.pdf',
        ]);
        Storage::disk('local')->put($document->path, 'private document contents');

        $download = $this->actingAs($owner)
            ->get(route('lk.projects.document.download', [$project, $document]))
            ->assertOk()
            ->assertDownload('business-plan.pdf');

        $otherInitiator = $this->makeUser();
        $this->grantLkAccess($otherInitiator);
        $otherInitiator->assignRole(Role::firstOrCreate(['name' => 'initiator', 'guard_name' => 'web']));
        $this->actingAs($otherInitiator)
            ->get(route('lk.projects.document.download', [$project, $document]))
            ->assertRedirect(route('lk'));

        $otherProject = Project::create([
            'user_id' => $owner->id,
            'status' => Project::STATUS_DRAFT,
            'name' => 'Другой проект',
        ]);
        $this->actingAs($owner)
            ->get(route('lk.projects.document.download', [$otherProject, $document]))
            ->assertRedirect(route('lk'));
    }

    public function test_rejected_project_can_be_reviewed_edited_and_resubmitted(): void
    {
        Event::fake();
        $initiator = $this->makeUser();
        $this->grantLkAccess($initiator);
        $initiator->assignRole(Role::firstOrCreate(['name' => 'initiator', 'guard_name' => 'web']));
        $project = Project::create([
            'user_id' => $initiator->id,
            'status' => Project::STATUS_REJECTED,
            'name' => 'Проект после отказа',
            'pitch' => 'Краткое описание',
            'description' => 'Подробное описание, которое можно исправить.',
            'moderation_comment' => 'Добавьте документы.',
            'moderated_at' => now()->subDay(),
        ]);
        ProjectImage::create([
            'project_id' => $project->id,
            'type' => ProjectImage::TYPE_COVER,
            'path' => 'cover.jpg',
            'sort_order' => 0,
        ]);
        ProjectImage::create([
            'project_id' => $project->id,
            'type' => ProjectImage::TYPE_CARD,
            'path' => 'card.jpg',
            'sort_order' => 0,
        ]);

        $this->actingAs($initiator)
            ->get(route('lk.projects.show', $project))
            ->assertOk()
            ->assertSee('Добавьте документы.')
            ->assertSee('Исправить проект');
        $this->actingAs($initiator)->get(route('lk.projects.edit', $project))->assertOk();

        $this->actingAs($initiator)
            ->post(route('lk.projects.submit', $project), [
                'name' => 'Исправленный проект',
                'pitch' => 'Исправленное краткое описание',
                'description' => 'Исправленное подробное описание.',
            ])
            ->assertRedirect(route('lk.projects.my'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'status' => Project::STATUS_MODERATION,
            'name' => 'Исправленный проект',
            'moderation_comment' => null,
            'moderated_by' => null,
        ]);
    }

    public function test_legacy_public_project_documents_can_be_migrated_to_private_storage(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $owner = $this->makeUser();
        $project = Project::create([
            'user_id' => $owner->id,
            'status' => Project::STATUS_DRAFT,
            'name' => 'Legacy project',
        ]);
        $path = "projects/{$project->id}/documents/legacy.pdf";
        ProjectDocument::create([
            'project_id' => $project->id,
            'type' => ProjectDocument::TYPE_PRESENTATION,
            'path' => $path,
            'original_name' => 'legacy.pdf',
        ]);
        Storage::disk('public')->put($path, 'legacy contents');

        $this->artisan('projects:migrate-private-documents')->assertExitCode(0);

        Storage::disk('local')->assertExists($path);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_generic_cabinet_home_uses_new_shell_and_role_filtered_shortcuts(): void
    {
        $user = $this->makeUser();
        $this->grantLkAccess($user);
        $user->assignRole(Role::firstOrCreate(['name' => 'cabinet-user', 'guard_name' => 'web']));

        $this->actingAs($user)
            ->get(route('lk'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('Обзор кабинета')
            ->assertSee('Доступные кабинеты')
            ->assertSee('Открыть профиль')
            ->assertDontSee('Для инициатора')
            ->assertDontSee('Админ-настройки')
            ->assertDontSee('Мессенджер');

        $admin = $this->makeUser();
        $this->grantLkAccess($admin);
        $admin->assignRole(Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']));

        $this->actingAs($admin)
            ->get(route('lk'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('Админ-настройки');
    }

    public function test_cabinet_overview_uses_real_project_and_notification_data(): void
    {
        $user = $this->makeUser();
        $this->grantLkAccess($user);
        $user->assignRole(Role::firstOrCreate(['name' => 'initiator', 'guard_name' => 'web']));
        $project = Project::create([
            'user_id' => $user->id,
            'status' => Project::STATUS_REJECTED,
            'name' => 'Проект на доработку',
            'moderation_comment' => 'Добавьте финансовую модель.',
        ]);
        $user->notify(new \App\Notifications\LkNotification(
            title: 'Отчёт по проекту доступен',
            body: 'Проверьте документы.',
        ));

        $this->actingAs($user)
            ->get(route('lk'))
            ->assertOk()
            ->assertSee('Ваши проекты')
            ->assertSee('>1</div>', false)
            ->assertSee('Проект на доработку')
            ->assertSee('Добавьте финансовую модель.')
            ->assertSee('Отчёт по проекту доступен')
            ->assertSee(route('lk.projects.edit', $project), false);
    }

    public function test_dictionary_management_uses_new_shell_and_keeps_authorized_crud_routes(): void
    {
        $admin = $this->makeUser();
        $this->grantLkAccess($admin);
        $permission = Permission::firstOrCreate([
            'name' => 'manage-dictionaries',
            'guard_name' => 'web',
        ]);
        $admin->givePermissionTo($permission);

        $group = RefDictionaryGroup::create([
            'code' => 'territorial',
            'name' => 'Территориальные',
            'description' => 'Локации платформы',
            'sort_order' => 1,
        ]);
        $dictionary = RefDictionary::create([
            'ref_dictionary_group_id' => $group->id,
            'code' => 'regions',
            'name' => 'Регионы',
        ]);
        $item = RefDictionaryItem::create([
            'ref_dictionary_id' => $dictionary->id,
            'code' => 'RU-MOW',
            'name' => 'Москва',
            'item_type' => 'city',
            'country_code' => 'RU',
            'map_code' => 'RU-MOW',
        ]);

        $this->actingAs($admin)
            ->get(route('lk.admin.settings.dictionaries.index'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('Территориальные')
            ->assertSee('Регионы');
        $this->actingAs($admin)
            ->get(route('lk.admin.settings.dictionaries.show', $dictionary))
            ->assertOk()
            ->assertSee('Москва')
            ->assertSee('Код на карте');
        $this->actingAs($admin)
            ->get(route('lk.admin.settings.dictionaries.item.edit', [$dictionary, $item]))
            ->assertOk()
            ->assertSee('name="map_code"', false)
            ->assertSee('name="country_code"', false);

        $this->actingAs($admin)
            ->post(route('lk.admin.settings.dictionaries.group.store'), [
                'code' => 'economic',
                'name' => 'Экономические',
                'sort_order' => 2,
            ])
            ->assertRedirect(route('lk.admin.settings.dictionaries.index'));
        $this->assertDatabaseHas('ref_dictionary_groups', ['code' => 'economic']);

        $this->actingAs($admin)
            ->post(route('lk.admin.settings.dictionaries.item.store', $dictionary), [
                'code' => 'RU-SPE',
                'name' => 'Санкт-Петербург',
                'item_type' => 'city',
                'country_code' => 'RU',
                'map_code' => 'RU-SPE',
                'is_active' => '1',
            ])
            ->assertRedirect(route('lk.admin.settings.dictionaries.show', $dictionary));
        $this->assertDatabaseHas('ref_dictionary_items', [
            'ref_dictionary_id' => $dictionary->id,
            'code' => 'RU-SPE',
            'map_code' => 'RU-SPE',
        ]);

        $unauthorized = $this->makeUser();
        $this->grantLkAccess($unauthorized);
        $unauthorized->assignRole(Role::firstOrCreate(['name' => 'initiator', 'guard_name' => 'web']));
        $this->actingAs($unauthorized)
            ->get(route('lk.admin.settings.dictionaries.index'))
            ->assertRedirect(route('lk'));
    }

    public function test_project_form_uses_the_new_shell_and_saves_real_drafts(): void
    {
        $user = $this->makeUser();
        $this->grantLkAccess($user);
        $user->assignRole(Role::firstOrCreate(['name' => 'initiator', 'guard_name' => 'web']));

        $this->actingAs($user)
            ->get(route('lk.projects.create'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('name="image_cover[]"', false)
            ->assertSee('name="image_card[]"', false)
            ->assertSee('Экономика и этапы')
            ->assertSee('Публикация')
            ->assertSee('class="project-form-stepper nk-project-form-stepper"', false)
            ->assertSee('grid-template-columns:minmax(0,1fr) 340px', false)
            ->assertSee('Этапы финансирования и целевое использование')
            ->assertSee('Структура этапов финансирования пока не подключена')
            ->assertSee('x-text="step"></span> из 4', false)
            ->assertSee('Рекомендации')
            ->assertSee('ИИ-помощник')
            ->assertSee('Скоринг черновика')
            ->assertSee('ИИ-анализ проекта не подключён')
            ->assertSee('Сохранить черновик')
            ->assertSee('previousStep()', false)
            ->assertSee('x-show="step === 4 && hasSavedProject"', false)
            ->assertDontSee('cdn.min.js')
            ->assertDontSee('cdn.jsdelivr.net/npm/sweetalert2', false)
            ->assertSee('app/js/vendor/jquery-3.3.1.min.js')
            ->assertSee('app/js/vendor/bootstrap.bundle.min.js')
            ->assertSee('project-form.js?v=1.0.5" defer', false)
            ->assertSee('jquery-3.3.1.min.js" defer', false)
            ->assertSee('project-image-cropper.js')
            ->assertSee('app/js/swal-confirm-forms.js');

        $this->actingAs($user)
            ->post(route('lk.projects.store'), [
                'step' => 1,
                'name' => 'Тестовый черновик',
                'pitch' => 'Краткое описание проекта',
                'description' => 'Подробное описание проекта для проверки сохранения черновика.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('projects', [
            'user_id' => $user->id,
            'name' => 'Тестовый черновик',
            'status' => Project::STATUS_DRAFT,
        ]);
        $draftProject = Project::query()->where('name', 'Тестовый черновик')->firstOrFail();
        $this->actingAs($user)
            ->get(route('lk.projects.edit', $draftProject))
            ->assertOk()
            ->assertSee('nk-project-form-actions')
            ->assertSee('width:100%');

        $jsonResponse = $this->actingAs($user)
            ->postJson(route('lk.projects.store'), [
                'step' => 4,
                'name' => 'JSON черновик',
                'pitch' => 'Краткое описание',
                'description' => 'Полное описание проекта для проверки шага публикации.',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('step', 4);

        $jsonProject = Project::query()->where('name', 'JSON черновик')->firstOrFail();
        $jsonResponse
            ->assertJsonPath('form_action', route('lk.projects.update', $jsonProject))
            ->assertJsonPath('submit_action', route('lk.projects.submit', $jsonProject));

        $this->actingAs($user)
            ->patchJson(route('lk.projects.update', $jsonProject), [
                'step' => 4,
                'name' => $jsonProject->name,
                'pitch' => $jsonProject->pitch,
                'description' => $jsonProject->description,
            ])
            ->assertOk()
            ->assertJsonPath('step', 4)
            ->assertJsonPath('submit_action', route('lk.projects.submit', $jsonProject));
    }

    public function test_project_moderation_uses_new_ui_and_keeps_permission_checks(): void
    {
        $initiator = $this->makeUser();
        $project = Project::create([
            'user_id' => $initiator->id,
            'status' => Project::STATUS_MODERATION,
            'name' => 'Заявка на модерацию',
            'pitch' => 'Краткая суть проекта',
            'description' => 'Подробное описание проекта.',
            'submitted_at' => now(),
        ]);
        $moderator = $this->makeUser();
        $this->grantLkAccess($moderator);

        $moderatePermission = Permission::firstOrCreate([
            'name' => 'moderate-projects',
            'guard_name' => 'web',
        ]);
        $moderator->givePermissionTo($moderatePermission);

        $this->actingAs($moderator)
            ->get(route('lk.admin.projects.moderation.index'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('Заявка на модерацию')
            ->assertSee('На рассмотрении: 1')
            ->assertSee('Модерация проектов');

        $this->actingAs($moderator)
            ->get(route('lk.admin.settings.index'))
            ->assertOk()
            ->assertSee('Настройки')
            ->assertSee('Модерация проектов')
            ->assertDontSee('Пользователи');

        $this->actingAs($moderator)
            ->get(route('lk.admin.projects.moderation.show', $project))
            ->assertOk()
            ->assertSee('name="action" value="approve"', false)
            ->assertSee('name="action" value="reject"', false);

        $this->actingAs($moderator)
            ->post(route('lk.admin.projects.moderation.moderate', $project), [
                'action' => 'reject',
                'moderation_comment' => 'Не хватает подтверждающих материалов.',
            ])
            ->assertRedirect(route('lk.admin.projects.moderation.index'));

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'status' => Project::STATUS_REJECTED,
            'moderation_comment' => 'Не хватает подтверждающих материалов.',
        ]);

        $unauthorized = $this->makeUser();
        $this->grantLkAccess($unauthorized);
        $this->actingAs($unauthorized)
            ->get(route('lk.admin.projects.moderation.index'))
            ->assertRedirect(route('lk'))
            ->assertSessionHas('alert_error');

        $this->actingAs($unauthorized)
            ->get(route('lk.admin.settings.index'))
            ->assertRedirect(route('lk'))
            ->assertSessionHas('alert_error');
    }

    public function test_kyc_profile_shows_account_data_without_claiming_unavailable_verification(): void
    {
        $user = $this->makeUser();
        $this->grantLkAccess($user);
        $user->assignRole(Role::firstOrCreate(['name' => 'investor', 'guard_name' => 'web']));

        $this->actingAs($user)
            ->get(route('lk.profile.kyc'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee('Инвестор')
            ->assertSee('Сервис не подключён')
            ->assertSee('KYC-провайдер и юридические правила не подключены')
            ->assertDontSee('Паспорт РФ (разворот)')
            ->assertDontSee('KYC базовый')
            ->assertSee(route('profile.edit'), false);
    }

    public function test_notifications_and_profile_use_the_new_shell_and_keep_existing_actions(): void
    {
        $user = $this->makeUser();
        $this->grantLkAccess($user);

        $notificationId = (string) \Illuminate\Support\Str::uuid();
        DB::table('notifications')->insert([
            'id' => $notificationId,
            'type' => 'App\\Notifications\\TestNotification',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => json_encode([
                'type' => 'system',
                'importance' => 'high',
                'title' => 'Проверка уведомления',
                'body' => 'Текст уведомления.',
                'link' => 'https://example.com',
            ], JSON_THROW_ON_ERROR),
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('lk.notifications.index', ['filter' => 'unread']))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('Проверка уведомления')
            ->assertSee('Высокая');

        $this->actingAs($user)
            ->getJson(route('lk.notifications.dropdown'))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('items.0.title', 'Проверка уведомления')
            ->assertJsonPath('items.0.unread', true);

        $this->actingAs($user)
            ->post(route('lk.notifications.mark-read', $notificationId))
            ->assertRedirect(route('lk.notifications.index'));
        $this->assertDatabaseHas('notifications', [
            'id' => $notificationId,
            'notifiable_id' => $user->id,
        ]);
        $this->assertNotNull(DB::table('notifications')->where('id', $notificationId)->value('read_at'));
        $this->actingAs($user)
            ->getJson(route('lk.notifications.dropdown'))
            ->assertJsonPath('count', 0)
            ->assertJsonPath('items.0.unread', false);

        $secondNotificationId = (string) \Illuminate\Support\Str::uuid();
        DB::table('notifications')->insert([
            'id' => $secondNotificationId,
            'type' => 'App\\Notifications\\TestNotification',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => json_encode(['title' => 'Ещё одно уведомление'], JSON_THROW_ON_ERROR),
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $financeNotificationId = (string) \Illuminate\Support\Str::uuid();
        DB::table('notifications')->insert([
            'id' => $financeNotificationId,
            'type' => 'App\\Notifications\\TestNotification',
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'data' => json_encode([
                'category' => 'finance',
                'title' => 'Платёж зачислен по проекту',
                'body' => 'Дивиденды по проекту.',
            ], JSON_THROW_ON_ERROR),
            'read_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->actingAs($user)
            ->get(route('lk.notifications.index', ['category' => 'finance']))
            ->assertOk()
            ->assertSee('Платёж зачислен по проекту')
            ->assertDontSee('Ещё одно уведомление');
        $this->actingAs($user)
            ->get(route('lk.notifications.index', ['category' => 'projects']))
            ->assertOk()
            ->assertDontSee('Платёж зачислен по проекту');

        $this->actingAs($user)
            ->post(route('lk.notifications.mark-all-read'))
            ->assertRedirect(route('lk.notifications.index'));
        $this->assertNotNull(DB::table('notifications')->where('id', $secondNotificationId)->value('read_at'));

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('name="photo"', false)
            ->assertSee('name="current_password"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('Удалить аккаунт');

        $this->actingAs($user)
            ->patch(route('profile.update'), ['name' => 'Updated Cabinet User', 'email' => $user->email])
            ->assertRedirect(route('profile.edit'));
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Updated Cabinet User']);

        $this->actingAs($user)
            ->delete(route('profile.destroy'), ['password' => 'incorrect'])
            ->assertSessionHasErrorsIn('userDeletion', 'password');
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_admin_notifications_use_the_new_shell_and_keep_delivery_working(): void
    {
        $user = $this->makeUser();
        $this->grantLkAccess($user);
        $this->grantPermission($user, 'manage-notifications');

        $this->actingAs($user)
            ->get(route('lk.admin.notifications.index'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('Создать уведомление');

        $this->actingAs($user)
            ->get(route('lk.admin.notifications.create'))
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('name="audience"', false)
            ->assertSee('name="role_id"', false)
            ->assertSee('name="user_id"', false);

        $this->actingAs($user)
            ->post(route('lk.admin.notifications.store'), [
                'title' => 'Проверка рассылки',
                'body' => 'Текст тестового уведомления.',
                'importance' => 'high',
                'audience' => 'user',
                'user_id' => $user->id,
            ])
            ->assertRedirect(route('lk.admin.notifications.index'));

        $sentNotification = DB::table('notifications')
            ->where('notifiable_id', $user->id)
            ->latest('created_at')
            ->first();
        $this->assertNotNull($sentNotification);
        $this->assertSame('Проверка рассылки', json_decode($sentNotification->data, true, flags: JSON_THROW_ON_ERROR)['title']);

        $unauthorized = $this->makeUser();
        $this->grantLkAccess($unauthorized);
        $this->actingAs($unauthorized)->get(route('lk.admin.notifications.index'))
            ->assertRedirect(route('lk'))
            ->assertSessionHas('alert_error');
    }

    private function grantLkAccess(User $user): void
    {
        $this->grantPermission($user, 'access-lk');
    }

    private function grantPermission(User $user, string $name): void
    {
        $permission = Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        $user->givePermissionTo($permission);
    }

    private function makeUser(bool $verified = true): User
    {
        static $userNumber = 0;

        $user = User::create([
            'name' => 'Cabinet User',
            'email' => 'cabinet-user-'.(++$userNumber).'@example.com',
            'password' => 'password',
        ]);
        $user->forceFill(['email_verified_at' => $verified ? now() : null])->save();

        return $user;
    }

    private function registrationData(string $email): array
    {
        return [
            'name' => 'Test User',
            'email' => $email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ];
    }
}
