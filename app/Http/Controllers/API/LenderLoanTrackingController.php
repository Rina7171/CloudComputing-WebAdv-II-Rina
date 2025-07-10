<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;

class LenderLoanTrackingController extends Controller
{
    // View one specific loan by ID
    public function lenderTracking(Request $request, $loan_id)
    {
        $user = $request->user();
        $lenderProfile = $user->lenderProfile;

        if (!$lenderProfile) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        // $lenderProfile = $request->user()->lenderProfile;

        $loan = Loan::with(['borrowerProfile.user', 'payments' => function ($q) {
            $q->orderBy('due_date');
        }])
        ->where('id', $loan_id)
        ->where('lender_profile_id', $lenderProfile->id)
        ->first();

        if (!$loan) {
            return response()->json(['error' => 'Loan not found or unauthorized.'], 404);
        }

        return response()->json([
            'loan' => $this->formatLoan($loan)
        ]);
    }

    // Mark a specific payment as paid
    public function markPaymentAsPaid(Request $request, $loan_id, $payment_id)
    {
        $lenderProfile = $request->user()->lenderProfile;

        $loan = Loan::where('id', $loan_id)
            ->where('lender_profile_id', $lenderProfile->id)
            ->firstOrFail();

        $payment = $loan->payments()->where('id', $payment_id)->firstOrFail();

        if ($payment->status === 'paid') {
            return response()->json(['message' => 'This payment is already marked as paid.'], 200);
        }

        $payment->status = 'paid';
        $payment->payment_date = now();
        $payment->save();

        if ($loan->payments()->where('status', 'pending')->count() === 0) {
            $loan->status = 'completed';
            $loan->save();
        }

        return response()->json(['message' => 'Payment marked as paid successfully.'], 200);
    }

    // Format loan response
    private function formatLoan($loan)
    {
        return [
            'loan_id' => $loan->id,
            'loan_name' => $loan->loan_name,
            'amount' => $loan->amount,
            'status' => $loan->status,
            'borrower' => [
                'firstname' => $loan->borrowerProfile->user->firstname ?? '',
                'lastname' => $loan->borrowerProfile->user->lastname ?? '',
                'email' => $loan->borrowerProfile->user->email ?? '',
            ],
            'total_paid' => $loan->payments->where('status', 'paid')->sum('amount'),
            'remaining_amount' => $loan->amount - $loan->payments->where('status', 'paid')->sum('amount'),
            'next_due_date' => optional($loan->payments->where('status', 'pending')->sortBy('due_date')->first())->due_date,
            'payments' => $loan->payments->map(function ($payment, $i) {
                return [
                    'No.' => $i + 1,
                    // 'id' => $payment->id,
                    'amount' => $payment->amount,
                    'interest' => $payment->interest,
                    'due_date' => $payment->due_date,
                    'status' => $payment->status,
                    'payment_date' => $payment->payment_date,
                ];
            }),
        ];
    }
}
