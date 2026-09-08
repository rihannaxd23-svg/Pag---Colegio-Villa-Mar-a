<?php

namespace Database\Seeders;

use App\Models\AcademyCourse;
use App\Models\ActivityLog;
use App\Models\Admission;
use App\Models\Campus;
use App\Models\CampusImage;
use App\Models\ContactMessage;
use App\Models\EducationLevel;
use App\Models\Event;
use App\Models\Facility;
use App\Models\FacilityImage;
use App\Models\HistoryTimeline;
use App\Models\MediaGallery;
use App\Models\News;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. ROLES Y USUARIOS
        $superAdminRole = Role::firstOrCreate(
            ['slug' => 'super-admin'],
            ['name' => 'Super Administrador', 'description' => 'Acceso total y configuración del sistema']
        );

        $editorRole = Role::firstOrCreate(
            ['slug' => 'content-editor'],
            ['name' => 'Editor de Contenido', 'description' => 'Gestión de noticias, eventos, docentes y galerías']
        );

        $coordinatorRole = Role::firstOrCreate(
            ['slug' => 'academic-coordinator'],
            ['name' => 'Coordinador Académico', 'description' => 'Gestión de admisiones, cursos y talleres']
        );

        $admin = User::firstOrCreate(
            ['email' => 'admin@villamaria.edu.pe'],
            [
                'role_id' => $superAdminRole->id,
                'name' => 'Administrador Villa María',
                'password' => Hash::make('password'),
                'avatar' => null,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'editor@villamaria.edu.pe'],
            [
                'role_id' => $editorRole->id,
                'name' => 'Editor General',
                'password' => Hash::make('password'),
                'avatar' => null,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. CONFIGURACIÓN DEL SITIO (site_settings)
        $settings = [
            ['key' => 'school_name', 'value' => 'Colegio Villa María', 'group' => 'general', 'type' => 'text', 'label' => 'Nombre del Colegio'],
            ['key' => 'school_motto', 'value' => 'Tradición, Fe y Futuro — Formando con excelencia y valores humanos', 'group' => 'general', 'type' => 'text', 'label' => 'Lema Institucional'],
            ['key' => 'school_history_summary', 'value' => 'Más de 60 años de trayectoria formando líderes íntegros, con mentalidad transformadora y vocación de servicio.', 'group' => 'general', 'type' => 'textarea', 'label' => 'Resumen Histórico'],
            ['key' => 'school_phone', 'value' => '(01) 555-0199', 'group' => 'contact', 'type' => 'text', 'label' => 'Teléfono Principal'],
            ['key' => 'school_phone_secondary', 'value' => '+51 999 888 777', 'group' => 'contact', 'type' => 'text', 'label' => 'Teléfono Secundario / WhatsApp'],
            ['key' => 'school_email', 'value' => 'contacto@colegiovillamaria.edu.pe', 'group' => 'contact', 'type' => 'text', 'label' => 'Correo de Contacto'],
            ['key' => 'admissions_email', 'value' => 'admisiones@colegiovillamaria.edu.pe', 'group' => 'contact', 'type' => 'text', 'label' => 'Correo de Admisiones'],
            ['key' => 'school_address', 'value' => 'Av. Principal Villa María 123, Lima - Perú', 'group' => 'contact', 'type' => 'text', 'label' => 'Dirección Principal'],
            ['key' => 'office_hours', 'value' => 'Lunes a Viernes de 7:30 a.m. a 4:30 p.m.', 'group' => 'contact', 'type' => 'text', 'label' => 'Horario de Atención'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/colegiovillamaria', 'group' => 'social', 'type' => 'text', 'label' => 'Facebook'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/colegiovillamaria', 'group' => 'social', 'type' => 'text', 'label' => 'Instagram'],
            ['key' => 'youtube_url', 'value' => 'https://youtube.com/@colegiovillamaria', 'group' => 'social', 'type' => 'text', 'label' => 'YouTube'],
            ['key' => 'linkedin_url', 'value' => 'https://linkedin.com/school/colegio-villa-maria', 'group' => 'social', 'type' => 'text', 'label' => 'LinkedIn'],
            ['key' => 'logo_navbar', 'value' => '/images/logo-villamaria.png', 'group' => 'branding', 'type' => 'image', 'label' => 'Logo Navbar'],
            ['key' => 'logo_footer', 'value' => '/images/logo-villamaria.png', 'group' => 'branding', 'type' => 'image', 'label' => 'Logo Footer'],
            ['key' => 'favicon', 'value' => '/images/logo-villamaria.png', 'group' => 'branding', 'type' => 'image', 'label' => 'Favicon'],
            ['key' => 'hero_main_image', 'value' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=1600&auto=format&fit=crop&q=80', 'group' => 'hero', 'type' => 'image', 'label' => 'Imagen Hero Principal'],
            ['key' => 'hero_badge_text', 'value' => 'Admisiones 2026 Abiertas', 'group' => 'hero', 'type' => 'text', 'label' => 'Texto del Badge Hero'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 3. NIVELES EDUCATIVOS (education_levels)
        $levels = [
            [
                'name' => 'Estimulación Temprana',
                'slug' => 'estimulacion',
                'subtitle' => '6 meses a 2 años',
                'description' => 'Espacio especializado en potenciar el desarrollo psicomotriz, sensorial, socioemocional y cognitivo en los primeros años de vida, mediante el juego guiado, el apego seguro y acompañamiento familiar.',
                'cover_image' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?w=800&auto=format&fit=crop&q=80',
                'features' => [
                    'Estimulación sensorial y psicomotriz temprana',
                    'Desarrollo del lenguaje y expresión musical',
                    'Fortalecimiento del apego seguro y socialización',
                    'Aulas acolchadas, climatizadas y con material no tóxico',
                    'Acompañamiento psicopedagógico y talleres para padres',
                ],
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Nivel Inicial',
                'slug' => 'inicial',
                'subtitle' => '3, 4 y 5 años',
                'description' => 'En el nivel Inicial brindamos una experiencia cálida, segura y estimulante que despierta la curiosidad, autonomía, pensamiento creativo y desarrollo socioemocional de los más pequeños.',
                'cover_image' => 'https://images.unsplash.com/photo-1587654780291-39c9404d746b?w=800&auto=format&fit=crop&q=80',
                'features' => [
                    'Estimulación temprana y psicomotricidad fina y gruesa',
                    'Inmersión progresiva en el idioma inglés',
                    'Aulas temáticas y espacios al aire libre diseñados para el juego pedagógico',
                    'Acompañamiento psicopedagógico permanente',
                    'Talleres de iniciación artística, musical y expresión corporal',
                ],
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Nivel Primaria',
                'slug' => 'primaria',
                'subtitle' => '1° a 6° de Primaria',
                'description' => 'Formamos bases académicas sólidas mediante el pensamiento crítico, habilidades de investigación, dominio del idioma inglés y vivencia constante de valores humanos y cristianos.',
                'cover_image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800&auto=format&fit=crop&q=80',
                'features' => [
                    'Metodología STEAM y aprendizaje basado en proyectos (ABP)',
                    'Preparación para certificaciones internacionales de inglés (Cambridge)',
                    'Laboratorios equipados para ciencias y robótica educativa',
                    'Plan lector integral y desarrollo del pensamiento lógico-matemático',
                    'Formación deportiva disciplinada y competencias interescolares',
                ],
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Nivel Secundaria',
                'slug' => 'secundaria',
                'subtitle' => '1° a 5° de Secundaria',
                'description' => 'Preparamos jóvenes líderes con mentalidad global, excelencia preuniversitaria, pensamiento analítico, vocación de servicio y sólidas competencias tecnológicas y socioemocionales.',
                'cover_image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&auto=format&fit=crop&q=80',
                'features' => [
                    'Programa preuniversitario intensivo y convenios con universidades destacadas',
                    'Certificaciones avanzadas de idiomas y habilidades digitales',
                    'Robótica avanzada, programación y pensamiento computacional',
                    'Debate académico, Modelo de Naciones Unidas (MUN) y liderazgo',
                    'Programas de orientación vocacional y proyectos de impacto social',
                ],
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($levels as $level) {
            EducationLevel::firstOrCreate(['slug' => $level['slug']], $level);
        }

        // 4. DOCENTES Y DIRECTIVOS (teachers)
        $teachers = [
            [
                'name' => 'Sor María Elena Restrepo',
                'position' => 'Directora General',
                'type' => 'directiva',
                'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&auto=format&fit=crop&q=80',
                'bio' => 'Más de 25 años de vocación educativa y liderazgo institucional guiando a generaciones de estudiantes bajo los valores de Villa María.',
                'email' => 'direccion@colegiovillamaria.edu.pe',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Mg. Carlos Benavides',
                'position' => 'Director Académico',
                'type' => 'directiva',
                'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&auto=format&fit=crop&q=80',
                'bio' => 'Magíster en Gestión Educativa por la PUCP. Especialista en innovación curricular y metodologías activas de aprendizaje.',
                'email' => 'cbenavides@colegiovillamaria.edu.pe',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Lic. Patricia Morales',
                'position' => 'Coordinadora de Nivel Inicial',
                'type' => 'inicial',
                'photo' => 'https://images.unsplash.com/photo-1580894732444-8ecded7900cd?w=400&auto=format&fit=crop&q=80',
                'bio' => 'Especialista en desarrollo infantil temprano y psicomotricidad con 15 años de trayectoria en el nivel inicial.',
                'email' => 'pmorales@colegiovillamaria.edu.pe',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Lic. Fernando Salazar',
                'position' => 'Coordinador de Nivel Primaria',
                'type' => 'primaria',
                'photo' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80',
                'bio' => 'Educador apasionado por el pensamiento lógico y la formación de hábitos de estudio en la etapa escolar primaria.',
                'email' => 'fsalazar@colegiovillamaria.edu.pe',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Mg. Rossana Quiroz',
                'position' => 'Coordinadora de Nivel Secundaria',
                'type' => 'secundaria',
                'photo' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?w=400&auto=format&fit=crop&q=80',
                'bio' => 'Magíster en Orientación y Tutoría. Líder de proyectos preuniversitarios y modelos de debate internacional.',
                'email' => 'rquiroz@colegiovillamaria.edu.pe',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Prof. Javier Morales',
                'position' => 'Docente de Ciencias & Robótica',
                'type' => 'secundaria',
                'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&auto=format&fit=crop&q=80',
                'bio' => 'Ingeniero y educador especializado en educación STEAM, programación y robótica educativa.',
                'email' => 'jmorales@colegiovillamaria.edu.pe',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Lic. Lucía Cárdenas',
                'position' => 'Docente de Inglés & Literatura',
                'type' => 'primaria',
                'photo' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&auto=format&fit=crop&q=80',
                'bio' => 'Certificada por la Universidad de Cambridge (CELTA). Especialista en inmersión bilingüe y animación a la lectura.',
                'email' => 'lcardenas@colegiovillamaria.edu.pe',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Prof. Diego Alarcón',
                'position' => 'Director Deportivo',
                'type' => 'especialidad',
                'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=400&auto=format&fit=crop&q=80',
                'bio' => 'Entrenador federado y docente de Educación Física, promotor de la disciplina, el trabajo en equipo y el juego limpio.',
                'email' => 'dalarcon@colegiovillamaria.edu.pe',
                'order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($teachers as $teacher) {
            Teacher::updateOrCreate(['email' => $teacher['email']], $teacher);
        }

        // 5. HISTORIA Y TIMELINE (history_timelines)
        $timelines = [
            [
                'year_label' => '01 — 1965',
                'title' => 'Fundación y Primeros Pasos',
                'description' => 'Nace el Colegio Villa María con el propósito sagrado de brindar una formación humana, cristiana y académica de primer nivel a las familias de la comunidad.',
                'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800&auto=format&fit=crop&q=80',
                'order' => 1,
            ],
            [
                'year_label' => '02 — 1985',
                'title' => 'Crecimiento e Infraestructura',
                'description' => 'Inauguración de modernos pabellones, biblioteca central y los primeros laboratorios de física y química para los alumnos de secundaria.',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=800&auto=format&fit=crop&q=80',
                'order' => 2,
            ],
            [
                'year_label' => '03 — 2005',
                'title' => 'Bilingüismo y Calidad Internacional',
                'description' => 'Implementación del programa de inmersión en el idioma inglés y articulación con los estándares y exámenes internacionales de Cambridge.',
                'image' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=800&auto=format&fit=crop&q=80',
                'order' => 3,
            ],
            [
                'year_label' => '04 — 2018',
                'title' => 'Innovación STEAM y Sede Campestre',
                'description' => 'Apertura de la sede deportiva y campestre, junto con la modernización de aulas digitales y el laboratorio de robótica e inteligencia artificial.',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800&auto=format&fit=crop&q=80',
                'order' => 4,
            ],
            [
                'year_label' => '05 — 2026',
                'title' => 'Mirando Hacia el Futuro',
                'description' => 'Consolidados como una de las instituciones referentes del país, con una comunidad sólida que sigue guiando con excelencia, fe y valores.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&auto=format&fit=crop&q=80',
                'order' => 5,
            ],
        ];

        foreach ($timelines as $timeline) {
            HistoryTimeline::updateOrCreate(['year_label' => $timeline['year_label']], $timeline);
        }

        // 6. INFRAESTRUCTURA (facilities & facility_images)
        $facilities = [
            [
                'name' => 'Aulas Interactivas y Digitales',
                'slug' => 'aulas-interactivas',
                'category' => 'Aulas',
                'description' => 'Espacios pedagógicos equipados con pantallas inteligentes, climatización y mobiliario ergonómico que fomentan el aprendizaje colaborativo.',
                'cover_image' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=800&auto=format&fit=crop&q=80',
                'order' => 1,
                'images' => [
                    'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800&auto=format&fit=crop&q=80',
                ],
            ],
            [
                'name' => 'Biblioteca Central y Sala de Lectura',
                'slug' => 'biblioteca-central',
                'category' => 'Biblioteca',
                'description' => 'Amplio acervo bibliográfico físico y digital, salas de estudio silencioso y zonas multimedia para la investigación académica.',
                'cover_image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=800&auto=format&fit=crop&q=80',
                'order' => 2,
                'images' => [
                    'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=800&auto=format&fit=crop&q=80',
                ],
            ],
            [
                'name' => 'Laboratorios de Ciencias y Experimentación',
                'slug' => 'laboratorios-ciencias',
                'category' => 'Laboratorios',
                'description' => 'Instalaciones equipadas con instrumental de alta tecnología para la experimentación en Química, Biología y Física con estrictas normas de seguridad.',
                'cover_image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=800&auto=format&fit=crop&q=80',
                'order' => 3,
                'images' => [
                    'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=800&auto=format&fit=crop&q=80',
                ],
            ],
            [
                'name' => 'Complejo Polideportivo & Canchas Sintéticas',
                'slug' => 'complejo-polideportivo',
                'category' => 'Deportes',
                'description' => 'Canchas reglamentarias de básquet, vóley, fútbol con césped sintético y piscina semiolímpica temperada.',
                'cover_image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800&auto=format&fit=crop&q=80',
                'order' => 4,
                'images' => [
                    'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1519766304817-4f37bda74a29?w=800&auto=format&fit=crop&q=80',
                ],
            ],
            [
                'name' => 'Laboratorio STEAM & Maker de Robótica',
                'slug' => 'laboratorio-steam',
                'category' => 'Computación',
                'description' => 'Equipos de cómputo de última generación, impresoras 3D, kits de robótica Arduino y LEGO Education para el desarrollo tecnológico.',
                'cover_image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&auto=format&fit=crop&q=80',
                'order' => 5,
                'images' => [
                    'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&auto=format&fit=crop&q=80',
                ],
            ],
        ];

        foreach ($facilities as $facilityData) {
            $images = $facilityData['images'] ?? [];
            unset($facilityData['images']);

            $facility = Facility::firstOrCreate(['slug' => $facilityData['slug']], $facilityData);
            foreach ($images as $index => $imgPath) {
                FacilityImage::firstOrCreate(
                    ['facility_id' => $facility->id, 'order' => $index + 1],
                    [
                        'image_path' => $imgPath,
                        'caption' => $facility->name . ' - Vista ' . ($index + 1),
                    ]
                );
            }
        }

        // 7. EVENTOS (events)
        $events = [
            [
                'title' => 'Ceremonia de Inauguración del Año Académico 2026',
                'slug' => 'inauguracion-ano-academico-2026',
                'event_date' => now()->addDays(10)->setTime(8, 30),
                'location' => 'Patio Central de Honor - Sede Principal',
                'category' => 'institucional',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&auto=format&fit=crop&q=80',
                'content' => 'Invitamos a toda la comunidad de padres de familia y estudiantes a la misa y acto de apertura del año escolar 2026.',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Feria STEAM & Concurso de Ciencias e Innovación',
                'slug' => 'feria-steam-innovacion-2026',
                'event_date' => now()->addDays(25)->setTime(9, 0),
                'location' => 'Coliseo Polideportivo Villa María',
                'category' => 'academico',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&auto=format&fit=crop&q=80',
                'content' => 'Exposición de proyectos de ciencia, prototipos de robótica y experimentos realizados por los alumnos de primaria y secundaria.',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Gran Día de la Familia Villa María',
                'slug' => 'dia-de-la-familia-2026',
                'event_date' => now()->addDays(40)->setTime(10, 0),
                'location' => 'Sede Campestre & Deportiva Chosica',
                'category' => 'cultural',
                'image' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=800&auto=format&fit=crop&q=80',
                'content' => 'Una jornada llena de juegos, música, presentaciones artísticas, almuerzo campestre y actividades de integración familiar.',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => 'Olimpiadas Deportivas Interescolares Villa María',
                'slug' => 'olimpiadas-deportivas-2026',
                'event_date' => now()->addDays(55)->setTime(8, 0),
                'location' => 'Complejo Deportivo Principal',
                'category' => 'deportes',
                'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800&auto=format&fit=crop&q=80',
                'content' => 'Competencias de atletismo, fútbol, vóley, básquetbol y natación con la participación de diversas delegaciones invitadas.',
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::firstOrCreate(['slug' => $event['slug']], $event);
        }

        // 8. NOTICIAS (news)
        $newsItems = [
            [
                'title' => 'Nuestros estudiantes obtienen el 1er puesto en el Torneo Nacional de Robótica',
                'slug' => 'primer-puesto-torneo-nacional-robotica',
                'category' => 'institucional',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&auto=format&fit=crop&q=80',
                'excerpt' => 'El equipo de robótica de secundaria se consagró campeón tras presentar un robot autónomo para rescate de emergencia.',
                'content' => 'Con inmenso orgullo institucional compartimos la destacada participación de nuestros alumnos en el Torneo Nacional de Robótica Educativa. Tras meses de preparación en nuestros laboratorios STEAM, el equipo demostró alta competencia técnica, trabajo en equipo y creatividad resolutiva.',
                'is_featured' => true,
                'published_at' => now()->subDays(2),
                'is_active' => true,
            ],
            [
                'title' => 'Proceso de Admisiones 2026: Conoce nuestra propuesta educativa y agenda tu visita guiada',
                'slug' => 'admisiones-2026-propuesta-educativa',
                'category' => 'comunicado',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&auto=format&fit=crop&q=80',
                'excerpt' => 'Abrimos vacantes para los niveles de Inicial (3, 4 y 5 años), Primaria y Secundaria para el período 2026.',
                'content' => 'El Colegio Villa María inicia formalmente su convocatoria de postulaciones para nuevos estudiantes. Invitamos a las familias interesadas a conocer nuestro campus, propuesta pedagógica bilingüe y proyecto de valores concertando una entrevista informativa con el equipo de admisiones.',
                'is_featured' => true,
                'published_at' => now()->subDays(5),
                'is_active' => true,
            ],
            [
                'title' => 'Firma de convenio internacional de acreditación y certificación en idioma inglés',
                'slug' => 'convenio-internacional-certificacion-ingles',
                'category' => 'academico',
                'image' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=800&auto=format&fit=crop&q=80',
                'excerpt' => 'Consolidamos nuestro programa bilingüe facilitando el acceso a certificaciones internacionales para todos los niveles.',
                'content' => 'Como parte de nuestro plan de excelencia académica global, hemos renovado y ampliado el acuerdo institucional que permite a nuestros estudiantes rendir exámenes internacionales con preparación directa dentro de la malla curricular escolar.',
                'is_featured' => false,
                'published_at' => now()->subDays(10),
                'is_active' => true,
            ],
            [
                'title' => 'Delegación de estudiantes destaca en el Modelo de Naciones Unidas (MUN)',
                'slug' => 'delegacion-estudiantes-destaca-mun',
                'category' => 'institucional',
                'image' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=800&auto=format&fit=crop&q=80',
                'excerpt' => 'Nuestros alumnos de 4° y 5° de secundaria obtuvieron reconocimientos a Mejor Delegación y Oratoria Destacada.',
                'content' => 'Durante tres jornadas intensas de debate diplomático sobre problemáticas globales, los representantes de Villa María demostraron sólidos argumentos, elocuencia en inglés y español y capacidad de negociación constructiva.',
                'is_featured' => false,
                'published_at' => now()->subDays(15),
                'is_active' => true,
            ],
        ];

        foreach ($newsItems as $news) {
            News::firstOrCreate(['slug' => $news['slug']], $news);
        }

        // 9. SEDES / CAMPUSES (campuses & campus_images)
        $campuses = [
            [
                'name' => 'Sede Principal Urbana',
                'slug' => 'sede-principal-urbana',
                'address' => 'Av. Principal Villa María 123, Lima - Perú',
                'phone' => '(01) 555-0199',
                'schedule' => 'Lunes a Viernes de 7:30 a.m. a 4:30 p.m.',
                'description' => 'Nuestra sede central alberga los pabellones de Inicial, Primaria y Secundaria, biblioteca general, laboratorios científicos, auditorio y complejo deportivo.',
                'cover_image' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=800&auto=format&fit=crop&q=80',
                'google_maps_url' => 'https://maps.google.com/?q=-12.046374,-77.042793',
                'is_active' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=800&auto=format&fit=crop&q=80',
                ],
            ],
            [
                'name' => 'Sede Campestre & Deportiva',
                'slug' => 'sede-campestre-deportiva',
                'address' => 'Carretera Central Km 32.5, Chosica, Lima',
                'phone' => '(01) 555-0195',
                'schedule' => 'Lunes a Sábado de 8:00 a.m. a 5:00 p.m.',
                'description' => 'Más de 5 hectáreas de áreas verdes, canchas deportivas reglamentarias, piscina, zona de biohuerto, granja pedagógica y centro de retiros espirituales.',
                'cover_image' => 'https://images.unsplash.com/photo-1519766304817-4f37bda74a29?w=800&auto=format&fit=crop&q=80',
                'google_maps_url' => 'https://maps.google.com/?q=-11.940278,-76.709444',
                'is_active' => true,
                'images' => [
                    'https://images.unsplash.com/photo-1519766304817-4f37bda74a29?w=800&auto=format&fit=crop&q=80',
                    'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800&auto=format&fit=crop&q=80',
                ],
            ],
        ];

        foreach ($campuses as $campusData) {
            $images = $campusData['images'] ?? [];
            unset($campusData['images']);

            $campus = Campus::firstOrCreate(['slug' => $campusData['slug']], $campusData);
            foreach ($images as $idx => $img) {
                CampusImage::firstOrCreate(
                    ['campus_id' => $campus->id, 'order' => $idx + 1],
                    [
                        'image_path' => $img,
                        'caption' => $campus->name . ' - Fotografía ' . ($idx + 1),
                    ]
                );
            }
        }

        // 10. TALLERES Y DEPORTES (workshops)
        $workshops = [
            [
                'title' => 'Club de Robótica, Programación e IA',
                'slug' => 'club-robotica-ia',
                'type' => 'tecnologia',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&auto=format&fit=crop&q=80',
                'description' => 'Desarrollo de proyectos con Arduino, LEGO Mindstorms y principios básicos de Inteligencia Artificial para resolver desafíos reales.',
                'schedule' => 'Martes y Jueves de 3:30 p.m. a 5:00 p.m.',
                'target_levels' => 'Primaria y Secundaria',
                'order' => 1,
            ],
            [
                'title' => 'Academia de Natación y Deportes Acuáticos',
                'slug' => 'academia-natacion',
                'type' => 'deporte',
                'image' => 'https://images.unsplash.com/photo-1530549387789-4c1017266635?w=800&auto=format&fit=crop&q=80',
                'description' => 'Entrenamiento formativo y competitivo en piscina semiolímpica temperada guiado por entrenadores especializados.',
                'schedule' => 'Lunes, Miércoles y Viernes de 3:30 p.m. a 5:00 p.m.',
                'target_levels' => 'Inicial, Primaria y Secundaria',
                'order' => 2,
            ],
            [
                'title' => 'Elenco de Teatro y Expresión Dramática',
                'slug' => 'elenco-teatro',
                'type' => 'arte',
                'image' => 'https://images.unsplash.com/photo-1507676184212-d03ab07a01bf?w=800&auto=format&fit=crop&q=80',
                'description' => 'Fortalecimiento de la seguridad personal, modulación de voz, expresión corporal y puesta en escena teatral.',
                'schedule' => 'Miércoles de 3:30 p.m. a 5:30 p.m.',
                'target_levels' => 'Primaria y Secundaria',
                'order' => 3,
            ],
            [
                'title' => 'Taller de Oratoria, Liderazgo y Debate MUN',
                'slug' => 'taller-oratoria-liderazgo',
                'type' => 'taller',
                'image' => 'https://images.unsplash.com/photo-1475721027785-f74eccf877e2?w=800&auto=format&fit=crop&q=80',
                'description' => 'Técnicas de argumentación, persuasión, análisis geopolítico y preparación para Modelos de Naciones Unidas.',
                'schedule' => 'Jueves de 3:30 p.m. a 5:00 p.m.',
                'target_levels' => 'Secundaria',
                'order' => 4,
            ],
            [
                'title' => 'Ensamble Musical, Banda y Coro Polifónico',
                'slug' => 'ensamble-musical-coro',
                'type' => 'arte',
                'image' => 'https://images.unsplash.com/photo-1511192336575-5a79af67a629?w=800&auto=format&fit=crop&q=80',
                'description' => 'Lectura musical, práctica instrumental (viento, cuerdas, percusión) y ensamble coral para eventos institucionales.',
                'schedule' => 'Viernes de 3:30 p.m. a 5:30 p.m.',
                'target_levels' => 'Primaria y Secundaria',
                'order' => 5,
            ],
            [
                'title' => 'Academia de Fútbol y Básquetbol Formativo',
                'slug' => 'academia-futbol-basquetbol',
                'type' => 'deporte',
                'image' => 'https://images.unsplash.com/photo-1519766304817-4f37bda74a29?w=800&auto=format&fit=crop&q=80',
                'description' => 'Fundamentos técnicos, estrategia de juego, condición física y participación en torneos escolares oficiales.',
                'schedule' => 'Martes y Jueves de 3:30 p.m. a 5:00 p.m.',
                'target_levels' => 'Primaria y Secundaria',
                'order' => 6,
            ],
        ];

        foreach ($workshops as $workshop) {
            Workshop::firstOrCreate(['slug' => $workshop['slug']], $workshop);
        }

        // 11. ACADEMIA VILLA MARÍA (academy_courses)
        $courses = [
            [
                'title' => 'Programa de Refuerzo y Nivelación Escolar Integral',
                'slug' => 'refuerzo-nivelacion-escolar',
                'schedule' => 'Sábados de 8:30 a.m. a 12:30 p.m.',
                'modality' => 'Presencial',
                'duration' => 'Ciclo de 8 semanas',
                'image' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?w=800&auto=format&fit=crop&q=80',
                'description' => 'Afianzamiento en Matemática, Comunicación, Ciencias y Técnicas de Estudio personalizadas para estudiantes de primaria y secundaria.',
                'price' => 380.00,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Ciclo Preuniversitario de Alto Rendimiento',
                'slug' => 'ciclo-preuniversitario-alto-rendimiento',
                'schedule' => 'Lunes a Viernes de 4:00 p.m. a 7:30 p.m.',
                'modality' => 'Híbrido',
                'duration' => 'Ciclo de 12 semanas',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&auto=format&fit=crop&q=80',
                'description' => 'Preparación académica rigurosa orientada a exámenes de admisión de las principales universidades del país (PUCP, Pacífico, ULima, Cayetano, UNI, San Marcos).',
                'price' => 520.00,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Taller Intensivo de Inglés para Exámenes Cambridge',
                'slug' => 'taller-intensivo-cambridge',
                'schedule' => 'Sábados de 9:00 a.m. a 1:00 p.m.',
                'modality' => 'Presencial',
                'duration' => 'Ciclo de 10 semanas',
                'image' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?w=800&auto=format&fit=crop&q=80',
                'description' => 'Simulacros y preparación específica para rendir con éxito los exámenes B1 Preliminary, B2 First y C1 Advanced.',
                'price' => 450.00,
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Creación de Videojuegos y Robótica Maker para Niños',
                'slug' => 'videojuegos-robotica-maker-ninos',
                'schedule' => 'Sábados de 10:00 a.m. a 12:30 p.m.',
                'modality' => 'Presencial',
                'duration' => 'Ciclo de 6 semanas',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&auto=format&fit=crop&q=80',
                'description' => 'Aprende a programar en Scratch, Python y construir robots interactivos mientras desarrollas el pensamiento lógico y creativo.',
                'price' => 320.00,
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($courses as $course) {
            AcademyCourse::firstOrCreate(['slug' => $course['slug']], $course);
        }

        // 12. GALERÍAS MULTIMEDIA (media_galleries)
        $galleries = [
            // Portada / Hero
            [
                'module' => 'hero',
                'title' => 'Campus y Vida Académica Villa María',
                'image_path' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=2000&q=85',
                'caption' => 'Formando líderes con valores, fe y excelencia académica',
                'order' => 1,
            ],
            [
                'module' => 'hero',
                'title' => 'Instalaciones y Áreas Educativas',
                'image_path' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=1600&auto=format&fit=crop&q=80',
                'caption' => 'Comunidad unida por la fe, el conocimiento y el servicio',
                'order' => 2,
            ],

            // Modelo Pedagógico (Inicio)
            [
                'module' => 'pedagogia',
                'title' => 'Aula Interactiva Villa María',
                'image_path' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Ambientes de aprendizaje participativo y colaborativo',
                'order' => 1,
            ],
            [
                'module' => 'pedagogia',
                'title' => 'Laboratorio STEAM y Robótica',
                'image_path' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Ciencias aplicadas y proyectos tecnológicos',
                'order' => 2,
            ],

            // Vida en Villa María (Slider Horizontal en Inicio)
            [
                'module' => 'vida-villamaria',
                'title' => 'Laboratorios STEAM',
                'image_path' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Exploración científica y pensamiento lógico desde temprana edad.',
                'order' => 1,
            ],
            [
                'module' => 'vida-villamaria',
                'title' => 'Sede Campestre & Deportes',
                'image_path' => 'https://images.unsplash.com/photo-1526976668912-1a811878dd37?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Desarrollo físico, disciplina y atletismo en amplios campos deportivos.',
                'order' => 2,
            ],
            [
                'module' => 'vida-villamaria',
                'title' => 'Música, Teatro & Danza',
                'image_path' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Sensibilidad, creatividad y confianza escénica en cada presentación.',
                'order' => 3,
            ],
            [
                'module' => 'vida-villamaria',
                'title' => 'Liderazgo Ético & Solidaridad',
                'image_path' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Formación espiritual y solidaridad activa en nuestra comunidad.',
                'order' => 4,
            ],
            [
                'module' => 'vida-villamaria',
                'title' => 'Inglés Intensivo & Certificaciones',
                'image_path' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80',
                'caption' => 'Certificaciones de prestigio para un mundo sin fronteras.',
                'order' => 5,
            ],

            // Nuestra Comunidad (Página Conócenos)
            [
                'module' => 'comunidad',
                'title' => 'Comunidad y Familias Villa María',
                'image_path' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=600&q=80',
                'caption' => 'Alianza formativa sólida entre familia y colegio',
                'order' => 1,
            ],
            [
                'module' => 'comunidad',
                'title' => 'Estudiantes en el Patio Central',
                'image_path' => 'https://images.unsplash.com/photo-1571260899304-425eee4c7efc?auto=format&fit=crop&w=600&q=80',
                'caption' => 'Convivencia armónica y formación en valores humanos',
                'order' => 2,
            ],

            // Conócenos & Tradición
            [
                'module' => 'conocenos',
                'title' => 'Nuestra Tradición',
                'image_path' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1000&auto=format&fit=crop&q=80',
                'caption' => 'Más de 6 décadas construyendo un legado de excelencia',
                'order' => 1,
            ],

            // Admisión & Familias
            [
                'module' => 'admision',
                'title' => 'Familias Villa María',
                'image_path' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=1000&auto=format&fit=crop&q=80',
                'caption' => 'Sé parte de nuestra gran familia educativa',
                'order' => 1,
            ],
        ];

        foreach ($galleries as $gallery) {
            MediaGallery::firstOrCreate(
                ['module' => $gallery['module'], 'title' => $gallery['title']],
                $gallery
            );
        }

        // 13. SOLICITUDES DE ADMISIÓN (admissions)
        Admission::firstOrCreate(
            ['email' => 'luciana.torres@gmail.com', 'student_full_name' => 'Mateo Alejandro Torres Benavides'],
            [
                'student_full_name' => 'Mateo Alejandro Torres Benavides',
                'student_birth_date' => '2021-04-12',
                'parent_name' => 'Luciana Benavides de Torres',
                'email' => 'luciana.torres@gmail.com',
                'phone' => '987654321',
                'level_applying' => 'Inicial 5 años',
                'current_school' => 'Nido Pequeños Genios',
                'status' => 'en_revision',
                'notes' => 'Familia solicitó visita presencial guiada para el mes de marzo.',
            ]
        );

        Admission::firstOrCreate(
            ['email' => 'emendoza@outlook.com', 'student_full_name' => 'Camila Sofía Mendoza Vargas'],
            [
                'student_full_name' => 'Camila Sofía Mendoza Vargas',
                'student_birth_date' => '2015-09-20',
                'parent_name' => 'Eduardo Mendoza Rojas',
                'email' => 'emendoza@outlook.com',
                'phone' => '991234567',
                'level_applying' => 'Primaria 5° grado',
                'current_school' => 'Colegio Santa Isabel',
                'status' => 'pendiente',
                'notes' => 'Postulación para traslado regular por cambio de residencia.',
            ]
        );

        // 14. MENSAJES DE CONTACTO (contact_messages)
        ContactMessage::firstOrCreate(
            ['email' => 'marianav@gmail.com', 'subject' => 'Consulta sobre el programa de bachillerato y talleres extracurriculares'],
            [
                'name' => 'Mariana Valdivia',
                'email' => 'marianav@gmail.com',
                'phone' => '976543210',
                'subject' => 'Consulta sobre el programa de bachillerato y talleres extracurriculares',
                'message' => 'Buenos días, quisiera recibir información detallada sobre los talleres deportivos y artísticos incluidos en la pensión escolar para el nivel secundaria.',
                'is_read' => false,
            ]
        );

        ContactMessage::firstOrCreate(
            ['email' => 'gperez@empresa.com', 'subject' => 'Solicitud de convenio institucional'],
            [
                'name' => 'Gonzalo Pérez',
                'email' => 'gperez@empresa.com',
                'phone' => '944332211',
                'subject' => 'Solicitud de convenio institucional',
                'message' => 'Estimada dirección, nos gustaría coordinar una reunión para presentar una propuesta de convenio institucional para nuestros colaboradores.',
                'is_read' => true,
            ]
        );

        // 15. ACTIVITY LOGS (activity_logs)
        ActivityLog::firstOrCreate(
            ['user_id' => $admin->id, 'action' => 'seeded', 'module' => 'system'],
            [
                'user_id' => $admin->id,
                'action' => 'seeded',
                'module' => 'system',
                'description' => 'Base de datos inicializada con datos de prueba institucionales del Colegio Villa María.',
                'ip_address' => '127.0.0.1',
                'properties' => [
                    'environment' => 'local',
                    'version' => '1.0.0',
                ],
            ]
        );
    }
}
