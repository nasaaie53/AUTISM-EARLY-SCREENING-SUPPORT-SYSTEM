<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BehaviourMonitoringController;
use App\Http\Controllers\LabFormController;
use App\Http\Controllers\LabNoteController;
use App\Http\Controllers\LabPageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReportingController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Redirect root URL directly to Reporting & Analytics
Route::redirect('/', '/reporting/parent');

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

// Other 6 Modules (Navigation Buttons & Empty Placeholders)
Route::get('/screening', [ReportingController::class, 'placeholder'])->defaults('module', 'screening')->name('screening.index');

// Behaviour Monitoring Module
Route::middleware('auth')->prefix('behavior-monitoring')->name('behavior.')->group(function () {
    
    Route::get('/', [BehaviourMonitoringController::class, 'index'])->name('index');

    // Daily Behaviour Observation
    Route::get('/daily/create', [BehaviourMonitoringController::class, 'createDaily'])->name('daily.create');
    Route::post('/daily', [BehaviourMonitoringController::class, 'storeDaily'])->name('daily.store');

    // Meltdown & Tantrum Log
    Route::get('/incident/create', [BehaviourMonitoringController::class, 'createIncident'])->name('incident.create');
    Route::post('/incident', [BehaviourMonitoringController::class, 'storeIncident'])->name('incident.store');


    Route::get('/{behaviourLog}', [BehaviourMonitoringController::class, 'show'])->whereNumber('behaviourLog')->name('show');
    Route::get('/{behaviourLog}/edit', [BehaviourMonitoringController::class, 'edit'])->whereNumber('behaviourLog')->name('edit');
    Route::put('/{behaviourLog}', [BehaviourMonitoringController::class, 'update'])->whereNumber('behaviourLog')->name('update');
    Route::delete('/{behaviourLog}', [BehaviourMonitoringController::class, 'destroy'])->whereNumber('behaviourLog')->name('destroy');

    Route::post('/{behaviourLog}/observations', [BehaviourMonitoringController::class, 'addObservation'])->whereNumber('behaviourLog')->name('observations.store');
    Route::delete('/{behaviourLog}/observations/{observation}', [BehaviourMonitoringController::class, 'deleteObservation'])->whereNumber('observation')->whereNumber('behaviourLog')->name('observations.destroy');
});

Route::get('/profile-management', [ReportingController::class, 'placeholder'])->defaults('module', 'profile')->name('profile.index');
Route::get('/special-education-centre', [ReportingController::class, 'placeholder'])->defaults('module', 'centre')->name('centre.index');
Route::get('/appointment-scheduling', [ReportingController::class, 'placeholder'])->defaults('module', 'appointments')->name('appointments.index');
Route::get('/community-group', [ReportingController::class, 'placeholder'])->defaults('module', 'community')->name('community.index');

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