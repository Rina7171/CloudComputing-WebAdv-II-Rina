<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\LoanPackage;
use App\Models\LoanRequest;

class BorrowerLoanRequestController extends Controller
{
    public function show($id)
    {
        $user = auth()->user();
        $borrowerProfile = $user->borrowerProfile;

        if (!$borrowerProfile) {
            return redirect()->route('login')->with('error', 'Login to access your dashboard');
        }

        $loanPackage = LoanPackage::find($id);

        return view('borrower.loan-detail', compact('loanPackage', 'borrowerProfile'));
    }

    public function sendRequest($loanPackageId, Request $request)
    {
        Log::info("InComming Request: " . json_encode($request->all()));

        $attributes = request()->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0.01',
            'duration' => 'required|integer|min:1',
            'purpose' => 'required|string|max:1000',
        ]);

        $user = auth()->user();
        $borrowerProfile = $user->borrowerProfile;

        if (!$borrowerProfile) {
            return redirect()->route('login')->with('error', 'Login to access your dashboard');
        }

        $loanPackage = LoanPackage::find($loanPackageId);

        if (!$loanPackage) {
            return redirect()->route('borrower.dashboard')->with('error', 'Loan package not found');
        }

        $loanRequest = new LoanRequest();
        $loanRequest->borrower_profile_id = $borrowerProfile->id;
        $loanRequest->loan_package_id = $loanPackageId;
        $loanRequest->loan_name = $attributes['name'];
        $loanRequest->amount = $attributes['amount'];
        $loanRequest->interest_rate = $attributes['interest_rate'];
        $loanRequest->duration = $attributes['duration'];
        $loanRequest->purpose = $attributes['purpose'];
        $loanRequest->status = 'pending';
        $loanRequest->save();

        // Update the loan package status to requested
        $loanPackage->status = 'requested';
        $loanPackage->save();

        // Debug 
        Log::info('Loan request created:', $loanRequest->toArray());

        return redirect()->route('borrower.dashboard')->with('success', 'Loan request created successfully');
    }
    public function destroy($loanPackageId)
    {
        $loanPackage = LoanPackage::find($loanPackageId);
        $loanPackage->delete();
        return redirect()->route('borrower.dashboard')->with('success', 'Loan package deleted successfully');
    }
}
