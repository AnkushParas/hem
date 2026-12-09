<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TrackAffirmation extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'track_id',
        'aff_id',
    ];
    
    public function affirmation() {
        return $this->belongsTo(Affirmation::class, 'aff_id');
    }
}
