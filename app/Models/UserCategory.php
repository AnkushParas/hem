<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class UserCategory extends Model
{
    use HasFactory;
    
    public $timestamps = false;
    
    protected $fillable = [
        'user_id',
        'category_id'
    ];
    
    public function getUserCategories($user_id) {
        $userCats = DB::table('user_categories')
                            ->join('categories', 'user_categories.category_id', '=', 'categories.id')
                            ->select('user_categories.category_id') 
                            ->where(['user_categories.user_id' => $user_id])
                            ->where(['categories.category_status' => 'active'])
                            ->get();
        
        $catArr = array();
        $allUserCategories = array();
        
        if(!empty($userCats)) {
            foreach($userCats as $key => $cat) :
                $catsData = DB::table('categories')->where(['id' => $cat->category_id])->first();
                
                $dir = '/categories/';
                // $imgPath = url('/public').$dir;
                $imgPath="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/categories/";
       
                if(!empty($catsData)) {
                   $catsData->category_img_path = $imgPath.$catsData->category_img;
                   $catsData->category_img_active_path = $imgPath.$catsData->category_img_active;
                }

                $subCatData  = DB::table('user_sub_categories')
                ->leftJoin('sub_categories', 'user_sub_categories.sub_category_id', '=', 'sub_categories.id')
                ->select('sub_categories.id', 'sub_categories.sub_category_img', 'sub_categories.sub_category_name')
                ->where(['user_sub_categories.user_id' => $user_id, 'sub_categories.category_id' => $cat->category_id])
                ->orderBy('user_sub_categories.id', 'asc')
                ->get();
                
                if(!empty($subCatData)) {
                    $catsData->subcategories = $subCatData->toArray();
                }  else {
                    $catsData->subcategories = [];
                }
                
                if(!empty($catsData)) {
                    $catArr[] = $catsData;
                }    
            endforeach;

            $allUserCategories = $catArr;
        } else {
            $allUserCategories->categories = [];
        }
            return $allUserCategories;
    }
}
