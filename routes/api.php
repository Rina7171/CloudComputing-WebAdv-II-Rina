<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\BorrowerProfileController;
use App\Http\Controllers\API\LenderProfileController;
use App\Http\Controllers\API\BorrowerDasboardController;
use App\Http\Controllers\API\LenderDashboardController;
use App\Http\Controllers\API\LenderLoanPackageController;
use App\Http\Controllers\API\BorrowerLoanRequestController;
use App\Http\Controllers\API\LenderLoanRequest;
use App\Http\Controllers\API\LenderLoanTrackingController;
use App\Http\Controllers\API\BorrowerLoanTrackingController;
use App\Http\Controllers\API\BorrowerReviewController;
use App\Http\Controllers\API\AdminDashboardController;
use App\Http\Controllers\API\AdminAuthController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Routes protected by Sanctum token auth
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    //borrower profile routes
    Route::get('/borrower-profile', [BorrowerProfileController::class, 'show']);
    Route::post('/borrower-profile', [BorrowerProfileController::class, 'store']);
    Route::put('/borrower-profile', [BorrowerProfileController::class, 'update']);

    //borrower dashboard
    Route::get('/borrower/dashboard', [BorrowerDasboardController::class, 'index']);

    //lender profile routes
    Route::get('/lender-profile', [LenderProfileController::class, 'show']);
    Route::post('/lender-profile', [LenderProfileController::class, 'store']);
    Route::put('/lender-profile', [LenderProfileController::class, 'update']);

    //lender dashboard
    Route::get('/lender/dashboard', [LenderDashboardController::class, 'dashboard']);

    //lender loanpackage 
    //GET /api/lender/loan-packages → get list for dashboard
    // POST /api/lender/loan-packages → create new package
    // GET /api/lender/loan-packages/{id} → get single package data to edit
    // PUT /api/lender/loan-packages/{id} → update package
    // DELETE /api/lender/loan-packages/{id} → delete package (if needed)
    Route::get('/lender/loan-packages', [LenderLoanPackageController::class, 'index']);
    Route::post('/lender/loan-packages', [LenderLoanPackageController::class, 'store']);
    Route::get('/lender/loan-packages/{id}', [LenderLoanPackageController::class, 'show']);
    Route::put('/lender/loan-packages/{id}', [LenderLoanPackageController::class, 'update']);
    Route::delete('/lender/loan-packages/{id}', [LenderLoanPackageController::class, 'destroy']); // optional

    //borrower request loan
    Route::get('/borrower/loan-packages/{id}', [BorrowerLoanRequestController::class, 'showLoanPackage']);
    Route::post('/borrower/loan-packages/{id}/request', [BorrowerLoanRequestController::class, 'sendRequest']);
    Route::delete('/borrower/loan-requests/{id}', [BorrowerLoanRequestController::class, 'destroy']);//optional

    //lender aprrove or reject loan
    Route::post('/lender/loan-requests/{id}/approve', [LenderLoanRequest::class, 'approve']);
    Route::post('/lender/loan-requests/{id}/reject', [LenderLoanRequest::class, 'reject']);

    //borrower view payment schedule 
    Route::get('/borrower/loan-tracking/{loan_id}', [BorrowerLoanTrackingController::class, 'borrowerTracking']);

    //lender view payment schedule 
    Route::get('/lender/loan-tracking/{loan_id}', [LenderLoanTrackingController::class, 'lenderTracking']);
    Route::patch('/lender/loans/{loan_id}/payments/{payment_id}/mark-paid', [LenderLoanTrackingController::class, 'markPaymentAsPaid']);

    //lender review borrower after loan completed
    Route::post('/lender/review-borrower/{loan_id}', [BorrowerReviewController::class, 'reviewBorrower']);

});

//admin login
Route::post('/admin/login', [AdminAuthController::class, 'login']);

//middleware admin
Route::middleware(['auth:sanctum', 'admin'])->group(function(){

    //admin logout
    Route::post('/admin/logout', [AdminAuthController::class, 'logout']);

    //admin dashboard
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'adminDashboard']);

    //lender portal
    Route::get('/lender/portal', [AdminDashboardController::class, 'lenderPortal']);

    //borrower portal
    Route::get('/borrower/portal', [AdminDashboardController::class, 'borrowerPortal']);

    //review portal
    Route::get('/review/portal', [AdminDashboardController::class, 'reviewPortal']);

    //history portal
    Route::get('/history/portal', [AdminDashboardController::class, 'loanHistory']);
});
