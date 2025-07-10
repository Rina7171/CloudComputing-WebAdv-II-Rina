<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowerReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'lender_profile_id',
        'borrower_profile_id',
        'rating',
        'comment',
        'review_date'
    ];

    public function borrowerProfile()
    {
        return $this->belongsTo(BorrowerProfile::class);
    }

    public function lenderProfile()
    {
        return $this->belongsTo(LenderProfile::class);
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
