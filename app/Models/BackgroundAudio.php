<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BackgroundAudio extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'background_title',
        'background_audio',
        'background_img',
        'background_img_first',
        'background_img_second',
        'background_category_id',
        'background_type',
        'background_desc',
    ];
    
    public function getBackgroundAudiobyTrack($trackId) {
        $result = DB::table('tracks')
            ->join('background_audio', 'tracks.background_music_id', '=', 'background_audio.id')
            ->select('background_audio.*') 
            ->where(['tracks.id' => $trackId])
            ->first();
            
        return $result;
    }
}
