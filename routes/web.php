<?php

use App\Http\Controllers\HealthController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\AiController;
use App\Http\Controllers\Web\AuthController as WebAuthController;
use App\Http\Controllers\Web\BillingController;
use App\Http\Controllers\Web\ChatController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\ContentController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\LiveClassController;
use App\Http\Controllers\Web\PasswordResetController;
use App\Http\Controllers\Web\ParentController;
use App\Http\Controllers\Web\PlanController;
use App\Http\Controllers\Web\PricingController;
use App\Http\Controllers\Web\PaywallController;
use App\Http\Controllers\Web\RegisterController;
use App\Http\Controllers\Web\SchoolSyllabusController;
use App\Http\Controllers\Web\StudentController;
use App\Http\Controllers\Web\SuperAdminController;
use App\Http\Controllers\Web\SyllabusController;
use App\Http\Controllers\Web\TeacherController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

// Switch UI language (any visitor; persists to the user when signed in)
Route::get('/locale/{locale}', LocaleController::class)->name('locale.switch');

// Parent ↔ teacher chat (shared by both roles)
Route::middleware(['auth', 'role:teacher,parent'])->prefix('chat')->name('chat.')->group(function () {
    Route::get('/', [ChatController::class, 'index'])->name('index');
    Route::get('/with-teacher/{student}', [ChatController::class, 'withTeacher'])->name('with.teacher');
    Route::get('/with-parent/{student}', [ChatController::class, 'withParent'])->name('with.parent');
    Route::get('/{conversation}', [ChatController::class, 'show'])->name('show');
    Route::post('/{conversation}/messages', [ChatController::class, 'send'])->name('send');
});

// Public health probes (no auth, no rate limit) — for load balancers / uptime monitors
Route::get('/health', [HealthController::class, 'check'])->name('health');

// Legal pages (public, no auth)
Route::view('/terms', 'legal.terms')->name('legal.terms');
Route::view('/privacy', 'legal.privacy')->name('legal.privacy');
Route::view('/refund', 'legal.refund')->name('legal.refund');

// Public blog — dynamic from the CMS (declared before the generic page loop so
// /blog and /blog/{post} win over a static 'blog' view).
Route::get('/blog', [PageController::class, 'blogIndex'])->name('blog');
Route::get('/blog/{post}', [PageController::class, 'blogShow'])->name('blog.show');
Route::redirect('/blog-details', '/blog');

// Success Stories — dynamic case-study articles from the CMS (blog "Success
// Stories" category), with their own listing.
Route::get('/success-stories', [PageController::class, 'successStories'])->name('success.stories');

// FAQ — dynamic from the CMS FAQ manager.
Route::get('/faq', [PageController::class, 'faq'])->name('faq');

// Inner pages (kept: referenced by the live homepage/header)
$pages = [
    'about', 'contact', 'features', 'courses',
    'course', 'course-details', 'teachers', 'shop',
];

// Dynamic pricing page — reads plans from DB, drives Get Started → /register/student.
Route::get('/pricing', [PricingController::class, 'show'])->name('pricing');

foreach ($pages as $page) {
    Route::get($page, [PageController::class, 'show'])
        ->defaults('page', $page)
        ->name($page);
}

// /signin → /login (the real auth page). Anything still pointing at the
// marketing /signin template lands at the working sign-in form.
Route::redirect('/signin', '/login')->name('signin');

// Dedicated web/CMS admin login — separate from the public /login sign-in page.
Route::middleware('guest')->group(function () {
    Route::get('/web-admin/login', [\App\Http\Controllers\Cms\AuthController::class, 'show'])->name('cms.login');
    Route::post('/web-admin/login', [\App\Http\Controllers\Cms\AuthController::class, 'login'])
        ->middleware('throttle:auth')->name('cms.login.attempt');
});
// Friendly shortcuts → the admin login (the LMS School Admin owns /admin, so the
// website admin lives under /web-admin and /cms).
Route::redirect('/web-admin', '/web-admin/login');
Route::redirect('/admin/cms', '/web-admin/login');

// Contact form submission — persisted as a CRM-ready lead.
Route::post('contact-submit', [PageController::class, 'contactSubmit'])
    ->middleware('throttle:8,1')->name('contact.submit');

// Newsletter opt-in (footer form).
Route::post('/newsletter', [PageController::class, 'newsletterSubscribe'])
    ->middleware('throttle:8,1')->name('newsletter.subscribe');

// VdoCipher playback OTP — fetched on play so secure-video OTPs stay fresh.
Route::get('/video/otp', [\App\Http\Controllers\VideoController::class, 'otp'])
    ->middleware('throttle:30,1')->name('video.otp');

// "Book a Demo" registration — School or Student.
Route::get('/book-demo', [\App\Http\Controllers\DemoController::class, 'form'])->name('book.demo');
Route::post('/book-demo', [\App\Http\Controllers\DemoController::class, 'store'])
    ->middleware('throttle:8,1')->name('book.demo.store');

// Public "interested student" registration / enquiry form — captured for super admin.
Route::get('/student-registration', [PageController::class, 'enquiryForm'])->name('student.enquiry');
Route::post('/student-registration', [PageController::class, 'enquiryStore'])
    ->middleware('throttle:8,1')->name('student.enquiry.store');


// ----- Authentication -----
Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->middleware('throttle:auth');

    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])
        ->middleware('throttle:auth')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])
        ->middleware('throttle:auth')->name('password.update');

    // B2C: individual student self-register
    Route::get('/register/student', [RegisterController::class, 'show'])->name('register.student');
    Route::post('/register/student', [RegisterController::class, 'store'])
        ->middleware('throttle:auth')->name('register.student.store');
});
Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

// Paywall — student is logged in but subscription lapsed.
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/paywall', [PaywallController::class, 'show'])->name('paywall');
    Route::post('/paywall/checkout', [PaywallController::class, 'checkout'])->name('paywall.checkout');

    // B2C checkout (post sign-up): pick a paid plan → pay → invoice.
    Route::get('/checkout/{subscription}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{subscription}/complete', [CheckoutController::class, 'complete'])->name('checkout.complete');
    Route::get('/checkout/success/{invoice}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/invoices/{invoice}/download', [CheckoutController::class, 'downloadInvoice'])->name('invoice.download');
});

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read.all');

    // Shared account settings (parent / teacher / admin / super)
    Route::get('/account/settings', [\App\Http\Controllers\Web\AccountController::class, 'settings'])->name('account.settings');
    Route::post('/account/profile', [\App\Http\Controllers\Web\AccountController::class, 'profileUpdate'])->name('account.profile.update');
    Route::post('/account/password', [\App\Http\Controllers\Web\AccountController::class, 'passwordUpdate'])->name('account.password.update');
});

// ----- Teacher web -----
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/', [TeacherController::class, 'home'])->name('home');
    Route::get('/classes', [TeacherController::class, 'classes'])->name('classes');
    Route::get('/classes/{class}', [TeacherController::class, 'classShow'])->name('class');
    Route::post('/classes/{class}/students', [TeacherController::class, 'storeStudent'])->name('class.student.store');
    Route::put('/classes/{class}/students/{student}', [TeacherController::class, 'updateStudent'])->name('class.student.update');
    Route::patch('/classes/{class}/students/{student}/status', [TeacherController::class, 'studentStatus'])->name('class.student.status');
    Route::delete('/classes/{class}/students/{student}', [TeacherController::class, 'removeStudent'])->name('class.student.destroy');
    Route::get('/students/{student}', [TeacherController::class, 'student'])->name('student');
    Route::get('/classes/{class}/attendance', [TeacherController::class, 'attendanceForm'])->name('attendance');
    Route::post('/classes/{class}/attendance', [TeacherController::class, 'saveAttendance'])->name('attendance.save');
    Route::get('/assignments', [TeacherController::class, 'assignments'])->name('assignments');
    Route::get('/assignments/create', [TeacherController::class, 'assignmentCreate'])->name('assignment.create');
    Route::post('/assignments', [TeacherController::class, 'assignmentStore'])->name('assignment.store');
    Route::get('/assignments/{assignment}', [TeacherController::class, 'assignmentShow'])->name('assignment');
    Route::get('/submissions/{submission}/grade', [TeacherController::class, 'gradeForm'])->name('grade');
    Route::post('/submissions/{submission}/grade', [TeacherController::class, 'gradeSave'])->name('grade.save');
    Route::get('/quizzes', [TeacherController::class, 'quizzes'])->name('quizzes');
    Route::get('/quizzes/{quiz}/analytics', [TeacherController::class, 'quizAnalytics'])->name('quiz.analytics');

    // Live classes (teacher schedules + manages)
    Route::get('/live', [LiveClassController::class, 'teacherIndex'])->name('live');
    Route::get('/live/create', [LiveClassController::class, 'teacherCreate'])->name('live.create');
    Route::post('/live', [LiveClassController::class, 'teacherStore'])->name('live.store');
    Route::get('/live/{live}', [LiveClassController::class, 'teacherShow'])->name('live.show');
    Route::post('/live/{live}/cancel', [LiveClassController::class, 'teacherCancel'])->name('live.cancel');
});

// ----- Content management (super admin only — authors content & quizzes for all boards/grades) -----
Route::middleware(['auth', 'role:super_admin'])->prefix('content')->name('content.')->group(function () {
    Route::get('/', [ContentController::class, 'library'])->name('library');

    Route::get('/subjects/{subject}', [ContentController::class, 'subject'])->name('subject');
    Route::post('/subjects/{subject}/chapters', [ContentController::class, 'chapterStore'])->name('chapter.store');
    Route::delete('/chapters/{chapter}', [ContentController::class, 'chapterDelete'])->name('chapter.delete');
    Route::get('/chapters/{chapter}', [ContentController::class, 'chapter'])->name('chapter');
    Route::post('/chapters/{chapter}/lessons', [ContentController::class, 'lessonStore'])->name('lesson.store');
    Route::get('/lessons/{lesson}/edit', [ContentController::class, 'lessonEdit'])->name('lesson.edit');
    Route::match(['put', 'patch'], '/lessons/{lesson}', [ContentController::class, 'lessonUpdate'])->name('lesson.update');
    Route::delete('/lessons/{lesson}', [ContentController::class, 'lessonDelete'])->name('lesson.delete');

    Route::get('/quizzes', [ContentController::class, 'quizBuilder'])->name('quiz.builder');
    Route::post('/quizzes', [ContentController::class, 'quizStore'])->name('quiz.store');
    Route::get('/quizzes/{quiz}/edit', [ContentController::class, 'quizEdit'])->name('quiz.edit');
    Route::patch('/quizzes/{quiz}', [ContentController::class, 'quizUpdate'])->name('quiz.update');
    Route::post('/quizzes/{quiz}/questions', [ContentController::class, 'questionStore'])->name('question.store');
    Route::delete('/questions/{question}', [ContentController::class, 'questionDelete'])->name('question.delete');
});

// ----- Super Admin web -----
Route::middleware(['auth', 'role:super_admin'])->prefix('super')->name('super.')->group(function () {
    Route::get('/', [SuperAdminController::class, 'home'])->name('home');
    Route::get('/schools', [SuperAdminController::class, 'schools'])->name('schools');
    Route::get('/schools/create', [SuperAdminController::class, 'schoolCreate'])->name('school.create');
    Route::post('/schools', [SuperAdminController::class, 'schoolStore'])->name('school.store');
    Route::get('/schools/{school}', [SuperAdminController::class, 'schoolShow'])->name('school');
    Route::get('/schools/{school}/edit', [SuperAdminController::class, 'schoolEdit'])->name('school.edit');
    Route::patch('/schools/{school}', [SuperAdminController::class, 'schoolUpdate'])->name('school.update');
    Route::post('/schools/{school}/toggle', [SuperAdminController::class, 'schoolToggle'])->name('school.toggle');
    Route::get('/users', [SuperAdminController::class, 'users'])->name('users');
    Route::get('/enquiries', [SuperAdminController::class, 'enquiries'])->name('enquiries');
    Route::patch('/enquiries/{enquiry}', [SuperAdminController::class, 'enquiryStatus'])->name('enquiry.status');
    Route::get('/revenue', [SuperAdminController::class, 'revenue'])->name('revenue');
    Route::get('/ai', [SuperAdminController::class, 'aiUsage'])->name('ai');
    Route::get('/health', [SuperAdminController::class, 'health'])->name('health');

    Route::get('/billing', [BillingController::class, 'superIndex'])->name('billing');
    Route::post('/billing/schools/{school}/grant', [BillingController::class, 'manualGrant'])->name('billing.grant');

    // Platform syllabi (CBSE, ICSE, State boards) — Super Admin authors the catalogue here.
    Route::get('/syllabi', [SyllabusController::class, 'index'])->name('syllabi');
    Route::get('/syllabi/create', [SyllabusController::class, 'create'])->name('syllabus.create');
    Route::post('/syllabi', [SyllabusController::class, 'store'])->name('syllabus.store');
    Route::get('/syllabi/{syllabus}', [SyllabusController::class, 'show'])->name('syllabus.show');
    Route::get('/syllabi/{syllabus}/edit', [SyllabusController::class, 'edit'])->name('syllabus.edit');
    Route::patch('/syllabi/{syllabus}', [SyllabusController::class, 'update'])->name('syllabus.update');
    Route::delete('/syllabi/{syllabus}', [SyllabusController::class, 'destroy'])->name('syllabus.destroy');
    Route::post('/syllabi/{syllabus}/subjects', [SyllabusController::class, 'subjectStore'])->name('syllabus.subject.store');
    Route::get('/syllabi/{syllabus}/subjects/{subject}', [SyllabusController::class, 'subjectShow'])->name('syllabus.subject');
    Route::delete('/syllabi/{syllabus}/subjects/{subject}', [SyllabusController::class, 'subjectDestroy'])->name('syllabus.subject.destroy');
    Route::post('/syllabi/{syllabus}/subjects/{subject}/chapters', [SyllabusController::class, 'chapterStore'])->name('syllabus.subject.chapter.store');

    // Dynamic pricing — Super Admin edits plans, all pricing pages read from here.
    Route::get('/plans', [PlanController::class, 'index'])->name('plans');
    Route::get('/plans/create', [PlanController::class, 'create'])->name('plan.create');
    Route::post('/plans', [PlanController::class, 'store'])->name('plan.store');
    Route::get('/plans/{plan}/edit', [PlanController::class, 'edit'])->name('plan.edit');
    Route::patch('/plans/{plan}', [PlanController::class, 'update'])->name('plan.update');
    Route::delete('/plans/{plan}', [PlanController::class, 'destroy'])->name('plan.destroy');
    Route::post('/plans/{plan}/toggle', [PlanController::class, 'toggle'])->name('plan.toggle');
});

// ----- Marketing CMS (super admin + web admin — manages the public website) -----
// Self-contained content studio. Does not touch the LMS dashboards.
Route::middleware(['auth', 'role:super_admin,web_admin'])->prefix('cms')->name('cms.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Cms\DashboardController::class, 'index'])->name('dashboard');

    // Global settings
    Route::get('/settings', [\App\Http\Controllers\Cms\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/{group}', [\App\Http\Controllers\Cms\SettingsController::class, 'update'])->name('settings.update');

    // Pages + section builder
    Route::get('/pages', [\App\Http\Controllers\Cms\PageController::class, 'index'])->name('pages.index');
    Route::get('/pages/create', [\App\Http\Controllers\Cms\PageController::class, 'create'])->name('pages.create');
    Route::post('/pages', [\App\Http\Controllers\Cms\PageController::class, 'store'])->name('pages.store');
    Route::get('/pages/{page}/edit', [\App\Http\Controllers\Cms\PageController::class, 'edit'])->name('pages.edit');
    Route::patch('/pages/{page}', [\App\Http\Controllers\Cms\PageController::class, 'update'])->name('pages.update');
    Route::delete('/pages/{page}', [\App\Http\Controllers\Cms\PageController::class, 'destroy'])->name('pages.destroy');
    Route::post('/pages/{page}/sections', [\App\Http\Controllers\Cms\PageController::class, 'sectionStore'])->name('pages.sections.store');
    Route::post('/pages/{page}/sections/reorder', [\App\Http\Controllers\Cms\PageController::class, 'sectionReorder'])->name('pages.sections.reorder');
    Route::patch('/sections/{section}', [\App\Http\Controllers\Cms\PageController::class, 'sectionUpdate'])->name('sections.update');
    Route::post('/sections/{section}/toggle', [\App\Http\Controllers\Cms\PageController::class, 'sectionToggle'])->name('sections.toggle');
    Route::delete('/sections/{section}', [\App\Http\Controllers\Cms\PageController::class, 'sectionDestroy'])->name('sections.destroy');

    // Blog
    Route::get('/posts', [\App\Http\Controllers\Cms\PostController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [\App\Http\Controllers\Cms\PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [\App\Http\Controllers\Cms\PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [\App\Http\Controllers\Cms\PostController::class, 'edit'])->name('posts.edit');
    Route::patch('/posts/{post}', [\App\Http\Controllers\Cms\PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [\App\Http\Controllers\Cms\PostController::class, 'destroy'])->name('posts.destroy');

    // Simple content collections (schema-driven CRUD)
    foreach ([
        'services' => \App\Http\Controllers\Cms\ServiceController::class,
        'features' => \App\Http\Controllers\Cms\FeatureController::class,
        'faqs' => \App\Http\Controllers\Cms\FaqController::class,
        'testimonials' => \App\Http\Controllers\Cms\TestimonialController::class,
        'team' => \App\Http\Controllers\Cms\TeamMemberController::class,
        'categories' => \App\Http\Controllers\Cms\BlogCategoryController::class,
        'social' => \App\Http\Controllers\Cms\SocialLinkController::class,
    ] as $slug => $controller) {
        Route::get("/{$slug}", [$controller, 'index'])->name("{$slug}.index");
        Route::get("/{$slug}/create", [$controller, 'create'])->name("{$slug}.create");
        Route::post("/{$slug}", [$controller, 'store'])->name("{$slug}.store");
        Route::get("/{$slug}/{id}/edit", [$controller, 'edit'])->name("{$slug}.edit");
        Route::patch("/{$slug}/{id}", [$controller, 'update'])->name("{$slug}.update");
        Route::delete("/{$slug}/{id}", [$controller, 'destroy'])->name("{$slug}.destroy");
        Route::post("/{$slug}/{id}/toggle", [$controller, 'toggle'])->name("{$slug}.toggle");
    }

    // Menus
    Route::get('/menus', [\App\Http\Controllers\Cms\MenuController::class, 'index'])->name('menus.index');
    Route::post('/menus/{menu}/items', [\App\Http\Controllers\Cms\MenuController::class, 'itemStore'])->name('menus.items.store');
    Route::post('/menus/{menu}/reorder', [\App\Http\Controllers\Cms\MenuController::class, 'reorder'])->name('menus.reorder');
    Route::patch('/menu-items/{item}', [\App\Http\Controllers\Cms\MenuController::class, 'itemUpdate'])->name('menus.items.update');
    Route::delete('/menu-items/{item}', [\App\Http\Controllers\Cms\MenuController::class, 'itemDestroy'])->name('menus.items.destroy');

    // Media manager
    Route::get('/media', [\App\Http\Controllers\Cms\MediaController::class, 'index'])->name('media.index');
    Route::post('/media', [\App\Http\Controllers\Cms\MediaController::class, 'store'])->name('media.store');
    Route::patch('/media/{medium}', [\App\Http\Controllers\Cms\MediaController::class, 'update'])->name('media.update');
    Route::delete('/media/{medium}', [\App\Http\Controllers\Cms\MediaController::class, 'destroy'])->name('media.destroy');
    Route::post('/media-folders', [\App\Http\Controllers\Cms\MediaController::class, 'folderStore'])->name('media.folders.store');
    Route::delete('/media-folders/{folder}', [\App\Http\Controllers\Cms\MediaController::class, 'folderDestroy'])->name('media.folders.destroy');

    // Leads
    Route::get('/contacts', [\App\Http\Controllers\Cms\LeadController::class, 'contacts'])->name('contacts.index');
    Route::get('/contacts/export', [\App\Http\Controllers\Cms\LeadController::class, 'contactsExport'])->name('contacts.export');
    Route::patch('/contacts/{message}', [\App\Http\Controllers\Cms\LeadController::class, 'contactStatus'])->name('contacts.status');
    Route::delete('/contacts/{message}', [\App\Http\Controllers\Cms\LeadController::class, 'contactDestroy'])->name('contacts.destroy');
    Route::get('/subscribers', [\App\Http\Controllers\Cms\LeadController::class, 'subscribers'])->name('subscribers.index');
    Route::get('/subscribers/export', [\App\Http\Controllers\Cms\LeadController::class, 'subscribersExport'])->name('subscribers.export');
    Route::delete('/subscribers/{subscriber}', [\App\Http\Controllers\Cms\LeadController::class, 'subscriberDestroy'])->name('subscribers.destroy');
    // Demo registrations (School / Student)
    Route::get('/demos', [\App\Http\Controllers\Cms\LeadController::class, 'demos'])->name('demos.index');
    Route::get('/demos/export', [\App\Http\Controllers\Cms\LeadController::class, 'demosExport'])->name('demos.export');
    Route::patch('/demos/{demo}', [\App\Http\Controllers\Cms\LeadController::class, 'demoStatus'])->name('demos.status');
    Route::delete('/demos/{demo}', [\App\Http\Controllers\Cms\LeadController::class, 'demoDestroy'])->name('demos.destroy');
});

// ----- Site Image manager -----
// Replace any of the website's images in place. Open to super admins AND the
// dedicated Content Manager role (which has access to image editing only).
Route::middleware(['auth', 'can:manage-site-images'])->prefix('cms')->name('cms.')->group(function () {
    Route::get('/images', [\App\Http\Controllers\Cms\SiteImageController::class, 'index'])->name('images.index');
    Route::post('/images/replace', [\App\Http\Controllers\Cms\SiteImageController::class, 'replace'])->name('images.replace');
    Route::post('/images/restore', [\App\Http\Controllers\Cms\SiteImageController::class, 'restore'])->name('images.restore');
    Route::post('/images/video', [\App\Http\Controllers\Cms\SiteImageController::class, 'replaceVideo'])->name('images.video.replace');
});

// Uploaded media — serves with HTTP Range so HTML5 video can scrub/seek.
// Path wildcard so nested folders like lessons/16/.../file.mp4 work.
Route::get('/media/{path}', [MediaController::class, 'stream'])
    ->where('path', '.*')
    ->name('media.stream');

// Webhooks (no auth, no CSRF — signatures verify origin, throttled by IP)
Route::middleware('throttle:webhooks')->group(function () {
    Route::post('/webhooks/razorpay', [WebhookController::class, 'razorpay'])->name('webhooks.razorpay');
    Route::post('/webhooks/stripe', [WebhookController::class, 'stripe'])->name('webhooks.stripe');
});

// ----- School Admin web -----
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'home'])->name('home');

    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'userCreate'])->name('user.create');
    Route::post('/users', [AdminController::class, 'userStore'])->name('user.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'userEdit'])->name('user.edit');
    Route::patch('/users/{user}', [AdminController::class, 'userUpdate'])->name('user.update');
    Route::post('/users/{user}/toggle', [AdminController::class, 'userToggle'])->name('user.toggle');
    Route::post('/users/{user}/link', [AdminController::class, 'linkChild'])->name('user.link');
    Route::delete('/users/{user}/link/{other}', [AdminController::class, 'unlinkChild'])->name('user.unlink');

    Route::get('/classes', [AdminController::class, 'classes'])->name('classes');
    Route::get('/classes/create', [AdminController::class, 'classCreate'])->name('class.create');
    Route::post('/classes', [AdminController::class, 'classStore'])->name('class.store');
    Route::get('/classes/{class}', [AdminController::class, 'classShow'])->name('class');
    Route::post('/classes/{class}/students', [AdminController::class, 'classEnroll'])->name('class.enroll');
    Route::delete('/classes/{class}/students/{student}', [AdminController::class, 'classUnenroll'])->name('class.unenroll');
    Route::post('/classes/{class}/subjects', [AdminController::class, 'classLinkSubject'])->name('class.link.subject');
    Route::delete('/classes/{class}/subjects/{subject}', [AdminController::class, 'classUnlinkSubject'])->name('class.unlink.subject');

    Route::get('/subjects', [AdminController::class, 'subjects'])->name('subjects');
    Route::post('/subjects', [AdminController::class, 'subjectStore'])->name('subject.store');
    Route::delete('/subjects/{subject}', [AdminController::class, 'subjectDelete'])->name('subject.delete');

    Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');

    Route::get('/billing', [BillingController::class, 'adminIndex'])->name('billing');
    Route::post('/billing/checkout', [BillingController::class, 'adminCheckout'])->name('billing.checkout');

    Route::get('/syllabi', [SchoolSyllabusController::class, 'index'])->name('syllabi');
    Route::post('/syllabi/{syllabus}/toggle', [SchoolSyllabusController::class, 'toggle'])->name('syllabus.toggle');
});

Route::middleware('auth')->group(function () {
    Route::get('/billing/success', [BillingController::class, 'success'])->name('billing.success');
    Route::get('/billing/cancel', [BillingController::class, 'cancel'])->name('billing.cancel');
});

// ----- Parent web -----
Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/', [ParentController::class, 'home'])->name('home');
    Route::get('/children/{student}', [ParentController::class, 'child'])->name('child');
    Route::get('/children/{student}/attendance', [ParentController::class, 'attendance'])->name('child.attendance');
    Route::get('/children/{student}/performance', [ParentController::class, 'performance'])->name('child.performance');
    Route::get('/children/{student}/assignments', [ParentController::class, 'assignments'])->name('child.assignments');
});

// ----- Student web -----
Route::middleware(['auth', 'role:student', 'subscribed'])->prefix('student')->name('student.')->group(function () {
    Route::get('/', [StudentController::class, 'home'])->name('home');
    Route::get('/subjects', [StudentController::class, 'subjects'])->name('subjects');
    Route::get('/subjects/{subject}', [StudentController::class, 'subjectChapters'])->name('subject');
    Route::get('/chapters/{chapter}', [StudentController::class, 'chapterLessons'])->name('chapter');
    Route::get('/lessons/{lesson}', [StudentController::class, 'lesson'])->name('lesson');
    Route::get('/quizzes', [StudentController::class, 'quizzes'])->name('quizzes');
    Route::get('/quizzes/{quiz}', [StudentController::class, 'quiz'])->name('quiz');
    Route::post('/quizzes/{quiz}/submit', [StudentController::class, 'submitQuiz'])->name('quiz.submit');
    Route::get('/attempts/{attempt}/result', [StudentController::class, 'quizResult'])->name('quiz.result');
    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::get('/profile/report', [StudentController::class, 'profileReport'])->name('profile.report');
    Route::get('/badges', [StudentController::class, 'badges'])->name('badges');
    Route::get('/plan', [StudentController::class, 'plan'])->name('plan');
    Route::post('/profile', [StudentController::class, 'profileUpdate'])->name('profile.update');
    Route::post('/password', [StudentController::class, 'passwordUpdate'])->name('password.update');
    Route::get('/settings', [StudentController::class, 'settings'])->name('settings');

    Route::get('/assignments', [StudentController::class, 'assignments'])->name('assignments');
    Route::get('/assignments/{assignment}', [StudentController::class, 'assignmentShow'])->name('assignment');
    Route::post('/assignments/{assignment}/submit', [StudentController::class, 'assignmentSubmit'])->name('assignment.submit');

    Route::get('/ai', [AiController::class, 'index'])->name('ai');
    Route::get('/ai/{session}', [AiController::class, 'show'])->name('ai.show');
    Route::post('/ai', [AiController::class, 'start'])->name('ai.start');
    Route::post('/ai/{session}/messages', [AiController::class, 'reply'])->name('ai.reply');

    // Live classes (student attends)
    Route::get('/live', [LiveClassController::class, 'studentIndex'])->name('live');
    Route::get('/live/{live}', [LiveClassController::class, 'studentShow'])->name('live.show');
    Route::get('/live/{live}/join', [LiveClassController::class, 'studentJoin'])->name('live.join');
});
