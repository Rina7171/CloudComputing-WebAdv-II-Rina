<?php

use App\Http\Controllers\LenderProfileController;
use App\Http\Controllers\BorrowerProfileController;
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


Route::middleware('auth')->group(function () {

    // Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    //  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    //  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Lender Profile Routes uncomment after edit everything bcuz u need auth to access this
    //  Route::get('/lender-info-form', [LenderProfileController::class, 'create'])->name('lender-profile.create');
    //   Route::post('/lender-profile', [LenderProfileController::class, 'store'])->name('lender-profile.store');
});

//lenderinfoform
Route::get('/lender-info-form', [LenderProfileController::class, 'create'])->name('lender-profile.create');
Route::post('/lender-profile', [LenderProfileController::class, 'store'])->name('lender-profile.store');

//borrowerinfoform
Route::get('/borrower-info-form', [BorrowerProfileController::class, 'create'])->name('borrower-profile.create');
Route::post('/borrower-profile', [BorrowerProfileController::class, 'store'])->name('borrower-profile.store');

//success page route
Route::get('/success', function () {
    return view('pages.success');
})->name('pages.success');

//dashboard redirect after sign up 
Route::get('/borrower/dashboard', function () {
    return view('borrower.dashboard');
})->name('borrower.dashboard')->middleware(['auth']);


Route::get('/lender/dashboard', function () {
    return view('lender.dashboard');
})->name('dashboard.lender')->middleware(['auth']);


// Borrower pages
Route::get('/borrower/profile', function () {
    return view('borrower.profile');
})->name('borrower.profile')->middleware(['auth']);

Route::get('/borrower/edit-profile', function () {
    return view('borrower.edit-profile');
})->name('borrower.edit-profile');


Route::middleware(['auth'])->prefix('borrower')->name('borrower.')->group(function () {
    // Loan tracking for borrower user page
    Route::get('/tracking', [BorrowerProfileController::class, 'index'])->name('loans-tracking');
    // Loan detail page
    Route::get('/loans/{id}', function ($id) {
        // Later this will be replaced with controller logic to fetch the specific loan
        return view('borrower.loan-detail', ['loan_id' => $id]);
    })->name('loans.show');

    // Active loans page
    Route::get('/loans/active', function () {
        return view('borrower.loans.active');
    })->name('loans.active');

    // Loan history page
    Route::get('/loans/history', function () {
        return view('borrower.loans.history');
    })->name('loans.history');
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
