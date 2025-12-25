<?php

use App\Http\Controllers\Admin\AboutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuth;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SiteSettingController;


use Illuminate\Support\Facades\Artisan;

Route::get('/clear-cache-now', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    Artisan::call('optimize:clear');

    return 'Laravel cache cleared.';
});


// Mail Templates
Route::prefix('admin/mail-templates/')->group(function () {
    Route::get('admin-forgot-otp', function () {
        return view('mailTemplates.adminForgotOtp');
    });
    Route::get('admin-register', function () {
        return view('mailTemplates.adminRegister');
    });

    Route::get('user-wellcome', function () {
        return view('mailTemplates.userWellcome');
    });
    Route::get('user-mail-verification', function () {
        return view('mailTemplates.userMailVerification');
    });
});

Route::prefix('admin')->group(function () {

    Route::get('form', function () {
        return view('admin.form');
    })->name('admin.form');
    Route::get('table', function () {
        return view('admin.table');
    })->name('admin.table');

    // Login Register
    Route::get('login', [PageController::class, 'login'])->name('admin.login');
    Route::post('login', [AdminAuth::class, 'loginAction'])->name('admin.login.action');
    Route::get('register/{email}', [PageController::class, 'register'])->name('admin.register');
    Route::post('register', [AdminAuth::class, 'registerAction'])->name('admin.register.action');
    Route::get('logout', [AdminAuth::class, 'logout'])->name('admin.logout');
    // Forgot Password
    Route::get('forgot', [PageController::class, 'forgot'])->name('admin.forgot');
    Route::post('forgot-sendOtp', [AdminAuth::class, 'sendOtp'])->name('admin.forgot.send');
    // OTP Verify
    Route::get('otp/{email}', [PageController::class, 'otpForm'])->name('admin.forgot.otp');
    Route::post('verify-otp', [AdminAuth::class, 'verifyOtp'])->name('admin.forgot.otp.verify');
    // Reset Password
    Route::get('reset-password', [PageController::class, 'resetForm'])->name('admin.password.reset');
    Route::post('reset-password', [AdminAuth::class, 'resetPassword'])->name('admin.password.update');
});


Route::middleware(['isLogin', 'isActive'])->prefix('admin')->group(function () {

    Route::get('/', [PageController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('profile-settings', [PageController::class, 'profile'])->name('admin.profile');
    Route::post('profile-settings-update/{id}', [AdminController::class, 'profileUpdate'])->name('admin.profile.update');
    Route::post('profile-password-update/{id}', [AdminController::class, 'changepassword'])->name('admin.profile.changepassword');




    // About Admin Management
    Route::get('about-group-profile', [AboutController::class, 'showAboutGroupProfile'])->name('admin.about.groupprofile');
    Route::post('update-about-group-profile', [AboutController::class, 'aboutGroupProfileUpdate'])->name('admin.about-group-profile.update');




    // ----- ** Superadmin Access Start ***** -----//
    Route::get('manage-admin', [PageController::class, 'manageAdmin'])->name('admin.admins')->middleware('isAdmin:superadmin');
    Route::prefix('admin')->name('admin.admins.')->middleware('isAdmin:superadmin')->group(function () {
        Route::post('add', [AdminController::class, 'addAdmin'])->name('add');
        Route::post('update', [AdminController::class, 'updateAdmin'])->name('update');
        Route::post('status', [AdminController::class, 'status'])->name('status');
        Route::post('delete', [AdminController::class, 'deleteAdmin'])->name('delete');
    });


    Route::get('site-setting', [PageController::class, 'siteSetting'])->name('admin.sitesetting')->middleware('isAdmin:superadmin');
    Route::post('site-setting-update', [SitesettingController::class, 'siteUpdate'])->name('admin.sitesetting.update');
    Route::get('mail-setting', [PageController::class, 'mailSetting'])->name('admin.mailsetting')->middleware('isAdmin:superadmin');
    Route::post('mail-settings', [SitesettingController::class, 'mailUpdate'])->name('admin.mailsetting.update');

    // ----- ** Superadmin Access End ***** -----//







});
