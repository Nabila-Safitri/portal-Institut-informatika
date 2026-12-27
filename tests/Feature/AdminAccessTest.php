<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_and_login_logout_regenerates_session(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@informatika.test',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->get('/admin')->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'admin@informatika.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk();

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get('/admin/news')->assertRedirect(route('login'));
    }

    public function test_invalid_login_returns_validation_error(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@informatika.test',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->from('/login')
            ->post('/login', ['email' => 'admin@informatika.test', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_editor_is_forbidden_from_user_management_while_admin_has_access(): void
    {
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();
        $target = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'User Baru',
            'email' => 'baru@informatika.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'editor',
        ])->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/'.$target->id.'/edit')->assertForbidden();
        $this->actingAs($editor)->put('/admin/users/'.$target->id, [
            'name' => 'Ubah',
            'email' => $target->email,
            'role' => 'editor',
        ])->assertForbidden();
        $this->actingAs($editor)->delete('/admin/users/'.$target->id)->assertForbidden();

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/users/create')->assertOk();
    }

    public function test_editor_is_forbidden_from_admin_only_modules_and_allowed_content_modules(): void
    {
        $editor = User::factory()->editor()->create();
        $admin = User::factory()->admin()->create();

        foreach (['/admin/study-programs', '/admin/facilities', '/admin/settings'] as $uri) {
            $this->actingAs($editor)->get($uri)->assertForbidden();
            $this->actingAs($admin)->get($uri)->assertOk();
        }

        foreach (['/admin', '/admin/news', '/admin/announcements', '/admin/student-projects', '/admin/tags'] as $uri) {
            $this->actingAs($editor)->get($uri)->assertOk();
        }
    }
}
