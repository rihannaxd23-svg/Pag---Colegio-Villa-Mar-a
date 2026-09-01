<?php

namespace Tests\Feature;

use App\Models\EducationLevel;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::set('school_name', 'Colegio Villa María');
    }

    public function test_home_page_returns_a_successful_response(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_institution_page_returns_a_successful_response(): void
    {
        $response = $this->get('/institucion');
        $response->assertStatus(200);
    }

    public function test_academic_page_returns_a_successful_response(): void
    {
        $response = $this->get('/academico');
        $response->assertStatus(200);
    }

    public function test_admissions_page_returns_a_successful_response(): void
    {
        $response = $this->get('/admisiones');
        $response->assertStatus(200);
    }

    public function test_admissions_form_submission_stores_data(): void
    {
        $level = EducationLevel::create([
            'name' => 'Primaria',
            'slug' => 'primaria',
            'order' => 1,
            'is_active' => true,
        ]);

        $response = $this->post('/admisiones', [
            'student_full_name'  => 'Camila Pérez',
            'parent_name'        => 'Juan Pérez',
            'email'              => 'juan@example.com',
            'phone'              => '987654321',
            'education_level_id' => $level->id,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('admissions', [
            'student_full_name' => 'Camila Pérez',
            'parent_name'       => 'Juan Pérez',
            'level_applying'    => 'Primaria',
        ]);
    }

    public function test_contact_page_returns_a_successful_response(): void
    {
        $response = $this->get('/contacto');
        $response->assertStatus(200);
    }

    public function test_contact_form_submission_stores_message(): void
    {
        $response = $this->post('/contacto', [
            'name'    => 'María López',
            'email'   => 'maria@example.com',
            'phone'   => '912345678',
            'message' => 'Deseo información sobre las pensiones.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'name'    => 'María López',
            'email'   => 'maria@example.com',
            'message' => 'Deseo información sobre las pensiones.',
        ]);
    }
}
