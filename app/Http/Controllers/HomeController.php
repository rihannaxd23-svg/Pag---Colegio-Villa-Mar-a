<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\EducationLevel;
use App\Models\Teacher;
use App\Models\News;
use App\Models\Campus;
use App\Models\HistoryTimeline;
use App\Models\Admission;
use App\Models\ContactMessage;
use App\Models\Facility;
use App\Models\Event;
use App\Models\Workshop;
use App\Models\AcademyCourse;
use App\Models\MediaGallery;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * 1. INICIO — Portada de alto impacto con todas las secciones clave
     */
    public function index()
    {
        $settings = SiteSetting::getAllCached();
        $levels = EducationLevel::active()->get();
        $history = HistoryTimeline::orderBy('order')->take(4)->get();
        $workshops = Workshop::where('is_active', true)->orderBy('order')->take(6)->get();
        $facilities = Facility::where('is_active', true)->with('images')->orderBy('order')->take(6)->get();
        $events = Event::where('is_active', true)->where('event_date', '>=', now()->startOfDay())->orderBy('event_date')->take(3)->get();
        $featuredNews = News::where('is_active', true)->latest('published_at')->take(3)->get();
        $campuses = Campus::where('is_active', true)->with('images')->get();
        $academyCourses = AcademyCourse::where('is_active', true)->take(3)->get();

        // Imágenes dinámicas administrables desde Galería (MediaGallery)
        $heroImage = MediaGallery::where('module', 'hero')->where('is_active', true)->orderBy('order')->first();
        $pedagogyImages = MediaGallery::where('module', 'pedagogia')->where('is_active', true)->orderBy('order')->take(2)->get();
        $vidaVillaMaria = MediaGallery::where('module', 'vida-villamaria')->where('is_active', true)->orderBy('order')->get();

        // Bienvenida Personal — datos de la directora (SiteSetting)
        $welcomeLabel   = SiteSetting::get('welcome_section_label',  '02 / NUESTRA COMUNIDAD');
        $welcomeName    = SiteSetting::get('welcome_person_name',    'Hna. María Elena García Torres');
        $welcomeRole    = SiteSetting::get('welcome_person_role',    'Directora General');
        $welcomeMessage = SiteSetting::get('welcome_person_message', 'Bienvenidos a nuestra comunidad educativa. En el Colegio Villa María creemos en una educación integral donde la fe, los valores y la excelencia académica forman a las personas del mañana. Es un honor acompañar a cada familia en este camino de crecimiento y esperanza.');
        $welcomePhotoRaw = SiteSetting::get('welcome_person_photo');
        $welcomePhoto   = $welcomePhotoRaw
            ? (str_starts_with($welcomePhotoRaw, 'http') ? $welcomePhotoRaw : asset('storage/' . $welcomePhotoRaw))
            : 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80';

        // Hero de Inicio — Textos, Estadísticas y Franjas Editables (SiteSetting)
        $heroBadgeMain        = SiteSetting::get('hero_badge_main', 'Admisión 2026 Abierta');
        $heroBadgeSub         = SiteSetting::get('hero_badge_sub', 'Estimulación, Inicial, Primaria y Secundaria');
        $heroTitleSmall       = SiteSetting::get('hero_title_small', 'COLEGIO');
        $heroTitleBig         = SiteSetting::get('hero_title_big', 'VILLA MARÍA');
        $heroQuote            = SiteSetting::get('hero_quote', '“Formando estudiantes para construir el futuro con excelencia académica, valores éticos y visión global en Paramonga.”');
        $heroCtaPrimaryText   = SiteSetting::get('hero_cta_primary_text', 'Admisión 2026');
        $heroCtaSecondaryText = SiteSetting::get('hero_cta_secondary_text', 'Conócenos');

        $heroStat1Number = SiteSetting::get('hero_stat_1_number', '+50');
        $heroStat1Label  = SiteSetting::get('hero_stat_1_label', 'Años de Historia');
        $heroStat2Number = SiteSetting::get('hero_stat_2_number', '100%');
        $heroStat2Label  = SiteSetting::get('hero_stat_2_label', 'Ingreso Superior');
        $heroStat3Number = SiteSetting::get('hero_stat_3_number', '2');
        $heroStat3Label  = SiteSetting::get('hero_stat_3_label', 'Sedes Educativas');

        // Franja 1: Certificaciones / Aliados
        $defaultTickerRaw = "★ Bachillerato de Excelencia\n🇬🇧 Inglés Intensivo Cambridge\n🔬 Innovación STEAM & Robótica\n🏛️ Convenios Universitarios\n⚽ Sede Campestre & Deportes";
        $tickerBadgesRaw  = SiteSetting::get('hero_ticker_badges', $defaultTickerRaw);
        $heroTickerBadges = array_values(array_filter(array_map('trim', preg_split('/[\r\n;]+/', $tickerBadgesRaw ?? ''))));
        if (empty($heroTickerBadges)) {
            $heroTickerBadges = array_values(array_filter(array_map('trim', preg_split('/[\r\n;]+/', $defaultTickerRaw))));
        }

        // Franja 2: Marquee Institucional Continuo
        $defaultMarqueeRaw = "🔴 Admisiones 2026 Abiertas\n⭐ Sede Principal Paramonga\n🌟 100% Ingreso Universitario\n🔴 Sede Campestre & Deportes\n📚 Formación Bilingüe & STEAM\n🌟 +50 Años de Excelencia Pedagógica\n🔴 Valores Éticos y Cristianos";
        $marqueeItemsRaw  = SiteSetting::get('hero_marquee_items', $defaultMarqueeRaw);
        $heroMarqueeItems = array_values(array_filter(array_map('trim', preg_split('/[\r\n;]+/', $marqueeItemsRaw ?? ''))));
        if (empty($heroMarqueeItems)) {
            $heroMarqueeItems = array_values(array_filter(array_map('trim', preg_split('/[\r\n;]+/', $defaultMarqueeRaw))));
        }

        // 1. Sección Modelo Pedagógico
        $pedagogyLabel       = SiteSetting::get('pedagogy_label', '03 / Modelo Pedagógico');
        $pedagogyTitle       = SiteSetting::get('pedagogy_title', 'Educación Centrada en la Persona');
        $pedagogyDescription = SiteSetting::get('pedagogy_description', 'En el Colegio Villa María integramos metodologías activas donde el estudiante es protagonista de su aprendizaje, fomentando el pensamiento crítico, la investigación, el arte y el deporte.');
        $pedagogyItem1Title  = SiteSetting::get('pedagogy_item_1_title', 'Programa Bilingüe Inglés Intensivo');
        $pedagogyItem1Desc   = SiteSetting::get('pedagogy_item_1_description', 'Preparación continua y progresiva para certificaciones internacionales.');
        $pedagogyItem2Title  = SiteSetting::get('pedagogy_item_2_title', 'Acompañamiento Psicopedagógico');
        $pedagogyItem2Desc   = SiteSetting::get('pedagogy_item_2_description', 'Tutoría y seguimiento constante para el bienestar socioemocional del alumno.');
        $pedagogyItem3Title  = SiteSetting::get('pedagogy_item_3_title', 'Deportes & Expresión Artística');
        $pedagogyItem3Desc   = SiteSetting::get('pedagogy_item_3_description', 'Formación integral del cuerpo y el espíritu en amplios espacios dedicados.');

        // 2. Sección Nuestros Pilares
        $pilaresLabel        = SiteSetting::get('pilares_label', '03.1 / Fundamentos');
        $pilaresTitle        = SiteSetting::get('pilares_title', 'Nuestros Pilares Formativos');
        $pilaresDescription  = SiteSetting::get('pilares_description', 'Un modelo educativo integral diseñado para despertar el potencial innato de cada estudiante mediante el rigor y el afecto pedagógico.');
        
        $pilar1Badge         = SiteSetting::get('pilar_1_badge', 'Académico');
        $pilar1Title         = SiteSetting::get('pilar_1_title', 'Excelencia Académica');
        $pilar1Description   = SiteSetting::get('pilar_1_description', 'Currículo riguroso y actualizado con estándares internacionales que prepara para los más altos desafíos universitarios y profesionales.');
        $pilar1Link          = SiteSetting::get('pilar_1_link_text', 'Programa Continuo');

        $pilar2Badge         = SiteSetting::get('pilar_2_badge', 'Humano');
        $pilar2Title         = SiteSetting::get('pilar_2_title', 'Formación en Valores');
        $pilar2Description   = SiteSetting::get('pilar_2_description', 'Desarrollo del sentido de empatía, responsabilidad social, ética y principios humanos cristianos en cada una de nuestras actividades cotidianas.');
        $pilar2Link          = SiteSetting::get('pilar_2_link_text', 'Liderazgo Ético');

        $pilar3Badge         = SiteSetting::get('pilar_3_badge', 'Futuro');
        $pilar3Title         = SiteSetting::get('pilar_3_title', 'Tecnología & STEAM');
        $pilar3Description   = SiteSetting::get('pilar_3_description', 'Laboratorios equipados con robótica educativa, ciencias aplicadas y competencias digitales desde los primeros grados de formación escolar.');
        $pilar3Link          = SiteSetting::get('pilar_3_link_text', 'Innovación Activa');

        // 3. Sección Academia (Tarjetas Presencial / Virtual)
        $academiaPresencialTitle    = SiteSetting::get('academia_presencial_title', 'Presencial');
        $academiaPresencialSubtitle = SiteSetting::get('academia_presencial_subtitle', 'En nuestras sedes');
        $academiaVirtualTitle       = SiteSetting::get('academia_virtual_title', 'Virtual');
        $academiaVirtualSubtitle    = SiteSetting::get('academia_virtual_subtitle', 'Plataforma en vivo');

        return view('welcome', compact(
            'settings',
            'levels',
            'history',
            'workshops',
            'facilities',
            'events',
            'featuredNews',
            'campuses',
            'academyCourses',
            'heroImage',
            'pedagogyImages',
            'vidaVillaMaria',
            'welcomeLabel',
            'welcomeName',
            'welcomeRole',
            'welcomeMessage',
            'welcomePhoto',
            'heroBadgeMain',
            'heroBadgeSub',
            'heroTitleSmall',
            'heroTitleBig',
            'heroQuote',
            'heroCtaPrimaryText',
            'heroCtaSecondaryText',
            'heroStat1Number',
            'heroStat1Label',
            'heroStat2Number',
            'heroStat2Label',
            'heroStat3Number',
            'heroStat3Label',
            'heroTickerBadges',
            'heroMarqueeItems',
            'pedagogyLabel',
            'pedagogyTitle',
            'pedagogyDescription',
            'pedagogyItem1Title',
            'pedagogyItem1Desc',
            'pedagogyItem2Title',
            'pedagogyItem2Desc',
            'pedagogyItem3Title',
            'pedagogyItem3Desc',
            'pilaresLabel',
            'pilaresTitle',
            'pilaresDescription',
            'pilar1Badge',
            'pilar1Title',
            'pilar1Description',
            'pilar1Link',
            'pilar2Badge',
            'pilar2Title',
            'pilar2Description',
            'pilar2Link',
            'pilar3Badge',
            'pilar3Title',
            'pilar3Description',
            'pilar3Link',
            'academiaPresencialTitle',
            'academiaPresencialSubtitle',
            'academiaVirtualTitle',
            'academiaVirtualSubtitle'
        ));
    }

    /**
     * 2. CONÓCENOS — Historia, Línea de Tiempo, Misión, Visión, Valores y Comunidad
     */
    public function about()
    {
        $settings = SiteSetting::getAllCached();
        $history = HistoryTimeline::orderBy('order')->get();
        $campuses = Campus::where('is_active', true)->get();

        // Imágenes dinámicas de la sección Comunidad administrables desde Galería
        $bannerImage = MediaGallery::where('module', 'conocenos')->where('is_active', true)->orderBy('order')->first();
        $communityImages = MediaGallery::where('module', 'comunidad')->where('is_active', true)->orderBy('order')->take(2)->get();

        return view('public.about', compact('settings', 'history', 'campuses', 'communityImages', 'bannerImage'));
    }

    /**
     * 3. DIRECTIVA Y DOCENTES — Separados por niveles con filtros interactivos
     */
    public function teachers(Request $request)
    {
        $settings = SiteSetting::getAllCached();
        $type = $request->get('type', 'all');

        $query = Teacher::where('is_active', true)->orderBy('order');
        if ($type !== 'all' && in_array($type, ['directiva', 'estimulacion', 'inicial', 'primaria', 'secundaria', 'especialidad'])) {
            $query->where('type', $type);
        }

        $teachers = $query->get();
        $bannerImage = MediaGallery::where('module', 'docentes')->where('is_active', true)->orderBy('order')->first();
        $counts = [
            'all'          => Teacher::where('is_active', true)->count(),
            'directiva'    => Teacher::where('is_active', true)->where('type', 'directiva')->count(),
            'estimulacion' => Teacher::where('is_active', true)->where('type', 'estimulacion')->count(),
            'inicial'      => Teacher::where('is_active', true)->where('type', 'inicial')->count(),
            'primaria'     => Teacher::where('is_active', true)->where('type', 'primaria')->count(),
            'secundaria'   => Teacher::where('is_active', true)->where('type', 'secundaria')->count(),
            'especialidad' => Teacher::where('is_active', true)->where('type', 'especialidad')->count(),
        ];

        return view('public.teachers', compact('settings', 'teachers', 'counts', 'type', 'bannerImage'));
    }

    /**
     * 4. NIVELES EDUCATIVOS — Estimulación, Inicial, Primaria y Secundaria
     */
    public function levels()
    {
        $settings = SiteSetting::getAllCached();
        $bannerImage = MediaGallery::where('module', 'niveles')->where('is_active', true)->orderBy('order')->first();
        $levels = EducationLevel::active()->get();

        return view('public.levels', compact('settings', 'levels', 'bannerImage'));
    }

    /**
     * 4.1 NIVEL ESTIMULACIÓN TEMPRANA — Propuesta pedagógica y sensorial
     */
    public function stimulation()
    {
        $settings = SiteSetting::getAllCached();
        $level = EducationLevel::where('slug', 'estimulacion')->first();
        $bannerImage = MediaGallery::where('module', 'estimulacion')->where('is_active', true)->orderBy('order')->first();
        $levels = EducationLevel::active()->get();

        return view('public.stimulation', compact('settings', 'level', 'levels', 'bannerImage'));
    }

    /**
     * 4.2 NIVEL INICIAL — Propuesta pedagógica para 3 a 5 años
     */
    public function inicial()
    {
        $settings = SiteSetting::getAllCached();
        $level = EducationLevel::where('slug', 'inicial')->first();
        $bannerImage = MediaGallery::where('module', 'inicial')->where('is_active', true)->orderBy('order')->first();
        $levels = EducationLevel::active()->get();

        return view('public.inicial', compact('settings', 'level', 'levels', 'bannerImage'));
    }

    /**
     * 4.3 NIVEL PRIMARIA — Formación académica integral para 6 a 11 años
     */
    public function primaria()
    {
        $settings = SiteSetting::getAllCached();
        $level = EducationLevel::where('slug', 'primaria')->first();
        $bannerImage = MediaGallery::where('module', 'primaria')->where('is_active', true)->orderBy('order')->first();
        $levels = EducationLevel::active()->get();

        return view('public.primaria', compact('settings', 'level', 'levels', 'bannerImage'));
    }

    /**
     * 4.4 NIVEL SECUNDARIA — Preparación preuniversitaria y liderazgo
     */
    public function secundaria()
    {
        $settings = SiteSetting::getAllCached();
        $level = EducationLevel::where('slug', 'secundaria')->first();
        $bannerImage = MediaGallery::where('module', 'secundaria')->where('is_active', true)->orderBy('order')->first();
        $levels = EducationLevel::active()->get();

        return view('public.secundaria', compact('settings', 'level', 'levels', 'bannerImage'));
    }

    /**
     * 5. ADMISIÓN — Proceso, requisitos, cronograma y formulario de postulación
     */
    public function admissions()
    {
        $settings = SiteSetting::getAllCached();
        $levels = EducationLevel::active()->get();
        $bannerImage = MediaGallery::where('module', 'admision')->where('is_active', true)->orderBy('order')->first();

        return view('public.admissions', compact('settings', 'levels', 'bannerImage'));
    }

    /**
     * 6. SEDES — Galería y detalles de la Sede Principal y Sede Campestre
     */
    public function campuses()
    {
        $settings = SiteSetting::getAllCached();
        $campuses = Campus::where('is_active', true)->with('images')->orderBy('order')->get();
        $bannerImage = MediaGallery::where('module', 'sedes')->where('is_active', true)->orderBy('order')->first();

        return view('public.campuses', compact('settings', 'campuses', 'bannerImage'));
    }

    /**
     * 7. CONTACTO — Formulario y datos institucionales
     */
    public function contact()
    {
        $settings = SiteSetting::getAllCached();
        $campuses = Campus::where('is_active', true)->get();
        $bannerImage = MediaGallery::where('module', 'contacto')->where('is_active', true)->orderBy('order')->first();

        return view('public.contact', compact('settings', 'campuses', 'bannerImage'));
    }

    /**
     * 8. EVENTOS — Lista de actividades y calendario escolar
     */
    public function events(Request $request)
    {
        $settings = SiteSetting::getAllCached();
        $bannerImage = MediaGallery::where('module', 'eventos')->where('is_active', true)->orderBy('order')->first();
        $category = $request->get('category', 'all');

        $query = Event::where('is_active', true)->orderBy('event_date');

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $events = $query->paginate(9)->withQueryString();

        return view('public.events', compact('settings', 'events', 'bannerImage', 'category'));
    }

    /**
     * 9. INFRAESTRUCTURA — Ambientes y laboratorios
     */
    public function facilities()
    {
        $settings = SiteSetting::getAllCached();
        $facilities = Facility::where('is_active', true)->with('images')->orderBy('order')->get();
        $bannerImage = MediaGallery::where('module', 'infraestructura')->where('is_active', true)->orderBy('order')->first();

        return view('public.facilities', compact('settings', 'facilities', 'bannerImage'));
    }

    /**
     * 10. GALERÍA — Fotos y videos institucionales
     */
    public function gallery(Request $request)
    {
        $settings = SiteSetting::getAllCached();
        $bannerImage = MediaGallery::where('module', 'galeria')->where('is_active', true)->orderBy('order')->first();
        $module = $request->get('module', 'all');

        $query = MediaGallery::where('is_active', true)->orderBy('order');

        if ($module !== 'all') {
            $query->where('module', $module);
        }

        $items = $query->paginate(12)->withQueryString();
        $modules = MediaGallery::where('is_active', true)->distinct()->pluck('module')->toArray();

        return view('public.gallery', compact('settings', 'bannerImage', 'items', 'modules', 'module'));
    }

    /**
     * 11. TALLERES EXTRACURRICULARES — Artísticos, deportivos y académicos
     */
    public function workshops(Request $request)
    {
        $settings = SiteSetting::getAllCached();
        $bannerImage = MediaGallery::where('module', 'talleres')->where('is_active', true)->orderBy('order')->first();
        $category = $request->get('type', $request->get('category', 'all'));

        $query = Workshop::where('is_active', true)->orderBy('order');

        if ($category !== 'all') {
            $query->where('type', $category);
        }

        $workshops = $query->get();

        return view('public.workshops', compact('settings', 'workshops', 'bannerImage', 'category'));
    }

    /**
     * 12. ACADEMIA VILLA MARÍA — Ciclos de preparación y cursos libres
     */
    public function academy()
    {
        $settings = SiteSetting::getAllCached();
        $courses = AcademyCourse::where('is_active', true)->orderBy('order')->get();
        $bannerImage = MediaGallery::where('module', 'academia')->where('is_active', true)->orderBy('order')->first();

        return view('public.academy', compact('settings', 'courses', 'bannerImage'));
    }

    /**
     * 13. NOTICIAS — Portal informativo y comunicados
     */
    public function newsIndex(Request $request)
    {
        $settings = SiteSetting::getAllCached();
        $bannerImage = MediaGallery::where('module', 'noticias')->where('is_active', true)->orderBy('order')->first();
        $category = $request->get('category', 'all');
        $search = $request->get('search', '');

        $query = News::where('is_active', true)->latest('published_at');

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $news = $query->paginate(9)->withQueryString();

        return view('public.news.index', compact('settings', 'bannerImage', 'news', 'category', 'search'));
    }

    /**
     * 13.1 NOTICIA INDIVIDUAL — Detalle de artículo
     */
    public function newsShow($slug)
    {
        $settings = SiteSetting::getAllCached();
        $article = News::where('is_active', true)->where('slug', $slug)->firstOrFail();
        $relatedNews = News::where('is_active', true)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.news.show', compact('settings', 'article', 'relatedNews'));
    }

    /**
     * 14. PROCESAR FORMULARIO DE ADMISIÓN
     */
    public function storeAdmission(Request $request)
    {
        $validated = $request->validate([
            'parent_name'  => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'phone'        => 'required|string|max:50',
            'student_name' => 'required|string|max:255',
            'level'        => 'nullable|string|max:100',
            'message'      => 'nullable|string|max:1000',
        ]);

        Admission::create($validated);

        return back()->with('success', 'Tu solicitud de admisión ha sido enviada correctamente.');
    }

    /**
     * 15. PROCESAR FORMULARIO DE CONTACTO
     */
    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        ContactMessage::create($validated);

        return back()->with('success', 'Tu mensaje ha sido enviado correctamente.');
    }
}