# Appointment Schedule module (2.6) – add-on for the team project

This package only ADDS files. It contains no copy of `web.php`, `User.php`, `AuthController`, `DatabaseSeeder` or `layouts/app.blade.php`, so nothing your teammates wrote gets overwritten.

- Pages appear inside the team's portal layout (`layouts/app.blade.php`), so the top strip, "AutismCare" header, module nav pills and footer are shared.
- Login, register and logout are the team's own (`auth.login`, `auth.register`, `auth.logout`).
- Bootstrap and the module's CSS are scoped to a wrapper (`.ap-scope`) so they cannot change how the other modules look.

## 1. Copy the files
Copy these into the project root. You should get no "files with the same name" prompt. If you do, choose **Skip** and tell me which file.
- `app/`
- `database/`
- `resources/`
- `routes/appointments.php`
- `public/css/` (two files: `ap-bootstrap.css`, `appointments.css`)

## 2. Make three small edits

**a) `app/Models/User.php`**: add the module's columns and trait.
```php
use App\Models\Concerns\HasAppointmentFeatures;          // with the other "use" lines at the top

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'organization', 'specialization', 'bio'])]   // add the 5 new names
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, HasAppointmentFeatures;   // add the trait at the end
```
*Why:* `#[Fillable]` decides which columns can be saved in bulk (the seeder and the booking code need the new ones). The trait adds the parent/NGO checks and the relations, without replacing your teammate's file.

**b) `routes/web.php`**: connect the module's routes. Add this as the last line:
```php
require __DIR__ . '/appointments.php';
```

**c) `routes/web.php`**: the placeholder for the Appointment Scheduling button. Replace this line:
```php
Route::get('/appointment-scheduling', [ReportingController::class, 'placeholder'])->defaults('module', 'appointments')->name('appointments.index');
```
with:
```php
Route::redirect('/appointment-scheduling', '/appointments')->name('appointments.index');
```
*Why:* the route keeps its name, so the "Appointment Scheduling" pill in the header keeps working and now opens the real module. All module routes are named `appointments.*`, so the pill also stays highlighted on every module page.

## 3. Database (do NOT use migrate:fresh – it deletes the team's tables)
```
php artisan migrate
php artisan db:seed --class=AppointmentDemoSeeder
php artisan optimize:clear
```
`migrate` only runs the new migrations (it adds columns to `users` and creates 3 tables). The seeder adds demo accounts, children, slots and appointments, and does not touch the team's seeder.

## 4. Try it
Log in through the team's login page, then click **Appointment Scheduling** in the header (or open `/appointments`).

Demo accounts (password `password`):
| Role | Email |
|------|-------|
| Parent | parent@technova.test |
| Parent | parent2@technova.test |
| NGO | ngo@technova.test |
| NGO | ngo2@technova.test |

Use a normal window for the parent and a private window for the NGO, so you can book as one and confirm as the other.

## 5. How roles work
- New column `users.role` (`parent` or `ngo`). Anyone who registers through the team's form becomes a **parent** by default.
- To turn an account into an NGO account: `php artisan tinker`, then
  `User::where('email','someone@mail.com')->update(['role'=>'ngo','organization'=>'Org name']);`
- If the team's register form should offer an NGO option later, it needs to save `role` (and `organization`).

## 6. Pages
**Parent:** dashboard · my children · browse/filter slots · book · my appointments (upcoming/past/cancelled) · details · reschedule · cancel.
**NGO:** dashboard · availability (create single/range slots, delete unused) · appointment requests by status · confirm / decline / cancel / complete.

Status flow: `pending → confirmed → completed`; `pending → declined`; `pending/confirmed → cancelled`; rescheduling returns it to `pending`.

## 7. Tables (for the ERD / data dictionary)
| Table | Key columns |
|-------|-------------|
| `users` (existing) | + role, phone, organization, specialization, bio |
| `children` | id, parent_id → users, name, date_of_birth, gender, notes |
| `availability_slots` | id, ngo_id → users, slot_date, start_time, end_time, mode, location, status · unique(ngo_id, slot_date, start_time) |
| `appointments` | id, reference, parent_id → users, child_id → children, ngo_id → users, slot_id → availability_slots, type, reason, status, ngo_note, cancelled_by, cancel_reason |

## 8. Notes
- Profile editing is left to the User Profile Management module, so this module has no profile page.
- The browser needs internet: Font Awesome icons and Bootstrap's JavaScript load from CDNs.
- This was syntax-checked and its route/view names were cross-checked, but not run inside a live Laravel app. If anything errors, send the first line of the message.
