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
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Seller\SellerController;
use App\Http\Controllers\Seller\SellerProductController;
use App\Http\Controllers\Product\ProductPageController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\Seller\BecomeSellerController;
       
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryAttributeController;
 use App\Http\Controllers\Admin\ReportController as AdminReportController;
 use App\Http\Controllers\Admin\PromotionPackageController;
 use App\Http\Controllers\Admin\ReferralManagementController;

 use App\Http\Controllers\Customer\ReportController;
 use App\Http\Controllers\NotificationController;
;
 
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

use Illuminate\Auth\Events\Registered;

use Illuminate\Support\Facades\URL;


use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;

use App\Http\Controllers\Customer\CustomerProductController;
use App\Http\Controllers\Customer\CategoryController as CustomerCategoryController;

use App\Http\Controllers\PublicSellerController;

use App\Http\Controllers\Seller\PromotionController;
use App\Http\Controllers\ReferralController;

use App\Http\Controllers\LocationController as LocationPlaceholderController;

Route::middleware(['auth', 'verified'])->group(function () {

   

});

//Guest/users Routes
// Home Route
Route::get('/', [IndexController::class, 'index'])->name('home');
// products route - display all products
Route::get('products', [CustomerProductController::class, 'index']) ->name('products.index'); 
Route::get('products/{product:slug}', [CustomerProductController::class, 'show'])
        ->name('products.show');
Route::get('/products/{product:slug}/contact',
    [ProductPageController::class, 'showContact'])
    ->middleware('auth')
    ->name('products.contact');

Route::get('/categories/{category:slug}', [CustomerCategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

//  returns the email verification notice
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

//route that will handle requests generated when 
// the user clicks the email verification link that was emailed to them

Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {

    $user = User::findOrFail($id);

    // Validate signed URL
    if (!URL::hasValidSignature(request())) {
        abort(403, 'Invalid or expired verification link.');
    }

    // Validate email hash
    if (!hash_equals(
        sha1($user->getEmailForVerification()),
        $hash
    )) {
        abort(403, 'Invalid verification link.');
    }

    if (!$user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();

        event(new \Illuminate\Auth\Events\Verified($user));
    }

    return redirect()->route('login')
        ->with('success', 'Email verified successfully. You can now log in.');

})
->middleware('signed')->name('verification.verify');

// define a route to allow the user to request that the verification email be resent
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
 
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');



Route::post('/email/resend-verification', function (Request $request) {

    $request->validate([
        'email' => ['required', 'email'],
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return back()->with('error', 'Unable to process your request.');
    }

    if ($user->hasVerifiedEmail()) {
        return back()->with('info', 'Your email is already verified. You can log in.');
    }

    // Send a new verification link
    $user->sendEmailVerificationNotification();

    return back()->with(
        'success',
        'A new verification link has been sent to your email.'
    );

})->middleware('throttle:3,1')->name('verification.resend');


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

Route::get('/locations/counties', [LocationPlaceholderController::class, 'counties'])
    ->name('locations.counties');

Route::get('/locations/counties/{county}/sub-counties',
    [LocationPlaceholderController::class, 'subCounties'])
    ->name('locations.subcounties');

Route::get('/locations/sub-counties/{subCounty}/wards',
    [LocationPlaceholderController::class, 'wards'])
    ->name('locations.wards');

Route::get('/locations/wards/{ward}/areas',
    [LocationPlaceholderController::class, 'areas'])
    ->name('locations.areas');

Route::middleware(['auth', 'role:customer', 'verified'])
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

        Route::get('/my-reports', [
            ReportController::class, 'myReports'])
        ->middleware(['auth','verified'])
        ->name('reports.index');

        Route::get('/seller/create', [BecomeSellerController::class, 'create'])
            ->name('create');

        Route::post('/', [BecomeSellerController::class, 'store'])
            ->name('onboarding.store');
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

            // reports
             Route::get('/reports', [AdminReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{report}', [AdminReportController::class, 'show'])
            ->name('reports.show');

        Route::patch('/reports/{report}', [AdminReportController::class, 'update'])
            ->name('reports.update');
           
        Route::get('/notifications', [
            NotificationController::class,
            'index'
        ])->name('notifications.index');

        Route::get('/notifications', [NotificationController::class, 'index'])
                    ->name('notifications.index');

                Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
                    ->name('notifications.read-all');

                Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
                    ->name('notifications.read');

                Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])
                    ->name('notifications.destroy');

                    Route::get('/referrals', [
            ReferralManagementController::class,
            'index'
        ])->name('referrals.index');

        Route::put('/referrals/settings', [
            ReferralManagementController::class,
            'updateSettings'
        ])->name('referrals.settings');

        Route::post('/referrals/{referral}/approve', [
            ReferralManagementController::class,
            'approve'
        ])->name('referrals.approve');

        Route::post('/referrals/{referral}/reject', [
            ReferralManagementController::class,
            'reject'
        ])->name('referrals.reject');

        Route::post('/referrals/{referral}/flag', [
            ReferralManagementController::class,
            'flag'
        ])->name('referrals.flag');

        Route::post('/referrals/users/{user}/adjust-points', [
            ReferralManagementController::class,
            'adjustPoints'
        ])->name('referrals.adjust-points');

        Route::post('/referrals/users/{user}/toggle-status', [
            ReferralManagementController::class,
            'toggleUserStatus'
        ])->name('referrals.toggle-status');

        // Advertising packages
        Route::get('/promotion-packages', [
            PromotionPackageController::class,
            'index'
        ])->name('promotion-packages.index');

        Route::post('/promotion-packages', [
            PromotionPackageController::class,
            'store'
        ])->name('promotion-packages.store');

        Route::put('/promotion-packages/{package}', [
            PromotionPackageController::class,
            'update'
        ])->name('promotion-packages.update');

        Route::delete('/promotion-packages/{package}', [
            PromotionPackageController::class,
            'destroy'
        ])->name('promotion-packages.destroy');

         Route::get('/locations', [LocationController::class, 'index'])
            ->name('locations.index');

        Route::post('/locations', [LocationController::class, 'store'])
            ->name('locations.store');

        Route::put('/locations/{type}/{id}', [LocationController::class, 'update'])
            ->name('locations.update');

        Route::delete('/locations/{type}/{id}', [LocationController::class, 'destroy'])
            ->name('locations.destroy');
});

Route::middleware(['auth', 'role:seller', 'verified'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {

        
        Route::get('dashboard', [SellerProductController::class, 'index']) ->name('dashboard');
        Route::patch(
            'products/{product}/toggle-status',
            [ProductController::class, 'toggleStatus']
        )->name('products.toggle-status');

        Route::get(
            'categories/{category}/attributes',
            [ProductController::class, 'categoryAttributes']
        )->name('categories.attributes');

         // Seller verification pending page
        Route::get('/verification-pending', function () {
            return view('seller.verification.pending');
        })->name('verification.pending');

        // Protected seller routes
        Route::middleware('seller.verified')->group(function () {

            Route::resource('products', SellerProductController::class);

        });

        Route::get('/products/{product}/promote', [
            PromotionController::class,
            'create'
        ])->name('promotions.create');

        Route::post('/products/{product}/promote/points', [
            PromotionController::class,
            'payWithPoints'
        ])->name('promotions.points');

        Route::post('/products/{product}/promote/mpesa', [
            PromotionController::class,
            'payWithMpesa'
        ])->name('promotions.mpesa');

        Route::get('/promotion-payments/{payment}', [
            PromotionController::class,
            'paymentStatus'
        ])->name('promotions.payment-status');

       

});

Route::middleware(['auth', 'verified'])->group(function(){
       Route::get('/my-referrals', [ReferralController::class, 'index'])
        ->name('referrals.index');

        // Redeem points
        Route::post('/promotions/redeem', [PromotionController::class, 'redeem'])
            ->name('promotions.redeem');
});


use App\Http\Controllers\SupportController;
use App\Http\Controllers\Admin\SupportTicketController as AdminSupportTicketController;

// Public Help Centre
Route::get('/help', [SupportController::class, 'index'])
    ->name('support.index');

Route::get('/help/contact', [SupportController::class, 'create'])
    ->name('support.create');

Route::post('/help/contact', [SupportController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('support.store');

// Registered users can view and reply to their own tickets
Route::middleware('auth')->prefix('support')->name('support.')->group(function () {
    Route::get('/tickets', [SupportController::class, 'tickets'])
        ->name('tickets');

    Route::get('/tickets/{ticket}', [SupportController::class, 'show'])
        ->name('tickets.show');

    Route::post('/tickets/{ticket}/reply', [SupportController::class, 'reply'])
        ->name('tickets.reply');
});

// Admin support management
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/support')
    ->name('admin.support.')
    ->group(function () {
        Route::get('/', [AdminSupportTicketController::class, 'index'])
            ->name('index');

        Route::get('/{ticket}', [AdminSupportTicketController::class, 'show'])
            ->name('show');

        Route::post('/{ticket}/reply', [AdminSupportTicketController::class, 'reply'])
            ->name('reply');

        Route::patch('/{ticket}/status', [AdminSupportTicketController::class, 'updateStatus'])
            ->name('status');
    });
