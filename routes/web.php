<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDependentController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\EmployeeEducationController;
use App\Http\Controllers\EmployeeEmergencyContactController;
use App\Http\Controllers\EmployeeWorkExperienceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('employees/{employee}/print-application', [EmployeeController::class, 'printApplication'])
    ->name('employees.print-application');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:employees.view')
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Modules will be wired here in subsequent steps.

    Route::middleware('permission:employees.view')->group(function () {
        Route::get('employees/directory', [EmployeeController::class, 'directory'])->name('employees.directory');
    });

    Route::middleware('permission:employees.view')->group(function () {
        Route::resource('employees', EmployeeController::class);
        Route::get('employees/{employee}/photo', [EmployeeController::class, 'photo'])->name('employees.photo');

        // Sub-sections
        Route::post('employees/{employee}/educations',        [EmployeeEducationController::class, 'store'])->name('employees.educations.store');
        Route::delete('employees/{employee}/educations/{education}', [EmployeeEducationController::class, 'destroy'])->name('employees.educations.destroy');

        Route::post('employees/{employee}/work-experiences',  [EmployeeWorkExperienceController::class, 'store'])->name('employees.work-experiences.store');
        Route::delete('employees/{employee}/work-experiences/{experience}', [EmployeeWorkExperienceController::class, 'destroy'])->name('employees.work-experiences.destroy');

        Route::post('employees/{employee}/emergency-contacts', [EmployeeEmergencyContactController::class, 'store'])->name('employees.emergency-contacts.store');
        Route::delete('employees/{employee}/emergency-contacts/{contact}', [EmployeeEmergencyContactController::class, 'destroy'])->name('employees.emergency-contacts.destroy');

        Route::post('employees/{employee}/dependents',        [EmployeeDependentController::class, 'store'])->name('employees.dependents.store');
        Route::delete('employees/{employee}/dependents/{dependent}', [EmployeeDependentController::class, 'destroy'])->name('employees.dependents.destroy');

        Route::post('employees/{employee}/documents',         [EmployeeDocumentController::class, 'store'])->name('employees.documents.store');
        Route::get('employees/{employee}/documents/{document}/download', [EmployeeDocumentController::class, 'download'])->name('employees.documents.download');
        Route::get('employees/{employee}/documents/{document}/preview',  [EmployeeDocumentController::class, 'preview'])->name('employees.documents.preview');
        Route::delete('employees/{employee}/documents/{document}', [EmployeeDocumentController::class, 'destroy'])->name('employees.documents.destroy');

        Route::get('employees/{employee}/fingerprint', [EmployeeController::class, 'fingerprintImage'])->name('employees.fingerprint');
        Route::get('employees/{employee}/guarantor-fingerprint', [EmployeeController::class, 'guarantorFingerprintImage'])->name('employees.guarantor-fingerprint');
    });
});

require __DIR__ . '/auth.php';
