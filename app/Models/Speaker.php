<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Speaker extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'speaker_title',
        'speaker_name',
        'speaker_img',
        'speaker_status',
        'speaker_type',
    ];
}
