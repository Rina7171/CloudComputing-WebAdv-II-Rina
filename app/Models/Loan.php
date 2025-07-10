<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_request_id',
        'loanpackage_id',
        'borrower_profile_id',
        'lender_profile_id',
        'loan_name',
        'amount',
        'interest_rate',
        'duration',
        'payment_frequency', // 'weekly', 'biweekly', 'monthly'
        'start_date',
        'end_date',
        'status', // 'active', 'completed', 'defaulted'
    ];

    public function borrowerProfile()
    {
        return $this->belongsTo(BorrowerProfile::class);
    }

    public function lenderProfile()
    {
        return $this->belongsTo(LenderProfile::class);
    }

    public function loanPackage()
    {
        return $this->belongsTo(LoanPackage::class, 'loanpackage_id');
    }

    public function payments()
    {
        return $this->hasMany(LoanPayment::class);
    }

 public function loanRequest()
{
    return $this->belongsTo(LoanRequest::class, 'loan_request_id');
}

    public function getTotalRepaidAttribute()
    {
        return $this->payments()->where('status', 'paid')->sum('amount');
    }

    public function getRemainingBalanceAttribute()
    {
        return $this->amount - $this->total_repaid;
    }

    public function getNextPaymentDateAttribute()
    {
        return $this->payments()
            ->where('status', 'pending')
            ->orderBy('due_date')
            ->first()?->due_date;
    }
}
