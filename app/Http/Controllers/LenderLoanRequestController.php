<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanRequest;
use App\Models\Loan;
use App\Models\LoanPayment;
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
            $loan->loanpackage_id = $loanPackage->id;
            $loan->loan_name = $loanRequest->loan_name;
            $loan->amount = $loanRequest->amount;
            $loan->interest_rate = $loanRequest->interest_rate;
            $loan->duration = $loanRequest->duration;
            $loan->payment_frequency = 'monthly'; // Default to monthly payments
            $loan->start_date = Carbon::now();
            $loan->end_date = Carbon::now()->addMonths($loanRequest->duration);
            $loan->status = 'active';
            $loan->save();

            Log::info("Reached here ot?", ['loan' => $loan]);

            // Create loan payments
            $this->createLoanPayments($loan);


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

    private function createLoanPayments(Loan $loan)
    {
        Log::info('Creating loan payments for loan: ' . $loan->id);

        $amount = $loan->amount;
        $interestRate = $loan->interest_rate / 100; // Convert percentage to decimal
        $duration = $loan->duration;
        $startDate = Carbon::parse($loan->start_date);

        // Calculate monthly interest rate
        $monthlyInterestRate = $interestRate / 12;

        // Calculate monthly payment amount using the formula for fixed monthly payments
        // Formula: PMT = P * r * (1+r)^n / ((1+r)^n - 1)
        // Where:
        // PMT = monthly payment
        // P = principal (loan amount)
        // r = monthly interest rate
        // n = number of months

        $monthlyPayment = $amount * $monthlyInterestRate * pow(1 + $monthlyInterestRate, $duration) /
            (pow(1 + $monthlyInterestRate, $duration) - 1);

        // Round to 2 decimal places
        $monthlyPayment = round($monthlyPayment, 2);

        // Create payment records for each month
        $remainingPrincipal = $amount;

        for ($i = 1; $i <= $duration; $i++) {
            // Calculate interest for this payment
            $interestPayment = round($remainingPrincipal * $monthlyInterestRate, 2);

            // Calculate principal for this payment
            $principalPayment = round($monthlyPayment - $interestPayment, 2);

            // Adjust the last payment to account for rounding errors
            if ($i == $duration) {
                $principalPayment = $remainingPrincipal;
                $monthlyPayment = $principalPayment + $interestPayment;
            }

            // Calculate due date (one month after the previous due date)
            $dueDate = $startDate->copy()->addMonths($i);

            // Create the payment record
            $payment = new LoanPayment();
            $payment->loan_id = $loan->id;
            $payment->amount = $monthlyPayment;
            $payment->principal = $principalPayment;
            $payment->interest = $interestPayment;
            $payment->due_date = $dueDate;
            $payment->status = 'pending';
            $payment->save();

            Log::info("Created payment #{$i}: Amount: ${$monthlyPayment}, Principal: ${$principalPayment}, Interest: ${$interestPayment}, Due: {$dueDate}");

            // Update remaining principal for next iteration
            $remainingPrincipal -= $principalPayment;
        }

        Log::info('Finished creating ' . $duration . ' loan payments');
    }
}
