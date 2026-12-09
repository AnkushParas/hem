<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Affirmation extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'affirmation_id',
        'affirmation_text_german',
        'affirmation_text_english',
        'created_at'
    ];
    
}
