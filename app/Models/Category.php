<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Category extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'category_img',
        'category_img_active',
        'category_name',
       
    ];
}
