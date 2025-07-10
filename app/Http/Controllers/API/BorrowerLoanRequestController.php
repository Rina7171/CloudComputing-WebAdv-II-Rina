<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\LoanRequest;
use App\Models\LoanPackage;
class BorrowerLoanRequestController extends Controller
{
    // Get loan package detail (for preview before sending request)
    public function showLoanPackage($id, Request $request)
    {
        $user = $request->user();
        $borrowerProfile = $user->borrowerProfile;

        if (!$borrowerProfile) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $loanPackage = LoanPackage::find($id);

        if (!$loanPackage) {
            return response()->json(['error' => 'Loan package not found'], 404);
        }

        return response()->json([
            // 'loanPackage' => $loanPackage,
            // 'borrowerProfile' => $borrowerProfile,
            'loanPackage' => [
            'name' => $loanPackage->name,
            'amount' => $loanPackage->amount,
            'interest_rate' => $loanPackage->interest_rate,
            'duration' => $loanPackage->duration,
            'description' => $loanPackage->description,
        ],
        'borrowerProfile' => [
            'first_name' => $user->firstname ?? null, // Make sure first_name is in users table
            'last_name' => $user->lastname ?? null,   // Make sure last_name is in users table
            'contact' => $borrowerProfile->phone_number,
            'telegram' => $borrowerProfile->telegram,
            'address' => $borrowerProfile->address,
            'purpose' => $request->get('purpose'),
        ],
        ]);
    }

    // Borrower sends loan request to a lender
    // Borrower submits loan request with only purpose input
    public function sendRequest($loanPackageId, Request $request)
    {
        $validated = $request->validate([
            'purpose' => 'required|string|max:1000',
        ]);

        $user = $request->user();
        $borrowerProfile = $user->borrowerProfile;

        if (!$borrowerProfile) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $loanPackage = LoanPackage::find($loanPackageId);

        if (!$loanPackage) {
            return response()->json(['error' => 'Loan package not found'], 404);
        }

        // Check if any loan request for this loan package is approved
        $approvedRequestExists = LoanRequest::where('loan_package_id', $loanPackageId)
            ->where('status', 'approved')
            ->exists();

        if ($approvedRequestExists) {
            return response()->json([
                'error' => 'This loan package has already been approved for another borrower and cannot be requested.'
            ], 409);
        }

        $loanRequest = LoanRequest::create([
            'borrower_profile_id' => $borrowerProfile->id,
            'loan_package_id' => $loanPackage->id,
            'loan_name' => $loanPackage->name,
            'amount' => $loanPackage->amount,
            'interest_rate' => $loanPackage->interest_rate,
            'duration' => $loanPackage->duration,
            'purpose' => $validated['purpose'],
            'status' => 'pending',
        ]);

        $loanPackage->status = 'requested';
        $loanPackage->save();

        return response()->json([
            'message' => 'Loan request submitted successfully.',
            'loanRequest' => $loanRequest
        ], 201);
    }

}
