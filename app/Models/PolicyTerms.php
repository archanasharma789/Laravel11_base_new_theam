<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PolicyTerms extends Model
{
    use HasFactory;
    const TYPE_POLICY = 1;
    const TYPE_TERMS = 2;
    const TYPE_ABOUT_US = 3;
    var $fillable = [
        'title',
        'description',
    ];
}
