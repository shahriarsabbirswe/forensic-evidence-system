<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvestigationCaseController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\EvidenceTransferController;
use App\Http\Controllers\InvestigationTimelineController;
use App\Http\Controllers\EvidenceLifecycleController;
use App\Http\Controllers\ForensicReportController;
use App\Http\Controllers\ForensicExaminationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Profile and Search
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/search', [SearchController::class, 'index'])
        ->name('search.index');

    // Investigation Cases
    Route::get('/cases', [InvestigationCaseController::class, 'index'])
        ->middleware('can:case.view')
        ->name('cases.index');

    Route::get('/cases/create', [InvestigationCaseController::class, 'create'])
        ->middleware('can:case.create')
        ->name('cases.create');

    Route::post('/cases', [InvestigationCaseController::class, 'store'])
        ->middleware('can:case.create')
        ->name('cases.store');

    Route::get('/cases/{case}', [InvestigationCaseController::class, 'show'])
        ->middleware('can:case.view')
        ->name('cases.show');

    Route::get('/cases/{case}/edit', [InvestigationCaseController::class, 'edit'])
        ->middleware('can:case.edit')
        ->name('cases.edit');

    Route::put('/cases/{case}', [InvestigationCaseController::class, 'update'])
        ->middleware('can:case.edit')
        ->name('cases.update');

    // Team Assignment
    Route::post('/cases/{case}/assign', [InvestigationCaseController::class, 'assign'])
        ->middleware('can:case.assign')
        ->name('cases.assign');

    Route::delete('/cases/{case}/assign/{user}', [InvestigationCaseController::class, 'unassign'])
        ->middleware('can:case.assign')
        ->name('cases.unassign');

    // FR11: Court-ready Forensic Report Generation
    Route::get('/cases/{case}/report/preview', [ForensicReportController::class, 'preview'])
        ->middleware('can:case.view')
        ->name('cases.report.preview');

    Route::get('/cases/{case}/report/download', [ForensicReportController::class, 'download'])
        ->middleware('can:case.view')
        ->name('cases.report.download');

    // Evidence Registration
    Route::get('/cases/{case}/evidence/create', [EvidenceController::class, 'create'])
        ->middleware('can:evidence.register')
        ->name('evidence.create');

    Route::post('/cases/{case}/evidence', [EvidenceController::class, 'store'])
        ->middleware('can:evidence.register')
        ->name('evidence.store');

    // Evidence Details
    Route::get('/evidence/{evidence}', [EvidenceController::class, 'show'])
        ->middleware('can:evidence.view')
        ->name('evidence.show');

    Route::get('/evidence/{evidence}/edit', [EvidenceController::class, 'edit'])
        ->middleware('can:evidence.edit')
        ->name('evidence.edit');

    Route::put('/evidence/{evidence}', [EvidenceController::class, 'update'])
        ->middleware('can:evidence.edit')
        ->name('evidence.update');

    Route::get('/evidence/{evidence}/download', [EvidenceController::class, 'download'])
        ->middleware('can:evidence.view')
        ->name('evidence.download');

    // FR6: Evidence Transfers
    Route::get('/transfers', [EvidenceTransferController::class, 'index'])
        ->middleware('can:transfer.view')
        ->name('transfers.index');

    Route::get('/transfers/{transfer}', [EvidenceTransferController::class, 'show'])
        ->middleware('can:transfer.view')
        ->name('transfers.show');

    Route::get('/evidence/{evidence}/transfers/create', [EvidenceTransferController::class, 'create'])
        ->middleware('can:transfer.request')
        ->name('transfers.create');

    Route::post('/evidence/{evidence}/transfers', [EvidenceTransferController::class, 'store'])
        ->middleware('can:transfer.request')
        ->name('transfers.store');

    Route::post('/transfers/{transfer}/approve', [EvidenceTransferController::class, 'approve'])
        ->middleware('can:transfer.approve')
        ->name('transfers.approve');

    Route::post('/transfers/{transfer}/reject', [EvidenceTransferController::class, 'reject'])
        ->middleware('can:transfer.approve')
        ->name('transfers.reject');

    Route::post('/transfers/{transfer}/release', [EvidenceTransferController::class, 'confirmRelease'])
        ->middleware('can:transfer.view')
        ->name('transfers.release');

    Route::post('/transfers/{transfer}/receive', [EvidenceTransferController::class, 'confirmReceipt'])
        ->middleware('can:transfer.view')
        ->name('transfers.receive');

    Route::post('/transfers/{transfer}/cancel', [EvidenceTransferController::class, 'cancel'])
        ->middleware('can:transfer.view')
        ->name('transfers.cancel');

    // FR9: Forensic Examination Notes and Findings
    Route::get('/evidence/{evidence}/examinations', [ForensicExaminationController::class, 'index'])
        ->middleware('can:evidence.view')
        ->name('evidence.examinations.index');

    Route::get('/evidence/{evidence}/examinations/create', [ForensicExaminationController::class, 'create'])
        ->middleware('can:evidence.verify')
        ->name('evidence.examinations.create');

    Route::post('/evidence/{evidence}/examinations', [ForensicExaminationController::class, 'store'])
        ->middleware('can:evidence.verify')
        ->name('evidence.examinations.store');

    Route::get('/evidence/{evidence}/examinations/{examination}/edit', [ForensicExaminationController::class, 'edit'])
        ->middleware('can:evidence.verify')
        ->name('evidence.examinations.edit');

    Route::put('/evidence/{evidence}/examinations/{examination}', [ForensicExaminationController::class, 'update'])
        ->middleware('can:evidence.verify')
        ->name('evidence.examinations.update');

    Route::delete('/evidence/{evidence}/examinations/{examination}', [ForensicExaminationController::class, 'destroy'])
        ->middleware('can:evidence.verify')
        ->name('evidence.examinations.destroy');

    // FR10: Investigation Timeline
    Route::get('/timeline/{evidence}', [InvestigationTimelineController::class, 'show'])
        ->name('timeline.show');

    // FR12: Retention, Archival and Disposal
    Route::get('/retention', [EvidenceLifecycleController::class, 'index'])
        ->name('retention.index');

    Route::post('/evidence/{evidence}/retention', [EvidenceLifecycleController::class, 'setRetention'])
        ->name('evidence.retention');

    Route::post('/evidence/{evidence}/archive', [EvidenceLifecycleController::class, 'archive'])
        ->name('evidence.archive');

    Route::post('/evidence/{evidence}/dispose', [EvidenceLifecycleController::class, 'dispose'])
        ->name('evidence.dispose');
});

require __DIR__.'/auth.php';

Route::get('/googlee64a737c7dd3953f.html', function () {
    return response('google-site-verification: googlee64a737c7dd3953f.html', 200)
        ->header('Content-Type', 'text/plain');
});
