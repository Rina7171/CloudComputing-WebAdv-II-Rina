<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\LoanRequest;

class LenderDashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $lenderProfile = $user->lenderProfile;

        if (!$lenderProfile) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Active Loan Packages
        $activeLoanPackages = $lenderProfile->loanPackages()
            ->select('id', 'name', 'amount', 'interest_rate', 'duration', 'status')
            ->get();

        // Requested Loans (pending loan requests)
        $requestedLoans = LoanRequest::where('status', 'pending')
            ->with('borrowerProfile.user')
            ->get()
            ->map(function ($request) {
                return [
                    'id' => $request->id,
                    'loan_name' => $request->loan_name,
                    'amount' => number_format($request->amount, 2),
                    'interest_rate' => $request->interest_rate,
                    'duration' => $request->duration,
                    'status' => $request->status,
                    'borrower_name' => optional($request->borrowerProfile->user)->firstname . ' ' .
                                       optional($request->borrowerProfile->user)->lastname,
                ];
            });

        // Completed Loans
        $completedLoans = Loan::where('lender_profile_id', $lenderProfile->id)
            ->where('status', 'completed')
            ->with('borrowerProfile.user')
            ->get()
            ->map(function ($loan) {
                return [
                    'loan_name' => $loan->loan_name,
                    'amount' => number_format($loan->amount, 2),
                    'interest_rate' => $loan->interest_rate,
                    'duration' => $loan->duration,
                    'borrower' => optional($loan->borrowerProfile->user)->firstname . ' ' .
                                  optional($loan->borrowerProfile->user)->lastname,
                    'completed_at' => $loan->updated_at->format('M d, Y'),
                ];
            });

        //  Last Borrower (most recent completed loan)
        $lastLoan = Loan::where('lender_profile_id', $lenderProfile->id)
            ->where('status', 'completed')
            ->latest('end_date')
            ->with('borrowerProfile.user')
            ->first();

        $lastBorrowerUser = optional($lastLoan?->borrowerProfile?->user);
        $lastBorrowerProfile = optional($lastLoan?->borrowerProfile);

        $lastBorrower = [
            'firstname' => $lastBorrowerUser->firstname ?? '',
            'lastname' => $lastBorrowerUser->lastname ?? '',
            'avatar' => $lastBorrowerProfile->profile_pic
                ? asset('storage/' . $lastBorrowerProfile->profile_pic)
                : null,
            'borrower_profile_id' => $lastBorrowerProfile->id ?? null,
        ];

        return response()->json([
            'lenderProfile' => $lenderProfile,
            'activeLoanCount' => $activeLoanPackages->count(),
            'lastBorrower' => $lastBorrower,
            'activeLoanPackages' => $activeLoanPackages,
            'requestedLoans' => $requestedLoans,
            'completedLoans' => $completedLoans,
        ]);
    }
}
