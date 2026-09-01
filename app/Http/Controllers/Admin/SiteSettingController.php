<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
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
            'logo_navbar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'logo_footer' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:png,ico,svg,jpg,jpeg', 'max:1024'],
            'hero_main_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'login_background' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'login_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:2048'],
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
                if ($oldSetting && $oldSetting->value && !str_starts_with($oldSetting->value, 'http')) {
                    Storage::disk('public')->delete($oldSetting->value);
                }

                $path = $request->file($key)->store($folder, 'public');
                SiteSetting::set($key, $path, $group, $type, $label);
            }
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'module' => 'settings',
            'description' => 'Configuración de identidad y marca institucional actualizada.',
            'ip_address' => $request->ip(),
        ]);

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
            'welcome_section_label'   => ['nullable', 'string', 'max:100'],
            'welcome_person_name'     => ['nullable', 'string', 'max:200'],
            'welcome_person_role'     => ['nullable', 'string', 'max:200'],
            'welcome_person_message'  => ['nullable', 'string', 'max:2000'],
            'welcome_person_photo'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $textFields = [
            'welcome_section_label'  => ['welcome', 'text',     'Label de Sección (Bienvenida)'],
            'welcome_person_name'    => ['welcome', 'text',     'Nombre de la Directora'],
            'welcome_person_role'    => ['welcome', 'text',     'Cargo de la Directora'],
            'welcome_person_message' => ['welcome', 'textarea', 'Mensaje de Bienvenida'],
        ];

        foreach ($textFields as $key => [$group, $type, $label]) {
            if ($request->has($key)) {
                SiteSetting::set($key, $request->input($key), $group, $type, $label);
            }
        }

        // Foto de la persona — borra la anterior del storage
        if ($request->hasFile('welcome_person_photo')) {
            $oldSetting = SiteSetting::where('key', 'welcome_person_photo')->first();
            if ($oldSetting && $oldSetting->value && !str_starts_with($oldSetting->value, 'http')) {
                Storage::disk('public')->delete($oldSetting->value);
            }
            $path = $request->file('welcome_person_photo')->store('settings/welcome', 'public');
            SiteSetting::set('welcome_person_photo', $path, 'welcome', 'image', 'Foto de la Directora');
        }

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'updated',
            'module'      => 'settings',
            'description' => 'Configuración de Bienvenida Personal actualizada.',
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('admin.settings.welcome')
            ->with('success', 'La sección de Bienvenida Personal se actualizó correctamente.');
    }

    public function hero()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.hero', compact('settings'));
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
            'hero_cta_secondary_text'     => ['nullable', 'string', 'max:100'],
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
        ]);

        $textFields = [
            'hero_badge_main'              => ['hero', 'text',     'Badge Superior (Principal)'],
            'hero_badge_sub'               => ['hero', 'text',     'Badge Superior (Secundario)'],
            'hero_title_small'             => ['hero', 'text',     'Título Hero (Línea Pequeña)'],
            'hero_title_big'               => ['hero', 'text',     'Título Hero (Línea Grande)'],
            'hero_quote'                   => ['hero', 'textarea', 'Cita / Subtítulo Hero'],
            'hero_cta_primary_text'        => ['hero', 'text',     'Texto Botón Principal'],
            'hero_cta_secondary_text'      => ['hero', 'text',     'Texto Botón Secundario'],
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

        ActivityLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'updated',
            'module'      => 'settings',
            'description' => 'Configuración de textos del inicio (Hero, Modelo Pedagógico, Pilares y Academia) actualizada.',
            'ip_address'  => $request->ip(),
        ]);

        return redirect()->route('admin.settings.hero')
            ->with('success', 'Los textos y configuraciones de la portada se actualizaron correctamente.');
    }
}