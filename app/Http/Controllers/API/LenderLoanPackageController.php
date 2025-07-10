<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\LoanPackage;

class LenderLoanPackageController extends Controller
{
    // List loan packages of the authenticated lender
    public function index(Request $request)
    {
        $user = $request->user();
        $lenderProfile = $user->lenderProfile;

        if (!$lenderProfile) {
            return response()->json(['error' => 'Unauthorized or no lender profile found.'], 401);
        }

        $loanPackages = LoanPackage::where('lender_id', $lenderProfile->id)->get();

        return response()->json(['loanPackages' => $loanPackages]);
    }

    // Store new loan package
    public function store(Request $request)
    {
        $user = $request->user();
        $lenderProfile = $user->lenderProfile;

        if (!$lenderProfile) {
            return response()->json(['error' => 'Unauthorized or no lender profile found.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'interest_rate' => 'required|numeric|min:0',
            'duration' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $loanPackage = LoanPackage::create([
                'name' => $request->name,
                'description' => $request->description,
                'amount' => $request->amount,
                'interest_rate' => $request->interest_rate,
                'duration' => $request->duration,
                'lender_id' => $lenderProfile->id,
                'status' => 'available', // default status
            ]);

            return response()->json(['message' => 'Loan package created successfully.', 'loanPackage' => $loanPackage], 201);
        } catch (\Exception $e) {
            Log::error("Error creating loan package: " . $e->getMessage());
            return response()->json(['error' => 'Failed to create loan package.'], 500);
        }
    }

    // Show a single loan package
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $lenderProfile = $user->lenderProfile;

        if (!$lenderProfile) {
            return response()->json(['error' => 'Unauthorized or no lender profile found.'], 401);
        }

        $loanPackage = LoanPackage::where('id', $id)
            ->where('lender_id', $lenderProfile->id)
            ->first();

        if (!$loanPackage) {
            return response()->json(['error' => 'Loan package not found.'], 404);
        }

        return response()->json(['loanPackage' => $loanPackage]);
    }

    // Update loan package
    public function update(Request $request, $id)
    {
        $user = $request->user();
        $lenderProfile = $user->lenderProfile;

        if (!$lenderProfile) {
            return response()->json(['error' => 'Unauthorized or no lender profile found.'], 401);
        }

        $loanPackage = LoanPackage::where('id', $id)
            ->where('lender_id', $lenderProfile->id)
            ->first();

        if (!$loanPackage) {
            return response()->json(['error' => 'Loan package not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'interest_rate' => 'required|numeric|min:0',
            'duration' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $loanPackage->update([
                'name' => $request->name,
                'description' => $request->description,
                'amount' => $request->amount,
                'interest_rate' => $request->interest_rate,
                'duration' => $request->duration,
            ]);

            return response()->json(['message' => 'Loan package updated successfully.', 'loanPackage' => $loanPackage]);
        } catch (\Exception $e) {
            Log::error("Error updating loan package: " . $e->getMessage());
            return response()->json(['error' => 'Failed to update loan package.'], 500);
        }
    }

    // Optional: Delete a loan package
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $lenderProfile = $user->lenderProfile;

        if (!$lenderProfile) {
            return response()->json(['error' => 'Unauthorized or no lender profile found.'], 401);
        }

        $loanPackage = LoanPackage::where('id', $id)
            ->where('lender_id', $lenderProfile->id)
            ->first();

        if (!$loanPackage) {
            return response()->json(['error' => 'Loan package not found.'], 404);
        }

        try {
            $loanPackage->delete();
            return response()->json(['message' => 'Loan package deleted successfully.']);
        } catch (\Exception $e) {
            Log::error("Error deleting loan package: " . $e->getMessage());
            return response()->json(['error' => 'Failed to delete loan package.'], 500);
        }
    }
}
