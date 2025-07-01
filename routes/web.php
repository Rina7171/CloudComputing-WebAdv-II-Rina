<?php

use App\Http\Controllers\LenderProfileController;
use App\Http\Controllers\BorrowerProfileController;
use App\Http\Controllers\BorrowerDashboardController;
use App\Http\Controllers\BorrowerLoanTrackingController;
use App\Http\Controllers\BorrowerLoanDetailController;
use App\Http\Controllers\BorrowerLoanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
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

Route::get('/lender/dashboard', function () {
    return view('lender.dashboard');
})->name('dashboard.lender')->middleware(['auth']);


// Borrower pages ------------------------------------------------------------

Route::middleware(['auth'])->prefix('borrower')->name('borrower.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [BorrowerDashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [BorrowerProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [BorrowerProfileController::class, 'edit'])->name('edit-profile');
    Route::put('/profile', [BorrowerProfileController::class, 'update'])->name('update-profile');

    // Loan Tracking
    Route::get('/loans/track', [BorrowerLoanTrackingController::class, 'index'])->name('loans.track');
    Route::post('/loans/{loanId}/payments/{paymentId}/make', [BorrowerLoanTrackingController::class, 'makePayment'])
        ->name('loans.make-payment');

    // Loan Details
    // Route::get('/loans/{id}', [BorrowerLoanDetailController::class, 'showLoan'])->name('loans.show');
    // Route::get('/loan-requests/{id}', [BorrowerLoanDetailController::class, 'showLoanRequest'])
    //     ->name('loan-requests.show');
    // Route::put('/loan-requests/{id}', [BorrowerLoanDetailController::class, 'updateLoanRequest'])
    //     ->name('loan-requests.update');
    // Route::delete('/loan-requests/{id}', [BorrowerLoanDetailController::class, 'deleteLoanRequest'])
    //     ->name('loan-requests.destroy');

    // // All Loans
    // Route::get('/loans', [BorrowerLoanController::class, 'index'])->name('loans.index');
});


// Lender pages

// Lender Profile
Route::get('/lender/profile', function () {
    return view('lender.profile');
})->name('lender.profile');

Route::get('/lender/edit-profile', function () {
    return view('lender.edit-profile');
})->name('lender.edit-profile');

// Rate borrower page
Route::get('/lender/rate-borrower', function () {
    return view('lender.rate-borrower');
})->name('rate-borrower');

Route::middleware(['auth'])->prefix('lender')->name('lender.')->group(function () {
    // Payment tracking page
    Route::get('/payment-tracking', function () {
        return view('lender.payment-tracking');
    })->name('payment-tracking');

    // Create loan package page
    Route::get('/create-loan-package', function () {
        return view('lender.create');
    })->name('create-loan-package');
});



require __DIR__ . '/auth.php';
