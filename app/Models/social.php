<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class social extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
     protected $fillable = [
        'social_link_title',
        'link_name',
        'link_img'
    ];
}
