<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LabFormController;
use App\Http\Controllers\LabNoteController;
use App\Http\Controllers\LabPageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportingController;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// Redirect root URL directly to login and register page (or Profile Management if signed in)
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('profile.index')
        : redirect()->route('auth.login');
})->name('home');

// Guest-Only Auth Routes (Log In, Sign Up, Password Reset)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'authenticate'])->middleware('throttle:login')->name('auth.authenticate');
    Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/register', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('auth.store');
    Route::get('/forgot-password', [AuthController::class, 'forgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'emailResetLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'updatePassword'])->middleware('throttle:5,1')->name('password.update');
});

// Protected Application Routes — Users MUST Log In Before Accessing Any Module
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // Email Verification
    Route::get('/email/verify', fn () => view('auth.verify'))->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return to_route('profile.index')->with('status', 'Your email address is verified.');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Verification link sent.');
    })->middleware('throttle:6,1')->name('verification.send');

    // Module 4: User Profile Management (Parent & NGO Profile + Child CRUD)
    Route::get('/profile-management', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile-management/account', [ProfileController::class, 'updateAccount'])->name('profile.account.update');
    Route::delete('/profile-management/account', [ProfileController::class, 'destroyAccount'])->name('profile.account.destroy');

    Route::post('/profile-management/children', [ProfileController::class, 'storeChild'])->name('profile.children.store');
    Route::get('/profile-management/children/{childProfile}/edit', [ProfileController::class, 'editChild'])->name('profile.children.edit');
    Route::put('/profile-management/children/{childProfile}', [ProfileController::class, 'updateChild'])->name('profile.children.update');
    Route::patch('/profile-management/children/{childProfile}/primary', [ProfileController::class, 'setPrimary'])->name('profile.children.primary');
    Route::delete('/profile-management/children/{childProfile}', [ProfileController::class, 'destroyChild'])->name('profile.children.destroy');

    // Primary Module: Reporting & Analytics (Parent & NGO Interfaces + CRUD Comments)
    Route::get('/reporting', [ReportingController::class, 'index'])->name('reporting.index');
    Route::get('/reporting/parent', [ReportingController::class, 'parentDashboard'])->name('reporting.parent');
    Route::get('/reporting/ngo', [ReportingController::class, 'ngoDashboard'])->name('reporting.ngo');
    Route::get('/reporting/ngo/export-report', [ReportingController::class, 'exportReport'])->name('reporting.ngo.export');
    Route::get('/reporting/ngo/export-csv', [ReportingController::class, 'exportCsv'])->name('reporting.ngo.csv');
    Route::get('/reporting/export', [ReportingController::class, 'exportCsv'])->name('reporting.export');

    // NGO Export Report Comment CRUD Routes
    Route::post('/reporting/ngo/comments', [ReportingController::class, 'storeComment'])->name('reporting.comments.store');
    Route::put('/reporting/ngo/comments/{reportComment}', [ReportingController::class, 'updateComment'])->name('reporting.comments.update');
    Route::delete('/reporting/ngo/comments/{reportComment}', [ReportingController::class, 'destroyComment'])->name('reporting.comments.destroy');

    // Other Modules
    Route::get('/screening', [ReportingController::class, 'placeholder'])->defaults('module', 'screening')->name('screening.index');
    Route::get('/behavior-monitoring', [ReportingController::class, 'placeholder'])->defaults('module', 'behavior')->name('behavior.index');
    Route::get('/special-education-centre', [ReportingController::class, 'placeholder'])->defaults('module', 'centre')->name('centre.index');
    Route::get('/appointment-scheduling', [ReportingController::class, 'placeholder'])->defaults('module', 'appointments')->name('appointments.index');
    Route::get('/community-group', [ReportingController::class, 'placeholder'])->defaults('module', 'community')->name('community.index');

    // Posts Resource
    Route::get('/posts/{post}/attachment', [PostController::class, 'attachment'])->name('posts.attachment');
    Route::resource('posts', PostController::class);
});

// Existing Lab Routes
Route::get('/lab/hello/{name?}', function (string $name = 'Artisan') {
    return response()->json(['message' => "Hello, {$name}!"]);
})->where('name', '[A-Za-z]+')->name('lab.hello');

Route::get('/lab/posts', [LabPageController::class, 'index'])->name('lab.posts.index');
Route::get('/lab/posts/{id}', [LabPageController::class, 'show'])->whereNumber('id')->name('lab.posts.show');
Route::get('/lab/posts/{id}/summary', [LabPageController::class, 'summary'])->whereNumber('id')->name('lab.posts.summary');
Route::get('/lab/forms', [LabFormController::class, 'create'])->name('lab.forms.create');
Route::post('/lab/forms', [LabFormController::class, 'store'])->name('lab.forms.store');

Route::get('/lab/database', function () {
    return response()->json([
        'connection' => config('database.default'),
        'users' => User::count(),
        'posts' => Post::count(),
        'summary_column' => Schema::hasColumn('posts', 'summary'),
    ]);
})->name('lab.database');

Route::resource('lab/notes', LabNoteController::class)->names('lab.notes');
