<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanRequest;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class LenderLoanRequestController extends Controller
{
    public function approve(Request $request, $id)
    {
        Log::info('Incoming request: ' . json_encode($request->all()));

        $lenderProfile = auth()->user()->lenderProfile;
        $loanRequest = LoanRequest::with('borrowerProfile.user')
            ->findOrFail($id);

        if ($loanRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'This loan request has already been processed.');
        }

        // Get the loan package
        $loanPackage = $loanRequest->loanPackage;

        Log::info('Loan Package', ['loanPackage' => $loanPackage]);

        if ($loanPackage->status !== 'requested') {
            return redirect()->back()->with('error', 'This loan package is not available.');
        }

        Log::info('Show me here');

        // Update the loan request status
        $loanRequest->status = 'approved';
        $loanRequest->save();

        // Update the loan package status
        $loanPackage->status = 'active';
        $loanPackage->save();

        try {
            // Create a new loan
            $loan = new Loan();
            $loan->loan_request_id = $loanRequest->id;
            $loan->borrower_profile_id = $loanRequest->borrower_profile_id;
            $loan->lender_profile_id = $lenderProfile->id;
            $loan->loan_name = $loanRequest->loan_name;
            $loan->amount = $loanRequest->amount;
            $loan->interest_rate = $loanRequest->interest_rate;
            $loan->duration = $loanRequest->duration;
            $loan->payment_frequency = 'monthly'; // Default to monthly payments
            $loan->start_date = Carbon::now();
            $loan->end_date = Carbon::now()->addMonths($loanRequest->duration);
            $loan->status = 'active';
            $loan->save();

            // Create loan payments
            // $this->createLoanPayments($loan);


            return redirect()->route('lender.dashboard')
                ->with('success', 'Loan request approved successfully. A new loan has been created.');
        } catch (\Exception $e) {
            Log::info('Error creating loan: ' . $e->getMessage());
            return redirect()->route('lender.dashboard')
                ->with('error', 'An error occurred while creating the loan. Please try again.');
        }
    }

    public function reject($id)
    {
        $loanRequest = LoanRequest::findOrFail($id);
        $loanPackage = $loanRequest->loanPackage;

        Log::info('Loan Package', ['loanPackage' => $loanPackage]);

        if ($loanRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'This loan request has already been processed.');
        }
        $loanRequest->status = 'rejected';
        $loanRequest->save();

        if ($loanPackage) {
            $loanPackage->status = 'available';
            $loanPackage->save();
        }

        return redirect()->route('lender.loan-requests.index')
            ->with('success', 'Loan request rejected successfully.');
    }
}
