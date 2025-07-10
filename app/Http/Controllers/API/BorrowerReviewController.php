<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\BorrowerReview;
use Illuminate\Support\Facades\Validator;

class BorrowerReviewController extends Controller
{
    
    public function reviewBorrower(Request $request, $loan_id)
    {
        $user = $request->user();

        // Ensure user has a lender profile
        $lenderProfile = $user->lenderProfile;
        if (!$lenderProfile) {
            return response()->json(['error' => 'Unauthorized - not a lender'], 403);
        }

        // Validate the loan exists, belongs to lender, and is completed
        $loan = Loan::where('id', $loan_id)
            ->where('lender_profile_id', $lenderProfile->id)
            ->where('status', 'completed')
            ->first();

        if (!$loan) {
            return response()->json(['error' => 'Loan not found or not completed'], 404);
        }

        // Validate input
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Prevent multiple reviews for the same loan by this lender
        $existingReview = BorrowerReview::where('loan_id', $loan_id)->first();
        if ($existingReview) {
            return response()->json(['error' => 'Review for this loan already submitted'], 409);
        }

        // Create review
        $review = BorrowerReview::create([
            'loan_id' => $loan->id,
            'borrower_profile_id' => $loan->borrower_profile_id,
            'lender_profile_id' => $lenderProfile->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'review_date' => now(),
        ]);

        return response()->json([
            'message' => 'Review submitted successfully',
            'review' => $review
        ], 201);
    }

    /**
     * Get all reviews for a borrower (read-only for borrower or lender)
     * 
     * Endpoint: GET /borrower/{borrower_profile_id}/reviews
     */
    // public function getBorrowerReviews($borrower_profile_id)
    // {
    //     $reviews = Review::where('borrower_profile_id', $borrower_profile_id)
    //         ->orderBy('review_date', 'desc')
    //         ->get();

    //     return response()->json(['reviews' => $reviews]);
    // }
}


