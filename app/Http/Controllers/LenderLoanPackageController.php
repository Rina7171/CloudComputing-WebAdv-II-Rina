<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\LoanPackage;

class LenderLoanPackageController extends Controller
{
    public function create()
    {
        $user = auth()->user();
        $lenderProfile = $user->lenderProfile;

        Log::info("This is the lender profile: " . $lenderProfile);

        if (!$lenderProfile) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Login to access your dashboard');
        }

        return view('lender.create');
    }

    public function store(Request $request)
    {
        $attributes = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'interest_rate' => 'required|numeric|min:0',
            'duration' => 'required|numeric|min:0',
        ]);

        if ($attributes->fails()) {
            return redirect()->back()->withErrors($attributes)->withInput();
        }
        try {
            $user = auth()->user();
            $lenderProfile = $user->lenderProfile;

            $loanPackage = new LoanPackage();
            $loanPackage->name = $request->name;
            $loanPackage->description = $request->description;
            $loanPackage->amount = $request->amount;
            $loanPackage->interest_rate = $request->interest_rate;
            $loanPackage->duration = $request->duration;
            $loanPackage->lender_id = $lenderProfile->id;
            $loanPackage->save();

            return redirect()->route('lender.dashboard', compact('loanPackage'))->with('success', 'Loan package created successfully');
        } catch (\Exception $e) {
            Log::error("Error creating loan package: " . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Failed to create loan package'])->withInput();
        }
    }

    public function show($loanPackageId)
    {
        $loanPackage = LoanPackage::findOrFail($loanPackageId);
        return view('lender.edit', compact('loanPackage'));
    }


    public function update(Request $request, $loanPackageId)
    {
        $validated = $request->validate([
            'loan_name' => 'required|string|max:255',
            'loan_amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0.01|max:100',
            'loan_duration' => 'required|integer|min:1',
            'description' => 'nullable|string|max:1000',
        ]);

        try {
            $lenderProfile = auth()->user()->lenderProfile;

            $loanPackage = LoanPackage::where('id', $loanPackageId)
                ->where('lender_id', $lenderProfile->id)
                ->firstOrFail();

            $loanPackage->name = $validated['loan_name'];
            $loanPackage->amount = $validated['loan_amount'];
            $loanPackage->interest_rate = $validated['interest_rate'];
            $loanPackage->duration = $validated['loan_duration'];
            $loanPackage->description = $request->description ?? null;
            $loanPackage->save();

            return redirect()->route('lender.dashboard')
                ->with('success', 'Loan package updated successfully!');
        } catch (\Exception $e) {
            Log::error("Error updating loan package: " . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Failed to update loan package'])->withInput();
        }
    }
}
