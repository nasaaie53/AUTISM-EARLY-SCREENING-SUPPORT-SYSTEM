<?php

/*
 |--------------------------------------------------------------------------
 | Appointment Schedule module (2.6) – routes
 |--------------------------------------------------------------------------
 | Loaded from routes/web.php with ONE line:
 |     require __DIR__ . '/appointments.php';
 |
 | Login / register / logout are NOT defined here – the team's AuthController
 | (auth.login, auth.register, auth.logout) is reused.
 */

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Ngo\AppointmentController as NgoAppointmentController;
use App\Http\Controllers\Ngo\SlotController as NgoSlotController;
use App\Http\Controllers\ParentPortal\AppointmentController as ParentAppointmentController;
use App\Http\Controllers\ParentPortal\BookingController;
use App\Http\Controllers\ParentPortal\ChildController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('appointments')->group(function () {

    // Landing page of the module: parent or NGO dashboard depending on the account's role
    Route::get('/', DashboardController::class)->name('appointments.home');

    // ------------------------------------------------------------ Parent
    Route::middleware(EnsureRole::class . ':parent')
        ->prefix('parent')
        ->name('appointments.parent.')
        ->group(function () {
            Route::resource('children', ChildController::class)->except(['show']);

            Route::get('book', [BookingController::class, 'index'])->name('booking.index');
            Route::get('book/{slot}', [BookingController::class, 'create'])->name('booking.create');
            Route::post('book', [BookingController::class, 'store'])->name('booking.store');

            Route::get('appointments', [ParentAppointmentController::class, 'index'])->name('appointments.index');
            Route::get('appointments/{appointment}', [ParentAppointmentController::class, 'show'])->name('appointments.show');
            Route::get('appointments/{appointment}/reschedule', [ParentAppointmentController::class, 'reschedule'])->name('appointments.reschedule');
            Route::put('appointments/{appointment}/reschedule', [ParentAppointmentController::class, 'updateSchedule'])->name('appointments.reschedule.update');
            Route::post('appointments/{appointment}/cancel', [ParentAppointmentController::class, 'cancel'])->name('appointments.cancel');
        });

    // ------------------------------------------------------------ NGO
    Route::middleware(EnsureRole::class . ':ngo')
        ->prefix('ngo')
        ->name('appointments.ngo.')
        ->group(function () {
            Route::get('slots', [NgoSlotController::class, 'index'])->name('slots.index');
            Route::get('slots/create', [NgoSlotController::class, 'create'])->name('slots.create');
            Route::post('slots', [NgoSlotController::class, 'store'])->name('slots.store');
            Route::delete('slots/{slot}', [NgoSlotController::class, 'destroy'])->name('slots.destroy');

            Route::get('appointments', [NgoAppointmentController::class, 'index'])->name('appointments.index');
            Route::get('appointments/{appointment}', [NgoAppointmentController::class, 'show'])->name('appointments.show');
            Route::post('appointments/{appointment}/confirm', [NgoAppointmentController::class, 'confirm'])->name('appointments.confirm');
            Route::post('appointments/{appointment}/decline', [NgoAppointmentController::class, 'decline'])->name('appointments.decline');
            Route::post('appointments/{appointment}/cancel', [NgoAppointmentController::class, 'cancel'])->name('appointments.cancel');
            Route::post('appointments/{appointment}/complete', [NgoAppointmentController::class, 'complete'])->name('appointments.complete');
        });
});
