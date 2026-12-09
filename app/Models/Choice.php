<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Choice extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'choice_img',
        'choice_img_active',
        'choice_name'
    ];
    
}
