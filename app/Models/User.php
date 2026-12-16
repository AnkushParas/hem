<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
//class User extends Authenticatable
class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    public $timestamps = false;
    
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'user_img',
        'gender',
        'min_age',
        'max_age',
        'device_id',
        'device_name',
        'device_type',
        'device_token',
        'email_otp',
        'is_email_verify',
        'user_type',
        'social_type',
        'social_id',
        'language',
        'invite_code',
        'is_notification',
        'affirmation_style',
        'payment_token',
        'subscription_status',
        'is_user_active',
        'is_trial_used',
        'is_subscription',
        'subscription_plan',
        'subscription_start_date',
        'subscription_last_date',
        'accepted_invitations',
        'total_days',
        'price',
        'appVersion',
        'currency',
        'last_login_at',
        'created_at'
    ];
    
    protected $hidden = [
        'email_otp',
        'password',
        'social_id',
    ];
    
    public  function  getJWTIdentifier() {
        return  $this->getKey();
    }
    
    public function getJWTCustomClaims()
    {
        return [];
    }
    
    public function getUserData($user_id) {
        if (is_string($user_id)) {
            $userData = User::where(['email' => $user_id])->first();
        }  else {
            $userData = User::where(['id' => $user_id])->first();
        }    

        if(!empty($userData)) {
            $dir = '/userImages/';
            // $imgPath = url('/public').$dir;
            $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/users_images/";

            
            $userData->user_img_path = $imgPath.$userData->user_img;
                    
            $userChoice = DB::table('user_choices')->where(['user_id' => $user_id])->get();
            
            if(!empty($userChoice)) {
                $chArr = array();
                foreach($userChoice as $userch) :
                    $choiceData = DB::table('choices')->where(['id' => $userch->choice_id])->first();
                     $chArr[] = $choiceData;
                endforeach;
                $userData->choices = $chArr;
            } else {
                $userData->choices  = [];
            }

            $userCats = DB::table('user_categories')
                            ->join('categories', 'user_categories.category_id', '=', 'categories.id')
                            ->select('user_categories.category_id') 
                            ->where(['user_categories.user_id' => $user_id])
                            ->where(['categories.category_status' => 'active'])
                            ->get();

            if(!empty($userCats)) {
                $catArr = array();

                foreach($userCats as $cat) :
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
                    
                    if($subCatData) {
                        $catsData->subcategories = $subCatData;
                    }  else {
                        $catsData->subcategories = [];
                    }
                    
                    if(!empty($catsData)) {
                        $catArr[] = $catsData;
                    }    
                endforeach;
                $userData->categories = $catArr;
            } else {
                $userData->categories = [];
            }
            
             
             if(isset($userData->is_subscription) && ($userData->is_subscription=="7days" && $userData->subscription_status=="trial" ) && isset($userData->subscription_last_date)){
              
                    
                $currentDate = Carbon::now()->startOfDay();
                $endDate = Carbon::parse($userData->subscription_last_date)->startOfDay();
                $now=date('Y-m-d', strtotime($currentDate));
                $last=date('Y-m-d', strtotime($endDate));
                if ($now > $last) {
                    $daysRemaining = 0;
                } else {
                    $daysRemaining = (int) $endDate->diffInDays($currentDate, true);
                }

               

             }else{
                 $daysRemaining = 0;
             }
       

               $userData->remaining_days = $daysRemaining;
       
             if (isset($userData->defaultBackgroundMusic) && !empty($userData->defaultBackgroundMusic)) {
               $music= DB::table('background_audio')->where(['id' => $userData->defaultBackgroundMusic])->first();
                if($music){
                    $userData->defaultBackgroundMusicData=$music;
                }else{
                    $userData->defaultBackgroundMusicData=null;
                }    
             }else{
                $userData->defaultBackgroundMusicData=null;
             }  

            
            return $userData;
        }  else {
            return NULL;
        } 
    }
    
}
