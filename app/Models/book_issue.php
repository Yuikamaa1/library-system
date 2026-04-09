<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class book_issue extends Model
{
    use HasFactory;
    protected $guarded = [];

    /**
     * Get the student that owns the book_issue
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    protected $table='book_issues';
    protected $fillable=['student_adm_no','book_name','book_number','issue_date','return_date', 'issue_status', 'actual_return_date', 'fixed_fine_amount'];


    protected $casts = [
        'issue_date' => 'datetime:Y-m-d',
        'return_date' => 'datetime:Y-m-d',
        'actual_return_date' => 'datetime:Y-m-d',
    ];

    public function getFineAmountAttribute()
    {
        if ($this->issue_status === 'Y') {
            return (float) $this->fixed_fine_amount;
        }

        $fineSettings = \App\Models\settings::latest()->first();
        if (!$fineSettings || !$this->return_date) {
            return 0;
        }

        $fineRate = (float) $fineSettings->fine;
        
        $expectedReturnDate = \Carbon\Carbon::parse($this->return_date)->startOfDay();
        $comparisonDate = now()->startOfDay();

        if ($comparisonDate->gt($expectedReturnDate)) {
            return $fineRate; // Flat fee as configured
        }

        return 0;
    }

}
