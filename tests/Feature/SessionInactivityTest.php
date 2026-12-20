<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionInactivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_logged_out_after_2_minutes_of_inactivity(): void
    {
        config(['paradou.auto_logout_enabled' => true]);

        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // Connecter l'admin et simuler une activite il y a 125 secondes (plus de 2 min)
        $response = $this->actingAs($admin)
            ->withSession(['last_activity_time' => time() - 125])
            ->get('/');

        $response->assertRedirect(route('login', ['expired' => 1]));
        $response->assertSessionHas('warning');
        $this->assertGuest();
    }

    public function test_admin_remains_logged_in_if_active_within_2_minutes(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        // Connecter l'admin avec activite il y a 60 secondes (moins de 2 min)
        $response = $this->actingAs($admin)
            ->withSession(['last_activity_time' => time() - 60])
            ->get('/');

        $response->assertOk();
        $this->assertAuthenticatedAs($admin);
    }

    public function test_cashier_remains_logged_in_after_3_minutes(): void
    {
        $cashier = User::factory()->create([
            'role' => 'cashier',
        ]);

        // Le caissier a droit a 10 minutes (600s), donc a 180s (3 min) il est toujours connecte
        $response = $this->actingAs($cashier)
            ->withSession(['last_activity_time' => time() - 180])
            ->get('/');

        $response->assertOk();
        $this->assertAuthenticatedAs($cashier);
    }

    public function test_cashier_is_logged_out_after_10_minutes_of_inactivity(): void
    {
        config(['paradou.auto_logout_enabled' => true]);

        $cashier = User::factory()->create([
            'role' => 'cashier',
        ]);

        // Le caissier inactif depuis 610 secondes (plus de 10 min)
        $response = $this->actingAs($cashier)
            ->withSession(['last_activity_time' => time() - 610])
            ->get('/');

        $response->assertRedirect(route('login', ['expired' => 1]));
        $response->assertSessionHas('warning');
        $this->assertGuest();
    }

    public function test_session_config_has_expire_on_close_enabled(): void
    {
        $this->assertTrue(config('session.expire_on_close'));
    }

    public function test_login_page_displays_password_only_authentication(): void
    {
        $admin = User::factory()->create([
            'name' => 'Patron Pressing',
            'email' => 'patron@example.com',
            'password' => bcrypt('123456'),
            'role' => 'admin',
        ]);

        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Mot de Passe');
        $response->assertSee('Saisissez votre mot de passe');
        $response->assertSee('v1.0');
        $response->assertDontSee('Code PIN');
        $response->assertDontSee('Authentification directe');
        $response->assertDontSee('Déconnexion auto');
        $response->assertDontSee('patron@example.com');

        $loginResponse = $this->post('/login', ['password' => '123456']);
        $loginResponse->assertRedirect('/');
        $this->assertAuthenticatedAs($admin);
    }
}
