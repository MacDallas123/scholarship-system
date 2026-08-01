<?php
// routes/web.php - Complete routes with Notch Pay integration

use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\ApplicationController as StudentApplicationController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use App\Http\Controllers\Student\DocumentController as StudentDocumentController;
use App\Http\Controllers\University\DashboardController as UniversityDashboardController;
use App\Http\Controllers\University\ApplicationController as UniversityApplicationController;
use App\Http\Controllers\University\ProfileController as UniversityProfileController;
use App\Http\Controllers\University\ReportController as UniversityReportController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UniversityManagementController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CourseManagementController;
use App\Http\Controllers\Admin\StudentManagementController;
use App\Http\Controllers\Admin\PaymentManagementController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\TwoFactorAuthController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================================
// 1. PUBLIC ROUTES (No authentication required)
// ============================================================

// Home Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Health Check
Route::get('/health', function () {
    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
        $dbStatus = 'Connected successfully';
        $dbName = \Illuminate\Support\Facades\DB::connection()->getDatabaseName();
    } catch (\Exception $e) {
        $dbStatus = 'Connection failed: ' . $e->getMessage();
        $dbName = 'N/A';
    }

    return response()->json([
        'app' => 'Scholarship Platform',
        'status' => 'running',
        'environment' => app()->environment(),
        'database' => $dbStatus,
        'database_name' => $dbName,
        'storage' => is_dir(storage_path('app/public')) ? 'writable' : 'not writable',
        'time' => now()->toDateTimeString(),
        'version' => app()->version(),
    ]);
});

// Localization
Route::get('locale/{locale}', function ($locale) {
    $availableLocales = ['en', 'es', 'fr', 'ar', 'zh', 'ja', 'de', 'pt', 'it', 'ru'];
    if (in_array($locale, $availableLocales)) {
        session()->put('locale', $locale);
        app()->setLocale($locale);
    }
    return redirect()->back();
})->name('locale');

// ============================================================
// 2. AUTHENTICATION ROUTES
// ============================================================

Auth::routes([
    'verify' => true,
    'register' => true,
    'login' => true,
]);

// ============================================================
// 3. NOTCH PAY WEBHOOK ROUTE (Public - No CSRF protection)
// ============================================================

Route::post('/webhooks/notchpay', [WebhookController::class, 'handleNotchPayWebhook'])
    ->name('webhooks.notchpay')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// ============================================================
// 4. NOTCH PAY PAYMENT ROUTES (Public)
// ============================================================

// Payment Processing - Show processing page before redirect
Route::get('/payment/processing/{reference}', [PaymentController::class, 'processing'])
    ->name('payment.processing');

// Payment Callback - Notch Pay redirects here after payment
Route::get('/payment/callback', [PaymentController::class, 'callback'])
    ->name('payment.callback');

// Payment Success - Show success page
Route::get('/payment/success/{reference}', [PaymentController::class, 'success'])
    ->name('payment.success');

// Payment Result - Show success/failure/pending result page
Route::get('/payment/result/{status}/{reference?}', function ($status, $reference = null) {
    return app()->make(PaymentController::class)->result($status, $reference);
})->name('payment.result');

// Payment Failed - Show failure page
Route::get('/payment/failed/{reference?}', [PaymentController::class, 'failed'])
    ->name('payment.failed');

// Payment Cancel - Handle cancellation
Route::get('/payment/cancel', [PaymentController::class, 'cancel'])
    ->name('payment.cancel');

// Payment Status API (Public)
Route::get('/payment/status/{reference}', [PaymentController::class, 'apiStatus'])
    ->name('payment.api.status');

// ============================================================
// 5. AUTHENTICATED ROUTES
// ============================================================

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard Redirect
    Route::get('/dashboard', function () {
        $user = Auth::user();
        
        if ($user->isStudent()) {
            return redirect()->route('student.dashboard');
        } elseif ($user->isUniversity()) {
            return redirect()->route('university.dashboard');
        } elseif ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        
        return redirect()->route('home');
    })->name('dashboard');
    
    // ========== TWO-FACTOR AUTH ==========
    Route::prefix('2fa')->name('2fa.')->group(function () {
        Route::get('/verify', [TwoFactorAuthController::class, 'show'])->name('verify');
        Route::post('/verify', [TwoFactorAuthController::class, 'verify'])->name('verify.post');
        Route::post('/resend', [TwoFactorAuthController::class, 'resend'])->name('resend');
        Route::get('/setup', [TwoFactorAuthController::class, 'setup'])->name('setup');
        Route::post('/enable', [TwoFactorAuthController::class, 'enable'])->name('enable');
        Route::post('/disable', [TwoFactorAuthController::class, 'disable'])->name('disable');
    });
    
    // ========== PAYMENT ROUTES (Protected) ==========
    Route::prefix('payment')->name('payment.')->group(function () {
        Route::get('/check/{reference}', [PaymentController::class, 'checkStatus'])->name('check');
    });
});

// ============================================================
// 6. STUDENT ROUTES
// ============================================================

Route::middleware(['auth', 'verified'])->prefix('student')->name('student.')->group(function () {
    
    $checkStudent = function() {
        if (Auth::user()->role !== 'student') {
            abort(403, 'Access denied. You must be a student.');
        }
    };
    
    // Dashboard
    Route::get('/dashboard', function () use ($checkStudent) {
        $checkStudent();
        return app()->make(StudentDashboardController::class)->index();
    })->name('dashboard');
    
    // ========== APPLICATIONS ==========
    Route::prefix('applications')->name('applications.')->group(function () use ($checkStudent) {
        // Index - List all applications
        Route::get('/', function () use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentApplicationController::class)->index(request());
        })->name('index');

        // Create - Show create form
        Route::get('/create', function () use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentApplicationController::class)->create();
        })->name('create');

        // Store - Save new application
        Route::post('/store', function () use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentApplicationController::class)->store(request());
        })->name('store');

        // Payment Status - Check payment status via AJAX (MUST be before {application})
        Route::get('/{application}/payment-status', function ($application) use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentApplicationController::class)->checkPaymentStatus($application);
        })->name('payment-status');

        // Retry Payment - Retry failed payment (MUST be before {application})
        Route::get('/{application}/retry-payment', function ($application) use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentApplicationController::class)->retryPayment($application);
        })->name('retry-payment');

        // Edit - Show edit form (MUST be before {application})
        Route::get('/{application}/edit', function ($application) use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentApplicationController::class)->edit($application);
        })->name('edit');

        // Download - Download document from application (MUST be before {application})
        Route::get('/{application}/download/{document}', function ($application, $document) use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentApplicationController::class)->downloadDocument($document);
        })->name('download');

// Show - View single application (catch-all - MUST be last for this prefix)
        Route::get('/{application}', function ($application) use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentApplicationController::class)->show($application);
        })->name('show');

        // Update - Update application
        Route::post('/{application}', function ($application) use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentApplicationController::class)->update(request(), $application);
        })->name('update');

        // Destroy - Delete application
        Route::delete('/{application}', function ($application) use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentApplicationController::class)->destroy($application);
        })->name('destroy');
    });
    
    // ========== DOCUMENTS ==========
    Route::prefix('documents')->name('documents.')->group(function () use ($checkStudent) {
        Route::get('/', function () use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentDocumentController::class)->index();
        })->name('index');
        
        Route::post('/upload', function () use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentDocumentController::class)->upload(request());
        })->name('upload');
        
        Route::delete('/{document}', function ($document) use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentDocumentController::class)->destroy($document);
        })->name('destroy');
    });
    
    // ========== PROFILE ==========
    Route::prefix('profile')->name('profile.')->group(function () use ($checkStudent) {
        Route::get('/', function () use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentProfileController::class)->show();
        })->name('show');
        
        Route::get('/edit', function () use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentProfileController::class)->edit();
        })->name('edit');
        
        Route::put('/update', function () use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentProfileController::class)->update(request());
        })->name('update');
        
        Route::put('/password', function () use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentProfileController::class)->updatePassword(request());
        })->name('password');
        
        Route::post('/avatar', function () use ($checkStudent) {
            $checkStudent();
            return app()->make(StudentProfileController::class)->updateAvatar(request());
        })->name('avatar');
    });
});

// ============================================================
// 7. UNIVERSITY ROUTES
// ============================================================

Route::middleware(['auth', 'verified'])->prefix('university')->name('university.')->group(function () {
    $checkUniversity = function() {
        if (Auth::user()->role !== 'university') {
            abort(403, 'Access denied. You must be a university.');
        }
    };
    
    Route::get('/dashboard', function () use ($checkUniversity) {
        $checkUniversity();
        return app()->make(UniversityDashboardController::class)->index();
    })->name('dashboard');
    
    Route::prefix('applications')->name('applications.')->group(function () use ($checkUniversity) {
        Route::get('/', function () use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityApplicationController::class)->index(request());
        })->name('index');
        
        Route::get('/export', function () use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityApplicationController::class)->exportApplications();
        })->name('export');
        
        // Sub-routes with {application} param MUST be before the catch-all {application} route
        Route::post('/{application}/status', function ($application) use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityApplicationController::class)->updateStatus(request(), $application);
        })->name('status');
        
        Route::get('/{application}/download/{document}', function ($application, $document) use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityApplicationController::class)->downloadDocument($document);
        })->name('download');
        
        // Show - catch-all {application} route MUST be last
        Route::get('/{application}', function ($application) use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityApplicationController::class)->show($application);
        })->name('show');
    });
    
    Route::prefix('profile')->name('profile.')->group(function () use ($checkUniversity) {
        Route::get('/', function () use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityProfileController::class)->show();
        })->name('show');
        
        Route::get('/edit', function () use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityProfileController::class)->edit();
        })->name('edit');
        
        Route::put('/update', function () use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityProfileController::class)->update(request());
        })->name('update');
        
        Route::put('/password', function () use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityProfileController::class)->updatePassword(request());
        })->name('password');
    });
    
    Route::prefix('reports')->name('reports.')->group(function () use ($checkUniversity) {
        Route::get('/', function () use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityReportController::class)->index();
        })->name('index');
        
        Route::get('/generate', function () use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityReportController::class)->generate();
        })->name('generate');
        
        Route::get('/download/{report}', function ($report) use ($checkUniversity) {
            $checkUniversity();
            return app()->make(UniversityReportController::class)->download($report);
        })->name('download');
    });
});

// ============================================================
// 8. ADMIN ROUTES
// ============================================================

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    $checkAdmin = function() {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. You must be an admin.');
        }
    };
    
    Route::get('/dashboard', function () use ($checkAdmin) {
        $checkAdmin();
        return app()->make(AdminController::class)->dashboard();
    })->name('dashboard');
    
    Route::prefix('settings')->name('settings.')->group(function () use ($checkAdmin) {
        Route::get('/', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminController::class)->settings();
        })->name('index');
        
        Route::post('/update', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminController::class)->updateSettings(request());
        })->name('update');
        
        Route::get('/backup', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminController::class)->backup();
        })->name('backup');
        
        Route::post('/restore', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminController::class)->restore(request());
        })->name('restore');
    });
    
    Route::prefix('logs')->name('logs.')->group(function () use ($checkAdmin) {
        Route::get('/', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminController::class)->logs();
        })->name('index');
        
        Route::get('/download', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminController::class)->downloadLog();
        })->name('download');
        
        Route::delete('/clear', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminController::class)->clearLog();
        })->name('clear');
    });
    
    Route::resource('universities', UniversityManagementController::class);
    Route::post('universities/{university}/toggle-status', [UniversityManagementController::class, 'toggleStatus'])->name('universities.toggle-status');
    Route::get('universities/{university}/courses', [UniversityManagementController::class, 'getCourses'])->name('universities.courses');
    
    Route::resource('students', StudentManagementController::class);
    Route::post('students/{student}/toggle-status', [StudentManagementController::class, 'toggleStatus'])->name('students.toggle-status');
    Route::get('students/{student}/applications', [StudentManagementController::class, 'applications'])->name('students.applications');
    
    Route::resource('courses', CourseManagementController::class);
    Route::post('courses/{course}/toggle-status', [CourseManagementController::class, 'toggleStatus'])->name('courses.toggle-status');
    Route::get('courses/{course}/universities', [CourseManagementController::class, 'getUniversities'])->name('courses.universities');
    
    Route::prefix('applications')->name('applications.')->group(function () use ($checkAdmin) {
        Route::get('/', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminApplicationController::class)->index(request());
        })->name('index');
        
        Route::get('/export', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminApplicationController::class)->export();
        })->name('export');
        
        Route::post('/bulk-status', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminApplicationController::class)->bulkStatusUpdate(request());
        })->name('bulk-status');
        
        // Sub-routes with {application} param MUST be before the catch-all {application} route
        Route::get('/{application}/verify-payment', function ($application) use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminApplicationController::class)->showPaymentVerification($application);
        })->name('verify-payment');
        
        Route::post('/{application}/verify-payment', function ($application) use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminApplicationController::class)->verifyPayment(request(), $application);
        })->name('verify-payment.post');
        
        Route::post('/{application}/status', function ($application) use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminApplicationController::class)->updateStatus(request(), $application);
        })->name('update-status');
        
        Route::get('/{application}/download/{document}', function ($application, $document) use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminApplicationController::class)->downloadDocument($document);
        })->name('download');
        
        // Show - catch-all {application} route MUST be last
        Route::get('/{application}', function ($application) use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminApplicationController::class)->show($application);
        })->name('show');
    });
    
    Route::prefix('payments')->name('payments.')->group(function () use ($checkAdmin) {
        Route::get('/', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(PaymentManagementController::class)->index();
        })->name('index');
        
        Route::get('/{payment}', function ($payment) use ($checkAdmin) {
            $checkAdmin();
            return app()->make(PaymentManagementController::class)->show($payment);
        })->name('show');
        
        Route::post('/{payment}/refund', function ($payment) use ($checkAdmin) {
            $checkAdmin();
            return app()->make(PaymentManagementController::class)->refund($payment);
        })->name('refund');
        
        Route::get('/export', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(PaymentManagementController::class)->export();
        })->name('export');
    });
    
    Route::prefix('analytics')->name('analytics.')->group(function () use ($checkAdmin) {
        Route::get('/', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AnalyticsController::class)->index();
        })->name('index');
        
        Route::get('/data', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AnalyticsController::class)->getData();
        })->name('data');
        
        Route::get('/export', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AnalyticsController::class)->export();
        })->name('export');
    });
    
    Route::prefix('reports')->name('reports.')->group(function () use ($checkAdmin) {
        Route::get('/', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminReportController::class)->index();
        })->name('index');
        
        Route::get('/generate', function () use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminReportController::class)->generate();
        })->name('generate');
        
        Route::get('/download/{report}', function ($report) use ($checkAdmin) {
            $checkAdmin();
            return app()->make(AdminReportController::class)->download($report);
        })->name('download');
    });
});

// ============================================================
// 9. API ROUTES
// ============================================================

Route::prefix('api')->name('api.')->group(function () {
    Route::get('/countries', function() {
        return response()->json(\App\Models\Country::where('is_active', true)->get());
    });
    
    Route::get('/courses', function() {
        return response()->json(\App\Models\Course::where('is_active', true)->get());
    });
    
    Route::get('/universities/{university}/courses', function($universityId) {
        $university = \App\Models\University::with('courses')->find($universityId);
        return response()->json($university ? $university->courses : []);
    });
    
    Route::get('/payment/status/{reference}', [PaymentController::class, 'apiStatus'])
        ->name('api.payment.status');
});

// ============================================================
// 10. FALLBACK ROUTE
// ============================================================

Route::fallback(function () {
    return view('errors.404');
});