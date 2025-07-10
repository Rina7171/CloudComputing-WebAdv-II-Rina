<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanPackage extends Model
{
    use HasFactory;
    protected $fillable = [
        'lender_id',
        'amount',
        'interest_rate',
        'duration',
        'name',
        'description',
        'status'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
    ];

    public function lenderProfile()
    {
        return $this->belongsTo(LenderProfile::class, 'lender_id');
    }

    public function loans()
    {
        return $this->hasMany(Loan::class, 'loanpackage_id');
    }

    public function loanRequests()
    {
        return $this->hasMany(LoanRequest::class, 'loanpackage_id');//bos yiyi loan_package_id
    }
}
