<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Loan;


class BorrowerLoanTrackingController extends Controller
{
    public function index()
    {
        $borrowerProfile = auth()->user()->borrowerProfile;
        $loans = Loan::where('borrower_profile_id', $borrowerProfile->id)
            ->with(['payments', 'lenderProfile.user'])
            ->get();

        if ($loans->isEmpty()) {
            // If borrower has no loans
            return redirect()->route('borrower.dashboard')
                ->with('warning', 'You have no active loans to track.');
        }

        Log::info("Borrower profile: " . $borrowerProfile);
        Log::info("Loans data: " . $loans->toJson());

        return view('borrower.tracking', compact('borrowerProfile', 'loans'));
    }

    // public function show($id)
    // {
    //     $borrowerProfile = auth()->user()->borrowerProfile;
    //     $loan = Loan::where('id', $id)
    //         ->where('borrower_profile_id', $borrowerProfile->id)
    //         ->with(['payments', 'lenderProfile.user'])
    //         ->firstOrFail();

    //     return view('borrower.loan-detail', compact('borrowerProfile', 'loan'));
    // }

    public function makePayment(Request $request, $loanId, $paymentId)
    {
        $borrowerProfile = auth()->user()->borrowerProfile;
        $loan = Loan::where('id', $loanId)
            ->where('borrower_profile_id', $borrowerProfile->id)
            ->firstOrFail();

        $payment = $loan->payments()->where('id', $paymentId)->firstOrFail();

        // Update payment status
        $payment->status = 'paid';
        $payment->paid_date = now();
        $payment->save();

        // Check if all payments are completed
        $pendingPayments = $loan->payments()->where('status', 'pending')->count();
        if ($pendingPayments === 0) {
            $loan->status = 'completed';
            $loan->save();
        }

        return redirect()->back()->with('success', 'Payment marked as complete!');
    }
}
