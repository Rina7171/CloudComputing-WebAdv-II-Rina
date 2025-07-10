<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use Illuminate\Support\Facades\Log;



class BorrowerLoanTrackingController extends Controller
{
   // View specific loan by ID
    public function borrowerTracking(Request $request, $loan_id)
    {
        $borrowerProfile = $request->user()->borrowerProfile;

        if (!$borrowerProfile) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $loan = Loan::with(['payments' => function ($query) {
            $query->orderBy('due_date');
        }, 'lenderProfile.user'])
        ->where('borrower_profile_id', $borrowerProfile->id)
        ->where('id', $loan_id)
        ->first();

        if (!$loan) {
            return response()->json(['error' => 'Loan not found'], 404);
        }

        return response()->json([
            'loan' => [
                'id' => $loan->id,
                'loan_name' => $loan->loan_name,
                'amount' => $loan->amount,
                'interest_rate' => $loan->interest_rate,
                'duration' => $loan->duration,
                'status' => $loan->status,
                'start_date' => $loan->start_date,
                'end_date' => $loan->end_date,
                'payment_frequency' => $loan->payment_frequency,
                'lender' => [
                    'name' => trim(($loan->lenderProfile->user->firstname ?? '') . ' ' . ($loan->lenderProfile->user->lastname ?? '')) ?: null,
                    'email' => $loan->lenderProfile->user->email ?? null,
                ]
            ],
            'payments' => $loan->payments->map(function ($payment, $i) {
                return [
                    // 'id' => $payment->id,
                    'No.' => $i + 1,
                    'amount' => $payment->amount,
                    // 'principal' => $payment->principal,
                    'interest' => $payment->interest,
                    'due_date' => $payment->due_date,
                    // 'status' => $payment->status,
                    'status' => $payment->status === 'paid' ? 'Completed ✓' : 'On going',
                    'action' => $payment->status === 'paid' ? 'Done' : 'Not yet paid',
                    'payment_date' => $payment->payment_date,
                ];
            }),
        ]);
    }

}
