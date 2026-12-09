<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AffirmationOfDay extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'affirmation_id',
        'affirmation_list',
        'affirmation_img',
        'background_theme_category_name',
        'user_id',
        'created_at'
    ];
}
