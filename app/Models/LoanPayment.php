<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'amount',
        'principal',
        'interest',
        'due_date',
        'payment_date',
        'status', // 'pending', 'paid', 'late', 'missed'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
