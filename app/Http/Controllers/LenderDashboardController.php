<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\LoanRequest;
use App\Models\Loan;

class LenderDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $lenderProfile = $user->lenderProfile;

        Log::info("This is the lender profile: " . $lenderProfile);

        if (!$lenderProfile) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Login to access your dashboard');
        }

        // Get active loan packages
        $activeLoanPackages = $lenderProfile->loanPackages()->get();

        Log::info("This is active loan packages: " . $activeLoanPackages);

        // Get requested loan
        $requestedLoans = LoanRequest::where('status', 'pending')
            ->with('borrowerProfile')
            ->get();

        Log::info("This is requested loan: " . $requestedLoans);

        // Get completed loans
        $completedLoans = Loan::where('status', 'completed')
            ->with('borrowerProfile')
            ->get();

        Log::info("This is completed loans: " . $completedLoans);


        return view('lender.dashboard', compact(
            'lenderProfile',
            'activeLoanPackages',
            'requestedLoans',
            'completedLoans'
        ));
    }
}
