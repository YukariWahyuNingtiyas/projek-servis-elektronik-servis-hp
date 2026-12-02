<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TrackingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_cepat_page_is_publicly_accessible_without_login(): void
    {
        $this->get('/')->assertOk()->assertSee('Tracking Cepat');
        $this->get('/tracking')
            ->assertOk()
            ->assertSee('Tracking Cepat')
            ->assertSee('Kode Service')
            ->assertDontSee('Manajemen Akun')
            ->assertDontSee('Daftar Tugas')
            ->assertDontSee('Servis Saya');
    }

    public function test_user_with_temporary_password_can_still_view_public_tracking_page(): void
    {
        $user = User::factory()->pelanggan()->mustChangePassword()->create();

        $this->actingAs($user)
            ->get('/tracking')
            ->assertOk()
            ->assertSee('Tracking Cepat');
    }

    public function test_guest_is_not_a_spatie_role(): void
    {
        $this->assertFalse(Role::where('name', 'guest')->exists());
    }
}
