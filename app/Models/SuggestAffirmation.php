<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SuggestAffirmation extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'suggest_name',
        'suggest_email',
        'suggest_msg',
        'user_id',
        'created_at'
    ];
}
