<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrower_profile_id',
        'lender_profile_id',
        'rating',
        'comment',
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
