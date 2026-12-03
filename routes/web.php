<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientAiController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\LawyerController;
use App\Http\Controllers\Client\LegalCheckController;
use App\Http\Controllers\Client\LegalResourceController;

// =========================================================================
// 1. HOMEPAGE
// =========================================================================
Route::get('/', function () {
    $safeQuery = function (string $modelClass, callable $callback) {
        if (!class_exists($modelClass)) {
            return collect();
        }
        try {
            return $callback($modelClass::query());
        } catch (\Throwable $e) {
            return collect();
        }
    };

    $featuredLawyers = $safeQuery(\App\Models\LawyerProfile::class, fn ($q) => $q->with('user')->where('is_verified', true)->take(4)->get());
    $guides          = $safeQuery(\App\Models\LegalGuide::class, fn ($q) => $q->latest()->take(6)->get());
    $latestNews      = $safeQuery(\App\Models\LegalNews::class, fn ($q) => $q->latest()->take(4)->get());
    $regulations     = $safeQuery(\App\Models\LegalRegulation::class, fn ($q) => $q->latest()->take(6)->get());
    $testimonials    = $safeQuery(\App\Models\Testimonial::class, fn ($q) => $q->latest()->take(6)->get());

    return view('welcome', compact(
        'featuredLawyers',
        'guides',
        'latestNews',
        'regulations',
        'testimonials'
    ));
})->name('home');

// =========================================================================
// 2. AUTHENTICATION (Login, Register, Logout)
// =========================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// =========================================================================
// 3. PUBLIC / GUEST-FIRST ROUTES (Bisa diakses langsung tanpa login)
// =========================================================================
Route::get('/legal-check', [LegalCheckController::class, 'index'])->name('legal-check');
Route::post('/legal-check', [LegalCheckController::class, 'store'])->name('legal-check.store');

Route::get('/legal-library', [LegalResourceController::class, 'library'])->name('legal-library');
Route::get('/legal-news', [LegalResourceController::class, 'news'])->name('legal-news');
Route::get('/articles/{slug}', [LegalResourceController::class, 'show'])->name('articles.show');

Route::get('/lawyers', [ClientController::class, 'lawyers'])->name('lawyers.index');

// AI Assistant (Guest-First & Authenticated)
Route::get('/ai-assistant', [ClientAiController::class, 'index'])->name('ai.index');
Route::post('/ai/chat', [AiController::class, 'chat'])->name('ai.chat');
Route::prefix('client/ai')->name('client.ai')->group(function () {
    Route::get('/', [ClientAiController::class, 'index']);
    Route::post('/start', [ClientAiController::class, 'start'])->name('.start');
    Route::get('/{conversation}', [ClientAiController::class, 'show'])->name('.chat');
    Route::post('/{conversation}/message', [ClientAiController::class, 'sendMessage'])->name('.sendMessage');
    Route::post('/{conversation}/end', [ClientAiController::class, 'endConversation'])->name('.endConversation');
    Route::post('/{conversation}/confirm', [ClientAiController::class, 'confirmSummary'])->name('.confirmSummary');
});

// =========================================================================
// 4. CLIENT PORTAL ROUTES (Wajib Login — Menggunakan ClientController Asli)
// =========================================================================
Route::middleware(['auth'])->prefix('client')->name('client.')->group(function () {
    // Overview & Dashboard
    Route::get('/', [ClientController::class, 'dashboard'])->name('overview');
    Route::get('/dashboard', [ClientController::class, 'dashboard'])->name('dashboard');

    // My Cases & Find a Lawyer
    Route::get('/cases', [ClientController::class, 'cases'])->name('cases');
    Route::get('/lawyers', [ClientController::class, 'lawyers'])->name('lawyers');

    // Consultations & Appointments
    Route::get('/consultations', [ClientController::class, 'consultations'])->name('consultations');
    Route::post('/consultations', [ClientController::class, 'bookConsultation'])->name('consultations.store');
    Route::post('/consultations/book', [ClientController::class, 'bookConsultation'])->name('consultations.book');
    Route::post('/consultations/{id}/cancel', [ClientController::class, 'cancelConsultation'])->name('consultations.cancel');
    Route::delete('/consultations/{id}', [ClientController::class, 'cancelConsultation'])->name('consultations.destroy');

    Route::get('/appointments', [ClientController::class, 'appointments'])->name('appointments');
    Route::post('/appointments', [ClientController::class, 'bookConsultation'])->name('appointments.store');

    // Documents
    Route::get('/documents', [ClientController::class, 'documents'])->name('documents');
    Route::post('/documents', [ClientController::class, 'storeDocument'])->name('documents.store');

    // Legal Check, Library & News (Versi Workspace)
    Route::get('/legal-check', [ClientController::class, 'legalCheck'])->name('legal-check');
    Route::post('/legal-check', [ClientController::class, 'runLegalCheck'])->name('legal-check.store');
    Route::get('/library', [ClientController::class, 'library'])->name('library');
    Route::get('/news', [ClientController::class, 'news'])->name('news');

    // Notifications
    Route::get('/notifications', [ClientController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/read-all', [ClientController::class, 'markAllNotificationsRead'])->name('notifications.readAll');

    // Payments
    Route::get('/payments', [ClientController::class, 'payments'])->name('payments');
    Route::post('/payments/{id}/pay', [ClientController::class, 'payInvoice'])->name('payments.pay');

    // Saved Items
    Route::get('/saved', [ClientController::class, 'saved'])->name('saved');
    Route::post('/saved/toggle', [ClientController::class, 'toggleSaved'])->name('saved.toggle');
    Route::put('/saved/{savedItem}', [ClientController::class, 'toggleSaved'])->name('saved.update');

    // Reviews
    Route::get('/reviews', [ClientController::class, 'reviews'])->name('reviews');
    Route::post('/reviews', [ClientController::class, 'storeReview'])->name('reviews.store');

    // Legacy AI Assistant
    Route::get('/ai-assistant', [ClientController::class, 'aiAssistant'])->name('ai-assistant');
    Route::post('/ai-assistant', [ClientController::class, 'askAiAssistant'])->name('ai-assistant.ask');
    Route::post('/ai-assistant/clear', [ClientController::class, 'clearAiChat'])->name('ai-assistant.clear');

    // Support
    Route::get('/support', [ClientController::class, 'support'])->name('support');
    Route::post('/support', [ClientController::class, 'storeSupportTicket'])->name('support.store');
    Route::post('/support/{id}/reply', [ClientController::class, 'replySupportTicket'])->name('support.reply');

    // Settings
    Route::get('/settings', [ClientController::class, 'settings'])->name('settings');
    Route::post('/settings/profile', [ClientController::class, 'updateSettingsProfile'])->name('settings.profile');
    Route::post('/settings/security', [ClientController::class, 'updateSettingsSecurity'])->name('settings.security');
    Route::post('/settings/notifications', [ClientController::class, 'updateSettingsNotifications'])->name('settings.notifications');
});

// =========================================================================
// 5. LAWYER WORKSPACE ROUTES
// =========================================================================
Route::middleware(['auth'])->prefix('lawyer')->name('lawyer.')->group(function () {
    Route::get('/dashboard', [LawyerController::class, 'dashboard'])->name('dashboard');
    Route::post('/consultations/{consultation}/status', [LawyerController::class, 'updateConsultationStatus'])->name('consultations.status');
    Route::post('/profile', [LawyerController::class, 'updateProfile'])->name('profile.update');
});

// =========================================================================
// 6. ADMIN CONSOLE ROUTES
// =========================================================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports/export', [AdminController::class, 'exportReport'])->name('reports.export');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/verification', [AdminController::class, 'verification'])->name('verification');
    Route::post('/verification/{lawyer}/toggle', [AdminController::class, 'toggleLawyerVerification'])->name('verification.toggle');
    Route::get('/consultations', [AdminController::class, 'consultations'])->name('consultations');
    Route::put('/consultations/{id}', [AdminController::class, 'updateConsultation'])->name('consultations.update');
    Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
    Route::put('/appointments/{id}', [AdminController::class, 'updateAppointment'])->name('appointments.update');
    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::put('/payments/{id}', [AdminController::class, 'updatePayment'])->name('payments.update');
    Route::get('/payments/export', [AdminController::class, 'exportPayments'])->name('payments.export');
    Route::get('/library', [AdminController::class, 'library'])->name('library');
    Route::post('/library/regulations', [AdminController::class, 'storeRegulation'])->name('regulations.store');
    Route::put('/library/regulations/{id}', [AdminController::class, 'updateRegulation'])->name('regulations.update');
    Route::delete('/library/regulations/{id}', [AdminController::class, 'destroyRegulation'])->name('regulations.destroy');
    Route::get('/news', [AdminController::class, 'news'])->name('news');
    Route::post('/news', [AdminController::class, 'storeNews'])->name('news.store');
    Route::delete('/news/{news}', [AdminController::class, 'destroyNews'])->name('news.destroy');
    Route::post('/guides', [AdminController::class, 'storeGuide'])->name('guides.store');
    Route::delete('/guides/{guide}', [AdminController::class, 'destroyGuide'])->name('guides.destroy');
    Route::post('/testimonials', [AdminController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::delete('/testimonials/{testimonial}', [AdminController::class, 'destroyTestimonial'])->name('testimonials.destroy');
    Route::get('/support', [AdminController::class, 'support'])->name('support');
    Route::put('/support/{id}', [AdminController::class, 'updateSupportTicket'])->name('support.update');
    Route::post('/support/{id}/reply', [AdminController::class, 'replySupportTicket'])->name('support.reply');
    Route::get('/ai-knowledge', [AdminController::class, 'aiKnowledge'])->name('ai-knowledge');
    Route::post('/ai-knowledge/sources', [AdminController::class, 'storeAiSource'])->name('ai-sources.store');
    Route::post('/ai-knowledge/sources/{id}/toggle', [AdminController::class, 'toggleAiSource'])->name('ai-sources.toggle');
    Route::delete('/ai-knowledge/sources/{id}', [AdminController::class, 'destroyAiSource'])->name('ai-sources.destroy');
    Route::post('/ai-knowledge/reindex', [AdminController::class, 'reindexAiKnowledge'])->name('ai-knowledge.reindex');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings/profile', [AdminController::class, 'updateSettingsProfile'])->name('settings.profile');
    Route::post('/settings/security', [AdminController::class, 'updateSettingsSecurity'])->name('settings.security');
    Route::delete('/settings/sessions/{id}', [AdminController::class, 'destroySettingsSession'])->name('settings.sessions.destroy');
    Route::post('/settings/notifications', [AdminController::class, 'updateSettingsNotifications'])->name('settings.notifications');
});