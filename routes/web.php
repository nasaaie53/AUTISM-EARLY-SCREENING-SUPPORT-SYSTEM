<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BehaviourMonitoringController;
use App\Http\Controllers\CommunityGroupController;
use App\Http\Controllers\LabFormController;
use App\Http\Controllers\LabNoteController;
use App\Http\Controllers\LabPageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportingController;
use App\Http\Controllers\ScreeningController;
use App\Http\Controllers\SpecialEducationCentreController;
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

// Behaviour Monitoring Module
Route::middleware('auth')->prefix('behavior-monitoring')->name('behavior.')->group(function () {
    Route::get('/', [BehaviourMonitoringController::class, 'index'])->name('index');

    Route::get('/daily/create', [BehaviourMonitoringController::class, 'createDaily'])->name('daily.create');
    Route::post('/daily', [BehaviourMonitoringController::class, 'storeDaily'])->name('daily.store');

    Route::get('/incident/create', [BehaviourMonitoringController::class, 'createIncident'])->name('incident.create');
    Route::post('/incident', [BehaviourMonitoringController::class, 'storeIncident'])->name('incident.store');

    Route::get('/{behaviourLog}', [BehaviourMonitoringController::class, 'show'])->whereNumber('behaviourLog')->name('show');
    Route::get('/{behaviourLog}/edit', [BehaviourMonitoringController::class, 'edit'])->whereNumber('behaviourLog')->name('edit');
    Route::put('/{behaviourLog}', [BehaviourMonitoringController::class, 'update'])->whereNumber('behaviourLog')->name('update');
    Route::delete('/{behaviourLog}', [BehaviourMonitoringController::class, 'destroy'])->whereNumber('behaviourLog')->name('destroy');

    Route::post('/{behaviourLog}/observations', [BehaviourMonitoringController::class, 'addObservation'])->whereNumber('behaviourLog')->name('observations.store');
    Route::delete('/{behaviourLog}/observations/{observation}', [BehaviourMonitoringController::class, 'deleteObservation'])->whereNumber('observation')->whereNumber('behaviourLog')->name('observations.destroy');
});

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

    // Module 1: Reporting & Analytics (Parent & NGO Interfaces + CRUD Comments + PDF/CSV)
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

    // Module 2: Autism Screening (M-CHAT-R Assessment & Reports)
    Route::get('/screening', [ScreeningController::class, 'index'])->name('screening.index');
    Route::get('/screening/create', [ScreeningController::class, 'create'])->name('screening.create');
    Route::post('/screening', [ScreeningController::class, 'store'])->name('screening.store');
    Route::get('/screening/{screening}', [ScreeningController::class, 'show'])->name('screening.show');
    Route::get('/screening/{screening}/edit', [ScreeningController::class, 'edit'])->name('screening.edit');
    Route::put('/screening/{screening}', [ScreeningController::class, 'update'])->name('screening.update');
    Route::delete('/screening/{screening}', [ScreeningController::class, 'destroy'])->name('screening.destroy');

    // Module 4: User Profile Management (Parent & NGO Profile + Child CRUD)
    Route::get('/profile-management', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile-management/account', [ProfileController::class, 'updateAccount'])->name('profile.account.update');
    Route::delete('/profile-management/account', [ProfileController::class, 'destroyAccount'])->name('profile.account.destroy');
    Route::post('/profile-management/children', [ProfileController::class, 'storeChild'])->name('profile.children.store');
    Route::get('/profile-management/children/{childProfile}/edit', [ProfileController::class, 'editChild'])->name('profile.children.edit');
    Route::put('/profile-management/children/{childProfile}', [ProfileController::class, 'updateChild'])->name('profile.children.update');
    Route::patch('/profile-management/children/{childProfile}/primary', [ProfileController::class, 'setPrimary'])->name('profile.children.primary');
    Route::delete('/profile-management/children/{childProfile}', [ProfileController::class, 'destroyChild'])->name('profile.children.destroy');

    // Module 5: Special Education Centre
    Route::get('/special-education-centre', [SpecialEducationCentreController::class, 'index'])->name('centre.index');
    Route::get('/special-education-centre/create', [SpecialEducationCentreController::class, 'create'])->name('centre.create');
    Route::post('/special-education-centre', [SpecialEducationCentreController::class, 'store'])->name('centre.store');
    Route::get('/special-education-centre/{centreID}', [SpecialEducationCentreController::class, 'show'])->whereNumber('centreID')->name('centre.show');
    Route::get('/special-education-centre/{centreID}/edit', [SpecialEducationCentreController::class, 'edit'])->whereNumber('centreID')->name('centre.edit');
    Route::put('/special-education-centre/{centreID}', [SpecialEducationCentreController::class, 'update'])->whereNumber('centreID')->name('centre.update');
    Route::delete('/special-education-centre/{centreID}', [SpecialEducationCentreController::class, 'destroy'])->whereNumber('centreID')->name('centre.destroy');

    // Module 6: Appointment Scheduling (opens the real Appointment module)
    Route::redirect('/appointment-scheduling', '/appointments')->name('appointments.index');

    // Module 7: Community Group
    Route::get('/community-group', [CommunityGroupController::class, 'index'])->name('community.index');
    Route::get('/community-group/{groupID}', [CommunityGroupController::class, 'show'])->whereNumber('groupID')->name('community.show');
    Route::post('/community-group/{groupID}/join', [CommunityGroupController::class, 'join'])->whereNumber('groupID')->name('community.join');
    Route::delete('/community-group/{groupID}/leave', [CommunityGroupController::class, 'leave'])->whereNumber('groupID')->name('community.leave');
    Route::post('/community-group/{groupID}/messages', [CommunityGroupController::class, 'storeMessage'])->whereNumber('groupID')->name('community.message.store');
    Route::put('/community-group/messages/{messageID}', [CommunityGroupController::class, 'updateMessage'])->whereNumber('messageID')->name('community.message.update');
    Route::delete('/community-group/messages/{messageID}', [CommunityGroupController::class, 'destroyMessage'])->whereNumber('messageID')->name('community.message.destroy');

    Route::post('/community-group/messages/{messageID}/comments', [CommunityGroupController::class, 'storeComment'])->whereNumber('messageID')->name('community.comment.store');
    Route::put('/community-group/comments/{commentID}', [CommunityGroupController::class, 'updateComment'])->whereNumber('commentID')->name('community.comment.update');
    Route::delete('/community-group/comments/{commentID}', [CommunityGroupController::class, 'destroyComment'])->whereNumber('commentID')->name('community.comment.destroy');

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

// ADDED: Appointment Schedule module (2.6) routes
require __DIR__.'/appointments.php';
