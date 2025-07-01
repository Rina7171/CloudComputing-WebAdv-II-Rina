<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\LoanRequest;
use Illuminate\Support\Facades\Log;
use App\Models\LoanPackage;

class BorrowerDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $borrowerProfile = $user->borrowerProfile;

        if (!$borrowerProfile) {
            return redirect()->route('login')->with('error', 'Login to access your dashboard');
        }

        // Active loan (LOAN)
        $activeLoans = Loan::where('borrower_profile_id', $borrowerProfile->id)
            ->where('status', 'active')
            ->with(['payments' => function ($query) {
                $query->orderBy('due_date');
            }, 'lenderProfile.user'])
            ->get();

        // DEBUG LOG
        Log::info('Active Loans:', $activeLoans->toArray());

        // Completed loan (LOAN)
        $completedLoans = Loan::where('borrower_profile_id', $borrowerProfile->id)
            ->where('status', 'completed')
            ->with('lenderProfile.user')
            ->get();

        // DEBUG LOG
        Log::info('Completed Loans:', $completedLoans->toArray());

        // Pending loan (LOAN REQUEST)
        $pendingLoanRequests = LoanRequest::where('borrower_profile_id', $borrowerProfile->id)
            ->where('status', 'pending')
            ->get();

        // DEBUG LOG
        Log::info('Pending Loan Requests:', $pendingLoanRequests->toArray());

        // Loan packages (LOAN PACKAGE)
        $loanPackages = LoanPackage::with('lenderProfile.user')->get();

        // Loan summary calculation
        $totalBorrowed = $activeLoans->sum('amount');
        $totalRepaid = $activeLoans->sum(function ($loan) {
            return $loan->payments->where('status', 'paid')->sum('amount');
        });
        $upcomingPayments = $activeLoans->flatMap(function ($loan) {
            return $loan->payments->where('status', 'pending')->take(1);
        })->sortBy('due_date')->take(3);

        Log::info('Active Loans:', $activeLoans->toArray());
        Log::info('Completed Loans:', $completedLoans->toArray());
        Log::info('Pending Loan Requests:', $pendingLoanRequests->toArray());

        return view('borrower.dashboard', compact(
            'borrowerProfile',
            'activeLoans',
            'completedLoans',
            'pendingLoanRequests',
            'loanPackages',
            'totalBorrowed',
            'totalRepaid',
            'upcomingPayments'
        ));
    }
}
