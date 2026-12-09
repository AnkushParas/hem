<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Track extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'track_title',
        'track_desc',
        'track_category_id',
        'track_sub_category_id',
        'track_thumbnail',
        'track_thumbnail_first',
        'track_thumbnail_second',
        'background_music_id',
        'background_img_id',
        'track_status',
        'created_at',
    ];
    
    public function gettrackDetails($track_id) {
        $trackData = DB::table('tracks')->where(['id' => $track_id])->first();
       
        if($trackData) {
            $affList = DB::table('track_affirmations')->where(['track_id' => $track_id])->get();
            $affirmationData = array();
            if($affList) {
                foreach($affList as $key => $aff) :
                    $affId     = $aff->aff_id;
                    $affData[] = DB::table('affirmations')->where(['id' => $affId])->first();
                    $files     = DB::table('affirmation_files')->where(['aff_id' => $affId])->get();
                    $affData[$key]->audioFiles = $files;
                    $affirmationData = $affData;
                endforeach;
            }
            $trackData->affirmations = $affirmationData;
        }  
        
        return $trackData;
    }
    
    public function getOnlytracks($track_id) {
        $trackData = DB::table('tracks')->where(['id' => $track_id])->first();
        return $trackData;
    }
}
