<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'admission_number', 'first_name', 'last_name', 'date_of_birth',
        'gender', 'is_active', 'academic_year_id', 'section_id',
        // add other fields
    ];

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }
}