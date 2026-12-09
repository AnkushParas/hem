<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FavouriteAffirmation extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'def_id',
        'user_id',
        'fav_type',
        'is_favourite',
        'affirmation_img'
    ];
    
    public function favouriteStatus($user_id, $def_id, $type) {
        $favAff = DB::table('favourite_affirmations')->where(['def_id' => $def_id, 'user_id' => $user_id, 'fav_type' => $type])->first();
        
        if(!empty($favAff)) {
            return $favAff->is_favourite;
        }  else {
            return 0;
        } 
    }
}
