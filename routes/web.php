<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Seller\SellerController;
use App\Http\Controllers\Seller\SellerProductController;
use App\Http\Controllers\Product\ProductPageController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\Seller\BecomeSellerController;
       
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryAttributeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;



use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;

use Illuminate\Foundation\Auth\EmailVerificationRequest;


use App\Http\Controllers\Customer\CustomerProductController;
use App\Http\Controllers\Customer\ReportController;

use App\Http\Controllers\PublicSellerController;



Route::get('/', [CustomerProductController::class, 'index'])
    ->name('home');
    

Route::prefix('products')->name('customer.products.')->group(function () {

    Route::get('/', [CustomerProductController::class, 'index'])
        ->name('index');

    Route::get('/{product:slug}', [CustomerProductController::class, 'show'])
        ->name('show');

});

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/home');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
 
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');


Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
 
    $status = Password::sendResetLink(
        $request->only('email')
    );
 
    return $status === Password::ResetLinkSent
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->middleware('guest')->name('password.email');

Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', ['token' => $token]);
})->middleware('guest')->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);
 
    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function (User $user, string $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));
 
            $user->save();
 
            event(new PasswordReset($user));
        }
    );
 
    return $status === Password::PasswordReset
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->middleware('guest')->name('password.update');


// Registration routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store']);
});

// lOGIN ROUTES
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AdminLoginController::class, 'index'])->
    name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->
    name('admin.login.submit');
Route::post('admin/logout', [AdminLoginController::class, 'logout'])->
    name('admin.logout');




Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::get('/products/{product}/report',
            [ReportController::class, 'reportProduct']
        )->name('products.report');

        Route::get('/sellers/{seller}/report',
            [ReportController::class, 'reportSeller']
        )->name('sellers.report');

        Route::post('/reports',
            [ReportController::class, 'store']
        )->middleware('throttle:5,1')
         ->name('reports.store');

        Route::get('/sellers/{seller}/profile', [
            PublicSellerController::class,
            'show'
        ])->name('sellers.profile');

    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/products', [AdminProductController::class, 'index'])
            ->name('products.index');

             

        Route::get('/products/{product}', [AdminProductController::class, 'show'])
            ->name('products.show');

        Route::patch('/products/{product}/approve', [AdminProductController::class, 'approve'])
            ->name('products.approve');

        Route::patch('/products/{product}/reject', [AdminProductController::class, 'reject'])
            ->name('products.reject');

            // user
        Route::get('/users/create', [UserController::class, 'create'])
            ->name('users.create');
        Route::post('/users/create', [UserController::class, 'store'])
            ->name('users.store');
        Route::resource('categories', CategoryController::class);

        Route::patch('/categories/{category}/toggle-status',[CategoryController::class, 'toggleStatus'])
            ->name('categories.toggle-status');
        Route::patch('/categories/{category}/toggle-status',[CategoryController::class, 'toggleStatus'])
                ->name('categories.toggle-status');
        Route::patch('/users/{user}/suspend', [UserController::class, 'suspend'])
            ->name('users.suspend');
        Route::patch('/users/{user}/verify-email', [UserController::class, 'verifyEmail'])
            ->name('users.verify-email');
        Route::patch('/users/{user}/reject', [UserController::class, 'reject'])
            ->name('users.reject');
        Route::patch('/users/{user}/activate', [UserController::class, 'activate'])
            ->name('users.activate');
        Route::prefix('categories/{category}/attributes')
            ->name('categories.attributes.')
            ->group(function () {
                Route::get('/', [CategoryAttributeController::class, 'index'])
                    ->name('index');

                Route::get('/create', [CategoryAttributeController::class, 'create'])
                    ->name('create');

                Route::post('/', [CategoryAttributeController::class, 'store'])
                    ->name('store');

                Route::get('/{attribute}/edit', [CategoryAttributeController::class, 'edit'])
                    ->name('edit');

                Route::put('/{attribute}', [CategoryAttributeController::class, 'update'])
                    ->name('update');

                Route::delete('/{attribute}', [CategoryAttributeController::class, 'destroy'])
                    ->name('destroy');

                Route::patch('/{attribute}/toggle-status', [CategoryAttributeController::class, 'toggleStatus'])
                    ->name('toggle-status');
            });

});

Route::middleware(['auth', 'role:seller'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {

        Route::resource('products', SellerProductController::class);
        Route::get('dashboard', [SellerProductController::class, 'index']) ->name('dashboard');
        Route::patch(
            'products/{product}/toggle-status',
            [ProductController::class, 'toggleStatus']
        )->name('products.toggle-status');

        Route::get(
            'categories/{category}/attributes',
            [ProductController::class, 'categoryAttributes']
        )->name('categories.attributes');

});



Route::middleware(['auth'])
    ->prefix('become-a-seller')
    ->name('seller.onboarding.')
    ->group(function () {
        Route::get('/', [BecomeSellerController::class, 'create'])
            ->name('create');

        Route::post('/', [BecomeSellerController::class, 'store'])
            ->name('store');
    });



