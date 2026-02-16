<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceproviderController;
use App\Http\Controllers\TestController;
use App\Models\Serviceprovider;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CookieConsentController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;

// Route::get('/', function () {
//     return view('app.index');
// })->name('home');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {

    // Service provider registration form
    Route::get('/serviceprovider', [ServiceproviderController::class, 'create'])->name('serviceprovider.create');

    // Service provider store action
    Route::post('/serviceproviders', [ServiceproviderController::class, 'store'])->name('serviceproviders.store');

    // Optional: view/update own service provider info
    Route::get('/serviceproviders/{id}/edit', [ServiceproviderController::class, 'edit'])->name('serviceprovider.edit');
    Route::post('/serviceproviders/{id}/update', [ServiceproviderController::class, 'update'])->name('serviceprovider.update');
});


Route::middleware(['auth', 'admin'])->group(function () {
    // Route::get('/admin/dashboard', function () {
    //     return view('admin.dashboard');
    // });

    // Route::get('/admin/users', function () {
    //     return view('admin.users');
    // });

    // Add more routes that should only be accessible to admins
    Route::get('/admin/pendingOnboardingList', [AdminController::class, 'index'])->name('admin_onboarding');
    Route::get('/admin/approvedProviders', [AdminController::class, 'approvedProviders'])->name('admin_approved_providers');
    Route::get('/admin/archakas/{id}', [AdminController::class, 'onboardingActionView'])->name('admin_onboarding_view');
    Route::post('/admin/archakas/{id}', [AdminController::class, 'onboardingActionUpdate'])->name('admin_onboarding_update');
    Route::get('/admin/bulkOnboarding', [AdminController::class, 'bulkOnboarding'])->name('admin_bulk_onboarding');
    Route::post('/admin/bulkOnboarding', [ServiceproviderController::class, 'import'])->name('admin_bulk_onboarding_import');
    Route::post('/serviceproviders/{id}/image_update', [ServiceproviderController::class, 'updateImage'])->name('serviceprovider.image_update');
    Route::get('/serviceproviders/{id}/certificate', [ServiceproviderController::class, 'getCertificate'])->name('serviceprovider.certificate');
    Route::get('/serviceproviders/{id}/aadhar', [ServiceproviderController::class, 'getAadhar'])->name('serviceprovider.aadhar');
    Route::get('/serviceproviders/{id}/business_photo', [ServiceproviderController::class, 'getBusinessPhoto'])->name('serviceprovider.business_photo');
    Route::get('/serviceproviders/{id}/business_video', [ServiceproviderController::class, 'getBusinessVideo'])->name('serviceprovider.business_video');
    Route::get('/serviceproviders/{id}/edit', [AdminController::class, 'onboardingActionView'])->name('serviceprovider.admin_editing');
    Route::post('/serviceproviders/update', [ServiceproviderController::class, 'update'])->name('serviceproviders.update');
    Route::get('/admin/serviceproviders/onboard', [ServiceproviderController::class, 'getAdminOnboarding'])->name('admin_serviceproviders_onboard');
    
});

Route::post('/contact-send', [ContactController::class, 'send'])
    ->name('contact.send');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::middleware(['auth'])->group(function () {
    Route::post(
        '/admin/onboarding/bulk-delete',
        [AdminController::class, 'bulkDelete']
    )->name('admin.onboarding.bulkDelete');
});

Route::middleware(['auth'])->get('/dashboard', function () {
    return redirect()->route('home');
})->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/serviceproviders', [ServiceproviderController::class, 'index'])->name('onboarding');

    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');
    // Route::get('/onboarding', function () {
    //     return view('app.serviceprovider');
    // })->name('onboarding');
    Route::get('/serviceproviders', [ServiceproviderController::class, 'index'])->name('onboarding');
    Route::post('/serviceproviders', [ServiceproviderController::class, 'store'])->name('serviceproviders.store');
    // Route::resource('serviceproviders', ServiceproviderController::class);
    Route::get('/subscribe', [SubscriptionController::class, 'index'])->name('subscribe');
    Route::post('/create-subscription', [RazorpayController::class, 'createSubscription']);
    Route::post('/update-subscription', [RazorpayController::class, 'updateSubscription']);
    Route::post('/razorpay-webhook', [RazorpayController::class, 'handleWebhook']);
    Route::get('/serviceproviders/{id}/image', [ServiceproviderController::class, 'getImage'])->name('serviceprovider.image');
    Route::get('/search-archakas', [ServiceproviderController::class, 'getSearchArchakas'])->name('search-archakas');
    Route::get('/list-archakas', [ServiceproviderController::class, 'getListArchakas'])->name('list-archakas');

});

Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->name('newsletter.store');
/* Test Routes */
Route::get('/test/createuser', [TestController::class, 'createUser'])->name('test_createUser');

// Route::resource('serviceproviders', Serviceprovider::class)->middleware(['auth:sanctum', 'verified']);

Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/login', [AuthController::class, 'index'])->name('login-page');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/accept-cookies', [CookieConsentController::class, 'acceptCookies']);

Route::get('/registration', function () {
    return view('auth.register');
})->name('registration_page');
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
// Route::get('/login_page', function () {
//     return view('auth.login');
// })->name('login_page');
