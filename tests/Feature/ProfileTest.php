<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private function createLkUser(): User
    {
        $user = User::factory()->create();
        $permission = Permission::firstOrCreate([
            'name' => 'access-lk',
            'guard_name' => 'web',
        ]);
        $user->givePermissionTo($permission);

        return $user;
    }

    public function test_profile_page_is_displayed(): void
    {
        $user = $this->createLkUser();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response
            ->assertOk()
            ->assertSee('class="nk-shell"', false)
            ->assertSee('Профиль и KYC')
            ->assertSee('class="nk-card-title">Личные данные', false)
            ->assertSee('Уровни верификации')
            ->assertSee('class="nk-input', false)
            ->assertSee('class="nk-modal"', false)
            ->assertDontSee('bootstrap.min.css');
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = $this->createLkUser();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_profile_photo_upload_is_stored_on_public_disk_and_replaces_the_previous_file(): void
    {
        Storage::fake('public');
        $user = $this->createLkUser();

        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'photo' => UploadedFile::fake()->image('first-avatar.png'),
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $firstPhotoPath = $user->fresh()->profile_photo_path;
        $this->assertNotEmpty($firstPhotoPath);
        Storage::disk('public')->assertExists($firstPhotoPath);
        $this->assertSame(asset('storage/'.$firstPhotoPath), $user->fresh()->profile_photo_url);
        $this->actingAs($user)->get('/profile')
            ->assertOk()
            ->assertSee('src="'.asset('storage/'.$firstPhotoPath).'"', false)
            ->assertSee('class="nk-avatar nk-avatar-photo"', false);

        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'photo' => UploadedFile::fake()->image('second-avatar.png'),
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $secondPhotoPath = $user->fresh()->profile_photo_path;
        $this->assertNotSame($firstPhotoPath, $secondPhotoPath);
        Storage::disk('public')->assertMissing($firstPhotoPath);
        Storage::disk('public')->assertExists($secondPhotoPath);

        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'remove_photo' => '1',
        ])->assertSessionHasNoErrors()->assertRedirect('/profile');

        $this->assertNull($user->fresh()->profile_photo_path);
        Storage::disk('public')->assertMissing($secondPhotoPath);
    }

    public function test_profile_photo_url_uses_the_current_host_and_port(): void
    {
        Storage::fake('public');
        $user = $this->createLkUser();
        $user->profile_photo_path = 'profile-photos/avatar.jpg';
        $user->save();
        Storage::disk('public')->put($user->profile_photo_path, 'avatar');

        $this->actingAs($user)
            ->get('http://127.0.0.1:8000/profile')
            ->assertOk()
            ->assertSee('src="http://127.0.0.1:8000/storage/profile-photos/avatar.jpg"', false);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = $this->createLkUser();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = $this->createLkUser();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = $this->createLkUser();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
