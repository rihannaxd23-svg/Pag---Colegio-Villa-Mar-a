<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\MediaGallery;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function identity()
    {
        $settings = SiteSetting::all()->keyBy('key');

        return view('admin.settings.identity', compact('settings'));
    }

    public function updateIdentity(Request $request)
    {
        $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'school_motto' => ['nullable', 'string', 'max:500'],
            'school_history_summary' => ['nullable', 'string'],
            'school_phone' => ['nullable', 'string', 'max:50'],
            'school_phone_secondary' => ['nullable', 'string', 'max:50'],
            'school_email' => ['nullable', 'email', 'max:150'],
            'admissions_email' => ['nullable', 'email', 'max:150'],
            'school_address' => ['nullable', 'string', 'max:255'],
            'office_hours' => ['nullable', 'string', 'max:150'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'hero_badge_text' => ['nullable', 'string', 'max:100'],
            'logo_navbar' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'logo_footer' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico,svg,jpg,jpeg', 'max:1024'],
            'hero_main_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'login_background' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'login_logo' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'login_badge_text' => ['nullable', 'string', 'max:150'],
            'login_title' => ['nullable', 'string', 'max:250'],
            'login_description' => ['nullable', 'string', 'max:1000'],
            'login_copyright_text' => ['nullable', 'string', 'max:250'],
        ]);

        // Campos de texto y urls
        $textFields = [
            'school_name' => ['general', 'text', 'Nombre del Colegio'],
            'school_motto' => ['general', 'text', 'Lema Institucional'],
            'school_history_summary' => ['general', 'textarea', 'Resumen Histórico'],
            'school_phone' => ['contact', 'text', 'Teléfono Principal'],
            'school_phone_secondary' => ['contact', 'text', 'Teléfono Secundario / WhatsApp'],
            'school_email' => ['contact', 'text', 'Correo de Contacto'],
            'admissions_email' => ['contact', 'text', 'Correo de Admisiones'],
            'school_address' => ['contact', 'text', 'Dirección Principal'],
            'office_hours' => ['contact', 'text', 'Horario de Atención'],
            'facebook_url' => ['social', 'text', 'Facebook'],
            'instagram_url' => ['social', 'text', 'Instagram'],
            'youtube_url' => ['social', 'text', 'YouTube'],
            'linkedin_url' => ['social', 'text', 'LinkedIn'],
            'hero_badge_text' => ['hero', 'text', 'Texto del Badge Hero'],
            'login_badge_text' => ['auth', 'text', 'Badge Superior Login'],
            'login_title' => ['auth', 'textarea', 'Título Principal Login'],
            'login_description' => ['auth', 'textarea', 'Descripción Login'],
            'login_copyright_text' => ['auth', 'text', 'Texto de Copyright Login'],
        ];

        foreach ($textFields as $key => [$group, $type, $label]) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        // Manejo de Imágenes con Reemplazo Seguro
        $imageFields = [
            'logo_navbar' => ['branding', 'image', 'Logo Navbar', 'settings/branding'],
            'logo_footer' => ['branding', 'image', 'Logo Footer', 'settings/branding'],
            'favicon' => ['branding', 'image', 'Favicon', 'settings/branding'],
            'hero_main_image' => ['hero', 'image', 'Imagen Hero Principal', 'settings/hero'],
            'login_background' => ['auth', 'image', 'Fondo de Pantalla de Login', 'settings/auth'],
            'login_logo' => ['auth', 'image', 'Logo Pantalla de Login', 'settings/auth'],
        ];

        foreach ($imageFields as $key => [$group, $type, $label, $folder]) {
            if ($request->hasFile($key)) {
                $oldSetting = SiteSetting::where('key', $key)->first();
                $path = \App\Services\ImageService::replace($request->file($key), $folder, $oldSetting?->value);
                SiteSetting::set($key, $path, $group, $type, $label);
            }
        }

        ActivityLog::record('updated', 'settings', 'Configuración de identidad y marca institucional actualizada.');

        return redirect()->route('admin.settings.identity')
            ->with('success', 'La identidad institucional y assets de marca se actualizaron correctamente.');
    }

    public function welcome()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.welcome', compact('settings'));
    }

    public function updateWelcome(Request $request)
    {
        $request->validate([
            'welcome_section_label'  => ['nullable', 'string', 'max:100'],
            'welcome_person_name'    => ['nullable', 'string', 'max:200'],
            'welcome_person_role'    => ['nullable', 'string', 'max:200'],
            'welcome_person_message' => ['nullable', 'string', 'max:2000'],
            'welcome_cta_text'       => ['nullable', 'string', 'max:100'],
            'welcome_cta_url'        => ['nullable', 'string', 'max:255'],
            'welcome_person_photo'   => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $textFields = [
            'welcome_section_label'  => ['welcome', 'text',     'Label de Sección (Bienvenida)'],
            'welcome_person_name'    => ['welcome', 'text',     'Nombre de la Directora'],
            'welcome_person_role'    => ['welcome', 'text',     'Cargo de la Directora'],
            'welcome_person_message' => ['welcome', 'textarea', 'Mensaje de Bienvenida'],
            'welcome_cta_text'       => ['welcome', 'text',     'Texto del Botón Bienvenida'],
            'welcome_cta_url'        => ['welcome', 'text',     'Enlace del Botón Bienvenida'],
        ];

        foreach ($textFields as $key => [$group, $type, $label]) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        // Foto de la persona con reemplazo seguro
        if ($request->hasFile('welcome_person_photo')) {
            $oldSetting = SiteSetting::where('key', 'welcome_person_photo')->first();
            $path = \App\Services\ImageService::replace($request->file('welcome_person_photo'), 'settings/welcome', $oldSetting?->value);
            SiteSetting::set('welcome_person_photo', $path, 'welcome', 'image', 'Foto de la Directora');
        }

        ActivityLog::record('updated', 'settings', 'Configuración de Bienvenida Personal actualizada.');

        return redirect()->route('admin.settings.welcome')
            ->with('success', 'La sección de Bienvenida Personal se actualizó correctamente.');
    }

    public function hero()
    {
        $settings = SiteSetting::all()->keyBy('key');
        $heroSlides = MediaGallery::where('module', 'hero')->orderBy('order')->get();
        return view('admin.settings.hero', compact('settings', 'heroSlides'));
    }

    public function updateHero(Request $request)
    {
        $request->validate([
            'hero_badge_main'             => ['nullable', 'string', 'max:150'],
            'hero_badge_sub'              => ['nullable', 'string', 'max:250'],
            'hero_title_small'            => ['nullable', 'string', 'max:150'],
            'hero_title_big'              => ['nullable', 'string', 'max:150'],
            'hero_quote'                  => ['nullable', 'string', 'max:1000'],
            'hero_cta_primary_text'       => ['nullable', 'string', 'max:100'],
            'hero_cta_primary_url'        => ['nullable', 'string', 'max:255'],
            'hero_cta_secondary_text'     => ['nullable', 'string', 'max:100'],
            'hero_cta_secondary_url'      => ['nullable', 'string', 'max:255'],
            'hero_stat_1_number'          => ['nullable', 'string', 'max:50'],
            'hero_stat_1_label'           => ['nullable', 'string', 'max:100'],
            'hero_stat_2_number'          => ['nullable', 'string', 'max:50'],
            'hero_stat_2_label'           => ['nullable', 'string', 'max:100'],
            'hero_stat_3_number'          => ['nullable', 'string', 'max:50'],
            'hero_stat_3_label'           => ['nullable', 'string', 'max:100'],
            'hero_ticker_badges'          => ['nullable', 'string', 'max:2000'],
            'hero_marquee_items'          => ['nullable', 'string', 'max:2000'],
            // Modelo Pedagógico
            'pedagogy_label'              => ['nullable', 'string', 'max:150'],
            'pedagogy_title'              => ['nullable', 'string', 'max:250'],
            'pedagogy_description'        => ['nullable', 'string', 'max:1000'],
            'pedagogy_item_1_title'       => ['nullable', 'string', 'max:150'],
            'pedagogy_item_1_description' => ['nullable', 'string', 'max:500'],
            'pedagogy_item_2_title'       => ['nullable', 'string', 'max:150'],
            'pedagogy_item_2_description' => ['nullable', 'string', 'max:500'],
            'pedagogy_item_3_title'       => ['nullable', 'string', 'max:150'],
            'pedagogy_item_3_description' => ['nullable', 'string', 'max:500'],
            // Nuestros Pilares
            'pilares_label'               => ['nullable', 'string', 'max:150'],
            'pilares_title'               => ['nullable', 'string', 'max:250'],
            'pilares_description'         => ['nullable', 'string', 'max:1000'],
            'pilar_1_badge'               => ['nullable', 'string', 'max:100'],
            'pilar_1_title'               => ['nullable', 'string', 'max:150'],
            'pilar_1_description'         => ['nullable', 'string', 'max:500'],
            'pilar_1_link_text'           => ['nullable', 'string', 'max:100'],
            'pilar_2_badge'               => ['nullable', 'string', 'max:100'],
            'pilar_2_title'               => ['nullable', 'string', 'max:150'],
            'pilar_2_description'         => ['nullable', 'string', 'max:500'],
            'pilar_2_link_text'           => ['nullable', 'string', 'max:100'],
            'pilar_3_badge'               => ['nullable', 'string', 'max:100'],
            'pilar_3_title'               => ['nullable', 'string', 'max:150'],
            'pilar_3_description'         => ['nullable', 'string', 'max:500'],
            'pilar_3_link_text'           => ['nullable', 'string', 'max:100'],
            // Academia
            'academia_presencial_title'    => ['nullable', 'string', 'max:100'],
            'academia_presencial_subtitle' => ['nullable', 'string', 'max:150'],
            'academia_virtual_title'       => ['nullable', 'string', 'max:100'],
            'academia_virtual_subtitle'    => ['nullable', 'string', 'max:150'],
            'new_hero_slide'               => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'new_hero_title'               => ['nullable', 'string', 'max:150'],
            'new_hero_order'               => ['nullable', 'integer'],
            'hero_slides'                  => ['nullable', 'array'],
        ]);

        $textFields = [
            'hero_badge_main'              => ['hero', 'text',     'Badge Superior (Principal)'],
            'hero_badge_sub'               => ['hero', 'text',     'Badge Superior (Secundario)'],
            'hero_title_small'             => ['hero', 'text',     'Título Hero (Línea Pequeña)'],
            'hero_title_big'               => ['hero', 'text',     'Título Hero (Línea Grande)'],
            'hero_quote'                   => ['hero', 'textarea', 'Cita / Subtítulo Hero'],
            'hero_cta_primary_text'        => ['hero', 'text',     'Texto Botón Principal'],
            'hero_cta_primary_url'         => ['hero', 'text',     'URL Botón Principal'],
            'hero_cta_secondary_text'      => ['hero', 'text',     'Texto Botón Secundario'],
            'hero_cta_secondary_url'       => ['hero', 'text',     'URL Botón Secundario'],
            'hero_stat_1_number'           => ['hero', 'text',     'Estadística 1 (Número)'],
            'hero_stat_1_label'            => ['hero', 'text',     'Estadística 1 (Etiqueta)'],
            'hero_stat_2_number'           => ['hero', 'text',     'Estadística 2 (Número)'],
            'hero_stat_2_label'            => ['hero', 'text',     'Estadística 2 (Etiqueta)'],
            'hero_stat_3_number'           => ['hero', 'text',     'Estadística 3 (Número)'],
            'hero_stat_3_label'            => ['hero', 'text',     'Estadística 3 (Etiqueta)'],
            'hero_ticker_badges'           => ['hero', 'textarea', 'Franja Superior de Certificaciones / Aliados'],
            'hero_marquee_items'           => ['hero', 'textarea', 'Franja Inferior Marquee en Movimiento'],
            // Modelo Pedagógico
            'pedagogy_label'               => ['pedagogy', 'text',     'Modelo Pedagógico (Label)'],
            'pedagogy_title'               => ['pedagogy', 'text',     'Modelo Pedagógico (Título)'],
            'pedagogy_description'         => ['pedagogy', 'textarea', 'Modelo Pedagógico (Descripción)'],
            'pedagogy_item_1_title'        => ['pedagogy', 'text',     'Ítem 1 (Título)'],
            'pedagogy_item_1_description'  => ['pedagogy', 'textarea', 'Ítem 1 (Descripción)'],
            'pedagogy_item_2_title'        => ['pedagogy', 'text',     'Ítem 2 (Título)'],
            'pedagogy_item_2_description'  => ['pedagogy', 'textarea', 'Ítem 2 (Descripción)'],
            'pedagogy_item_3_title'        => ['pedagogy', 'text',     'Ítem 3 (Título)'],
            'pedagogy_item_3_description'  => ['pedagogy', 'textarea', 'Ítem 3 (Descripción)'],
            // Nuestros Pilares
            'pilares_label'                => ['pilares', 'text',     'Nuestros Pilares (Label)'],
            'pilares_title'                => ['pilares', 'text',     'Nuestros Pilares (Título)'],
            'pilares_description'          => ['pilares', 'textarea', 'Nuestros Pilares (Descripción)'],
            'pilar_1_badge'                => ['pilares', 'text',     'Pilar 1 (Badge)'],
            'pilar_1_title'                => ['pilares', 'text',     'Pilar 1 (Título)'],
            'pilar_1_description'          => ['pilares', 'textarea', 'Pilar 1 (Descripción)'],
            'pilar_1_link_text'            => ['pilares', 'text',     'Pilar 1 (Texto del Link)'],
            'pilar_2_badge'                => ['pilares', 'text',     'Pilar 2 (Badge)'],
            'pilar_2_title'                => ['pilares', 'text',     'Pilar 2 (Título)'],
            'pilar_2_description'          => ['pilares', 'textarea', 'Pilar 2 (Descripción)'],
            'pilar_2_link_text'            => ['pilares', 'text',     'Pilar 2 (Texto del Link)'],
            'pilar_3_badge'                => ['pilares', 'text',     'Pilar 3 (Badge)'],
            'pilar_3_title'                => ['pilares', 'text',     'Pilar 3 (Título)'],
            'pilar_3_description'          => ['pilares', 'textarea', 'Pilar 3 (Descripción)'],
            'pilar_3_link_text'            => ['pilares', 'text',     'Pilar 3 (Texto del Link)'],
            // Academia
            'academia_presencial_title'    => ['academy', 'text', 'Academia Presencial (Título)'],
            'academia_presencial_subtitle' => ['academy', 'text', 'Academia Presencial (Subtítulo)'],
            'academia_virtual_title'       => ['academy', 'text', 'Academia Virtual (Título)'],
            'academia_virtual_subtitle'    => ['academy', 'text', 'Academia Virtual (Subtítulo)'],
        ];

        foreach ($textFields as $key => [$group, $type, $label]) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        // Subida de nueva fotografía al slider Hero
        if ($request->hasFile('new_hero_slide')) {
            $path = \App\Services\ImageService::store($request->file('new_hero_slide'), 'hero');
            MediaGallery::create([
                'module'     => 'hero',
                'title'      => $request->input('new_hero_title') ?: 'Colegio Villa María',
                'image_path' => $path,
                'order'      => (int)$request->input('new_hero_order', 1),
                'is_active'  => true,
            ]);
        }

        // Actualización de títulos, orden y visibilidad de diapositivas existentes
        if ($request->has('hero_slides') && is_array($request->input('hero_slides'))) {
            foreach ($request->input('hero_slides') as $slideId => $data) {
                $slide = MediaGallery::where('module', 'hero')->find($slideId);
                if ($slide) {
                    $slide->update([
                        'title'     => $data['title'] ?? $slide->title,
                        'order'     => isset($data['order']) ? (int)$data['order'] : $slide->order,
                        'is_active' => !empty($data['is_active']),
                    ]);
                }
            }
        }

        ActivityLog::record('updated', 'settings', 'Configuración de portada y carrusel Hero actualizada.');

        return redirect()->route('admin.settings.hero')
            ->with('success', 'Los textos y configuraciones de la portada se actualizaron correctamente.');
    }

    // --- 4. HEADER / NAVBAR ---
    public function navbar()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.navbar', compact('settings'));
    }

    public function updateNavbar(Request $request)
    {
        $request->validate([
            'navbar_topbar_location'       => ['nullable', 'string', 'max:150'],
            'navbar_topbar_location_badge' => ['nullable', 'string', 'max:150'],
            'navbar_topbar_email'          => ['nullable', 'string', 'max:150'],
            'navbar_badge_text'            => ['nullable', 'string', 'max:150'],
            'navbar_badge_url'             => ['nullable', 'string', 'max:255'],
            'navbar_cta_text'              => ['nullable', 'string', 'max:100'],
            'navbar_cta_url'               => ['nullable', 'string', 'max:255'],
            'navbar_menu_items'            => ['nullable', 'string'],
        ]);

        $fields = [
            'navbar_topbar_location'       => ['navbar', 'text', 'Ubicación 1 Topbar'],
            'navbar_topbar_location_badge' => ['navbar', 'text', 'Ubicación 2 Topbar'],
            'navbar_topbar_email'          => ['navbar', 'text', 'Correo Topbar'],
            'navbar_badge_text'            => ['navbar', 'text', 'Badge Topbar Texto'],
            'navbar_badge_url'             => ['navbar', 'text', 'Badge Topbar Enlace'],
            'navbar_cta_text'              => ['navbar', 'text', 'Botón Acción Navbar Texto'],
            'navbar_cta_url'               => ['navbar', 'text', 'Botón Acción Navbar Enlace'],
        ];

        foreach ($fields as $key => [$group, $type, $label]) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        if ($request->filled('navbar_menu_items')) {
            $json = json_decode($request->input('navbar_menu_items'), true);
            if (is_array($json)) {
                SiteSetting::set('navbar_menu_items', $json, 'navbar', 'json', 'Elementos del Menú Navbar');
            }
        }

        ActivityLog::record('updated', 'settings', 'Configuración de Header y Menú de Navegación actualizada.');

        return redirect()->route('admin.settings.navbar')->with('success', 'El Header y Menú de Navegación se actualizaron correctamente.');
    }

    // --- 5. PIE DE PÁGINA / FOOTER 100% EDITABLE ---
    public function footer()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.footer', compact('settings'));
    }

    public function updateFooter(Request $request)
    {
        $request->validate([
            'footer_tagline'          => ['nullable', 'string', 'max:250'],
            'footer_description'      => ['nullable', 'string', 'max:1000'],
            'footer_resolution'       => ['nullable', 'string', 'max:100'],
            'footer_location'         => ['nullable', 'string', 'max:150'],
            'footer_col1_title'       => ['nullable', 'string', 'max:100'],
            'footer_col1_links'       => ['nullable', 'string'],
            'footer_col2_title'       => ['nullable', 'string', 'max:100'],
            'footer_col2_links'       => ['nullable', 'string'],
            'footer_col3_title'       => ['nullable', 'string', 'max:100'],
            'footer_col3_address'     => ['nullable', 'string', 'max:250'],
            'footer_col3_phone'       => ['nullable', 'string', 'max:150'],
            'footer_col3_email'       => ['nullable', 'string', 'max:150'],
            'footer_col3_btn_text'    => ['nullable', 'string', 'max:100'],
            'footer_col3_btn_url'     => ['nullable', 'string', 'max:255'],
            'footer_col3_show_btn'    => ['nullable', 'boolean'],
            'footer_copyright_text'   => ['nullable', 'string', 'max:250'],
            'footer_credits_text'     => ['nullable', 'string', 'max:250'],
            'footer_privacy_url'      => ['nullable', 'string', 'max:255'],
            'footer_terms_url'        => ['nullable', 'string', 'max:255'],
            'facebook_url'            => ['nullable', 'string', 'max:255'],
            'facebook_active'         => ['nullable', 'boolean'],
            'instagram_url'           => ['nullable', 'string', 'max:255'],
            'instagram_active'        => ['nullable', 'boolean'],
            'tiktok_url'              => ['nullable', 'string', 'max:255'],
            'tiktok_active'           => ['nullable', 'boolean'],
            'youtube_url'             => ['nullable', 'string', 'max:255'],
            'youtube_active'          => ['nullable', 'boolean'],
            'whatsapp_url'            => ['nullable', 'string', 'max:255'],
            'whatsapp_active'         => ['nullable', 'boolean'],
        ]);

        $fields = [
            'footer_tagline'        => ['footer', 'text', 'Lema del Footer'],
            'footer_description'    => ['footer', 'textarea', 'Descripción del Footer'],
            'footer_resolution'     => ['footer', 'text', 'Resolución Directoral Footer'],
            'footer_location'       => ['footer', 'text', 'Ubicación / Ciudad Footer'],
            'footer_col1_title'     => ['footer', 'text', 'Título Columna 1 Footer'],
            'footer_col2_title'     => ['footer', 'text', 'Título Columna 2 Footer'],
            'footer_col3_title'     => ['footer', 'text', 'Título Columna 3 Footer'],
            'footer_col3_address'   => ['footer', 'text', 'Dirección en Footer'],
            'footer_col3_phone'     => ['footer', 'text', 'Teléfonos en Footer'],
            'footer_col3_email'     => ['footer', 'text', 'Correo en Footer'],
            'footer_col3_btn_text'  => ['footer', 'text', 'Botón Columna Atención Texto'],
            'footer_col3_btn_url'   => ['footer', 'text', 'Botón Columna Atención Enlace'],
            'footer_col3_show_btn'  => ['footer', 'boolean', 'Mostrar Botón Atención'],
            'footer_copyright_text' => ['footer', 'text', 'Texto de Copyright Footer'],
            'footer_credits_text'   => ['footer', 'text', 'Texto de Créditos / Desarrollo'],
            'footer_privacy_url'    => ['footer', 'text', 'URL Política de Privacidad'],
            'footer_terms_url'      => ['footer', 'text', 'URL Términos y Condiciones'],
            'facebook_url'          => ['social', 'text', 'Facebook URL'],
            'facebook_active'       => ['social', 'boolean', 'Facebook Activo'],
            'instagram_url'         => ['social', 'text', 'Instagram URL'],
            'instagram_active'      => ['social', 'boolean', 'Instagram Activo'],
            'tiktok_url'            => ['social', 'text', 'TikTok URL'],
            'tiktok_active'         => ['social', 'boolean', 'TikTok Activo'],
            'youtube_url'           => ['social', 'text', 'YouTube URL'],
            'youtube_active'        => ['social', 'boolean', 'YouTube Activo'],
            'whatsapp_url'          => ['social', 'text', 'WhatsApp Enlace Directo'],
            'whatsapp_active'       => ['social', 'boolean', 'WhatsApp Activo'],
        ];

        foreach ($fields as $key => [$group, $type, $label]) {
            if ($type === 'boolean') {
                SiteSetting::set($key, $request->boolean($key) ? '1' : '0', $group, $type, $label);
            } elseif ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        if ($request->filled('footer_col1_links')) {
            $json = json_decode($request->input('footer_col1_links'), true);
            if (is_array($json)) {
                SiteSetting::set('footer_col1_links', $json, 'footer', 'json', 'Enlaces Columna Institución');
            }
        }

        if ($request->filled('footer_col2_links')) {
            $json = json_decode($request->input('footer_col2_links'), true);
            if (is_array($json)) {
                SiteSetting::set('footer_col2_links', $json, 'footer', 'json', 'Enlaces Columna Vida Escolar');
            }
        }

        ActivityLog::record('updated', 'settings', 'Configuración de Pie de Página (Footer) actualizada.');

        return redirect()->route('admin.settings.footer')->with('success', 'El pie de página (footer) se actualizó correctamente.');
    }

    // --- 6. DATOS DE CONTACTO & REDES SOCIALES ---
    public function contact()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.contact', compact('settings'));
    }

    public function updateContact(Request $request)
    {
        $request->validate([
            'school_phone'           => ['nullable', 'string', 'max:50'],
            'school_phone_secondary' => ['nullable', 'string', 'max:50'],
            'school_email'           => ['nullable', 'email', 'max:150'],
            'admissions_email'       => ['nullable', 'email', 'max:150'],
            'school_address'         => ['nullable', 'string', 'max:255'],
            'office_hours'           => ['nullable', 'string', 'max:150'],
            'facebook_url'           => ['nullable', 'string', 'max:255'],
            'facebook_active'        => ['nullable', 'boolean'],
            'instagram_url'          => ['nullable', 'string', 'max:255'],
            'instagram_active'       => ['nullable', 'boolean'],
            'youtube_url'            => ['nullable', 'string', 'max:255'],
            'youtube_active'         => ['nullable', 'boolean'],
            'tiktok_url'             => ['nullable', 'string', 'max:255'],
            'tiktok_active'          => ['nullable', 'boolean'],
            'whatsapp_url'           => ['nullable', 'string', 'max:255'],
            'whatsapp_active'        => ['nullable', 'boolean'],
            'banner_contact'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $fields = [
            'school_phone'           => ['contact', 'text', 'Teléfono Principal'],
            'school_phone_secondary' => ['contact', 'text', 'Teléfono Secundario / WhatsApp'],
            'school_email'           => ['contact', 'text', 'Correo de Contacto'],
            'admissions_email'       => ['contact', 'text', 'Correo de Admisiones'],
            'school_address'         => ['contact', 'text', 'Dirección Principal'],
            'office_hours'           => ['contact', 'text', 'Horario de Atención'],
            'facebook_url'           => ['social', 'text', 'Facebook URL'],
            'facebook_active'        => ['social', 'boolean', 'Facebook Activo'],
            'instagram_url'          => ['social', 'text', 'Instagram URL'],
            'instagram_active'       => ['social', 'boolean', 'Instagram Activo'],
            'youtube_url'            => ['social', 'text', 'YouTube URL'],
            'youtube_active'         => ['social', 'boolean', 'YouTube Activo'],
            'tiktok_url'             => ['social', 'text', 'TikTok URL'],
            'tiktok_active'          => ['social', 'boolean', 'TikTok Activo'],
            'whatsapp_url'           => ['social', 'text', 'WhatsApp Enlace Directo'],
            'whatsapp_active'        => ['social', 'boolean', 'WhatsApp Activo'],
        ];

        foreach ($fields as $key => [$group, $type, $label]) {
            if ($type === 'boolean') {
                SiteSetting::set($key, $request->boolean($key) ? '1' : '0', $group, $type, $label);
            } elseif ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        if ($request->hasFile('banner_contact')) {
            $oldSetting = SiteSetting::where('key', 'banner_contact')->first();
            $path = \App\Services\ImageService::replace($request->file('banner_contact'), 'settings/banners', $oldSetting?->value);
            SiteSetting::set('banner_contact', $path, 'contact', 'image', 'Banner Cabecera Contacto');
        }

        ActivityLog::record('updated', 'settings', 'Configuración de canales de contacto, redes sociales y banner actualizada.');

        return redirect()->route('admin.settings.contact')->with('success', 'Los canales de contacto y el banner se actualizaron correctamente.');
    }

    // --- 7. INSTITUCIONAL (MISIÓN, VISIÓN Y VALORES) ---
    public function institutional()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.institutional', compact('settings'));
    }

    public function updateInstitutional(Request $request)
    {
        $request->validate([
            'about_banner_badge' => ['nullable', 'string', 'max:150'],
            'about_banner_title' => ['nullable', 'string', 'max:150'],
            'about_banner_desc'  => ['nullable', 'string', 'max:1000'],
            'mission_title'      => ['nullable', 'string', 'max:150'],
            'mission_text'       => ['nullable', 'string', 'max:2000'],
            'vision_title'       => ['nullable', 'string', 'max:150'],
            'vision_text'        => ['nullable', 'string', 'max:2000'],
            'values_items'       => ['nullable', 'string'],
            'about_community_badge' => ['nullable', 'string', 'max:150'],
            'about_community_title' => ['nullable', 'string', 'max:150'],
            'about_community_desc'  => ['nullable', 'string', 'max:2000'],
            'about_stat_1_number'   => ['nullable', 'string', 'max:50'],
            'about_stat_1_label'    => ['nullable', 'string', 'max:150'],
            'about_stat_2_number'   => ['nullable', 'string', 'max:50'],
            'about_stat_2_label'    => ['nullable', 'string', 'max:150'],
            'about_teachers_btn_text' => ['nullable', 'string', 'max:150'],
            'banner_about'          => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'banner_teachers'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $fields = [
            'about_banner_badge' => ['institutional', 'text', 'Badge Banner Conócenos'],
            'about_banner_title' => ['institutional', 'text', 'Título Banner Conócenos'],
            'about_banner_desc'  => ['institutional', 'textarea', 'Descripción Banner Conócenos'],
            'mission_title'      => ['institutional', 'text', 'Título Misión'],
            'mission_text'       => ['institutional', 'textarea', 'Texto Misión'],
            'vision_title'       => ['institutional', 'text', 'Título Visión'],
            'vision_text'        => ['institutional', 'textarea', 'Texto Visión'],
            'about_community_badge' => ['institutional', 'text', 'Badge Sección Comunidad'],
            'about_community_title' => ['institutional', 'text', 'Título Sección Comunidad'],
            'about_community_desc'  => ['institutional', 'textarea', 'Descripción Sección Comunidad'],
            'about_stat_1_number'   => ['institutional', 'text', 'Estadística 1 Número'],
            'about_stat_1_label'    => ['institutional', 'text', 'Estadística 1 Etiqueta'],
            'about_stat_2_number'   => ['institutional', 'text', 'Estadística 2 Número'],
            'about_stat_2_label'    => ['institutional', 'text', 'Estadística 2 Etiqueta'],
            'about_teachers_btn_text' => ['institutional', 'text', 'Texto Botón Docentes'],
        ];

        foreach ($fields as $key => [$group, $type, $label]) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        if ($request->filled('values_items')) {
            $json = json_decode($request->input('values_items'), true);
            if (is_array($json)) {
                SiteSetting::set('values_items', $json, 'institutional', 'json', 'Valores Institucionales');
            }
        }

        if ($request->hasFile('banner_about')) {
            $oldSetting = SiteSetting::where('key', 'banner_about')->first();
            $path = \App\Services\ImageService::replace($request->file('banner_about'), 'settings/banners', $oldSetting?->value);
            SiteSetting::set('banner_about', $path, 'institutional', 'image', 'Banner Cabecera Conócenos');
        }

        if ($request->hasFile('banner_teachers')) {
            $oldSetting = SiteSetting::where('key', 'banner_teachers')->first();
            $path = \App\Services\ImageService::replace($request->file('banner_teachers'), 'settings/banners', $oldSetting?->value);
            SiteSetting::set('banner_teachers', $path, 'institutional', 'image', 'Banner Cabecera Docentes');
        }

        ActivityLog::record('updated', 'settings', 'Contenido institucional (Misión, Visión, Valores y Banner) actualizado.');

        return redirect()->route('admin.settings.institutional')->with('success', 'El contenido institucional y banner se actualizaron correctamente.');
    }

    // --- 8. TESTIMONIOS DE LA COMUNIDAD ---
    public function testimonials()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.testimonials', compact('settings'));
    }

    public function updateTestimonials(Request $request)
    {
        $request->validate([
            'testimonials_badge'    => ['nullable', 'string', 'max:150'],
            'testimonials_title'    => ['nullable', 'string', 'max:150'],
            'testimonials_subtitle' => ['nullable', 'string', 'max:1000'],
            'testimonials_items'    => ['nullable', 'string'],
        ]);

        $fields = [
            'testimonials_badge'    => ['testimonials', 'text', 'Badge Sección Testimonios'],
            'testimonials_title'    => ['testimonials', 'text', 'Título Sección Testimonios'],
            'testimonials_subtitle' => ['testimonials', 'textarea', 'Subtítulo Sección Testimonios'],
        ];

        foreach ($fields as $key => [$group, $type, $label]) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        if ($request->filled('testimonials_items')) {
            $json = json_decode($request->input('testimonials_items'), true);
            if (is_array($json)) {
                SiteSetting::set('testimonials_items', $json, 'testimonials', 'json', 'Lista de Testimonios');
            }
        }

        ActivityLog::record('updated', 'settings', 'Testimonios de la comunidad educativa actualizados.');

        return redirect()->route('admin.settings.testimonials')->with('success', 'Los testimonios se actualizaron correctamente.');
    }

    // --- 9. BANNER CTA GLOBAL DE ADMISIÓN ---
    public function cta()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.cta', compact('settings'));
    }

    public function updateCta(Request $request)
    {
        $request->validate([
            'cta_admission_badge'       => ['nullable', 'string', 'max:150'],
            'cta_admission_title_small' => ['nullable', 'string', 'max:150'],
            'cta_admission_title_big'   => ['nullable', 'string', 'max:150'],
            'cta_admission_description' => ['nullable', 'string', 'max:1000'],
            'cta_admission_btn1_text'   => ['nullable', 'string', 'max:100'],
            'cta_admission_btn1_url'    => ['nullable', 'string', 'max:255'],
            'cta_admission_btn2_text'   => ['nullable', 'string', 'max:100'],
            'cta_admission_btn2_url'    => ['nullable', 'string', 'max:255'],
        ]);

        $fields = [
            'cta_admission_badge'       => ['cta', 'text', 'Badge CTA Admisión'],
            'cta_admission_title_small' => ['cta', 'text', 'Título Pequeño CTA Admisión'],
            'cta_admission_title_big'   => ['cta', 'text', 'Título Grande CTA Admisión'],
            'cta_admission_description' => ['cta', 'textarea', 'Descripción CTA Admisión'],
            'cta_admission_btn1_text'   => ['cta', 'text', 'Botón 1 Texto CTA Admisión'],
            'cta_admission_btn1_url'    => ['cta', 'text', 'Botón 1 Enlace CTA Admisión'],
            'cta_admission_btn2_text'   => ['cta', 'text', 'Botón 2 Texto CTA Admisión'],
            'cta_admission_btn2_url'    => ['cta', 'text', 'Botón 2 Enlace CTA Admisión'],
        ];

        foreach ($fields as $key => [$group, $type, $label]) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        ActivityLog::record('updated', 'settings', 'Banner CTA de admisión actualizado.');

        return redirect()->route('admin.settings.cta')->with('success', 'El Banner CTA de admisión se actualizó correctamente.');
    }

    // --- 10. PÁGINA DE ADMISIÓN (Pasos, Requisitos, FAQs) ---
    public function admissions()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.admissions', compact('settings'));
    }

    public function updateAdmissions(Request $request)
    {
        $request->validate([
            'admission_steps'        => ['nullable', 'array'],
            'admission_steps.*.number' => ['nullable', 'string', 'max:10'],
            'admission_steps.*.title'  => ['nullable', 'string', 'max:150'],
            'admission_steps.*.desc'   => ['nullable', 'string', 'max:500'],
            'admission_steps.*.color'  => ['nullable', 'string', 'max:20'],
            'admission_requirements'  => ['nullable', 'array'],
            'admission_requirements.*' => ['nullable', 'string', 'max:500'],
            'admission_faqs'          => ['nullable', 'array'],
            'admission_faqs.*.question' => ['nullable', 'string', 'max:500'],
            'admission_faqs.*.answer'   => ['nullable', 'string', 'max:2000'],
            'admission_whatsapp_phone'  => ['nullable', 'string', 'max:30'],
            'admission_section_badge'   => ['nullable', 'string', 'max:150'],
            'admission_section_title'   => ['nullable', 'string', 'max:255'],
            'admission_section_desc'    => ['nullable', 'string', 'max:1000'],
            'banner_admissions'         => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        // Process steps
        $steps = collect($request->input('admission_steps', []))
            ->filter(fn($s) => !empty($s['title']))
            ->values()
            ->toArray();
        SiteSetting::set('admission_steps', json_encode($steps), 'admissions', 'json', 'Pasos del proceso de admisión');

        // Process requirements
        $requirements = collect($request->input('admission_requirements', []))
            ->filter(fn($r) => !empty($r))
            ->values()
            ->toArray();
        SiteSetting::set('admission_requirements', json_encode($requirements), 'admissions', 'json', 'Requisitos de admisión');

        // Process FAQs
        $faqs = collect($request->input('admission_faqs', []))
            ->filter(fn($f) => !empty($f['question']))
            ->values()
            ->toArray();
        SiteSetting::set('admission_faqs', json_encode($faqs), 'admissions', 'json', 'Preguntas frecuentes de admisión');

        // Simple fields
        $simpleFields = [
            'admission_whatsapp_phone' => ['admissions', 'text', 'Teléfono WhatsApp Admisiones'],
            'admission_section_badge'  => ['admissions', 'text', 'Badge sección pasos'],
            'admission_section_title'  => ['admissions', 'text', 'Título sección pasos'],
            'admission_section_desc'   => ['admissions', 'text', 'Descripción sección pasos'],
        ];

        foreach ($simpleFields as $key => [$group, $type, $label]) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        if ($request->hasFile('banner_admissions')) {
            $oldSetting = SiteSetting::where('key', 'banner_admissions')->first();
            $path = \App\Services\ImageService::replace($request->file('banner_admissions'), 'settings/banners', $oldSetting?->value);
            SiteSetting::set('banner_admissions', $path, 'admissions', 'image', 'Banner Cabecera Admisión');
        }

        ActivityLog::record('updated', 'settings', 'Contenido y banner de la página de Admisión actualizado.');

        return redirect()->route('admin.settings.admissions')->with('success', 'La página de Admisión y su banner se actualizaron correctamente.');
    }

    // --- 11. PÁGINA DE ACADEMIA (Pilares de Preparación) ---
    public function academy()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.academy', compact('settings'));
    }

    public function updateAcademy(Request $request)
    {
        $request->validate([
            'academy_pillars'              => ['nullable', 'array'],
            'academy_pillars.*.icon'       => ['nullable', 'string', 'max:50'],
            'academy_pillars.*.icon_color' => ['nullable', 'string', 'max:20'],
            'academy_pillars.*.title'      => ['nullable', 'string', 'max:150'],
            'academy_pillars.*.desc'       => ['nullable', 'string', 'max:500'],
            'academy_section_badge'        => ['nullable', 'string', 'max:150'],
            'academy_section_title'        => ['nullable', 'string', 'max:255'],
            'academy_section_desc'         => ['nullable', 'string', 'max:1000'],
            'banner_academy'               => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ]);

        $pillars = collect($request->input('academy_pillars', []))
            ->filter(fn($p) => !empty($p['title']))
            ->values()
            ->toArray();
        SiteSetting::set('academy_pillars', json_encode($pillars), 'academy', 'json', 'Pilares de preparación Academia');

        $simpleFields = [
            'academy_section_badge' => ['academy', 'text', 'Badge sección pilares'],
            'academy_section_title' => ['academy', 'text', 'Título sección pilares'],
            'academy_section_desc'  => ['academy', 'text', 'Descripción sección pilares'],
        ];

        foreach ($simpleFields as $key => [$group, $type, $label]) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        if ($request->hasFile('banner_academy')) {
            $oldSetting = SiteSetting::where('key', 'banner_academy')->first();
            $path = \App\Services\ImageService::replace($request->file('banner_academy'), 'settings/banners', $oldSetting?->value);
            SiteSetting::set('banner_academy', $path, 'academy', 'image', 'Banner Cabecera Academia');
        }

        ActivityLog::record('updated', 'settings', 'Contenido y banner de la página de Academia actualizado.');

        return redirect()->route('admin.settings.academy')->with('success', 'La página de Academia y su banner se actualizaron correctamente.');
    }

    /**
     * Eliminar fotografía individual del carrusel Hero
     */
    public function destroyHeroSlide(MediaGallery $mediaGallery)
    {
        if ($mediaGallery->module === 'hero') {
            \App\Services\ImageService::delete($mediaGallery->image_path);
            $mediaGallery->delete();
            ActivityLog::record('deleted', 'settings', "Diapositiva '{$mediaGallery->title}' eliminada del Hero Slider.");
            return redirect()->route('admin.settings.hero')->with('success', 'Fotografía eliminada del carrusel de portada.');
        }
        return redirect()->route('admin.settings.hero')->with('error', 'No se pudo eliminar la fotografía.');
    }

    /**
     * Gestión centralizada de banners de todas las subpáginas
     */
    public function banners()
    {
        $settings = SiteSetting::all()->keyBy('key');
        $subpages = [
            'about'        => ['label' => 'Pág. Conócenos / Historia',          'setting' => 'banner_about',        'badge' => 'about_banner_badge',        'title' => 'about_banner_title',        'desc' => 'about_banner_desc',        'fallback' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1920&q=80', 'route' => route('about')],
            'admissions'   => ['label' => 'Pág. Admisiones 2026',              'setting' => 'banner_admissions',   'badge' => 'admissions_banner_badge',   'title' => 'admissions_banner_title',   'desc' => 'admissions_banner_desc',   'fallback' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1920&q=80', 'route' => route('admissions')],
            'academy'      => ['label' => 'Pág. Academia Villa María',          'setting' => 'banner_academy',      'badge' => 'academy_banner_badge',      'title' => 'academy_banner_title',      'desc' => 'academy_banner_desc',      'fallback' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1920&q=80', 'route' => route('academy')],
            'campuses'     => ['label' => 'Pág. Nuestras Sedes',                'setting' => 'banner_campuses',     'badge' => 'campuses_banner_badge',     'title' => 'campuses_banner_title',     'desc' => 'campuses_banner_desc',     'fallback' => 'https://images.unsplash.com/photo-1541829070764-84a7d30dd3f3?auto=format&fit=crop&w=1920&q=80', 'route' => route('campuses')],
            'contact'      => ['label' => 'Pág. Contacto y Redes',              'setting' => 'banner_contact',      'badge' => 'contact_banner_badge',      'title' => 'contact_banner_title',      'desc' => 'contact_banner_desc',      'fallback' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80', 'route' => route('contact')],
            'levels'       => ['label' => 'Pág. Niveles Educativos (General)',  'setting' => 'banner_levels',       'badge' => 'levels_banner_badge',       'title' => 'levels_banner_title',       'desc' => 'levels_banner_desc',       'fallback' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1920&q=80', 'route' => route('levels')],
            'stimulation'  => ['label' => 'Nivel: Estimulación Temprana',       'setting' => 'banner_stimulation',  'badge' => 'stimulation_banner_badge',  'title' => 'stimulation_banner_title',  'desc' => 'stimulation_banner_desc',  'fallback' => 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=1920&q=80', 'route' => route('levels.stimulation')],
            'inicial'      => ['label' => 'Nivel: Inicial (3 a 5 Años)',        'setting' => 'banner_inicial',      'badge' => 'inicial_banner_badge',      'title' => 'inicial_banner_title',      'desc' => 'inicial_banner_desc',      'fallback' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1920&q=80', 'route' => route('levels.inicial')],
            'primaria'     => ['label' => 'Nivel: Primaria (6 a 11 Años)',      'setting' => 'banner_primaria',     'badge' => 'primaria_banner_badge',     'title' => 'primaria_banner_title',     'desc' => 'primaria_banner_desc',     'fallback' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1920&q=80', 'route' => route('levels.primaria')],
            'secundaria'   => ['label' => 'Nivel: Secundaria (12 a 17 Años)',   'setting' => 'banner_secundaria',   'badge' => 'secundaria_banner_badge',   'title' => 'secundaria_banner_title',   'desc' => 'secundaria_banner_desc',   'fallback' => 'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=1920&q=80', 'route' => route('levels.secundaria')],
            'teachers'     => ['label' => 'Pág. Directiva y Plana Docente',     'setting' => 'banner_teachers',     'badge' => 'teachers_banner_badge',     'title' => 'teachers_banner_title',     'desc' => 'teachers_banner_desc',     'fallback' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=1920&q=80', 'route' => route('teachers')],
            'workshops'    => ['label' => 'Pág. Talleres y Deportes',           'setting' => 'banner_workshops',    'badge' => 'workshops_banner_badge',    'title' => 'workshops_banner_title',    'desc' => 'workshops_banner_desc',    'fallback' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1920&q=80', 'route' => route('workshops')],
            'news'         => ['label' => 'Pág. Noticias y Comunicados',        'setting' => 'banner_news',         'badge' => 'news_banner_badge',         'title' => 'news_banner_title',         'desc' => 'news_banner_desc',         'fallback' => 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1920&q=80', 'route' => route('news.index')],
            'events'       => ['label' => 'Pág. Eventos y Calendario',          'setting' => 'banner_events',       'badge' => 'events_banner_badge',       'title' => 'events_banner_title',       'desc' => 'events_banner_desc',       'fallback' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1920&q=80', 'route' => route('events')],
            'facilities'   => ['label' => 'Pág. Nuestra Infraestructura',       'setting' => 'banner_facilities',   'badge' => 'facilities_banner_badge',   'title' => 'facilities_banner_title',   'desc' => 'facilities_banner_desc',   'fallback' => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1920&q=80', 'route' => route('facilities')],
            'gallery'      => ['label' => 'Pág. Galería Multimedia',            'setting' => 'banner_gallery',      'badge' => 'gallery_banner_badge',      'title' => 'gallery_banner_title',      'desc' => 'gallery_banner_desc',      'fallback' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1920&q=80', 'route' => route('gallery')],
        ];

        return view('admin.settings.banners', compact('settings', 'subpages'));
    }

    public function updateBanners(Request $request)
    {
        $subpages = [
            'banner_about', 'banner_admissions', 'banner_academy', 'banner_campuses',
            'banner_contact', 'banner_levels', 'banner_stimulation', 'banner_inicial',
            'banner_primaria', 'banner_secundaria', 'banner_teachers', 'banner_workshops',
            'banner_news', 'banner_events', 'banner_facilities', 'banner_gallery',
        ];

        $rules = [];
        foreach ($subpages as $key) {
            $rules[$key] = ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'];
            $prefix = str_replace('banner_', '', $key);
            $rules["{$prefix}_banner_badge"] = ['nullable', 'string', 'max:150'];
            $rules["{$prefix}_banner_title"] = ['nullable', 'string', 'max:200'];
            $rules["{$prefix}_banner_desc"]  = ['nullable', 'string', 'max:1000'];
        }
        $request->validate($rules);

        foreach ($subpages as $key) {
            $prefix = str_replace('banner_', '', $key);

            if ($request->has("{$prefix}_banner_badge")) {
                SiteSetting::set("{$prefix}_banner_badge", $request->input("{$prefix}_banner_badge"), 'banners', 'text', "Badge Banner {$prefix}");
            }
            if ($request->has("{$prefix}_banner_title")) {
                SiteSetting::set("{$prefix}_banner_title", $request->input("{$prefix}_banner_title"), 'banners', 'text', "Título Banner {$prefix}");
            }
            if ($request->has("{$prefix}_banner_desc")) {
                SiteSetting::set("{$prefix}_banner_desc", $request->input("{$prefix}_banner_desc"), 'banners', 'textarea', "Descripción Banner {$prefix}");
            }

            if ($request->hasFile($key)) {
                $old = SiteSetting::where('key', $key)->first();
                $path = \App\Services\ImageService::replace($request->file($key), 'settings/banners', $old?->value);
                SiteSetting::set($key, $path, 'banners', 'image', "Banner {$prefix}");
            }
        }

        ActivityLog::record('updated', 'settings', 'Banners de cabecera de subpáginas actualizados.');

        return redirect()->route('admin.settings.banners')->with('success', 'Todos los banners y textos de cabecera se actualizaron correctamente.');
    }
}