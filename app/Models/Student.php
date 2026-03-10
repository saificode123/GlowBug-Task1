<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name', 
        'email', 
        'phone', 
        'degree', 
        'university', 
        'is_graduated', 
        'graduation_year', 
        'had_internship'
    ];
}
