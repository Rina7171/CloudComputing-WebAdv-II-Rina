<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\LoanRequest;
use App\Models\LoanPackage;

class BorrowerDasboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $borrowerProfile = $user->borrowerProfile;

        if (!$borrowerProfile) {
            return response()->json(['error' => 'Borrower profile not found.'], 404);
        }

        // Active Loans
        $activeLoans = Loan::where('borrower_profile_id', $borrowerProfile->id)
            ->where('status', 'active')
            ->with(['payments' => fn($q) => $q->orderBy('due_date'), 'lenderProfile.user'])
            ->get()
            ->map(function ($loan) {
                return [
                    'id' => $loan->id,
                    'loan_name' => $loan->loan_name,
                    'amount' => $loan->amount,
                    'interest_rate' => $loan->interest_rate,
                    'duration' => $loan->duration,
                    'lender' => $loan->lenderProfile->user->name ?? '',
                    'pending_payments' => $loan->payments->where('status', 'pending')->count(),
                    'paid_amount' => $loan->payments->where('status', 'paid')->sum('amount'),
                ];
            });

        // Completed Loans
        $completedLoans = Loan::where('borrower_profile_id', $borrowerProfile->id)
            ->where('status', 'completed')
            ->with('lenderProfile.user')
            ->get()
            ->map(function ($loan) {
                return [
                    'id' => $loan->id,
                    'loan_name' => $loan->loan_name,
                    'amount' => $loan->amount,
                    'interest_rate' => $loan->interest_rate,
                    'duration' => $loan->duration,
                    'lender' => optional($loan->lenderProfile->user)->firstname . ' ' .
                                  optional($loan->lenderProfile->user)->lastname,
                    'completed_at' => $loan->updated_at->format('Y-m-d'),
                ];
            });

        // Pending Loan Requests
        $pendingRequests = LoanRequest::where('borrower_profile_id', $borrowerProfile->id)
            ->where('status', 'pending')
            ->with('loanPackage')
            ->get()
            ->map(function ($req) {
                return [
                    'id' => $req->id,
                    'loan_name' => $req->loan_name,
                    'amount' => $req->amount,
                    'interest_rate' => $req->interest_rate,
                    'duration' => $req->duration,
                    'purpose' => $req->purpose,
                    'requested_at' => $req->created_at->format('Y-m-d'),
                    'package_name' => $req->loanPackage->name ?? null,
                ];
            });

        // Loan Packages Available
        $loanPackages = LoanPackage::with('lenderProfile.user')
            ->where('status', 'available')
            ->get()
            ->map(function ($package) {
                return [
                    'id' => $package->id,
                    'name' => $package->name,
                    'amount' => $package->amount,
                    'interest_rate' => $package->interest_rate,
                    'duration' => $package->duration,
                    'lender_name' => $package->lenderProfile->user->firstname.' '.$package->lenderProfile->user->lastname,
                ];
            });

        // Summary
        $totalBorrowed = $activeLoans->sum('amount');
        $totalRepaid = $activeLoans->sum('paid_amount');

        return response()->json([
            'profile' => [
                "name" => trim($user->firstname . ' ' . $user->lastname),
                'telegram' => $borrowerProfile->telegram,
                'avatar' => $borrowerProfile->profile_pic
                    ? asset('storage/' . $borrowerProfile->profile_pic)
                    : null,
            ],
            'summary' => [
                'total_borrowed' => $totalBorrowed,
                'total_repaid' => $totalRepaid,
                'pending_payments' => $activeLoans->sum('pending_payments'),
            ],
            'active_loans' => $activeLoans,
            'completed_loans' => $completedLoans,
            'pending_requests' => $pendingRequests,
            'available_loan_packages' => $loanPackages,
        ]);
    }

}
