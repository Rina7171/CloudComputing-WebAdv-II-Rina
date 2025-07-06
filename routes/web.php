<?php

use App\Http\Controllers\LenderProfileController;
use App\Http\Controllers\BorrowerProfileController;
use App\Http\Controllers\BorrowerDashboardController;
use App\Http\Controllers\BorrowerLoanTrackingController;
use App\Http\Controllers\LenderDashboardController;
use App\Http\Controllers\LenderLoanPackageController;
use App\Http\Controllers\BorrowerLoanRequestController;
use App\Http\Controllers\LenderLoanRequestController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LenderLoanTrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
|
|
*/

Route::get('/', function () {
    return view('pages.home');
});

//lenderinfoform (during user creation)
Route::get('/lender-info-form', [LenderProfileController::class, 'create'])->name('lender-profile.create');
Route::post('/lender-profile', [LenderProfileController::class, 'store'])->name('lender-profile.store');

//borrowerinfoform (during user creation)
Route::get('/borrower-info-form', [BorrowerProfileController::class, 'create'])->name('borrower-profile.create');
Route::post('/borrower-profile', [BorrowerProfileController::class, 'store'])->name('borrower-profile.store');

//success page route
Route::get('/success', function () {
    return view('pages.success');
})->name('pages.success');




/*
|-----------------------------------------------------------------------------
| Authenticated Routes:
|-----------------------------------------------------------------------------                                                                      
|
*/

// Borrower pages ------------------------------------------------------------

Route::middleware(['auth'])->prefix('borrower')->name('borrower.')->group(function () {
    // Dashboard 
    Route::get('/dashboard', [BorrowerDashboardController::class, 'index'])->name('dashboard');

    // Loan Tracking
    Route::get('/loans/track', [BorrowerLoanTrackingController::class, 'index'])->name('loans.track');
    Route::post('/loans/{loanId}/payments/{paymentId}/make', [BorrowerLoanTrackingController::class, 'makePayment'])
        ->name('loans.make-payment');

    // Profile
    Route::get('/profile', [BorrowerProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [BorrowerProfileController::class, 'edit'])->name('edit-profile');
    Route::put('/profile', [BorrowerProfileController::class, 'update'])->name('update-profile');

    // Send loan request
    Route::get('/loans/{loanPackageId}', [BorrowerLoanRequestController::class, 'show'])
        ->name('loans.show');
    Route::post('/loans/send-request/{loanPackageId}', [BorrowerLoanRequestController::class, 'sendRequest'])
        ->name('loans.send-request');

    // Make payment 
    Route::post('/loans/{loanId}/payments', [BorrowerLoanTrackingController::class, 'makePayment'])
        ->name('loans.payments.store');
});


// Lender pages ---------------------------------------------------------------

Route::middleware(['auth'])->prefix('lender')->group(function () {
    // Dashboard
    Route::get('/dashboard', [LenderDashboardController::class, 'index'])->name('lender.dashboard');

    // Create loan package
    Route::post('/loan-packages', [LenderLoanPackageController::class, 'store'])
        ->name('lender.loan-packages.store');

    // Show loan package
    Route::get('/loan-packages/{loanPackageId}/edit', [LenderLoanPackageController::class, 'show'])
        ->name('lender.loan-packages.show');

    // Update loan package
    Route::put('/loan-packages/{loanPackageId}', [LenderLoanPackageController::class, 'update'])
        ->name('lender.loan-packages.update');

    // Profile lender
    Route::get('/profile', function () {
        return view('lender.profile');
    })->name('lender.profile');

    Route::get('/edit-profile', function () {
        return view('lender.edit-profile');
    })->name('lender.edit-profile');

    // Rate borrower
    Route::get('/rate-borrower', function () {
        return view('lender.rate-borrower');
    })->name('lender.rate-borrower');

    // Payment tracking
    Route::get('/payment-tracking', [LenderLoanTrackingController::class, 'index'])
        ->name('lender.payment-tracking');

    // Create loan package page
    Route::get('/create-loan-package', [LenderLoanPackageController::class, 'create'])
        ->name('lender.create-loan-package');

    // Loan Request approval
    Route::post('/loan-requests/{loanRequestId}/approve', [LenderLoanRequestController::class, 'approve'])
        ->name('lender.loan-requests.approve');
    Route::post('/loan-requests/{loanRequestId}/reject', [LenderLoanRequestController::class, 'reject'])
        ->name('lender.loan-requests.reject');
});


require __DIR__ . '/auth.php';
