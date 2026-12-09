<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AffirmationFile extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'aff_id',
        'aff_english',
        'aff_german',
        'type',
        'aff_duration_english',
        'aff_duration_german'
    ];
}
