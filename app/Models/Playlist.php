<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Playlist extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'track_id',
    ];
    
}
