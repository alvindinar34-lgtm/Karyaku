<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardLogoutTest extends TestCase
{
    use RefreshDatabase;

    public static function dashboardRoles(): array
    {
        return [
            'student' => ['siswa', 'siswa.dashboard'],
            'teacher' => ['guru', 'guru.dashboard'],
        ];
    }

    #[DataProvider('dashboardRoles')]
    public function test_dashboard_profile_menu_has_logout_for_each_role(string $role, string $routeName): void
    {
        $user = $this->createUser($role);

        $response = $this->actingAs($user)->get(route($routeName));

        $response->assertOk()
            ->assertSee('Buka menu profil')
            ->assertSee(route('logout'), false)
            ->assertSee('Keluar');
    }

    public function test_logout_from_dashboard_returns_to_public_homepage(): void
    {
        $user = $this->createUser('siswa');

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => 'I Am',
            'email' => 'iam@example.test',
            'password' => 'password',
            'role' => $role,
        ]);
    }
}
