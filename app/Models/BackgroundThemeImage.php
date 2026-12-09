<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BackgroundThemeImage extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'background_theme_img',
        'background_theme_category_id',
        'background_theme_type',
    ];
    
    public function BackgroundThemeCat() {
        return $this->belongsTo(BackgroundThemeCategory::class, 'background_theme_category_id');
    }
    
    public function getBackgroundImagebyTrack($trackId) {
        $result = DB::table('tracks')
            ->join('background_theme_images', 'tracks.background_img_id', '=', 'background_theme_images.id')
            ->select('background_theme_images.*') 
            ->where(['tracks.id' => $trackId])
            ->first();
            
        return $result;
    }
}
