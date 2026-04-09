<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student extends Model
{
    use HasFactory;
    protected $guarded = [];

    /**
     * Get all book issues for the student.
     */
    public function bookIssues()
    {
        return $this->hasMany(book_issue::class, 'student_adm_no', 'admission_no');
    }
    protected $fillable=['name','class','admission_no','admission_date','gender','parent_phone'];

}
