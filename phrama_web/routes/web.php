<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\UserController;


/*
 |--------------------------------------------------------------------------
 | Login page removed from the web UI
 |--------------------------------------------------------------------------
 */
Route::redirect('/login', '/app')->name('login');
Route::redirect('/register', '/app')->name('register');
Route::redirect('/logout', '/app')->name('logout');

/*
 |--------------------------------------------------------------------------
 | Website routes
 |--------------------------------------------------------------------------
 */
Route::middleware(['default.web.admin', 'auth'])->group(function () {

    // Localized routes
    Route::group(['prefix' => LaravelLocalization::setLocale()], function () {

            // الصفحة الرئيسية — متاحة لجميع المستخدمين المسجّلين
            Route::get('/', [\App\Http\Controllers\DashboardController::class , 'index'])->name('home');
            Route::get('/app', [\App\Http\Controllers\DashboardController::class , 'index'])->name('app');

            // ─── عرض الصيدليات (view pharmacies) ───
            Route::middleware('permission:view pharmacies')->group(function () {
                    Route::get('/pharmacies', [PharmacyController::class , 'index'])->name('pharmacies.index');
                    Route::get('/pharmacies/{id}', [PharmacyController::class , 'show'])->where('id', '[0-9]+')->name('pharmacies.show');
                }
                );

                // ─── إضافة صيدليات (add pharmacies) ───
                Route::middleware('permission:add pharmacies')->group(function () {
                    Route::get('/pharmacies/create', [PharmacyController::class , 'create'])->name('pharmacies.create');
                    Route::post('/pharmacies', [PharmacyController::class , 'store'])->name('pharmacies.store');
                    Route::post('/pharmacies/import', [PharmacyController::class , 'send'])->name('pharmacies.import');
                }
                );

                // ─── تعديل صيدليات (edit pharmacies) ───
                Route::middleware('permission:edit pharmacies')->group(function () {
                    Route::get('/pharmacies/{id}/edit', [PharmacyController::class , 'edit'])->name('pharmacies.edit');
                    Route::put('/pharmacies/{id}', [PharmacyController::class , 'update'])->name('pharmacies.update');
                }
                );

                // ─── حذف صيدليات (delete pharmacies) ───
                Route::middleware('permission:delete pharmacies')->group(function () {
                    Route::delete('/pharmacies/{id}', [PharmacyController::class , 'destroy'])->name('pharmacies.destroy');
                    Route::post('/pharmacies/bulk-delete', [PharmacyController::class , 'bulkDelete'])->name('pharmacies.bulkDelete');
                }
                );

                // ═══ صلاحيات المخالفات (مستقلة عن الصيدليات) ═══
        
                // عرض لوحة المخالفات المركزية
                Route::middleware('permission:view violations')->group(function () {
                    Route::get('/violations', [\App\Http\Controllers\ViolationController::class , 'index'])->name('violations.index');
                }
                );

                // إضافة مخالفة
                Route::middleware('permission:add violations')->group(function () {
                    Route::get('/violations/create', [PharmacyController::class , 'addViolation'])->name('violations.create');
                    Route::post('/violations', [PharmacyController::class , 'storeViolation'])->name('pharmacies.violations.store');
                }
                );

                // تحديث حالة مخالفة
                Route::middleware('permission:update violations')->group(function () {
                    Route::put('/violations/{id}', [PharmacyController::class , 'updateViolation'])->name('violations.update');
                }
                );

                // إلغاء مخالفة (ليس حذف!)
                Route::middleware('permission:cancel violations')->group(function () {
                    Route::put('/violations/{id}/cancel', [PharmacyController::class , 'cancelViolation'])->name('violations.cancel');
                }
                );

                // ─── إدارة المستخدمين (super-admin فقط) ───
                Route::middleware('role:super-admin')->group(function () {
                    Route::get('/users', [UserController::class , 'index'])->name('users.index');
                    Route::get('/users/{id}/edit', [UserController::class , 'edit'])->name('users.edit');
                    Route::put('/users/{id}/role', [UserController::class , 'updateRole'])->name('users.updateRole');
                    Route::delete('/users/{id}', [UserController::class , 'destroy'])->name('users.destroy');

                    // ─── سجل المخالفات (super-admin فقط) ───
                    Route::get('/pharmacies/{id}/violation-record', [PharmacyController::class , 'violationRecord'])->name('pharmacies.violation-record');
                    Route::get('/pharmacies/{id}/violation-record/print', [PharmacyController::class , 'printViolationRecord'])->name('pharmacies.violation-record.print');
                }
                );
            }
            );
        });
