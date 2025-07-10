<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoanRequest;
use App\Models\Loan;
use App\Models\LoanPackage;
use App\Models\LoanPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class LenderLoanRequest extends Controller
{
    // Approve a loan request and create a loan & payment schedule
    public function approve(Request $request, $id)
    {
        $lenderProfile = $request->user()->lenderProfile;
        $loanRequest = LoanRequest::with('borrowerProfile.user', 'loanPackage')->findOrFail($id);

        if ($loanRequest->status !== 'pending') {
            return response()->json(['error' => 'This loan request has already been processed.'], 400);
        }

        $loanPackage = $loanRequest->loanPackage;
        if ($loanPackage->status !== 'requested') {
            return response()->json(['error' => 'This loan package is not available.'], 400);
        }

        $loanRequest->status = 'approved';
        $loanRequest->save();

        $loanPackage->status = 'active';
        $loanPackage->save();

        try {
            $loan = new Loan();
            $loan->loan_request_id = $loanRequest->id;
            $loan->borrower_profile_id = $loanRequest->borrower_profile_id;
            $loan->lender_profile_id = $lenderProfile->id;
            $loan->loanpackage_id = $loanPackage->id;
            $loan->loan_name = $loanRequest->loan_name;
            $loan->amount = $loanRequest->amount;
            $loan->interest_rate = $loanRequest->interest_rate;
            $loan->duration = $loanRequest->duration;
            $loan->payment_frequency = 'monthly'; // default
            $loan->start_date = Carbon::now();
            $loan->end_date = Carbon::now()->addMonths($loanRequest->duration);
            $loan->status = 'active';
            $loan->save();

            $this->createLoanPayments($loan);

            return response()->json([
                'message' => 'Loan request approved and loan created successfully.',
                'loan' => $loan
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error creating loan: ' . $e->getMessage());
            return response()->json(['error' => 'Error occurred while creating the loan.'], 500);
        }
    }

    // Reject a loan request and revert loan package status
    public function reject(Request $request, $id)
    {
        $loanRequest = LoanRequest::with('loanPackage')->findOrFail($id);

        if ($loanRequest->status !== 'pending') {
            return response()->json(['error' => 'This loan request has already been processed.'], 400);
        }

        $loanRequest->status = 'rejected';
        $loanRequest->save();

        if ($loanRequest->loanPackage) {
            $loanRequest->loanPackage->status = 'available';
            $loanRequest->loanPackage->save();
        }

        return response()->json([
            'message' => 'Loan request rejected successfully.'
        ], 200);
    }

    // Helper method to create monthly loan payments
    private function createLoanPayments(Loan $loan)
    {
        $amount = $loan->amount;
        $interestRate = $loan->interest_rate / 100;
        $duration = (int)$loan->duration;
        $startDate = Carbon::parse($loan->start_date);

        $monthlyInterestRate = $interestRate / 12;

        $monthlyPayment = $amount * $monthlyInterestRate * pow(1 + $monthlyInterestRate, $duration) /
            (pow(1 + $monthlyInterestRate, $duration) - 1);

        $monthlyPayment = round($monthlyPayment, 2);

        $remainingPrincipal = $amount;

        for ($i = 1; $i <= $duration; $i++) {
            $interestPayment = round($remainingPrincipal * $monthlyInterestRate, 2);
            $principalPayment = round($monthlyPayment - $interestPayment, 2);

            if ($i == $duration) {
                $principalPayment = $remainingPrincipal;
                $monthlyPayment = $principalPayment + $interestPayment;
            }

            $dueDate = $startDate->copy()->addMonths($i);

            LoanPayment::create([
                'loan_id' => $loan->id,
                'amount' => $monthlyPayment,
                'principal' => $principalPayment,
                'interest' => $interestPayment,
                'due_date' => $dueDate,
                'status' => 'pending',
            ]);

            $remainingPrincipal -= $principalPayment;
        }
    }
}
