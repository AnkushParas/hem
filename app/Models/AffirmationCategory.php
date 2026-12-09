<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AffirmationCategory extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'category_id',
        'category_type',
        'aff_id'
    ];
}
