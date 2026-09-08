<?php

use App\Http\Controllers\HomeController; // <- Importante agregarlo
use App\Http\Controllers\Admin\AcademyCourseController;
use App\Http\Controllers\Admin\AdmissionController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CampusController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationLevelController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HistoryTimelineController;
use App\Http\Controllers\Admin\MediaGalleryController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WorkshopController;
use App\Http\Middleware\PreventBackHistoryCache;
use Illuminate\Support\Facades\Route;

// --- RUTAS PÚBLICAS DEL SITIO WEB MULTIPÁGINA ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/conocenos', [HomeController::class, 'about'])->name('about');
Route::get('/institucion', [HomeController::class, 'about'])->name('institution'); // Alias
Route::get('/docentes', [HomeController::class, 'teachers'])->name('teachers');
Route::get('/niveles', [HomeController::class, 'levels'])->name('levels');
Route::get('/academico', [HomeController::class, 'levels'])->name('academic'); // Alias
Route::get('/estimulacion', [HomeController::class, 'stimulation'])->name('levels.stimulation');
Route::get('/niveles/estimulacion', [HomeController::class, 'stimulation'])->name('levels.stimulation.alias');
Route::get('/inicial', [HomeController::class, 'inicial'])->name('levels.inicial');
Route::get('/niveles/inicial', [HomeController::class, 'inicial'])->name('levels.inicial.alias');
Route::get('/primaria', [HomeController::class, 'primaria'])->name('levels.primaria');
Route::get('/niveles/primaria', [HomeController::class, 'primaria'])->name('levels.primaria.alias');
Route::get('/secundaria', [HomeController::class, 'secundaria'])->name('levels.secundaria');
Route::get('/niveles/secundaria', [HomeController::class, 'secundaria'])->name('levels.secundaria.alias');
Route::get('/talleres', [HomeController::class, 'workshops'])->name('workshops');
Route::get('/infraestructura', [HomeController::class, 'facilities'])->name('facilities');
Route::get('/eventos', [HomeController::class, 'events'])->name('events');
Route::get('/noticias', [HomeController::class, 'newsIndex'])->name('news.index');
Route::get('/noticias/{slug}', [HomeController::class, 'newsShow'])->name('news.show');
Route::get('/sedes', [HomeController::class, 'campuses'])->name('campuses');
Route::get('/galeria', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/galerias', [HomeController::class, 'gallery'])->name('gallery.alias');
Route::get('/academia', [HomeController::class, 'academy'])->name('academy');
Route::get('/admision', [HomeController::class, 'admissions'])->name('admissions');
Route::get('/admisiones', [HomeController::class, 'admissions'])->name('admissions.alias'); // Alias
Route::post('/admision', [HomeController::class, 'storeAdmission'])->middleware('throttle:5,1')->name('admissions.store');
Route::post('/admisiones', [HomeController::class, 'storeAdmission'])->middleware('throttle:5,1')->name('admissions.store.alias');
Route::get('/contacto', [HomeController::class, 'contact'])->name('contact');
Route::post('/contacto', [HomeController::class, 'storeContact'])->middleware('throttle:5,1')->name('contact.store');


// --- RUTAS DEL PANEL ADMINISTRATIVO (/admin) ---
Route::prefix('admin')->name('admin.')->group(function () {
    // Autenticación (Solo Invitados)
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    });

    // Panel Protegido (Requiere Autenticación + cualquier rol administrativo válido)
    Route::middleware(['auth', 'has-admin-role', PreventBackHistoryCache::class])->group(function () {
        // Dashboard & Logout
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // 1. MÓDULOS EXCLUSIVOS: SUPER ADMINISTRADOR (Configuración y Gestión de Usuarios)
        Route::middleware('role:super-admin')->group(function () {
            // Identidad y Configuración Institucional
            Route::get('settings/identity', [SiteSettingController::class, 'identity'])->name('settings.identity');
            Route::put('settings/identity', [SiteSettingController::class, 'updateIdentity'])->name('settings.identity.update');

            // Header & Menú de Navegación
            Route::get('settings/navbar', [SiteSettingController::class, 'navbar'])->name('settings.navbar');
            Route::put('settings/navbar', [SiteSettingController::class, 'updateNavbar'])->name('settings.navbar.update');

            // Hero de Inicio & Franjas Dinámicas
            Route::get('settings/hero', [SiteSettingController::class, 'hero'])->name('settings.hero');
            Route::put('settings/hero', [SiteSettingController::class, 'updateHero'])->name('settings.hero.update');

            // Bienvenida Personal (Directora)
            Route::get('settings/welcome', [SiteSettingController::class, 'welcome'])->name('settings.welcome');
            Route::put('settings/welcome', [SiteSettingController::class, 'updateWelcome'])->name('settings.welcome.update');

            // Misión, Visión y Valores (Página Conócenos)
            Route::get('settings/institutional', [SiteSettingController::class, 'institutional'])->name('settings.institutional');
            Route::put('settings/institutional', [SiteSettingController::class, 'updateInstitutional'])->name('settings.institutional.update');

            // Testimonios de la Comunidad
            Route::get('settings/testimonials', [SiteSettingController::class, 'testimonials'])->name('settings.testimonials');
            Route::put('settings/testimonials', [SiteSettingController::class, 'updateTestimonials'])->name('settings.testimonials.update');

            // Banner CTA Global de Admisión
            Route::get('settings/cta', [SiteSettingController::class, 'cta'])->name('settings.cta');
            Route::put('settings/cta', [SiteSettingController::class, 'updateCta'])->name('settings.cta.update');

            // Página de Admisión (Pasos, Requisitos, FAQs)
            Route::get('settings/admissions', [SiteSettingController::class, 'admissions'])->name('settings.admissions');
            Route::put('settings/admissions', [SiteSettingController::class, 'updateAdmissions'])->name('settings.admissions.update');

            // Página de Academia (Pilares de Preparación)
            Route::get('settings/academy', [SiteSettingController::class, 'academy'])->name('settings.academy');
            Route::put('settings/academy', [SiteSettingController::class, 'updateAcademy'])->name('settings.academy.update');

            // Banners de Subpáginas (100% Administrables)
            Route::get('settings/banners', [SiteSettingController::class, 'banners'])->name('settings.banners');
            Route::put('settings/banners', [SiteSettingController::class, 'updateBanners'])->name('settings.banners.update');

            // Eliminación de slide del Hero
            Route::delete('settings/hero/slide/{mediaGallery}', [SiteSettingController::class, 'destroyHeroSlide'])->name('settings.hero.slide.destroy');

            // Contacto & Redes Sociales
            Route::get('settings/contact', [SiteSettingController::class, 'contact'])->name('settings.contact');
            Route::put('settings/contact', [SiteSettingController::class, 'updateContact'])->name('settings.contact.update');

            // Pie de Página / Footer 100% Editable
            Route::get('settings/footer', [SiteSettingController::class, 'footer'])->name('settings.footer');
            Route::put('settings/footer', [SiteSettingController::class, 'updateFooter'])->name('settings.footer.update');

            // Gestión de Usuarios & Roles
            Route::resource('users', UserController::class)->except(['show']);
        });

        // 2. MÓDULOS EDITORIALES / CONTENIDO (Content Editor & Super Admin)
        Route::middleware('role:content-editor,super-admin')->group(function () {
            Route::resource('teachers', TeacherController::class)->except(['show']);
            Route::resource('history', HistoryTimelineController::class)->except(['show']);
            
            // Infraestructura y Galería de Fotos
            Route::resource('facilities', FacilityController::class)->except(['show']);
            Route::delete('facilities/images/{facilityImage}', [FacilityController::class, 'destroyImage'])->name('facilities.images.destroy');

            Route::resource('events', EventController::class)->except(['show']);
            Route::resource('news', NewsController::class)->except(['show']);

            // Sedes / Campuses y Galería de Fotos
            Route::resource('campuses', CampusController::class)->except(['show']);
            Route::delete('campuses/images/{campusImage}', [CampusController::class, 'destroyImage'])->name('campuses.images.destroy');

            Route::resource('media-galleries', MediaGalleryController::class)->except(['show']);
        });

        // 3. MÓDULOS ACADÉMICOS Y ADMISIÓN (Academic Coordinator & Super Admin)
        Route::middleware('role:academic-coordinator,super-admin')->group(function () {
            Route::resource('education-levels', EducationLevelController::class)->except(['show']);
            Route::resource('workshops', WorkshopController::class)->except(['show']);
            Route::resource('academy', AcademyCourseController::class)->except(['show']);

            // Solicitudes de Admisión
            Route::get('admissions', [AdmissionController::class, 'index'])->name('admissions.index');
            Route::get('admissions/{admission}', [AdmissionController::class, 'show'])->name('admissions.show');
            Route::patch('admissions/{admission}/status', [AdmissionController::class, 'updateStatus'])->name('admissions.status.update');
            Route::delete('admissions/{admission}', [AdmissionController::class, 'destroy'])->name('admissions.destroy');
        });

        // 4. ATENCIÓN AL CLIENTE / MENSAJES (Super Admin, Academic Coordinator, Content Editor)
        Route::middleware('role:academic-coordinator,content-editor,super-admin')->group(function () {
            Route::get('contact-messages', [ContactMessageController::class, 'index'])->name('contact-messages.index');
            Route::get('contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])->name('contact-messages.show');
            Route::patch('contact-messages/{contactMessage}/toggle-read', [ContactMessageController::class, 'toggleRead'])->name('contact-messages.toggle-read');
            Route::delete('contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
        });
    });
});