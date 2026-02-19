<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; 
use App\Models\Loan; 
use App\Models\LoanRequest; 
use App\Models\LoanPackage;
use App\Models\BorrowerReview; 
use Carbon\Carbon;
class AdminDashboardController extends Controller
{

    public function adminDashboard(Request $request)
    {
        $user = $request->user();

        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        // Count totals
        $totalBorrowers = User::where('role', 'borrower')->count();
        $totalLenders = User::where('role', 'lender')->count();

        // List borrowers and lenders
        $users = User::with(['borrowerProfile', 'lenderProfile'])
            ->whereIn('role', ['borrower', 'lender'])
            ->get()
            ->map(function ($user) {
                $profile = $user->role === 'borrower' ? $user->borrowerProfile : $user->lenderProfile;

                return [
                    'id' => $user->id,
                    'role' => $user->role,
                    'firstname' => $user->firstname ?? null,
                    'lastname' => $user->lastname ?? null,
                    'email' => $user->email,
                    'occupation' => $profile->occupation ?? null,
                    'salary_range' => $profile->salary_range ?? null,
                    'address' => $profile->address ?? null,
                    'phone_number' => $profile->phone_number ?? null,
                    'id_card' => $profile->id_card ?? null,
                ];
            });

        return response()->json([
            'total_borrowers' => $totalBorrowers,
            'total_lenders' => $totalLenders,
            'users' => $users,
        ]);
    }

    //lender portal
    public function lenderPortal(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        // Optional search by lender name or email
        $search = $request->query('search');

        $query = User::where('role', 'lender')
            ->with(['lenderProfile.loanPackages']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $lenders = $query->get()->map(function ($user) {
            $profile = $user->lenderProfile;

            return [
                'lender_id' => $profile->id ?? null,
                'lender_name' => $user->lenderProfile->user->firstname.' '.$user->lenderProfile->user->lastname,
                'email' => $user->email,
                'loan_packages' => $profile->loanPackages->map(function ($package) {
                    return [
                        'loanpackage_id' => $package->id,
                        'amount' => $package->amount,
                        'interest_rate' => $package->interest_rate,
                        'duration' => $package->duration,
                        'frequency' => $package->payment_frequency,
                    ];
                }),
            ];
        });

        // Count loan requests grouped by status (for all lenders)
        $totalApproved = LoanRequest::where('status', 'approved')->count();
        $totalPending = LoanRequest::where('status', 'pending')->count();
        $totalRejected = LoanRequest::where('status', 'rejected')->count();

        return response()->json([
            'total_approved_loans' => $totalApproved,
            'total_pending_requests' => $totalPending,
            'total_rejected_requests' => $totalRejected,
            'lenders' => $lenders,
        ]);
    }

    //borrower portal
    public function borrowerPortal(Request $request)
{
    $user = $request->user();

    if ($user->role !== 'admin') {
        return response()->json(['error' => 'Forbidden'], 403);
    }

    // Optional search by name or email
    $search = $request->query('search');

    $query = User::where('role', 'borrower')
        ->with(['borrowerProfile.loans.loanPackage','borrowerProfile.loans.loanRequest']);

    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    $borrowers = $query->get()->map(function ($user) {
        $profile = $user->borrowerProfile;
        $loans = $profile?->loans ?? collect();

        // Get the most recent loan (like shown in the UI)
        $latestLoan = $loans->sortByDesc('created_at')->first();

        return [
            'borrower_id' => $user->id,
            'borrower_name' => $user->borrowerProfile->user->firstname.' '.$user->borrowerProfile->user->lastname,
            'email' => $user->email,
            'loanpackage_id' => $latestLoan?->loanpackage_id ?? null,
            'loan_status' => $latestLoan?->loanRequest?->status ? ucfirst($latestLoan->loanRequest->status): 'N/A',
            'package_details' => $latestLoan && $latestLoan->loanPackage ? [
                'amount' => $latestLoan->loanPackage->amount,
                'interest_rate' => $latestLoan->loanPackage->interest_rate,
                'duration' => $latestLoan->loanPackage->duration,
                // 'frequency' => $latestLoan->loanPackage->payment_frequency,
                'applied_date' => $latestLoan->created_at->format('Y-m-d'),
                'purpose' => $latestLoan->loanRequest->purpose ?? null,
            ] : null,
        ];
    });

    // Global stats
    $totalApproved = LoanRequest::where('status', 'approved')->count();
    $totalPending = LoanRequest::where('status', 'pending')->count();
    $totalRejected = LoanRequest::where('status', 'rejected')->count();

    return response()->json([
        'total_approved_loans' => $totalApproved,
        'total_pending_requests' => $totalPending,
        'total_rejected_requests' => $totalRejected,
        'borrowers' => $borrowers,
    ]);
}
    //review portal
    // List all borrower reviews for admin panel
    public function reviewPortal(Request $request)
    {
        $user = $request->user();

        // Only allow admin role to access
        if ($user->role !== 'admin') {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        // Optional filters
        $search = $request->query('search');
        $ratingFilter = $request->query('rating');

        $query = BorrowerReview::with([
            'loan', // assumes relation 'loan' exists on BorrowerReview model
            'borrowerProfile.user', // to get borrower name
            'lenderProfile.user'    // to get lender name
        ])->orderBy('review_date', 'desc');

        // Filter by borrower name or loan ID if search provided
        if ($search) {
            $query->whereHas('borrowerProfile.user', function ($q) use ($search) {
                $q->where('firstname', 'like', "%$search%")
                  ->orWhere('lastname', 'like', "%$search%");
            })->orWhereHas('loan', function ($q) use ($search) {
                $q->where('id', 'like', "%$search%");
            });
        }

        // Filter by rating if provided
        if ($ratingFilter) {
            $query->where('rating', $ratingFilter);
        }

        $reviews = $query->get()->map(function ($review) {
            return [
                'loan_id' => $review->loan->id,
                'borrower' => $review->borrowerProfile->user->firstname . ' ' . $review->borrowerProfile->user->lastname,
                'lender' => $review->lenderProfile->user->firstname . ' ' . $review->lenderProfile->user->lastname,
                'rating' => $review->rating,
                 'date' => \Carbon\Carbon::parse($review->created_at)->format('d M Y'),
        // ...
                // 'date' => $review->review_date->format('Y-m-d'),
                'comment' => $review->comment,
            ];
        });

        return response()->json([
            'total_reviews' => $reviews->count(),
            'reviews' => $reviews,
        ]);
    }

    //history portal

    public function loanHistory()
    {
        // Get all completed loans with related borrower and lender info
        $completedLoans = Loan::where('status', 'completed')
            ->with(['borrowerProfile.user', 'lenderProfile.user'])
            ->orderBy('updated_at', 'desc')  // latest completed loans first
            ->get()
            ->map(function ($loan) {
                return [
                    'loan_id' => $loan->id,
                    'loan_name' => $loan->loan_name,
                    'amount' => $loan->amount,
                    'interest_rate' => $loan->interest_rate,
                    'duration' => $loan->duration,
                    'borrower_name' => optional($loan->borrowerProfile->user)->firstname . ' ' . optional($loan->borrowerProfile->user)->lastname,
                    'lender_name' => optional($loan->lenderProfile->user)->firstname . ' ' . optional($loan->lenderProfile->user)->lastname,
                    'completed_at' => $loan->updated_at ? $loan->updated_at->format('Y-m-d') : null,
                ];
            });

        return response()->json([
            'loan_history' => $completedLoans,
        ]);
    }
}
