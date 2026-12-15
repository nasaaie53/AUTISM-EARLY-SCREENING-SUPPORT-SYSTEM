<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LabFormController;
use App\Http\Controllers\LabNoteController;
use App\Http\Controllers\LabPageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReportingController;
use App\Http\Controllers\CommunityGroupController;
use App\Http\Controllers\SpecialEducationCentreController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Redirect root URL directly to Reporting & Analytics (Parent Interface)
Route::redirect('/', '/reporting/parent');

// Primary Module: Reporting & Analytics (Parent & NGO Interfaces)
Route::prefix('reporting')->name('reporting.')->group(function () {
    Route::get('/', [ReportingController::class, 'index'])->name('index');
    Route::get('/parent', [ReportingController::class, 'parentDashboard'])->name('parent');

    // NGO Interface
    Route::get('/ngo', [ReportingController::class, 'ngoDashboard'])->name('ngo');
    Route::post('/ngo/comments', [ReportingController::class, 'storeReportComment'])->name('ngo.comments.store');
    Route::put('/ngo/comments/{reportComment}', [ReportingController::class, 'updateReportComment'])->name('ngo.comments.update');
    Route::delete('/ngo/comments/{reportComment}', [ReportingController::class, 'destroyReportComment'])->name('ngo.comments.destroy');
    Route::get('/ngo/pdf', [ReportingController::class, 'extractPdf'])->name('ngo.pdf');
    Route::get('/ngo/csv', [ReportingController::class, 'extractCsv'])->name('ngo.csv');
});

// Other 6 Modules (Navigation Buttons & Empty Placeholders)
Route::get('/screening', [ReportingController::class, 'placeholder'])->defaults('module', 'screening')->name('screening.index');
Route::get('/behavior-monitoring', [ReportingController::class, 'placeholder'])->defaults('module', 'behavior')->name('behavior.index');
Route::get('/profile-management', [ReportingController::class, 'placeholder'])->defaults('module', 'profile')->name('profile.index');
Route::get('/special-education-centre', [SpecialEducationCentreController::class, 'index'])->name('centre.index');
Route::get('/special-education-centre/create', [SpecialEducationCentreController::class, 'create'])->name('centre.create');
Route::post('/special-education-centre', [SpecialEducationCentreController::class, 'store'])->name('centre.store');
Route::get('/special-education-centre/{centreID}', [SpecialEducationCentreController::class, 'show'])->whereNumber('centreID')->name('centre.show');
Route::get('/special-education-centre/{centreID}/edit', [SpecialEducationCentreController::class, 'edit'])->whereNumber('centreID')->name('centre.edit');
Route::put('/special-education-centre/{centreID}', [SpecialEducationCentreController::class, 'update'])->whereNumber('centreID')->name('centre.update');
Route::delete('/special-education-centre/{centreID}', [SpecialEducationCentreController::class, 'destroy'])->whereNumber('centreID')->name('centre.destroy');
Route::get('/appointment-scheduling', [ReportingController::class, 'placeholder'])->defaults('module', 'appointments')->name('appointments.index');
Route::get('/community-group', [CommunityGroupController::class, 'index'])->name('community.index');
Route::get('/community-group/{groupID}', [CommunityGroupController::class, 'show'])->whereNumber('groupID')->name('community.show');
Route::post('/community-group/{groupID}/join', [CommunityGroupController::class, 'join'])->whereNumber('groupID')->name('community.join');
Route::delete('/community-group/{groupID}/leave', [CommunityGroupController::class, 'leave'])->whereNumber('groupID')->name('community.leave');
Route::post('/community-group/{groupID}/messages', [CommunityGroupController::class, 'storeMessage'])->whereNumber('groupID')->name('community.message.store');
Route::put('/community-group/messages/{messageID}', [CommunityGroupController::class, 'updateMessage'])->whereNumber('messageID')->name('community.message.update');
Route::delete('/community-group/messages/{messageID}', [CommunityGroupController::class, 'destroyMessage'])->whereNumber('messageID')->name('community.message.destroy');

// Existing Auth Routes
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

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
    Route::get('/email/verify', fn () => view('auth.verify'))->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return to_route('reporting.index')->with('status', 'Your email address is verified.');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Verification link sent.');
    })->middleware('throttle:6,1')->name('verification.send');

    Route::get('/posts/{post}/attachment', [PostController::class, 'attachment'])->name('posts.attachment');
    Route::resource('posts', PostController::class)->except(['index', 'show']);
});

Route::resource('posts', PostController::class)->only(['index', 'show']);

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
        'users' => \App\Models\User::count(),
        'posts' => \App\Models\Post::count(),
        'summary_column' => \Illuminate\Support\Facades\Schema::hasColumn('posts', 'summary'),
    ]);
})->name('lab.database');

Route::resource('lab/notes', LabNoteController::class)->names('lab.notes');