<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserCreationTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        // seed roles
        Role::create(['name' => 'Admin', 'slug' => 'admin']);
        Role::create(['name' => 'Gestionnaire', 'slug' => 'manager']);
        Role::create(['name' => 'Caissier', 'slug' => 'cashier']);
    }

    public function test_admin_can_access_user_management_and_create_user()
    {
        $admin = User::factory()->create(['role_id' => Role::where('slug', 'admin')->first()->id]);

        $response = $this->actingAs($admin)->get('/dashboard/users');
        $response->assertStatus(200);

        $response = $this->actingAs($admin)->post('/dashboard/users', [
            'name' => 'Test Manager',
            'email' => 'manager@example.com',
            'password' => 'password123',
            'phone_number' => '+33123456789',
            'role_id' => Role::where('slug', 'manager')->first()->id,
        ]);
        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'manager@example.com',
            'role_id' => Role::where('slug', 'manager')->first()->id,
        ]);
    }

    public function test_non_admin_cannot_access_user_management()
    {
        $cashier = User::factory()->create(['role_id' => Role::where('slug', 'cashier')->first()->id]);

        $this->actingAs($cashier)->get('/dashboard/users')->assertStatus(403);
        $this->actingAs($cashier)->post('/dashboard/users', [
            'name' => 'Another',
            'email' => 'another@example.com',
            'password' => 'password123',
            'phone_number' => '+33123456789',
            'role_id' => Role::where('slug', 'manager')->first()->id,
        ])->assertStatus(403);
    }

    public function test_user_can_update_preferences()
    {
        $manager = User::factory()->create(['role_id' => Role::where('slug', 'manager')->first()->id]);
        $this->actingAs($manager)->post('/dashboard/settings', [
            'language' => 'es',
            'theme' => 'dark',
            'email_notif' => '1',
        ])->assertRedirect();

        $this->assertEquals('es', $manager->fresh()->preferences['language']);
        $this->assertEquals('dark', $manager->fresh()->preferences['theme']);
        $this->assertTrue($manager->fresh()->preferences['email_notif']);
        $this->assertFalse($manager->fresh()->preferences['sms_notif']);
    }
}
