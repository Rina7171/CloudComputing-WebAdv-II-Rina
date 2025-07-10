<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\BorrowerProfile;
use App\Models\BorrowerReview;



class BorrowerProfileController extends Controller
{
     // Show authenticated user's borrower profile
    public function show(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'borrower') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $profile = $user->borrowerProfile;

        // Get the latest review if any
        $review = BorrowerReview::where('borrower_profile_id', $profile->id)
            ->with('lenderProfile.user', 'loan')
            ->latest('review_date')
            ->first();

        return response()->json([
            'profile' => $profile,
            'review' => $review ? [
                'rating' => $review->rating,
                'comment' => $review->comment,
                'lender' => [
                    'name' => $review->lenderProfile->user->firstname.' '.$review->lenderProfile->user->lastname,
                ]
            ] : null
        ]);
    }

    // Store new borrower profile
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'borrower') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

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

        $idPath = $request->file('id_document')->store('id-documents', 'public');
        $bankStatementPath = $request->file('bank_statement')->store('bank-statements', 'public');
        $profilePicPath = $request->hasFile('profile_picture')
            ? $request->file('profile_picture')->store('profile-pictures', 'public')
            : null;

        $profile = BorrowerProfile::create([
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

        return response()->json([
            'message' => 'Borrower profile created successfully',
            'profile' => $profile
        ], 201);
    }

    // Update existing borrower profile
    public function update(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'borrower') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $profile = $user->borrowerProfile;

        $validated = $request->validate([
            'occupation' => 'required|string|max:255',
            'salary_range' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'telegram' => 'required|string|max:255',
            'facebook' => 'required|string|max:255',
            'id_card' => 'sometimes|file|mimes:jpeg,jpg,png,pdf|max:2048',
            'bank_statement' => 'sometimes|file|mimes:jpeg,jpg,png,pdf|max:2048',
            'profile_pic' => 'nullable|file|mimes:jpeg,jpg,png|max:2048',
        ]);

        if ($request->hasFile('id_card')) {
            Storage::disk('public')->delete($profile->id_card);
            $profile->id_card = $request->file('id_card')->store('id-documents', 'public');
        }

        if ($request->hasFile('bank_statement')) {
            Storage::disk('public')->delete($profile->bank_statement);
            $profile->bank_statement = $request->file('bank_statement')->store('bank-statements', 'public');
        }

        if ($request->hasFile('profile_pic')) {
            Storage::disk('public')->delete($profile->profile_pic);
            $profile->profile_pic = $request->file('profile_pic')->store('profile-pictures', 'public');
        }

        $profile->update([
            'occupation' => $validated['occupation'],
            'salary_range' => $validated['salary_range'],
            'phone_number' => $validated['phone_number'],
            'address' => $validated['address'],
            'telegram' => $validated['telegram'],
            'facebook' => $validated['facebook'],
        ]);

        return response()->json([
            'message' => 'Profile updated successfully',
            'profile' => $profile
        ]);
    }
}
