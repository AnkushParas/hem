<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\Http;
//use Aws\S3\S3Client;
//use Aws\Exception\AwsException;
use App\Models\Choice;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\User;
use App\Models\UserCategory;
use App\Models\UserChoice;
use App\Models\UserSubCategory;
use App\Models\NotificationReminder;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\social;
use App\Models\Page;
use App\Models\Admin;
use App\Models\Affirmation;
use App\Models\AffirmationCategory;
use App\Models\AffirmationFile;
use App\Models\AffirmationOfDay;
use App\Models\Speaker;
use App\Models\FavouriteAffirmation;
use App\Models\Track;
use App\Models\TrackAffirmation;
use App\Models\SuggestAffirmation;
use App\Models\ThemeCategory;
use App\Models\BackgroundMusicCategory;
use App\Models\BackgroundAudio;
use App\Models\BackgroundThemeCategory;
use App\Models\BackgroundThemeImage;
use App\Models\Notification;
use App\Models\Playlist;
use App\Models\UserToken;
use App\Models\PlayTrack;
use App\Models\UserWebhook;
use App\Models\RedeemCode;
use App\Models\GiftCode;
use App\Mail\verifyEmail;
use App\Models\UserLogin;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    
    public function __construct() {
        $this->choice                  = new Choice();
        $this->category                = new Category();
        $this->subcategory             = new SubCategory();
        $this->user                    = new User();
        $this->usercategory            = new UserCategory();
        $this->userchoice              = new UserChoice();
        $this->usersubcategory         = new UserSubCategory();
        $this->notificationreminder    = new NotificationReminder();
        $this->contact                 = new Contact();
        $this->faq                     = new Faq();
        $this->page                    = new Page();
        $this->admin                   = new Admin();
        $this->affirmation             = new Affirmation();
        $this->affirmationcategory     = new AffirmationCategory();
        $this->affirmationfile         = new AffirmationFile();
        $this->affirmationofday        = new AffirmationOfDay();
        $this->speaker                 = new Speaker();
        $this->favouriteaffirmation    = new FavouriteAffirmation();
        $this->track                   = new Track();
        $this->trackaffirmation        = new TrackAffirmation();
        $this->suggestaffirmation      = new SuggestAffirmation();
        $this->backgroundmusiccategory = new BackgroundMusicCategory();
        $this->backgroundaudio         = new BackgroundAudio();
        $this->backgroundthemecategory = new BackgroundThemeCategory();
        $this->backgroundthemeimage    = new BackgroundThemeImage();
        $this->notification            = new Notification();
        $this->social                  = new social();
        $this->playlist                = new Playlist();
        $this->playtrack               = new PlayTrack();
        $this->userwebhook             = new UserWebhook();
        $this->redeemcode              = new RedeemCode();
        $this->usertoken               = new UserToken();
        $this->giftcode                = new GiftCode();
        $this->userlogin                = new UserLogin();

    } 
    
    public function finalResponse($result)
    {
        return response()->json($result, 200);
    }
    
    public function createEncodeToken($email, $pwd)
    {
        $credentials = array('email' => $email, 'password' => $pwd);
        
        try {
            if (! $token = JWTAuth::attempt($credentials)) {
                return "400";
            }
        } catch (JWTException $e) {
            return 500;  
        }
            return $token;    
    }

    public function decodeToken($token)
    {
        $userObject = JWTAuth::authenticate($token);
        //echo "<pre>"; print_r($userObject);
        $userArr = $userObject->toArray();

        if(!empty($userArr)) {
            return $userArr;
        }  else {
            return [];
        }  
    }
    
    public function UserLogOut($token) 
    {
        try {
            JWTAuth::invalidate($token);
            return 1;
        } catch (JWTException $exception) {
            return 2;
        }
    }
    
    public function getaffirmationfirst($user_id) {
        $user=DB::table('users')->where('id',$user_id)->first();
        
        $result = DB::table('affirmations')
                    ->join('affirmation_categories', 'affirmations.id', '=', 'affirmation_categories.aff_id')
                    ->join('user_categories', 'user_categories.category_id', '=', 'affirmation_categories.category_id')
                    ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                    ->select('affirmations.*', 'categories.category_name') 
                    ->where(['user_categories.user_id' => $user_id, 'affirmation_categories.category_type' => 'cat', 'categories.category_status' => 'active','affirmations.status' => 'active'])
                    ->orderBy('affirmations.id', 'desc')
                    ->groupBy('affirmations.id')
                    ->first();
            
        return $result;
    }

    public function getaffirmationofthedayList($user_id) {
      
        $result = DB::table('affirmations')
                    ->join('affirmation_categories', 'affirmations.id', '=', 'affirmation_categories.aff_id')
                    ->join('user_categories', 'user_categories.category_id', '=', 'affirmation_categories.category_id')
                    ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                    ->select('affirmations.*', 'categories.category_name') 
                    ->where(['user_categories.user_id' => $user_id, 'affirmation_categories.category_type' => 'cat', 'categories.category_status' => 'active','affirmations.status' => 'active'])
                    // ->orderBy('affirmations.id', 'desc')
                    ->inRandomOrder()
                    ->take(10) 
                    ->get()->toArray();

        return $result;
    }

    public function getaffirmationofthedayids($user_id,$oldAffId=0) {
      
        $result = DB::table('affirmations')
                    ->join('affirmation_categories', 'affirmations.id', '=', 'affirmation_categories.aff_id')
                    ->join('user_categories', 'user_categories.category_id', '=', 'affirmation_categories.category_id')
                    ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                    ->select('affirmations.*', 'categories.category_name') 
                    ->where(['user_categories.user_id' => $user_id, 'affirmation_categories.category_type' => 'cat', 'categories.category_status' => 'active','affirmations.status' => 'active'])
                    ->where('affirmations.id','!=',$oldAffId)
                    ->orderBy('affirmations.id', 'desc')
                    ->inRandomOrder()
                    ->take(10) 
                    ->get()->pluck('id')->toArray();

        return $result;
    }

    public function pagination($limit, $request)
    {
        $pageNo = $request->pageNo;
        $offset = $pageNo * $limit;
        return $offset;
    }
    public function getaffirmationList($user_id,$request) {
        $user=DB::table('users')->where('id',$user_id)->first();
        $limit=10;
        $offset = self::pagination($limit,$request);

        $result = DB::table('affirmations')
                    ->join('affirmation_categories', 'affirmations.id', '=', 'affirmation_categories.aff_id')
                    ->join('user_categories', 'user_categories.category_id', '=', 'affirmation_categories.category_id')
                    ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                    ->select('affirmations.*', 'categories.category_name') 
                    ->where(['user_categories.user_id' => $user_id, 'affirmation_categories.category_type' => 'cat', 'categories.category_status' => 'active','affirmations.status' => 'active']);
                    if($user->affirmation_style == "random"){
                        $result=$result->inRandomOrder();  
                    } 
                    $result=$result->offset($offset)
                    ->limit($limit)
                    ->get()->toArray();
        
        if(!empty($result)) {

          
            foreach($result as $key => $res) :
               
                $affID = $res->id;
                $affFiles = DB::table('affirmation_files')->select('*')->where(['aff_id' => $affID])->get();
                
                $favStatus = $this->favouriteaffirmation->favouriteStatus($user_id, $affID, $type="affirmation");
                $result[$key]->is_favourite = $favStatus;
                
                if(!empty($affFiles)) {
                
                    $result[$key]->speakerAudios = $affFiles;
                } else {
                    $result[$key]->speakerAudios = [];
                }    
            endforeach;
        }          
        return $result;
    }
    
     public function getAffirmation($id,$user_id) {
        $result = DB::table('affirmations')
                    ->join('affirmation_categories', 'affirmations.id', '=', 'affirmation_categories.aff_id')
                    ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                    ->select('affirmations.*', 'categories.category_name') 
                    ->where(['affirmations.id' => $id, 'affirmation_categories.category_type' => 'cat', 'categories.category_status' => 'active'])->first();
        
        if(!empty($result)) {
                            
                $affID = $result->id;
                $affFiles = DB::table('affirmation_files')->select('*')->where(['aff_id' => $affID])->get();
                
                $favStatus = $this->favouriteaffirmation->favouriteStatus($user_id, $affID, $type="affirmation");
                $result->is_favourite = $favStatus;
                
                if(!empty($affFiles)) {
                
                    $result->speakerAudios = $affFiles;
                } else {
                    $result->speakerAudios = [];
                }   
        }          
        return $result;
    }
    
    public function getPopularTracks($user_id,$request) {
        if(isset($request->limit)){
            $limit=$request->limit;
        }else{
            $limit=10;
        }
        
        
        $offset = self::pagination($limit,$request);
        $result =  DB::table('play_tracks')
        ->join('tracks', 'play_tracks.track_id', '=', 'tracks.id')
        ->join('categories', 'tracks.track_category_id', '=', 'categories.id')
        ->join('sub_categories', 'tracks.track_sub_category_id', '=', 'sub_categories.id')
        ->join('background_audio', 'tracks.background_music_id', '=', 'background_audio.id')
        ->select('tracks.id', 'tracks.track_thumbnail', 'tracks.track_thumbnail_first', 'tracks.track_thumbnail_second', 'categories.category_name', 'background_audio.background_audio as background_track_music', DB::raw('COUNT(DISTINCT play_tracks.user_id) as track_count')) 
        ->where(['tracks.track_status'=>'active','categories.category_status'=>'active'])
        ->groupBy('tracks.id')
        ->orderByDesc('track_count')
        ->skip($offset)
        ->take($limit)
        ->get()->toArray();

        
                $imgDir  = '/background_track_img/';
                $imgDir2 = '/background_track_audio/';
                // $imgPath = url('/public').$imgDir;
                // $audioPath = url('/public').$imgDir2;
                $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

                $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";
    
        
        if(!empty($result)) {
            foreach($result as $key => $res) :
                $trackId = $res->id;
                $trackList  = $this->track->getOnlytracks($trackId);
                $totalDuration = $this->gettotalDuration($trackId);
                $favStatus  = $this->favouriteaffirmation->favouriteStatus($user_id, $trackId, $type="track");
                $result[$key]->track_title = $trackList->track_title;
                $result[$key]->track_desc  = $trackList->track_desc;
                $result[$key]->total_track_duration   = $totalDuration;
                $result[$key]->track_thumbnail        = ($res->track_thumbnail!='')?$imgPath.$res->track_thumbnail:'';
                $result[$key]->track_thumbnail_first  = ($res->track_thumbnail_first!='')?$imgPath.$res->track_thumbnail_first:'';
                $result[$key]->track_thumbnail_second = ($res->track_thumbnail_second!='')?$imgPath.$res->track_thumbnail_second:'';
                $result[$key]->background_music_id    = $trackList->background_music_id;
                $result[$key]->background_img_id      = $trackList->background_img_id;
                $result[$key]->background_track_music = $audioPath.$res->background_track_music;
                $result[$key]->is_favourite           = $favStatus;
           
                unset($result[$key]->track_count);
            endforeach;
        }          
        return $result;
    }

    public function gettrackList($user_id,$request) {
        if(isset($request->limit)){
            $limit=$request->limit;
        }else{
            $limit=10;
        }
        
        
        $offset = self::pagination($limit,$request);

        $result = DB::table('user_categories')
                    ->join('tracks', 'user_categories.category_id', '=', 'tracks.track_category_id')
                    ->join('categories', 'user_categories.category_id', '=', 'categories.id')
                    ->join('background_audio', 'tracks.background_music_id', '=', 'background_audio.id')
                    ->select('tracks.id', 'tracks.track_thumbnail', 'tracks.track_thumbnail_first', 'tracks.track_thumbnail_second', 'categories.category_name', 'background_audio.background_audio as background_track_music') 
                    ->where(['user_categories.user_id' => $user_id,'tracks.track_status'=>'active','categories.category_status'=>'active'])
                    ->offset($offset)
                    ->take($limit)
                    // ->orderBy('tracks.id', 'asc')
                    ->inRandomOrder()
                    ->get()->toArray();
        
                $imgDir  = '/background_track_img/';
                $imgDir2 = '/background_track_audio/';
                // $imgPath = url('/public').$imgDir;
                // $audioPath = url('/public').$imgDir2;
                $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

                $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";
    
        
        if(!empty($result)) {
            foreach($result as $key => $res) :
                $trackId = $res->id;
                $trackList  = $this->track->getOnlytracks($trackId);
                $totalDuration = $this->gettotalDuration($trackId);
                $favStatus  = $this->favouriteaffirmation->favouriteStatus($user_id, $trackId, $type="track");
                $result[$key]->track_title = $trackList->track_title;
                $result[$key]->track_desc  = $trackList->track_desc;
                $result[$key]->total_track_duration   = $totalDuration;
                $result[$key]->track_thumbnail        = ($res->track_thumbnail!='')?$imgPath.$res->track_thumbnail:'';
                $result[$key]->track_thumbnail_first  = ($res->track_thumbnail_first!='')?$imgPath.$res->track_thumbnail_first:'';
                $result[$key]->track_thumbnail_second = ($res->track_thumbnail_second!='')?$imgPath.$res->track_thumbnail_second:'';
                $result[$key]->background_music_id    = $trackList->background_music_id;
                $result[$key]->background_img_id      = $trackList->background_img_id;
                $result[$key]->background_track_music = $audioPath.$res->background_track_music;
                $result[$key]->is_favourite           = $favStatus;
            endforeach;
        }          
        return $result;
    }
    
    public function getUserSelectionCategories($user_id) {
        $result = DB::table('user_categories')
                    ->select('category_id') 
                    ->where(['user_categories.user_id' => $user_id])
                    ->get()->toArray(); 
                    
            foreach($result as $key => $res) :
                $categoryId = $res['category_id'];
            endforeach;
        //return $result;    
    }
    
    public function gettotalDuration($track_id) {
        $affList = DB::table('track_affirmations')->where(['track_id' => $track_id])->get();
        
        if($affList) {
            $sum = 0;
            foreach($affList as $key => $aff) :
                $affId = $aff->aff_id;
                $files = DB::table('affirmation_files')->where(['aff_id' => $affId])->get();
              
                if($files) {
                  foreach($files as $file) :
                    //$sum += $file->aff_duration_english;
                    $sum = 30;
                  endforeach;
                }    
            endforeach;
        }
        
        return $sum;
    }
    
    public function random_code($length) {

        do {
            
            $code = strtoupper(substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, $length));
            
            // Check if the code already exists
            $exists = DB::table('users')->where('invite_code', $code)->exists();
            
        } while ($exists); 
    
        
        return $code;
        
    }
    
   
    public function filteraffTrackList($type, $key, $categories, $user_id, $subcategories = '',$request) {
        
        $imgDir  = '/background_track_img/';
        $imgDir2 = '/background_track_audio/';
        // $imgPath = url('/public').$imgDir;
        // $audioPath = url('/public').$imgDir2;
        $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

        $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";

        $user=DB::table('users')->where('id',$user_id)->first();
        if($type == "track") {
            $limit=5;
        }else{
            $limit=10;
        }
        
        $offset = self::pagination($limit,$request);

        if($type == "track") {
            //Track Section

            if( (isset($key)) && (!empty($key) && (isset($categories)) && (!empty($categories)) ) ) {
                $cats = explode(",",$categories);
    
                $list = DB::table('tracks')
                            ->join('categories', 'tracks.track_category_id', '=', 'categories.id')
                            ->select('tracks.id', 'tracks.track_title', 'tracks.track_desc', 'tracks.track_thumbnail', 'tracks.track_thumbnail_first', 'tracks.track_thumbnail_second', 'tracks.background_music_id', 'tracks.background_img_id', 'categories.category_name')
                            ->where(function($query) use ($key) {
                                $query->where('tracks.track_title', 'like', '%' . $key . '%')->orWhere('tracks.track_desc', 'like', '%' . $key . '%');
                            })
                            ->where(['categories.category_status' => 'active','tracks.track_status' => 'active'])
                            ->whereIn('tracks.track_category_id', $cats)
                            ->orderBy('tracks.id', 'desc')
                            ->offset($offset)
                            ->take($limit)
                            ->get(); 
            }else if( (isset($key)) && (!empty($key) && (isset($subcategories)) && (!empty($subcategories)) ) ) {
                $cats = explode(",",$subcategories);
    
                $list = DB::table('tracks')
                            ->join('sub_categories', 'tracks.track_sub_category_id', '=', 'sub_categories.id')
                            ->select('tracks.id', 'tracks.track_title', 'tracks.track_desc', 'tracks.track_thumbnail', 'tracks.track_thumbnail_first', 'tracks.track_thumbnail_second', 'tracks.background_music_id', 'tracks.background_img_id', 'sub_categories.sub_category_name')
                            ->where(function($query) use ($key) {
                                $query->where('tracks.track_title', 'like', '%' . $key . '%')->orWhere('tracks.track_desc', 'like', '%' . $key . '%');
                            })
                            ->where(['tracks.track_status' => 'active'])
                            ->whereIn('tracks.track_sub_category_id', $cats)
                            ->orderBy('tracks.id', 'desc')
                            ->offset($offset)
                            ->take($limit)
                            ->get(); 
            } else if( (!isset($key)) || (empty($key) && (isset($subcategories)) && (!empty($subcategories)) ) ) {
                $cats = explode(",",$subcategories);

                $list = DB::table('tracks')
                            ->join('sub_categories', 'tracks.track_sub_category_id', '=', 'sub_categories.id')
                            ->select('tracks.id', 'tracks.track_title', 'tracks.track_desc', 'tracks.track_thumbnail', 'tracks.track_thumbnail_first', 'tracks.track_thumbnail_second', 'tracks.background_music_id', 'tracks.background_img_id', 'sub_categories.sub_category_name')
                            ->where(['tracks.track_status' => 'active'])
                            ->whereIn('tracks.track_sub_category_id', $cats)
                            ->orderBy('tracks.id', 'desc')
                            ->offset($offset)
                            ->take($limit)
                            ->get(); 
            } else if( (!isset($key)) || (empty($key) && (isset($categories)) && (!empty($categories)) ) ) {
                $cats = explode(",",$categories);
               
                $list = DB::table('tracks')
                            ->join('categories', 'tracks.track_category_id', '=', 'categories.id')
                            ->select('tracks.id', 'tracks.track_title', 'tracks.track_desc', 'tracks.track_thumbnail', 'tracks.track_thumbnail_first', 'tracks.track_thumbnail_second', 'tracks.background_music_id', 'tracks.background_img_id', 'categories.category_name')
                            ->where(['categories.category_status' => 'active','tracks.track_status' => 'active'])
                            ->whereIn('tracks.track_category_id', $cats)
                            ->orderBy('tracks.id', 'desc')
                            ->offset($offset)
                            ->take($limit)
                            ->get(); 
            }  else if( (isset($key) && !empty($key) ) && (!isset($categories) || empty($categories) ) && (!isset($subcategories) || empty($subcategories)))  {
               
                $list = DB::table('tracks')
                            ->join('categories', 'tracks.track_category_id', '=', 'categories.id')
                            ->select('tracks.id', 'tracks.track_title', 'tracks.track_desc', 'tracks.track_thumbnail', 'tracks.track_thumbnail_first', 'tracks.track_thumbnail_second', 'tracks.background_music_id', 'tracks.background_img_id', 'categories.category_name')
                            ->where(function($query) use ($key) {
                                $query->where('tracks.track_title', 'like', '%' . $key . '%')->orWhere('tracks.track_desc', 'like', '%' . $key . '%');
                            })
                            ->where(['categories.category_status' => 'active','tracks.track_status' => 'active'])
                            ->orderBy('tracks.id', 'desc')
                            ->offset($offset)
                            ->take($limit)
                            ->get(); 
            }  else {
                $list = DB::table('tracks')
                            ->join('categories', 'tracks.track_category_id', '=', 'categories.id')
                            ->select('tracks.id', 'tracks.track_title', 'tracks.track_desc', 'tracks.track_thumbnail', 'tracks.track_thumbnail_first', 'tracks.track_thumbnail_second', 'tracks.background_music_id', 'tracks.background_img_id', 'categories.category_name')
                            ->where(['categories.category_status' => 'active','tracks.track_status' => 'active'])
                            ->orderBy('tracks.id', 'desc')
                            ->offset($offset)
                            ->take($limit)
                            ->get(); 
            }

                if(!$list->isEmpty()) {
                    foreach($list as $key => $lis) :
                        $trackID = $lis->id;
                        $totalDuration  = $this->gettotalDuration($trackID);
                        $trackAudioList = $this->backgroundaudio->getBackgroundAudiobyTrack($trackID);
                        // $trackImgList   = $this->backgroundthemeimage->getBackgroundImagebyTrack($trackID);
                        if(isset($trackAudioList->background_audio)){
                            $list[$key]->background_track_music = $audioPath.$trackAudioList->background_audio;
                        }else{
                            $list[$key]->background_track_music = $audioPath;
                        }
                        
                        // $list[$key]->background_track_img   = $imgPath.$trackImgList->background_theme_img;
                        $list[$key]->track_thumbnail        = ($lis->track_thumbnail!="")?$imgPath.$lis->track_thumbnail:'';
                        $list[$key]->track_thumbnail_first  = ($lis->track_thumbnail_first!='')?$imgPath.$lis->track_thumbnail_first:'';
                        $list[$key]->track_thumbnail_second = ($lis->track_thumbnail_second!='')?$imgPath.$lis->track_thumbnail_second:'';
                        
                        $favStatus = $this->favouriteaffirmation->favouriteStatus($user_id, $trackID, $type="track");
                        $list[$key]->is_favourite = $favStatus;
                    endforeach;
                } 
                
                $newArr = array('affirmationList' => [], 'trackList' => $list);
        }  else {
            //Affirmation
            if( (isset($key)) && (!empty($key) && (isset($categories)) && (!empty($categories)) ) ) {
                $cats = explode(",",$categories);
                
                $list = DB::table('affirmations')
                        ->join('affirmation_categories', 'affirmation_categories.aff_id', '=', 'affirmations.id')
                        ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                        ->select('affirmations.id', 'affirmations.affirmation_id', 'affirmations.affirmation_text_german', 'affirmations.affirmation_text_english', 'categories.category_name')
                        ->where(function($query) use ($key) {
                            $query->where('affirmations.affirmation_text_german', 'like', '%' . $key . '%')
                            ->orWhere('affirmations.affirmation_text_english', 'like', '%' . $key . '%');
                        })
                        ->where(['affirmation_categories.category_type' => 'cat','affirmations.status' => 'active','categories.category_status' => 'active'])
                        ->whereIn('affirmation_categories.category_id', $cats)
                        ->orderBy('affirmations.id', 'desc')
                        ->groupBy('affirmations.id')
                        ->offset($offset) 
                        ->limit($limit)
                        ->get()->toArray();
            }  else if( (!isset($key)) || (empty($key) && (isset($categories)) && (!empty($categories)) ) ) {
                $cats = explode(",",$categories);
                
                $list = DB::table('affirmations')
                        ->join('affirmation_categories', 'affirmation_categories.aff_id', '=', 'affirmations.id')
                        ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                        ->select('affirmations.id', 'affirmations.affirmation_id', 'affirmations.affirmation_text_german', 'affirmations.affirmation_text_english', 'categories.category_name')
                        ->where(function($query) use ($key) {
                            $query->where('affirmations.affirmation_text_german', 'like', '%' . $key . '%')
                            ->orWhere('affirmations.affirmation_text_english', 'like', '%' . $key . '%');
                        })
                        ->where(['affirmation_categories.category_type' => 'cat','affirmations.status' => 'active','categories.category_status' => 'active'])
                        ->whereIn('affirmation_categories.category_id', $cats)
                        ->orderBy('affirmations.id', 'desc')
                        ->groupBy('affirmations.id')
                        ->offset($offset) 
                        ->limit($limit)
                        ->get()->toArray();
            }   else if( (isset($key) && !empty($key) ) && (!isset($categories) || empty($categories) ) ) {  
               
                $list = DB::table('affirmations')
                            ->join('affirmation_categories', 'affirmation_categories.aff_id', '=', 'affirmations.id')
                            ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                            ->select('affirmations.id', 'affirmations.affirmation_id', 'affirmations.affirmation_text_german', 'affirmations.affirmation_text_english', 'categories.category_name')
                            ->where(function($query) use ($key) {
                                $query->where('affirmations.affirmation_text_german', 'like', '%' . $key . '%')
                                ->orWhere('affirmations.affirmation_text_english', 'like', '%' . $key . '%');
                            })
                            ->where(['affirmation_categories.category_type' => 'cat','affirmations.status' => 'active','categories.category_status' => 'active'])
                            ->orderBy('affirmations.id', 'desc')
                            ->groupBy('affirmations.id')
                            ->offset($offset) 
                            ->limit($limit)
                            ->get()->toArray();
                            
            }   else {
                    $list = DB::table('affirmations')
                        ->join('affirmation_categories', 'affirmation_categories.aff_id', '=', 'affirmations.id')
                        ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                        ->select('affirmations.id', 'affirmations.affirmation_id', 'affirmations.affirmation_text_german', 'affirmations.affirmation_text_english', 'categories.category_name')
                        ->where(['affirmation_categories.category_type' => 'cat','affirmations.status' => 'active','categories.category_status' => 'active'])
                        ->orderBy('affirmations.id', 'desc')
                        ->groupBy('affirmations.id')
                        ->offset($offset) 
                        ->limit($limit)
                        ->get()->toArray();
            }
            
                if(!sizeof($list)) {
                  
                    foreach($list as $key => $lis) :
                        $affID = $lis->id;
                        $trackData = $this->trackaffirmation::where(['aff_id' => $affID])->first();

                        // $trackOtherList = $this->track->gettrackDetails($trackData->track_id);
                        if($trackData){
                        $trackImgList   = $this->backgroundthemeimage->getBackgroundImagebyTrack($trackData->track_id);
                        $list[$key]->background_track_img   = isset($trackImgList->background_theme_img)?$imgPath.$trackImgList->background_theme_img:$imgPath;
                        
                        }else{
                            $list[$key]->background_track_img   = $imgPath;
                        }
                       
                         if($trackData){
                            $trackAudioList = $this->backgroundaudio->getBackgroundAudiobyTrack($trackData->track_id);
                            
                            $list[$key]->background_track_music = isset($trackAudioList->background_audio)?$audioPath.$trackAudioList->background_audio:$audioPath;
                         }else{
                            $list[$key]->background_track_music = $audioPath;
                         }   
                        
                        $favStatus = $this->favouriteaffirmation->favouriteStatus($user_id, $affID, $type="affirmation");
                        $list[$key]->is_favourite = $favStatus;
                    endforeach;
                }
               
                if($user->affirmation_style == "random"){
                   
                    shuffle($list);
                } 
              
                $newArr = array('affirmationList' => $list, 'trackList' => []);
        }     
            return $newArr;
    }

    public function searchBackgroundAudio($keyword) {
        $imgDir  = '/background_track_img/';
        $imgDir2 = '/background_track_audio/';
        // $imgPath = url('/public').$imgDir;
        // $audioPath = url('/public').$imgDir2;
        $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

        $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";


        $backgroundAudios = DB::table('background_audio')
                ->join('background_music_categories', 'background_audio.background_category_id', '=', 'background_music_categories.id')
                ->select('background_audio.*', 'background_music_categories.id AS music_id', 'background_music_categories.background_music_category_name')
                ->where('background_audio.background_title', 'like', '%' . $keyword . '%')
                ->groupBy('background_music_categories.background_music_category_name')
                ->get(); 
        
        $items = array ();    
        foreach ($backgroundAudios as $key => $backgroundAudio) :
            $backgroundAudios[$key]->background_audio = $audioPath.$backgroundAudio->background_audio;
            $backgroundAudios[$key]->background_img   = $imgPath.$backgroundAudio->background_img;
            
            $backgroundAudios[$key]->background_img_first   = ($backgroundAudio->background_img_first != "")?$imgPath.$backgroundAudio->background_img_first:"";
            $items[$backgroundAudio->background_music_category_name]['id'] = $backgroundAudio->music_id;
            $items[$backgroundAudio->background_music_category_name]['background_music_category_name'] = $backgroundAudio->background_music_category_name;
            $items[$backgroundAudio->background_music_category_name]['backgroundAudios'][] = $backgroundAudio;
        endforeach;   

        return array_values($items);    
    }
    
    public function sendNotification($type, $data) {
        $title = $data['notification_title'];
        $msg   = $data['notification_msg'];
    
        // Prepare notification data based on type
        if ($type == "reminder") {
            $notifyData = array(
                'notification_title' => $title,
                'notification_msg' => $msg,
                'sender_id' => $data['senderId'],
                'receiver_id' => $data['receiverId'],
                'notification_type' => $type,
                'created_at' => $data['created_at']
            );
        } elseif ($type == "schedule") {
            $notifyData = array(
                'notification_title' => $title,
                'notification_msg' => $msg,
                'notification_image' => $data['background_affirmation_img'],
                'aff_id' => $data['affId'],
                'sender_id' => $data['senderId'],
                'receiver_id' => $data['receiverId'],
                'notification_type' => $type,
                'date_time' => $data['date_time'],
                'created_at' => $data['created_at']
            );
        } else {
            $notifyData = array(
                'notification_title' => $title,
                'notification_msg' => $msg,
                'sender_id' => $data['senderId'],
                'receiver_id' => $data['receiverId'],
                'notification_type' => $type,
                'created_at' => $data['created_at']
            );
        }
    
        // Save notification in the database
        $result = $this->notification::create($notifyData);
    
        // Prepare FCM notification payload based on type
        if ($type == "reminder") {
            $newData = array(
                'title' => $title,
                'message' => $msg,
                'notification_id' => (string)$result->id,
                'notificationTypeId' => $type,
                'backgroundAffirmationImg' => $data['background_affirmation_img'],
                'affirmationId' => (string)$data['affId'],
                'senderId' => (string)$data['senderId'],
                'receiverId' => (string)$data['receiverId']
            );
        } elseif ($type == "schedule") {
            $subdir = '/subcategories/';
            // $subImgPath = url('/public').$subdir;
            $subImgPath="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/subcategories/";
                
            $newData = array(
                'title' => $title,
                'message' => $msg,
                'notification_id' => (string)$result->id,
                'notificationTypeId' => $type,
                'backgroundAffirmationImg' => $subImgPath . $data['background_affirmation_img'],
                'affirmationId' => (string)$data['affId'],
                'date_time' => $data['date_time'],
            );
        } elseif ($type == "send_event_invitation") {
            $newData = array(
                'title' => $title,
                'message' => $msg,
                'notification_id' => (string)$result->id,
                'notificationTypeId' => $type,
                'backgroundAffirmationImg' => $data['background_affirmation_img'],
                'senderId' => (string)$data['senderId'],
                'receiverId' => (string)$data['receiverId']
            );
        }
    
        // Get user data
        $userData = $this->user::where(['id' => $data['receiverId']])->first();
        $devName = $userData->device_type;
    
        // Build the FCM payload
        if ($devName == "android") {
           
            $arrayToSend = array(
                'token' => $userData->device_token,
                'data' => $newData
            );
        } else {
           
            // Send 'aps' with 'notification' for iOS
            $arrayToSend = array(
                'token' => $userData->device_token,
                'notification' => [
                    'title' => $title,
                    'body' => $msg
                ],
                'data' => $newData,
            );
        }
    
        // Send Push Notification
        $serviceAccountPath = public_path('assets/files/high-energy-mind-firebase-adminsdk-y0m9c-62ef2ed99b.json');
        $serviceAccount = json_decode(file_get_contents($serviceAccountPath), true);
        
        $clientEmail = $serviceAccount['client_email'];
        $privateKey = $serviceAccount['private_key'];
        $projectId = $serviceAccount['project_id'];
    
        $token = [
            'iss' => $clientEmail,
            'sub' => $clientEmail,
            'aud' => 'https://fcm.googleapis.com/',
            'iat' => time(),
            'exp' => time() + 3600,
        ];
    
        $jwt = \Firebase\JWT\JWT::encode($token, $privateKey, 'RS256');
        
        $url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
    
        $payload = [
            'message' => $arrayToSend
        ];
    
        $response = \Illuminate\Support\Facades\Http::timeout(0)->connectTimeout(0)->withHeaders([
            'Authorization' => 'Bearer ' . $jwt,
            'Content-Type' => 'application/json',
        ])->post($url, $payload);
    
        if ($response->successful()) {
            return true;
        } else {
            return false;
        }
    }
    
    
   

    public function sendEmail($email,$data)
    {
        return Mail::to($email)->send(new verifyEmail($data));
    }
    
   
    
    public function getPlaylistTrack($user_id,$request) {
        if(isset($request->limit)){
            $limit=$request->limit;
        }else{
            $limit=10;
        }
        $offset = self::pagination($limit,$request);

        $results =  DB::table('playlists')
        ->join('tracks', 'playlists.track_id', '=', 'tracks.id')
        ->join('categories', 'tracks.track_category_id', '=', 'categories.id')
        ->join('background_audio', 'tracks.background_music_id', '=', 'background_audio.id')
        ->select('tracks.id', 'tracks.track_thumbnail', 'tracks.track_thumbnail_first', 'tracks.track_thumbnail_second', 'categories.category_name', 'background_audio.background_audio as background_track_music') 
        ->where(['tracks.track_status'=>'active','categories.category_status'=>'active'])
        ->orderBy('playlists.id','desc')
        ->offset($offset)
        ->limit($limit)->get()->toArray();           
       

        if(!empty($results)) {
           

            $imgDir  = '/background_track_img/';
            $imgDir2 = '/background_track_audio/';
            // $imgPath = url('/public').$imgDir;
            // $audioPath = url('/public').$imgDir2;
            $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";
 
            $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";

            if(!empty($results)) {
                foreach($results as $key => $res) :
                    if(!empty($res)) {
                        $trackId = $res->id;
                        $trackList  = $this->track->getOnlytracks($trackId);
                        $totalDuration = $this->gettotalDuration($trackId);
                        $favStatus  = $this->favouriteaffirmation->favouriteStatus($user_id, $trackId, $type="track");
                        $results[$key]->track_title = $trackList->track_title;
                        $results[$key]->track_desc  = $trackList->track_desc;
                        $results[$key]->total_track_duration   = $totalDuration;
                        $results[$key]->background_music_id    = $trackList->background_music_id;
                        $results[$key]->background_img_id      = $trackList->background_img_id;
                        $results[$key]->track_thumbnail        = ($trackList->track_thumbnail != "")?$imgPath.$trackList->track_thumbnail:'';
                        $results[$key]->track_thumbnail_first  = ($trackList->track_thumbnail_first != "")?$imgPath.$trackList->track_thumbnail_first:'';
                        $results[$key]->track_thumbnail_second = ($trackList->track_thumbnail_second != "")?$imgPath.$trackList->track_thumbnail_second:'';
                        $results[$key]->background_track_music = $audioPath.$res->background_track_music;
                        $results[$key]->is_favourite           = $favStatus;
                    }
                endforeach;
            } 
            
            return $results;
        }  else {
            return [];
        }
    }
    

    public function countDaysBetweenDates($date1, $date2) { 
        // Calculating the difference in timestamps 
        $diff = strtotime($date2) - strtotime($date1); 
      
        // 1 day = 24 hours 
        // 24 * 60 * 60 = 86400 seconds 
        return abs(round($diff / 86400)); 
    } 
    
    public function sendGridEmail($to_email, $type, $emailData) {
        
       
        $sendgridKey = config('services.sendgrid.api_key');
        
        $grid = new \SendGrid\Mail\Mail();

        $from_email = config('services.sendgrid.from_email');
 
        $grid->setSubject($emailData['subject']);
        $data['options'] = $emailData;
        $message = view('templates.'.$emailData["blade"], $data);

        $grid->setFrom($from_email, "HighEnergyMind App");
        $grid->addTo($to_email, "HighEnergyMind App");
        $grid->addContent("text/html", "$message");
        $sendgrid = new \SendGrid($sendgridKey);
       
        try {
            
            $myresponse = $sendgrid->send($grid);
           
            return $myresponse->statusCode();
        } catch (Exception $e) {
          
            return $e->getMessage();
        } 
    } 
    
    public function exportTopCats($file, $topCat){
        foreach($topCat as $key => $cat) {
            fputcsv($file, [
                $key+1, 
                $cat->cnt, 
                $cat->category_name,
                isset($cat->category_img)?"https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/categories/".$cat->category_img:"",
            ]);
        }
    }
    public function exportTopSubCats($file, $topSubCat){        
        foreach($topSubCat as $key => $subCat) {
            fputcsv($file, [
                $key+1, 
                $subCat->cnt, 
                $subCat->category_name,
                $subCat->sub_category_name,
                isset($subCat->sub_category_img)?"https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/categories/".$subCat->sub_category_img:"",
            ]);
        }
    }
    public function exportListenTracks($file, $tracks){
        foreach($tracks as $key => $track) {
            fputcsv($file, [
                $track->id, 
                $track->cnt, 
                $track->category_name,
                $track->sub_category_name,
                $track->track_title,
            ]);
        }
    }
      public function downloadData($type,$data,$columns)
    {
       
        $headers = $this->exportHeaders($type);
        
        $callback = function() use ($data, $columns, $type) {
            
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            if($type == 'topCats') {
               
                $this->exportTopCats($file, $data);
            }elseif($type == 'topSubCats') {
               
                $this->exportTopSubCats($file, $data);
            }elseif($type == 'listenTracks') {
               
                $this->exportListenTracks($file, $data);
            }  
            
            fclose($file);
        };
        $data = ['headers'=>$headers,'callback'=>$callback];
       return $data;
    }
    
      public function exportHeaders($type){
        return $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$type.csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        );
    }
}
