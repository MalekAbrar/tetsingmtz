<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\ThemeSettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\FooterSettingController;
use App\Http\Controllers\Admin\NavigationLinkController;
use App\Http\Controllers\Admin\AdminDashboardController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/admin/sliders/test', function () {
    return 'Slider route works!';
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('sliders', SliderController::class);
});

Route::get('/admin/sliders/test', function () {
    return 'Slider route works!';
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
});

Route::get('/', function () {
    return view('frontend.home'); // ya jo bhi view file ka naam hai
});

use App\Http\Controllers\Admin\SettingController;

// Route::get('/admin/theme', [SettingController::class, 'edit'])->name('admin.theme.edit');
Route::post('/admin/theme', [SettingController::class, 'update'])->name('admin.theme.update');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Route::get('/theme', [ThemeSettingController::class, 'edit'])->name('theme.edit');
    Route::put('/theme', [ThemeSettingController::class, 'update'])->name('theme.update');
});
Route::get('admin/theme', [ThemeSettingController::class, 'index'])->name('admin.theme.index');
Route::post('admin/theme/update', [ThemeSettingController::class, 'update'])->name('admin.theme.update');
use App\Http\Controllers\FrontendController;

Route::post('/contact', [HomeController::class, 'contact'])->name('Frontend.contact');

// Route::get('/contact' [HomeController::class, 'data']);
Route::get('/admin/contact', [HomeController::class, 'data'])->name('admin.contact');

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::resource('career', \App\Http\Controllers\Admin\CareerController::class);
});
Route::prefix('admin')
     ->name('admin.')       // <-- Add this line
     ->middleware(['auth'])
     ->group(function () {
         Route::resource('career', \App\Http\Controllers\Admin\CareerController::class);
     });
Route::prefix('admin')
     ->name('admin.')
     ->middleware(['auth'])
     ->group(function () {
         Route::resource('career', \App\Http\Controllers\Admin\CareerController::class);
     });
     use App\Http\Controllers\NewsletterController;
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

//login
use App\Http\Controllers\Auth\AuthenticatedSessionController;
Route::get('/admin', [AuthenticatedSessionController::class, 'create'])->name('auth.login');
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});

// use App\Http\Controllers\Admin\AdminDashboardController;
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
});

use App\Http\Controllers\Auth\CustomAuthController;

Route::get('/login', [CustomAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomAuthController::class, 'login']);
Route::post('/logout', [CustomAuthController::class, 'logout'])->name('logout');

Route::get('/register', [CustomAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [CustomAuthController::class, 'register']);
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    // Add more admin routes here
});

Route::get('/admin/footer', [FooterSettingController::class, 'edit'])->name('admin.footer.edit');
Route::post('/admin/footer', [FooterSettingController::class, 'update'])->name('admin.footer.update');


Route::prefix('admin/navigation')->name('admin.nav.')->group(function () {
    Route::get('/', [NavigationLinkController::class, 'index'])->name('index');
    Route::post('/', [NavigationLinkController::class, 'store'])->name('store');
    Route::delete('/{id}', [NavigationLinkController::class, 'destroy'])->name('destroy');
});


use App\Http\Controllers\Admin\ProjectController;

Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::resource('projects', ProjectController::class);
});

use App\Http\Controllers\TestimonialController;

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('testimonials', TestimonialController::class);
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::resource('performance-stats', \App\Http\Controllers\Admin\PerformanceStatController::class);
});
use App\Http\Controllers\Admin\PerformanceStatController;

Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::resource('performance-stats', PerformanceStatController::class);
});
use App\Http\Controllers\Admin\AboutSectionController;

// Route::prefix('admin')->middleware('auth')->group(function () {
//     Route::resource('about-sections', AboutSectionController::class)->only(['index', 'edit', 'update']);
// });

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::resource('about-sections', AboutSectionController::class);
});

Route::resource('about-sections', AboutSectionController::class)->only(['index', 'edit', 'update']);

Route::resource('projects', ProjectController::class)->except(['show']);


Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
});

// Route::resource('testimonials', \App\Http\Controllers\Admin\TestimonialController::class);

// use App\Http\Controllers\FrontendController;

// Route::get('/', [FrontendController::class, 'home'])->name('home');


use App\Http\Controllers\Admin\ServiceController;

Route::get('/', [ServiceController::class, 'showFrontend'])->name('home');



