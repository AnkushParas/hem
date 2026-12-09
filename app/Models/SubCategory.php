<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SubCategory extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'sub_category_img',
        'sub_category_name',
        'category_id'
    ];
}
