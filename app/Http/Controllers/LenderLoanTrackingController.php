<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;

class LenderLoanTrackingController extends Controller
{
    public function index()
    {
        $loan = Loan::where('lender_profile_id', auth()->user()->lenderProfile->id)
            ->where('status', 'active')
            ->latest()
            ->first();
        return view('lender.payment-tracking', compact('loan'));
    }
}
