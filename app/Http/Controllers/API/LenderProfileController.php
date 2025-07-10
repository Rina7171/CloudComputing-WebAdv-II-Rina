<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LenderProfile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class LenderProfileController extends Controller
{
    /**
     * Show authenticated lender's profile
     */
    public function show(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'lender') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $profile = $user->lenderProfile;

        if (!$profile) {
            return response()->json(['message' => 'No profile found'], 404);
        }

        return response()->json(['profile' => $profile], 200);
    }

    /**
     * Store new lender profile
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'lender') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($user->lenderProfile) {
            return response()->json(['message' => 'Lender profile already exists'], 409);
        }

        $validated = $request->validate([
            'occupation' => 'required|string|max:255',
            'salary' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phonenb' => 'required|string|max:20',
            'id_document' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'profile_picture' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
        ]);

        $idPath = $request->file('id_document')->store('id-documents', 'public');
        $profilePicPath = $request->hasFile('profile_picture')
            ? $request->file('profile_picture')->store('profile-pictures', 'public')
            : null;

        $profile = LenderProfile::create([
            'user_id' => $user->id,
            'occupation' => $validated['occupation'],
            'salary_range' => $validated['salary'],
            'address' => $validated['address'],
            'phone_number' => $validated['phonenb'],
            'id_card' => $idPath,
            'profile_pic' => $profilePicPath,
        ]);

        return response()->json([
            'message' => 'Lender profile created successfully',
            'profile' => $profile
        ], 201);
    }

    /**
     * Update existing lender profile
     */
    public function update(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'lender') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $profile = $user->lenderProfile;

        if (!$profile) {
            return response()->json(['message' => 'No profile found'], 404);
        }

        $validated = $request->validate([
            'occupation' => 'required|string|max:255',
            'salary' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phonenb' => 'required|string|max:20',
            'id_document' => 'sometimes|file|mimes:jpeg,png,jpg,pdf|max:2048',
            'profile_picture' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('id_document')) {
            Storage::disk('public')->delete($profile->id_card);
            $profile->id_card = $request->file('id_document')->store('id-documents', 'public');
        }

        if ($request->hasFile('profile_picture')) {
            Storage::disk('public')->delete($profile->profile_pic);
            $profile->profile_pic = $request->file('profile_picture')->store('profile-pictures', 'public');
        }

        $profile->update([
            'occupation' => $validated['occupation'],
            'salary_range' => $validated['salary'],
            'address' => $validated['address'],
            'phone_number' => $validated['phonenb'],
        ]);

        return response()->json([
            'message' => 'Lender profile updated successfully',
            'profile' => $profile
        ]);
    }
}
