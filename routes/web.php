<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetHistoryController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CandidateDocumentController;
use App\Http\Controllers\CandidateEducationController;
use App\Http\Controllers\CandidateInterviewController;
use App\Http\Controllers\CandidatePipelineController;
use App\Http\Controllers\CandidateWorkExperienceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDependentController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\EmployeeEducationController;
use App\Http\Controllers\EmployeeEmergencyContactController;
use App\Http\Controllers\EmployeeExportController;
use App\Http\Controllers\EmployeeImportController;
use App\Http\Controllers\EmployeeWorkExperienceController;
use App\Http\Controllers\UserController;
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

    Route::middleware(['auth', 'permission:reports.export'])->group(function () {
        Route::get('employees/export',  [EmployeeExportController::class, 'form'])->name('employees.export.form');
        Route::post('employees/export', [EmployeeExportController::class, 'export'])->name('employees.export.run');
    });

    Route::middleware('permission:employees.create')->group(function () {
        Route::get('employees/import',              [EmployeeImportController::class, 'showForm'])->name('employees.import.form');
        Route::get('employees/import/template',     [EmployeeImportController::class, 'downloadTemplate'])->name('employees.import.template');
        Route::post('employees/import',             [EmployeeImportController::class, 'import'])->name('employees.import.store');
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

    Route::middleware(['auth', 'permission:users.manage'])->group(function () {
        Route::resource('users', UserController::class);
        Route::get('users/{user}/avatar', [UserController::class, 'avatar'])->name('users.avatar');
        Route::patch('users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    });


    Route::middleware(['auth', 'permission:candidates.view'])->group(function () {
        // Pipeline (Kanban)
        Route::get('candidates/pipeline', [CandidatePipelineController::class, 'index'])->name('candidates.pipeline');
        Route::patch('candidates/{candidate}/status', [CandidatePipelineController::class, 'updateStatus'])->name('candidates.status.update');

        // Interviews (cross-candidate)
        Route::get('interviews', [CandidateInterviewController::class, 'indexAll'])->name('candidates.interviews.index');

        // Resource CRUD (must come AFTER /pipeline and /interviews)
        Route::resource('candidates', CandidateController::class);

        // Sub-sections
        Route::post('candidates/{candidate}/educations',        [CandidateEducationController::class, 'store'])->name('candidates.educations.store');
        Route::delete('candidates/{candidate}/educations/{education}', [CandidateEducationController::class, 'destroy'])->name('candidates.educations.destroy');

        Route::post('candidates/{candidate}/work-experiences',  [CandidateWorkExperienceController::class, 'store'])->name('candidates.work-experiences.store');
        Route::delete('candidates/{candidate}/work-experiences/{experience}', [CandidateWorkExperienceController::class, 'destroy'])->name('candidates.work-experiences.destroy');

        Route::post('candidates/{candidate}/documents',         [CandidateDocumentController::class, 'store'])->name('candidates.documents.store');
        Route::get('candidates/{candidate}/documents/{document}/download', [CandidateDocumentController::class, 'download'])->name('candidates.documents.download');
        Route::get('candidates/{candidate}/documents/{document}/preview',  [CandidateDocumentController::class, 'preview'])->name('candidates.documents.preview');
        Route::delete('candidates/{candidate}/documents/{document}', [CandidateDocumentController::class, 'destroy'])->name('candidates.documents.destroy');

        Route::post('candidates/{candidate}/interviews',        [CandidateInterviewController::class, 'store'])->name('candidates.interviews.store');
        Route::patch('candidates/{candidate}/interviews/{interview}/result', [CandidateInterviewController::class, 'updateResult'])->name('candidates.interviews.result');
        Route::delete('candidates/{candidate}/interviews/{interview}', [CandidateInterviewController::class, 'destroy'])->name('candidates.interviews.destroy');
    });

    // Convert-to-employee — separate permission
    Route::middleware(['auth', 'permission:candidates.convert'])->group(function () {
        Route::get('candidates/{candidate}/convert', [CandidateController::class, 'convertForm'])->name('candidates.convert.form');
        Route::post('candidates/{candidate}/convert', [CandidateController::class, 'convert'])->name('candidates.convert.store');
    });

    Route::middleware(['auth', 'permission:inventory.manage'])->group(function () {
        Route::resource('inventory/assets', AssetController::class)
            ->names('inventory.assets')
            ->parameters(['assets' => 'asset']);

        Route::post('inventory/assets/{asset}/histories',         [AssetHistoryController::class, 'store'])->name('inventory.assets.histories.store');
        Route::delete('inventory/assets/{asset}/histories/{history}', [AssetHistoryController::class, 'destroy'])->name('inventory.assets.histories.destroy');
    });
});

require __DIR__ . '/auth.php';
