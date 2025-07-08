<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Loan;

class LoanRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_profile_id',
        'loan_package_id',
        'loan_name',
        'amount',
        'interest_rate',
        'duration',
        'purpose',
        'status',
    ];

    public function borrowerProfile()
    {
        return $this->belongsTo(BorrowerProfile::class);
    }

    public function loan()
    {
        return $this->hasOne(Loan::class);
    }

    public function loanPackage()
    {
        return $this->belongsTo(LoanPackage::class);
    }
}
