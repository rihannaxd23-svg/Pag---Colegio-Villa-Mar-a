<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Identidad General
            ['key' => 'school_name', 'value' => 'Colegio Villa María', 'group' => 'general', 'type' => 'text', 'label' => 'Nombre del Colegio'],
            ['key' => 'school_motto', 'value' => 'Tradición, Fe y Futuro — Formando con excelencia y valores humanos', 'group' => 'general', 'type' => 'text', 'label' => 'Lema Institucional'],
            ['key' => 'school_history_summary', 'value' => 'Más de 60 años de trayectoria formando líderes íntegros, con mentalidad transformadora y vocación de servicio.', 'group' => 'general', 'type' => 'textarea', 'label' => 'Resumen Histórico'],

            // Contacto Global
            ['key' => 'school_phone', 'value' => '(01) 555-0199', 'group' => 'contact', 'type' => 'text', 'label' => 'Teléfono Principal'],
            ['key' => 'school_phone_secondary', 'value' => '+51 999 888 777', 'group' => 'contact', 'type' => 'text', 'label' => 'Teléfono Secundario / WhatsApp'],
            ['key' => 'school_email', 'value' => 'contacto@colegiovillamaria.edu.pe', 'group' => 'contact', 'type' => 'text', 'label' => 'Correo de Contacto'],
            ['key' => 'admissions_email', 'value' => 'admisiones@colegiovillamaria.edu.pe', 'group' => 'contact', 'type' => 'text', 'label' => 'Correo de Admisiones'],
            ['key' => 'school_address', 'value' => 'Av. Principal Villa María 123, Lima - Perú', 'group' => 'contact', 'type' => 'text', 'label' => 'Dirección Principal'],
            ['key' => 'office_hours', 'value' => 'Lunes a Viernes de 7:30 a.m. a 4:30 p.m.', 'group' => 'contact', 'type' => 'text', 'label' => 'Horario de Atención'],

            // Redes Sociales
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/colegiovillamaria', 'group' => 'social', 'type' => 'text', 'label' => 'Facebook URL'],
            ['key' => 'facebook_active', 'value' => '1', 'group' => 'social', 'type' => 'boolean', 'label' => 'Facebook Activo'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/colegiovillamaria', 'group' => 'social', 'type' => 'text', 'label' => 'Instagram URL'],
            ['key' => 'instagram_active', 'value' => '1', 'group' => 'social', 'type' => 'boolean', 'label' => 'Instagram Activo'],
            ['key' => 'youtube_url', 'value' => 'https://youtube.com/@colegiovillamaria', 'group' => 'social', 'type' => 'text', 'label' => 'YouTube URL'],
            ['key' => 'youtube_active', 'value' => '1', 'group' => 'social', 'type' => 'boolean', 'label' => 'YouTube Activo'],
            ['key' => 'tiktok_url', 'value' => 'https://tiktok.com/@colegiovillamaria', 'group' => 'social', 'type' => 'text', 'label' => 'TikTok URL'],
            ['key' => 'tiktok_active', 'value' => '1', 'group' => 'social', 'type' => 'boolean', 'label' => 'TikTok Activo'],
            ['key' => 'whatsapp_url', 'value' => 'https://wa.me/51999888777', 'group' => 'social', 'type' => 'text', 'label' => 'WhatsApp Enlace Directo'],
            ['key' => 'whatsapp_active', 'value' => '1', 'group' => 'social', 'type' => 'boolean', 'label' => 'WhatsApp Activo'],

            // Branding / Logos
            ['key' => 'logo_navbar', 'value' => '/images/logo-villamaria.png', 'group' => 'branding', 'type' => 'image', 'label' => 'Logo Navbar'],
            ['key' => 'logo_footer', 'value' => '/images/logo-villamaria.png', 'group' => 'branding', 'type' => 'image', 'label' => 'Logo Footer'],
            ['key' => 'favicon', 'value' => '/images/logo-villamaria.png', 'group' => 'branding', 'type' => 'image', 'label' => 'Favicon'],

            // Header / Navbar
            ['key' => 'navbar_topbar_location', 'value' => 'Sede Principal', 'group' => 'navbar', 'type' => 'text', 'label' => 'Ubicación 1 Topbar'],
            ['key' => 'navbar_topbar_location_badge', 'value' => 'Sede Campestre', 'group' => 'navbar', 'type' => 'text', 'label' => 'Ubicación 2 Topbar'],
            ['key' => 'navbar_topbar_email', 'value' => 'contacto@colegiovillamaria.edu.pe', 'group' => 'navbar', 'type' => 'text', 'label' => 'Correo Topbar'],
            ['key' => 'navbar_badge_text', 'value' => 'Admisión 2026 Abierta', 'group' => 'navbar', 'type' => 'text', 'label' => 'Badge Topbar Texto'],
            ['key' => 'navbar_badge_url', 'value' => '/admision', 'group' => 'navbar', 'type' => 'text', 'label' => 'Badge Topbar Enlace'],
            ['key' => 'navbar_cta_text', 'value' => 'Admisión 2026', 'group' => 'navbar', 'type' => 'text', 'label' => 'Botón Acción Navbar Texto'],
            ['key' => 'navbar_cta_url', 'value' => '/admision', 'group' => 'navbar', 'type' => 'text', 'label' => 'Botón Acción Navbar Enlace'],
            [
                'key' => 'navbar_menu_items',
                'value' => json_encode([
                    ['title' => 'Inicio', 'url' => '/', 'is_active' => true, 'order' => 1],
                    [
                        'title' => 'Conócenos',
                        'url' => '/conocenos',
                        'is_active' => true,
                        'order' => 2,
                        'children' => [
                            ['title' => 'Nuestra Historia', 'url' => '/conocenos', 'is_active' => true],
                            ['title' => 'Docentes', 'url' => '/docentes', 'is_active' => true],
                            ['title' => 'Infraestructura', 'url' => '/infraestructura', 'is_active' => true],
                            ['title' => 'Sedes', 'url' => '/sedes', 'is_active' => true],
                        ]
                    ],
                    [
                        'title' => 'Niveles',
                        'url' => '/niveles',
                        'is_active' => true,
                        'order' => 3,
                        'children' => [
                            ['title' => 'Estimulación Temprana', 'url' => '/estimulacion', 'is_active' => true],
                            ['title' => 'Nivel Inicial', 'url' => '/inicial', 'is_active' => true],
                            ['title' => 'Nivel Primaria', 'url' => '/primaria', 'is_active' => true],
                            ['title' => 'Nivel Secundaria', 'url' => '/secundaria', 'is_active' => true],
                        ]
                    ],
                    [
                        'title' => 'Vida Estudiantil',
                        'url' => '/talleres',
                        'is_active' => true,
                        'order' => 4,
                        'children' => [
                            ['title' => 'Talleres & Deportes', 'url' => '/talleres', 'is_active' => true],
                            ['title' => 'Eventos & Calendario', 'url' => '/eventos', 'is_active' => true],
                            ['title' => 'Galería de Fotos', 'url' => '/galeria', 'is_active' => true],
                        ]
                    ],
                    ['title' => 'Academia', 'url' => '/academia', 'is_active' => true, 'order' => 5],
                    ['title' => 'Noticias', 'url' => '/noticias', 'is_active' => true, 'order' => 6],
                    ['title' => 'Admisión', 'url' => '/admision', 'is_active' => true, 'order' => 7],
                    ['title' => 'Contacto', 'url' => '/contacto', 'is_active' => true, 'order' => 8],
                ]),
                'group' => 'navbar',
                'type' => 'json',
                'label' => 'Elementos del Menú Navbar',
            ],

            // Footer 100% Editable
            ['key' => 'footer_tagline', 'value' => 'Tradición, Fe y Futuro', 'group' => 'footer', 'type' => 'text', 'label' => 'Lema del Footer'],
            ['key' => 'footer_description', 'value' => 'Institución educativa líder en formación integral, bilingüe y tecnológica. Formamos líderes con valores cristianos y excelencia académica desde 1965.', 'group' => 'footer', 'type' => 'textarea', 'label' => 'Descripción del Footer'],
            ['key' => 'footer_resolution', 'value' => 'R.D. N° 01245-ED', 'group' => 'footer', 'type' => 'text', 'label' => 'Resolución Directoral Footer'],
            ['key' => 'footer_location', 'value' => 'Paramonga • Lima', 'group' => 'footer', 'type' => 'text', 'label' => 'Ubicación / Ciudad Footer'],
            ['key' => 'footer_col1_title', 'value' => 'Institución', 'group' => 'footer', 'type' => 'text', 'label' => 'Título Columna 1 Footer'],
            [
                'key' => 'footer_col1_links',
                'value' => json_encode([
                    ['label' => 'Nuestra Historia', 'url' => '/conocenos', 'is_active' => true, 'order' => 1],
                    ['label' => 'Plana Docente', 'url' => '/docentes', 'is_active' => true, 'order' => 2],
                    ['label' => 'Niveles Educativos', 'url' => '/niveles', 'is_active' => true, 'order' => 3],
                    ['label' => 'Infraestructura', 'url' => '/infraestructura', 'is_active' => true, 'order' => 4],
                    ['label' => 'Nuestras Sedes', 'url' => '/sedes', 'is_active' => true, 'order' => 5],
                ]),
                'group' => 'footer',
                'type' => 'json',
                'label' => 'Enlaces Columna Institución',
            ],
            ['key' => 'footer_col2_title', 'value' => 'Vida Escolar', 'group' => 'footer', 'type' => 'text', 'label' => 'Título Columna 2 Footer'],
            [
                'key' => 'footer_col2_links',
                'value' => json_encode([
                    ['label' => 'Talleres & Deportes', 'url' => '/talleres', 'is_active' => true, 'order' => 1],
                    ['label' => 'Calendario de Eventos', 'url' => '/eventos', 'is_active' => true, 'order' => 2],
                    ['label' => 'Galería Institucional', 'url' => '/galeria', 'is_active' => true, 'order' => 3],
                    ['label' => 'Noticias & Comunicados', 'url' => '/noticias', 'is_active' => true, 'order' => 4],
                    ['label' => 'Academia Villa María', 'url' => '/academia', 'is_active' => true, 'order' => 5],
                    ['label' => 'Admisión 2026', 'url' => '/admision', 'is_active' => true, 'order' => 6],
                ]),
                'group' => 'footer',
                'type' => 'json',
                'label' => 'Enlaces Columna Vida Escolar',
            ],
            ['key' => 'footer_col3_title', 'value' => 'Atención', 'group' => 'footer', 'type' => 'text', 'label' => 'Título Columna 3 Footer'],
            ['key' => 'footer_col3_address', 'value' => 'Av. Principal Villa María 123, Paramonga', 'group' => 'footer', 'type' => 'text', 'label' => 'Dirección en Footer'],
            ['key' => 'footer_col3_phone', 'value' => '(01) 555-0199 / 987 654 321', 'group' => 'footer', 'type' => 'text', 'label' => 'Teléfonos en Footer'],
            ['key' => 'footer_col3_email', 'value' => 'contacto@colegiovillamaria.edu.pe', 'group' => 'footer', 'type' => 'text', 'label' => 'Correo en Footer'],
            ['key' => 'footer_col3_btn_text', 'value' => 'Ver todas nuestras sedes & mapa', 'group' => 'footer', 'type' => 'text', 'label' => 'Botón Columna Atención Texto'],
            ['key' => 'footer_col3_btn_url', 'value' => '/contacto', 'group' => 'footer', 'type' => 'text', 'label' => 'Botón Columna Atención Enlace'],
            ['key' => 'footer_col3_show_btn', 'value' => '1', 'group' => 'footer', 'type' => 'boolean', 'label' => 'Mostrar Botón Atención'],
            ['key' => 'footer_copyright_text', 'value' => 'Colegio Villa María. Todos los derechos reservados.', 'group' => 'footer', 'type' => 'text', 'label' => 'Texto de Copyright Footer'],
            ['key' => 'footer_credits_text', 'value' => 'Plataforma web institucional desarrollada con Laravel 12 & Tailwind CSS', 'group' => 'footer', 'type' => 'text', 'label' => 'Texto de Créditos / Desarrollo'],
            ['key' => 'footer_privacy_url', 'value' => '', 'group' => 'footer', 'type' => 'text', 'label' => 'URL Política de Privacidad'],
            ['key' => 'footer_terms_url', 'value' => '', 'group' => 'footer', 'type' => 'text', 'label' => 'URL Términos y Condiciones'],

            // Hero CTA URLs
            ['key' => 'hero_cta_primary_url', 'value' => '/admision', 'group' => 'hero', 'type' => 'text', 'label' => 'URL Botón Principal Hero'],
            ['key' => 'hero_cta_secondary_url', 'value' => '/conocenos', 'group' => 'hero', 'type' => 'text', 'label' => 'URL Botón Secundario Hero'],

            // Bienvenida Directora CTA
            ['key' => 'welcome_cta_text', 'value' => 'Ver Propuesta Educativa', 'group' => 'welcome', 'type' => 'text', 'label' => 'Texto del Botón Bienvenida'],
            ['key' => 'welcome_cta_url', 'value' => '/conocenos', 'group' => 'welcome', 'type' => 'text', 'label' => 'URL del Botón Bienvenida'],

            // Misión, Visión y Valores (Página Conócenos)
            ['key' => 'about_banner_badge', 'value' => 'Nuestra Identidad & Trayectoria', 'group' => 'institutional', 'type' => 'text', 'label' => 'Badge Banner Conócenos'],
            ['key' => 'about_banner_title', 'value' => 'Conócenos', 'group' => 'institutional', 'type' => 'text', 'label' => 'Título Banner Conócenos'],
            ['key' => 'about_banner_desc', 'value' => 'Más de 50 años liderando la formación integral, humana y académica de generaciones comprometidas con el Perú.', 'group' => 'institutional', 'type' => 'textarea', 'label' => 'Descripción Banner Conócenos'],
            ['key' => 'mission_title', 'value' => 'Nuestra Misión', 'group' => 'institutional', 'type' => 'text', 'label' => 'Título Misión'],
            ['key' => 'mission_text', 'value' => 'Formar estudiantes líderes con sólida formación científica, humanista y cristiana, capaces de transformar su entorno con pensamiento crítico, principios éticos y vocación de servicio.', 'group' => 'institutional', 'type' => 'textarea', 'label' => 'Texto Misión'],
            ['key' => 'vision_title', 'value' => 'Nuestra Visión', 'group' => 'institutional', 'type' => 'text', 'label' => 'Título Visión'],
            ['key' => 'vision_text', 'value' => 'Ser reconocidos como una institución educativa referente a nivel nacional por nuestra excelencia académica, innovación pedagógica y egresados íntegros que construyen el futuro.', 'group' => 'institutional', 'type' => 'textarea', 'label' => 'Texto Visión'],
            [
                'key' => 'values_items',
                'value' => json_encode([
                    ['title' => 'Excelencia', 'description' => 'Superación constante', 'icon' => 'sparkles'],
                    ['title' => 'Fe y Ética', 'description' => 'Principios cristianos', 'icon' => 'shield-check'],
                    ['title' => 'Solidaridad', 'description' => 'Compromiso social', 'icon' => 'heart'],
                    ['title' => 'Disciplina', 'description' => 'Orden y constancia', 'icon' => 'clock'],
                    ['title' => 'Innovación', 'description' => 'Creatividad STEAM', 'icon' => 'light-bulb'],
                    ['title' => 'Liderazgo', 'description' => 'Iniciativa y empatía', 'icon' => 'arrow-trending-up'],
                ]),
                'group' => 'institutional',
                'type' => 'json',
                'label' => 'Valores Institucionales',
            ],

            // Testimonios de la Comunidad
            ['key' => 'testimonials_badge', 'value' => '10 / Comunidad Educativa', 'group' => 'testimonials', 'type' => 'text', 'label' => 'Badge Sección Testimonios'],
            ['key' => 'testimonials_title', 'value' => 'Lo que Dice Nuestra Gente', 'group' => 'testimonials', 'type' => 'text', 'label' => 'Título Sección Testimonios'],
            ['key' => 'testimonials_subtitle', 'value' => 'Testimonios de familias y egresados que han experimentado la transformación formativa del Colegio Villa María.', 'group' => 'testimonials', 'type' => 'textarea', 'label' => 'Subtítulo Sección Testimonios'],
            [
                'key' => 'testimonials_items',
                'value' => json_encode([
                    [
                        'author' => 'Familia Rodríguez Salazar',
                        'role' => 'Padres de Familia — Promoción 2024',
                        'quote' => 'El nivel de exigencia y calidez humana de los profesores en Villa María le dio a mis hijas la seguridad y disciplina necesarias para ingresar con honores a la universidad.',
                        'stars' => 5,
                        'is_active' => true,
                    ],
                    [
                        'author' => 'Valeria Mendoza Torres',
                        'role' => 'Egresada y Estudiante Universitaria',
                        'quote' => 'La formación STEAM y los laboratorios despertaron mi vocación por la ingeniería. Siempre agradeceré a mi colegio por impulsarme a ser perseverante y líder.',
                        'stars' => 5,
                        'is_active' => true,
                    ],
                    [
                        'author' => 'Carlos Morales Paredes',
                        'role' => 'Padre de Familia — Inicial y Primaria',
                        'quote' => 'Excelente colegio. Mis hijos adoran las actividades deportivas, la disciplina y los valores cristianos que les inculcan día a día en las aulas de Paramonga.',
                        'stars' => 5,
                        'is_active' => true,
                    ],
                ]),
                'group' => 'testimonials',
                'type' => 'json',
                'label' => 'Lista de Testimonios',
            ],

            // Banner CTA Admisión Global
            ['key' => 'cta_admission_badge', 'value' => 'Convocatoria Oficial 2026', 'group' => 'cta', 'type' => 'text', 'label' => 'Badge CTA Admisión'],
            ['key' => 'cta_admission_title_small', 'value' => 'FORMA PARTE DE', 'group' => 'cta', 'type' => 'text', 'label' => 'Título Pequeño CTA Admisión'],
            ['key' => 'cta_admission_title_big', 'value' => 'VILLA MARÍA', 'group' => 'cta', 'type' => 'text', 'label' => 'Título Grande CTA Admisión'],
            ['key' => 'cta_admission_description', 'value' => 'Garantiza una educación de primer nivel con formación bilingüe, excelencia científica STEAM, valores éticos y acompañamiento personalizado. Vacantes limitadas por aula.', 'group' => 'cta', 'type' => 'textarea', 'label' => 'Descripción CTA Admisión'],
            ['key' => 'cta_admission_btn1_text', 'value' => 'Iniciar Postulación Online', 'group' => 'cta', 'type' => 'text', 'label' => 'Botón 1 Texto CTA Admisión'],
            ['key' => 'cta_admission_btn1_url', 'value' => '/admision', 'group' => 'cta', 'type' => 'text', 'label' => 'Botón 1 Enlace CTA Admisión'],
            ['key' => 'cta_admission_btn2_text', 'value' => 'Agendar Visita Guiada', 'group' => 'cta', 'type' => 'text', 'label' => 'Botón 2 Texto CTA Admisión'],
            ['key' => 'cta_admission_btn2_url', 'value' => '/contacto', 'group' => 'cta', 'type' => 'text', 'label' => 'Botón 2 Enlace CTA Admisión'],

            // Admisión — Pasos y Requisitos
            [
                'key' => 'admissions_steps',
                'value' => json_encode([
                    ['number' => '01', 'title' => 'Solicita Info', 'description' => 'Completa el formulario en línea o comunícate vía WhatsApp.'],
                    ['number' => '02', 'title' => 'Registra Datos', 'description' => 'Envía los documentos y ficha de postulación del estudiante.'],
                    ['number' => '03', 'title' => 'Evaluación', 'description' => 'Entrevista psicopedagógica y evaluación diagnóstica.'],
                    ['number' => '04', 'title' => 'Confirmación', 'description' => 'Recepción de carta oficial de vacante otorgada.'],
                    ['number' => '05', 'title' => 'Matrícula', 'description' => 'Pago de matrícula y entrega final de documentos.'],
                ]),
                'group' => 'admissions',
                'type' => 'json',
                'label' => 'Pasos de Admisión',
            ],
            [
                'key' => 'admissions_requirements',
                'value' => json_encode([
                    'Copia del DNI del estudiante y ambos padres.',
                    'Libreta de notas del año anterior.',
                    'Constancia de no adeudo del colegio previo.',
                    'Ficha única de matrícula SIAGIE.',
                ]),
                'group' => 'admissions',
                'type' => 'json',
                'label' => 'Requisitos de Admisión',
            ],
            ['key' => 'admissions_whatsapp_text', 'value' => 'Hola, deseo información de Admisiones Colegio Villa María 2026', 'group' => 'admissions', 'type' => 'text', 'label' => 'Texto Prefabricado WhatsApp Admisión'],

            // Academia Villa María
            ['key' => 'academy_banner_badge', 'value' => 'Centro de Alto Rendimiento', 'group' => 'academy', 'type' => 'text', 'label' => 'Badge Banner Academia'],
            ['key' => 'academy_banner_title', 'value' => 'Academia Villa María', 'group' => 'academy', 'type' => 'text', 'label' => 'Título Banner Academia'],
            ['key' => 'academy_banner_slogan', 'value' => '“Prepárate para alcanzar tus metas.”', 'group' => 'academy', 'type' => 'text', 'label' => 'Slogan Banner Academia'],
            ['key' => 'academy_banner_desc', 'value' => 'Programas de verano, nivelación escolar, ciclo preuniversitario y preparación para exámenes de admisión con los docentes más destacados de la región.', 'group' => 'academy', 'type' => 'textarea', 'label' => 'Descripción Banner Academia'],
            ['key' => 'academy_banner_btn_text', 'value' => 'Inscríbete en la Academia', 'group' => 'academy', 'type' => 'text', 'label' => 'Texto Botón Banner Academia'],
            ['key' => 'academy_banner_btn_url', 'value' => '#cursos', 'group' => 'academy', 'type' => 'text', 'label' => 'Enlace Botón Banner Academia'],
            [
                'key' => 'academy_pillars',
                'value' => json_encode([
                    ['title' => 'Material Exclusivo', 'description' => 'Compendios teóricos y bancos de preguntas tipo admisión actualizados.', 'icon' => 'book-open'],
                    ['title' => 'Plana Docente Selecta', 'description' => 'Profesores con experiencia en academias de Lima y universidades.', 'icon' => 'user-group'],
                    ['title' => 'Simulacros Semanales', 'description' => 'Evaluaciones periódicas con ranking para medir tu progreso continuo.', 'icon' => 'clipboard-document-check'],
                    ['title' => 'Aula Virtual 24/7', 'description' => 'Clases grabadas y asesorías personalizadas en vivo desde cualquier dispositivo.', 'icon' => 'computer-desktop'],
                ]),
                'group' => 'academy',
                'type' => 'json',
                'label' => 'Pilares de la Academia',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        \Illuminate\Support\Facades\Cache::forget('site_settings_all');
    }
}
