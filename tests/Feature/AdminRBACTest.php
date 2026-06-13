<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Role;
use App\Models\User;

class AdminRBACTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_admin_routes()
    {
        $role = Role::create(['nama_role' => 'Siswa']);
        $user = User::create(['role_id' => $role->id, 'username' => 'siswa1', 'password' => bcrypt('password')]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_admin_can_access_admin_routes()
    {
        $role = Role::create(['nama_role' => 'Administrator']);
        $user = User::create(['role_id' => $role->id, 'username' => 'admin1', 'password' => bcrypt('password')]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertStatus(200);
    }
}
