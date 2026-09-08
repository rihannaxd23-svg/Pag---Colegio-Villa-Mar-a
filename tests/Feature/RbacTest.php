<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Tests de RBAC (Role-Based Access Control) y rutas del panel administrativo.
 */
class RbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::set('school_name', 'Colegio Villa Maria Test');
    }

    private function makeUser(string $roleSlug): User
    {
        $role = Role::firstOrCreate(
            ['slug' => $roleSlug],
            ['name' => ucfirst(str_replace('-', ' ', $roleSlug))]
        );

        return User::factory()->create([
            'role_id'   => $role->id,
            'password'  => Hash::make('password'),
            'is_active' => true,
        ]);
    }

    // -------------------------------------------------------------------------
    // 1. RUTAS PUBLICAS PRINCIPALES (todas deben responder 200)
    // -------------------------------------------------------------------------

    public function test_public_home_returns_200(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_public_conocenos_returns_200(): void
    {
        $this->get('/conocenos')->assertStatus(200);
    }

    public function test_public_docentes_returns_200(): void
    {
        $this->get('/docentes')->assertStatus(200);
    }

    public function test_public_niveles_returns_200(): void
    {
        $this->get('/niveles')->assertStatus(200);
    }

    public function test_public_contacto_returns_200(): void
    {
        $this->get('/contacto')->assertStatus(200);
    }

    public function test_public_admision_returns_200(): void
    {
        $this->get('/admision')->assertStatus(200);
    }

    // -------------------------------------------------------------------------
    // 2. LOGIN DE ADMIN
    // -------------------------------------------------------------------------

    public function test_admin_login_page_is_accessible_for_guests(): void
    {
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_admin_login_with_correct_credentials_redirects_to_dashboard(): void
    {
        $user = $this->makeUser('super-admin');

        $this->post('/admin/login', [
            'email'    => $user->email,
            'password' => 'password',
        ])->assertRedirect('/admin');
    }

    public function test_admin_login_with_wrong_password_shows_error(): void
    {
        $user = $this->makeUser('super-admin');

        $this->post('/admin/login', [
            'email'    => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors();
    }

    // -------------------------------------------------------------------------
    // 3. CONTENT-EDITOR: ACCESO PERMITIDO Y DENEGADO
    // -------------------------------------------------------------------------

    public function test_content_editor_can_access_admin_dashboard(): void
    {
        $user = $this->makeUser('content-editor');

        $this->actingAs($user)->get('/admin')->assertStatus(200);
    }

    public function test_content_editor_can_access_news_module(): void
    {
        $user = $this->makeUser('content-editor');

        $this->actingAs($user)->get('/admin/news')->assertStatus(200);
    }

    public function test_content_editor_can_access_other_editorial_modules(): void
    {
        $user = $this->makeUser('content-editor');

        $this->actingAs($user)->get('/admin/teachers')->assertStatus(200);
        $this->actingAs($user)->get('/admin/history')->assertStatus(200);
        $this->actingAs($user)->get('/admin/facilities')->assertStatus(200);
        $this->actingAs($user)->get('/admin/events')->assertStatus(200);
        $this->actingAs($user)->get('/admin/campuses')->assertStatus(200);
        $this->actingAs($user)->get('/admin/media-galleries')->assertStatus(200);
    }

    public function test_content_editor_cannot_access_users_module(): void
    {
        $user = $this->makeUser('content-editor');

        $this->actingAs($user)->get('/admin/users')->assertStatus(403);
    }

    public function test_content_editor_cannot_access_settings_modules(): void
    {
        $user = $this->makeUser('content-editor');

        $this->actingAs($user)->get('/admin/settings/identity')->assertStatus(403);
        $this->actingAs($user)->get('/admin/settings/hero')->assertStatus(403);
        $this->actingAs($user)->get('/admin/settings/footer')->assertStatus(403);
    }

    // -------------------------------------------------------------------------
    // 4. ACADEMIC-COORDINATOR: ACCESO PERMITIDO Y DENEGADO
    // -------------------------------------------------------------------------

    public function test_academic_coordinator_can_access_admissions_module(): void
    {
        $user = $this->makeUser('academic-coordinator');

        $this->actingAs($user)->get('/admin/admissions')->assertStatus(200);
    }

    public function test_academic_coordinator_cannot_access_settings_identity(): void
    {
        $user = $this->makeUser('academic-coordinator');

        $this->actingAs($user)->get('/admin/settings/identity')->assertStatus(403);
    }

    public function test_academic_coordinator_cannot_access_users_module(): void
    {
        $user = $this->makeUser('academic-coordinator');

        $this->actingAs($user)->get('/admin/users')->assertStatus(403);
    }

    // -------------------------------------------------------------------------
    // 5. SUPER-ADMIN: ACCESO TOTAL
    // -------------------------------------------------------------------------

    public function test_super_admin_can_access_users_module(): void
    {
        $user = $this->makeUser('super-admin');

        $this->actingAs($user)->get('/admin/users')->assertStatus(200);
    }

    public function test_super_admin_can_access_settings_identity(): void
    {
        $user = $this->makeUser('super-admin');

        $this->actingAs($user)->get('/admin/settings/identity')->assertStatus(200);
    }

    // -------------------------------------------------------------------------
    // 6. GUEST: REDIRECCION
    // -------------------------------------------------------------------------

    public function test_unauthenticated_user_is_redirected_from_admin(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }
}