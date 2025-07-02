<?php

namespace App\Http\Controllers;

use App\Models\BorrowerProfile;
use App\Models\Loan;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BorrowerProfileController extends Controller
{
    public function create()
    {
        // If user is authicated, redirect to profile edition page
        $user = auth()->user();

        if ($user->borrowerProfile) {
            return redirect()->route('borrower.edit-profile');
        }

        return view('pages.borrower-info-form');
    }

    public function show()
    {
        $borrowerProfile = auth()->user()->borrowerProfile;

        Log::info("Borrower profile: " . $borrowerProfile);

        // Get all loans for this borrower
        $loans = Loan::where('borrower_profile_id', $borrowerProfile->id)->get();

        // TODO: Get reviews for this borrower

        return view('borrower.profile', compact('borrowerProfile', 'loans'));
    }

    public function edit()
    {
        $borrowerProfile = auth()->user()->borrowerProfile;
        return view('borrower.edit-profile', compact('borrowerProfile'));
    }

    // store newly created borrower profile
    public function store(Request $request)
    {
        $validated = $request->validate([
            'occupation' => 'required|string|max:255',
            'salary' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phonenb' => 'required|string|max:20',
            'id_document' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'bank_statement' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'facebook' => 'required|string|max:255',
            'telegram' => 'required|string|max:255',
            'profile_picture' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $user = request()->user();

            if (!$user) {
                return redirect()->back()->with('error', 'You must be logged in to complete this action.');
            }

            // Store uploaded files
            $idPath = null;
            if ($request->hasFile('id_document')) {
                $idPath = $request->file('id_document')->store('id-documents', 'public');
            }

            $bankStatementPath = null;
            if ($request->hasFile('bank_statement')) {
                $bankStatementPath = $request->file('bank_statement')->store('bank-statements', 'public');
            }

            $profilePicPath = null;
            if ($request->hasFile('profile_picture')) {
                $profilePicPath = $request->file('profile_picture')->store('profile-pictures', 'public');
            }

            $borrowerProfile = new BorrowerProfile([
                'user_id' => $user->id,
                'occupation' => $validated['occupation'],
                'salary_range' => $validated['salary'],
                'address' => $validated['address'],
                'phone_number' => $validated['phonenb'],
                'id_card' => $idPath,
                'bank_statement' => $bankStatementPath,
                'facebook' => $validated['facebook'],
                'telegram' => $validated['telegram'],
                'profile_pic' => $profilePicPath,
            ]);

            $borrowerProfile->save();

            return redirect()->route('dashboard.borrower')->with('success', 'Borrower profile created successfully!');
        } catch (\Exception $e) {
            Log::error('Error creating borrower profile: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        $request->validate([
            'occupation' => 'required|string|max:255',
            'salary_range' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'telegram' => 'required|string|max:255',
            'id_card' => 'sometimes|image|max:2048',
            'bank_statement' => 'sometimes|mimes:pdf,jpg,jpeg,png|max:2048',
            'facebook' => 'required|string|max:255',
            'profile_pic' => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();
        $profile = $user->borrowerProfile;

        // Handle file uploads only if new files are provided
        if ($request->hasFile('id_card')) {
            // Delete old file if exists
            if ($profile->id_card && Storage::disk('public')->exists($profile->id_card)) {
                Storage::disk('public')->delete($profile->id_card);
            }
            $idCardPath = $request->file('id_card')->store('id_cards', 'public');
            $profile->id_card = $idCardPath;
        }

        if ($request->hasFile('bank_statement')) {
            // Delete old file if exists
            if ($profile->bank_statement && Storage::disk('public')->exists($profile->bank_statement)) {
                Storage::disk('public')->delete($profile->bank_statement);
            }
            $bankStatementPath = $request->file('bank_statement')->store('bank_statements', 'public');
            $profile->bank_statement = $bankStatementPath;
        }

        if ($request->hasFile('profile_pic')) {
            // Delete old file if exists
            if ($profile->profile_pic && Storage::disk('public')->exists($profile->profile_pic)) {
                Storage::disk('public')->delete($profile->profile_pic);
            }
            $profilePicPath = $request->file('profile_pic')->store('profiles', 'public');
            $profile->profile_pic = $profilePicPath;
        }

        $profile->occupation = $request->occupation;
        $profile->salary_range = $request->salary_range;
        $profile->phone_number = $request->phone_number;
        $profile->address = $request->address;
        $profile->telegram = $request->telegram;
        $profile->facebook = $request->facebook;
        $profile->save();

        return redirect()->route('borrower.dashboard')
            ->with('success', 'Profile updated successfully.');
    }
}
