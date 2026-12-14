<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Exception;

use Aws\S3\S3Client;
use Aws\Exception\AwsException;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function changePassword(Request $request)
    {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $current = $request->curpwd;
                $new     = $request->newpwd;

                $token = parent::createEncodeToken($userDetail['email'], $current);

                if($token != 400) {
                    $data =  array(
                        'password' => bcrypt($new),
                    );
                    
                    $this->user::where(['id' => $userDetail['id']])->update($data);
                    
                    $response = ['success' => true, 'message' => __('messages.changePasswordSuccess'), 'code' => Response::HTTP_OK];
                }  else {
                    $response = ['success' => false, 'message' => __('messages.wrongPassword'), 'code' => Response::HTTP_OK];    
                }    
            } else {
                $response = ['success' => false, 'message' =>  __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }
    
    public function editProfile(Request $request)
    {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                 if ( ! empty ( $request->file('img') ) ) {      
                    if($userDetail['user_img'] != "") {
                        // $image_path = public_path('userImages/'.$userDetail['user_img']);
                        // unlink($image_path);

                        if (Storage::disk('s3')->exists('images/users_images/'.$userDetail['user_img'])) {
                            Storage::disk('s3')->delete('images/users_images/'.$userDetail['user_img']);
                    
                        }
                    } 
                    
                    $imgName   = $request->file('img')->getClientOriginalName();
                    $imageName = time().'_'.$imgName; 
                    // $request->img->move(public_path('userImages'), $imageName);
                    $path = Storage::disk('s3')->put('images/users_images/' .$imageName, file_get_contents($request->file('img'))); 
                
                    
                    $data =  array(
                        'first_name' => $request->name,
                        'last_name'  => $request->lastname,
                        'user_img'   => $imageName,
                        'language'   => $request->lang
                    );
                } else {
                    $data =  array(
                        'first_name' => $request->name,
                        'last_name'  => $request->lastname,
                        'language'   => $request->lang,
                    );
                }   

                $this->user::where(['id' => $userDetail['id']])->update($data);
                
                $updateduserData = $this->user->getUserData($userDetail['id']);
                
                $response = ['success' => true, 'message' => __('messages.profileUpdateSuccess'), 'data' => $updateduserData, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }
    public function setPlayTime(Request $request)
    {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                
                $data =  array(
                    'play_time' => $request->play_time,
                    'last_play_update_at'  => $request->last_play_update_at,
                );

                $this->user::where(['id' => $userDetail['id']])->update($data);
                
                $updateduserData = $this->user->getUserData($userDetail['id']);
                
                $response = ['success' => true, 'message' => __('messages.profileUpdateSuccess'), 'data' => $updateduserData, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }
    
    public function updateDefaultSetting(Request $request)
    {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
               $payload=$request->only(['isSpokenAffirmation','defaultSpeakerID','defaultDelay','defaultBackgroundMusic','appVersion']);

               $this->user::where(['id' => $userDetail['id']])->update($payload);
                
                $updateduserData = $this->user->getUserData($userDetail['id']);
                
                $response = ['success' => true, 'message' => __('messages.profileUpdateSuccess'), 'data' => $updateduserData, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }

    public function changeAffirmationStyle(Request $request)
    {
        try {
                $userDetail = parent::decodeToken($request->token);
                $data=$request->only('affirmation_style');
                $this->user::where(['id' => $userDetail['id']])->update($data);
                
                $updateduserData = $this->user->getUserData($userDetail['id']);
                
                $response = ['success' => true, 'message' => __('messages.profileUpdateSuccess'), 'data' => $updateduserData, 'code' => Response::HTTP_OK];
               
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }


    public function addReminder(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $reminderUserData = $this->notificationreminder::where(['user_id' => $userDetail['id']])->first();
                
                $check = $request->notifyReminder;
                
                if($reminderUserData) {
                    $notifyArr = [
                        'days'          => $request->days,
                        'start_time'    => $request->starttime,
                        'end_time'      => $request->endtime,
                        'times_per_day' => $request->perday,
                        'timezone'      => $request->timezone,
                    ]; 

                    $this->notificationreminder::where(['id' => $reminderUserData->id])->update($notifyArr);
                    
                    $data =  array(
                        'is_notification' => $check,
                    );

                    $this->user::where(['id' => $userDetail['id']])->update($data);

                    $updatedreminderData = $this->notificationreminder::where(['id' => $reminderUserData->id])->first();
                    
                    
                    $response = ['success' => true, 'message' => __('messages.reminderUpdateSuccess'), 'data' => $updatedreminderData, 'code' => Response::HTTP_OK];
                }  else {
                    $notifyArr = [
                        'days'          => $request->days,
                        'start_time'    => $request->starttime,
                        'end_time'      => $request->endtime,
                        'times_per_day' => $request->perday,
                        'timezone'      => $request->timezone,
                        'user_id'       => $userDetail['id']
                    ]; 
    
                    $notify = $this->notificationreminder::create($notifyArr);
                    $lastInsertId = $notify->id;
                    
                    $data =  array(
                        'is_notification' => $check,
                    );

                    $this->user::where(['id' => $userDetail['id']])->update($data);
                    
                    $updatedreminderData = $this->notificationreminder::where(['id' => $lastInsertId])->first();
                    
                    
                    $response = ['success' => true, 'message' => __('messages.reminderAddedSuccess'), 'data' => $updatedreminderData, 'code' => Response::HTTP_OK];
                }
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }
    
    public function getReminder(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $reminderUserData = $this->notificationreminder::where(['user_id' => $userDetail['id']])->first();
                
                if($reminderUserData) {
                    $remindDays = $reminderUserData->days;
                    
                    $remindDays = explode(",",$remindDays);
                    
                    $reminderUserData->days = $remindDays;
                    
                    $updateduserData = $this->user->getUserData($userDetail['id']);
                    
                    $updateduserData->notifyReminder = $reminderUserData;
                    
                    $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $updateduserData, 'code' => Response::HTTP_OK];
                }  else {
                    $response = ['success' => true, 'message' =>  __('messages.dataNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
                }    
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }

    public function postContact(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $data = array(
                    'contact_name'  => $request->name,
                    'contact_email' => $request->email,
                    'contact_msg'   => $request->msg,
                    'user_id'       => $userDetail['id'],
                    'created_at'    => utcTime()
                );
                
                $result = $this->contact::create($data);
                
                $lastInsertId = $result->id;
                
                /* START OTP E-MAIL VERIFICATION */
                    
                    $receiverEmail = env('ADMIN_MAIL_ADDRESS',"appsupport@highenergymind.com");
                    $dataArr['blade'] = 'contact';
                    $dataArr['subject'] = 'HEM App Neue Supportanfrage';
                    $dataArr['title'] = 'Support form';
                    $dataArr['first_name'] = $request->name;
                    $dataArr['sender_email'] =  $request->email;
                    $dataArr['appVersion'] =  $userDetail['appVersion'];
                    $dataArr['device_name'] =$userDetail['device_name'];
                    $dataArr['is_subscription'] =$userDetail['is_subscription'];
                    $dataArr['subscription_status'] =$userDetail['subscription_status'];
                    $message  = $request->msg;
                    //$message .= 'Username : Test User';
                    //$message .= 'Password : Admin123';
                    $dataArr['message'] = $message;
                    // parent::sendEmail($receiverEmail,$dataArr);
                    
                    $type = 3;
                    parent::sendGridEmail($receiverEmail, $type, $dataArr);
                
                /* END OTP E-MAIL VERIFICATION */
                
                $contactData = $this->contact::where(['id' => $lastInsertId])->first();
                
                $response = ['success' => true, 'message' => __('messages.sosAddeedSuccess'), 'data' => $contactData, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }
    public function homeDashboard(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);
    
            if(!empty($userDetail)) {

                $currentUtcTime = utcTime();
                $utcAr = explode(' ', $currentUtcTime);
                $affOfDay=$this->affirmationofday::where('user_id',$userDetail['id'])->whereDate('created_at','!=',$utcAr[0])->first();
                
                $this->user::where(['id' => $userDetail['id']])->update(['last_login_at'=>$currentUtcTime]);

                if($affOfDay){
                    $affList = parent::getaffirmationofthedayList($userDetail['id']);
                    
                if(!empty($affList)) {
                    shuffle($affList);

                    
                    $arrList = implode(",", array_column($affList, "id"));
                    
                    $firstArr = $affList[0]->id;
                   
                    $affData = array(
                        'affirmation_id'   => $firstArr,
                        'affirmation_list' => $arrList,
                        'created_at'       => $currentUtcTime
                    );
                }  else {
                    $affData = $this->affirmation::where('status','active')->limit(3)->get()->toArray();
                    $arrList = implode(",", array_column($affData, "id"));

                    $affData = array(
                        'affirmation_id'   => $affData[0]->id,
                        'affirmation_list' => $arrList,
                        'created_at'       => $currentUtcTime
                    );
                }
               
                
                $this->affirmationofday::where('user_id',$userDetail['id'])->update($affData);
                

                }

                $request->limit = 5;
                $trackList  = parent::gettrackList($userDetail['id'],$request);
                
                $affirmations = parent::getaffirmationfirst($userDetail['id']);
                
                $playList = parent::getPlaylistTrack($userDetail['id'],$request);
                
                $topTracks= parent::getPopularTracks($userDetail['id'],$request);


                $thoughtList = array();

                if(!empty($affirmations)) { 
                  
                    
                    $thoughtList = DB::table('affirmation_of_days')
                    ->rightJoin('affirmations', 'affirmation_of_days.affirmation_id', '=', 'affirmations.id')
                    ->join('affirmation_categories', 'affirmation_categories.aff_id', '=', 'affirmations.id')
                    ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                    ->select('affirmations.*', 'categories.category_name','affirmation_of_days.affirmation_img') 
                    ->where(['affirmation_of_days.user_id' => $userDetail['id'], 'categories.category_status' => 'active','affirmation_categories.category_type'=>'cat','affirmations.status' => 'active'])
                    ->first();

                    $imgDir  = '/background_track_img/';
                    $imgDir2 = '/background_track_audio/';
                    $defaultImg="defaultImg.jpeg";
                    // $imgPath = url('/public').$imgDir;
                    // $audioPath = url('/public').$imgDir2;
                    $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

                    $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";

                    if(!empty($thoughtList)) {
                       
                        $thoughtList->today_date = utcTime();
      
                        $favStatus = $this->favouriteaffirmation->favouriteStatus($userDetail['id'], $thoughtList->id, $type="affirmation");
                        $thoughtList->is_favourite = $favStatus;
                    }  else {
                       
                    } 
                    
                    
                    $result = DB::table('user_categories')
                        ->join('tracks', 'user_categories.category_id', '=', 'tracks.track_category_id')
                        ->join('categories', 'user_categories.category_id', '=', 'categories.id')
                        ->join('background_audio', 'tracks.background_music_id', '=', 'background_audio.id')
                        ->join('play_tracks', 'play_tracks.track_id', '=', 'tracks.id')
                        ->select('tracks.id', 'tracks.track_title', 'tracks.track_desc', 'tracks.track_thumbnail','tracks.track_thumbnail_first','tracks.track_thumbnail_second', 'categories.category_name', 'background_audio.background_audio as background_track_music') 
                        ->where(['play_tracks.user_id' => $userDetail['id'],'tracks.track_status'=>'active'])
                        ->groupBy('play_tracks.track_id')
                        ->orderBy('play_tracks.id', 'desc')
                        ->take(5)
                        ->get()->toArray();

                if(!empty($result)) {
                    foreach($result as $key => $res) :
                        $trackId = $res->id;
                        $totalDuration = $this->gettotalDuration($trackId);
                        $favStatus  = $this->favouriteaffirmation->favouriteStatus($userDetail['id'], $trackId, $type="track");
                        
                        $result[$key]->total_track_duration   = $totalDuration;
                        $result[$key]->background_track_music = $audioPath.$res->background_track_music;
                        $result[$key]->track_thumbnail        = ($res->track_thumbnail!="")?$imgPath.$res->track_thumbnail:'';
                        $result[$key]->track_thumbnail_first        = ($res->track_thumbnail_first!="")?$imgPath.$res->track_thumbnail_first:'';
                        $result[$key]->track_thumbnail_second        = ($res->track_thumbnail_second!="")?$imgPath.$res->track_thumbnail_second:'';
                        $result[$key]->is_favourite           = $favStatus;
                    endforeach;
                }
                    
                    if(isset($thoughtList->affirmation_img)){
                        $newImgPath= $imgPath.$thoughtList->affirmation_img;
                    }else{
                        $newImgPath= $imgPath.$defaultImg;
                    }
                    
                    $resultArr =  array('background_affirmation_img' => $newImgPath, 'affDay' => $thoughtList, 'lastTrack' => $result, 'recommendation' => $trackList, 'playlist' => $playList, 'popular' => $topTracks);

                    $response = ['success' => true, 'message' => __('messages.affirmationFound'), 'data' => $resultArr, 'code' => Response::HTTP_OK];
                }  else {
                      $resultArr =  array('background_affirmation_img' => '', 'affDay' => null, 'lastTrack' => [], 'recommendation' => [], 'playlist' => [], 'popular' => []);

                    $response = ['success' => true, 'message' => __('messages.affirmationNotFound'), 'data' => $resultArr,  'code' => Response::HTTP_OK];
                }  
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
           return parent::finalResponse($response);    
    }
    
  
    public function markFavourite(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $affData = $this->favouriteaffirmation::where(['def_id' => $request->Id, 'fav_type' => $request->type, 'user_id' => $userDetail['id']])->first();
        
                if($affData) {
                    if(isset($request->affirmation_img)){
                       $img= $request->affirmation_img;
                    }else{
                        $img= '';
                    }
                    $data = array(
                        'is_favourite' => $request->favourite,
                        'affirmation_img' => $img,
                    );
                    
                    $this->favouriteaffirmation::where(['id' => $affData->id])->update($data);
                    
                    $msg = __('messages.updateInFavourite');
                    
                    $lastInsertId = $affData->id;
                }  else {
                    
                    if(isset($request->affirmation_img)){
                       $img= $request->affirmation_img;
                    }else{
                        $img= '';
                    }
                    
                    $favData = $this->favouriteaffirmation::create([
                        'def_id'       => $request->Id,
                        'user_id'      => $userDetail['id'],
                        'fav_type'     => $request->type,
                        'is_favourite' => $request->favourite,
                        'affirmation_img' => $img
                    ]); 
    
                    $lastInsertId = $favData->id;

                    $msg = __('messages.addInFavourite');
                } 
                
                $affData = $this->favouriteaffirmation::where(['id' => $lastInsertId])->first();
                $response = ['success' => true, 'message' => $msg, 'data' => $affData, 'code' => Response::HTTP_OK];
                      
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }
    
    public function getFavouriteList(Request $request) {
        try {
          
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
               
                $limit=10;
                $offset = self::pagination($limit,$request);

                $imgDir  = '/background_track_img/';
            
                $defaultImg="defaultImg.jpeg";
                $imgDir2 = '/background_track_audio/';
                // $imgPath = url('/public').$imgDir;
                // $audioPath = url('/public').$imgDir2;
                $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

                $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";

                if($request->type == "affirmation") {
                    $Favlists = $this->favouriteaffirmation::where(['user_id' => $userDetail['id'], 'fav_type' => $request->type, 'is_favourite' => 1])->pluck('def_id')->toArray();
                     $lists=  $this->affirmation::whereIn('id',$Favlists);
                     if( (isset($request->keyword) && !empty($request->keyword) ) ) {
                        $search= $request->keyword;
                        $lists= $lists->where(function ($query) use ($search) {
                            $query->where('affirmation_text_german', 'LIKE', '%' . $search . '%')
                                  ->orWhere('affirmation_text_english', 'LIKE', '%' . $search . '%');
                        });
                     }
                     $lists=$lists->where('status','active')->select('id as def_id')
                     ->offset($offset)
                     ->take($limit)->get()->toArray();
                   }else{
                   $activeTracks=$this->track::where(['track_status' => 'active']);
                   if( (isset($request->keyword) && !empty($request->keyword) ) ) {
                      $search= $request->keyword;
                      $activeTracks=$activeTracks->where(function ($query) use ($search) {
                        $query->where('track_title', 'LIKE', '%' . $search . '%')
                              ->orWhere('track_desc', 'LIKE', '%' . $search . '%');
                    });
                   }
                   $activeTracks=$activeTracks->pluck('id')->toArray();
                    $lists = $this->favouriteaffirmation::where(['user_id' => $userDetail['id'], 'fav_type' => $request->type, 'is_favourite' => 1])->whereIn('def_id',$activeTracks)->offset($offset)
                    ->take($limit)->get()->toArray();
               }
                
                $affDays = $this->affirmationofday::where(['user_id' => $userDetail['id']])->first();
                
                if(!empty($lists)) {
                    $favList = array();
                    $newArr  = array();
                    
                    foreach($lists as $key => $list) :
                        if($request->type == "affirmation") {
                            $affID   = $list['def_id'];
                            
                            $favafflist = $this->favouriteaffirmation::where(['user_id' => $userDetail['id'], 'fav_type' => $request->type, 'def_id' => $affID, 'is_favourite' => 1])->first();
                            
                            $affData = $this->affirmation::where(['id' => $affID])->first()->toArray();
                           
                            $trackData = $this->trackaffirmation::where(['aff_id' => $affID])->first();
                            if($trackData){
                                $trackOtherList = $this->track->gettrackDetails($trackData->track_id);
                                $trackAudioList = $this->backgroundaudio->getBackgroundAudiobyTrack($trackData->track_id);
                                $trackImgList   = $this->backgroundthemeimage->getBackgroundImagebyTrack($trackData->track_id);
                            }else{
                                $trackOtherList = null;
                                $trackAudioList = null;
                                $trackImgList   = null;
                            }
                   

                            $catData = DB::table('affirmation_categories')
                            ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                            ->select('categories.category_name') 
                            ->where(['affirmation_categories.aff_id' => $affID])
                            ->first();
                            
                            if(isset($favafflist->affirmation_img)){
                                $checkBg=$this->backgroundthemeimage::where(['background_theme_img' => $favafflist->affirmation_img])->first();
                                if(!empty($checkBg)){
                                    $bgimg=$favafflist->affirmation_img;
                                }else{
                                    $bgimg=isset($affDays->affirmation_img)?$affDays->affirmation_img:"";
                                }
                            }else{
                               $bgimg=isset($affDays->affirmation_img)?$affDays->affirmation_img:"";
                            }
                            
                            $favList[$key]['id'] = $affID;
                            $favList[$key]['affirmation_id'] = $affData['affirmation_id'];
                            $favList[$key]['affirmation_text_german']  = $affData['affirmation_text_german'];
                            $favList[$key]['affirmation_text_english'] = $affData['affirmation_text_english'];
                            $favList[$key]['category_name'] = isset($catData->category_name)?$catData->category_name:'';
                            $favList[$key]['track_thumbnail'] = isset($trackOtherList->track_thumbnail)?$imgPath.$trackOtherList->track_thumbnail:'';
                            $favList[$key]['track_thumbnail_first'] = isset($trackOtherList->track_thumbnail_first)?$imgPath.$trackOtherList->track_thumbnail_first:'';
                            $favList[$key]['track_thumbnail_second'] = isset($trackOtherList->track_thumbnail_second)?$imgPath.$trackOtherList->track_thumbnail_second:'';
                            $favList[$key]['background_track_music'] = isset($trackAudioList) ? $audioPath.$trackAudioList->background_audio : null;
                           
                            $favList[$key]['background_track_img'] =isset($trackImgList) ? $imgPath.$trackImgList->background_theme_img : null;
                            $favList[$key]['is_favourite']  = 1;
                            
                            $favList[$key]['background_affirmation_img'] = $imgPath.$bgimg;
                            if(!empty($affData)) {
                                $newArr = array('background_affirmation_img' => isset($affDays->affirmation_img)?$imgPath.$affDays->affirmation_img:$imgPath.$defaultImg, 'affirmationList' => $favList, 'trackList' => []);
                            }  else {
                                $newArr = array('background_affirmation_img' => isset($affDays->affirmation_img)?$imgPath.$affDays->affirmation_img:$imgPath.$defaultImg, 'affirmationList' => [], 'trackList' => []);
                            }    
                        }   else {
                            $trackID   = $list['def_id'];
                            $totalDuration = $this->gettotalDuration($trackID);
                            $trackData = $this->track::where(['id' => $trackID])->first()->toArray();
                          
                            $catData = DB::table('tracks')
                            ->join('categories', 'tracks.track_category_id', '=', 'categories.id')
                            ->select('categories.category_name') 
                            ->where(['tracks.id' => $trackID])
                            ->first();
                            
                            $favList[$key]['id']            = $trackID;
                            $favList[$key]['category_name'] = isset($catData->category_name)?$catData->category_name:'';
                            $favList[$key]['track_title']   = $trackData['track_title'];
                            $favList[$key]['track_desc']    = $trackData['track_desc'];
                            $favList[$key]['track_thumbnail'] = ($trackData['track_thumbnail']!="")?$imgPath.$trackData['track_thumbnail']:'';
                            $favList[$key]['track_thumbnail_first'] = ($trackData['track_thumbnail_first']!="")?$imgPath.$trackData['track_thumbnail_first']:'';
                            $favList[$key]['track_thumbnail_second'] = ($trackData['track_thumbnail_second']!="")?$imgPath.$trackData['track_thumbnail_second']:'';
                            $favList[$key]['total_track_duration'] = $totalDuration;
                            $favList[$key]['background_music_id']  = $trackData['background_music_id'];
                            $favList[$key]['background_img_id']    = $trackData['background_img_id'];
                            $trackAudioList = $this->backgroundaudio->getBackgroundAudiobyTrack($trackID);
                            $trackImgList   = $this->backgroundthemeimage->getBackgroundImagebyTrack($trackID);
                            $favList[$key]['background_track_music'] = isset($trackAudioList) ? $audioPath.$trackAudioList->background_audio : null;
                            $favList[$key]['background_track_img'] =isset($trackImgList) ? $imgPath.$trackImgList->background_theme_img : null;
                            $favList[$key]['is_favourite']         = 1;
                            if(!empty($trackData)) {
                                $newArr = array('background_affirmation_img' => isset($affDays->affirmation_img)?$imgPath.$affDays->affirmation_img:$imgPath.$defaultImg, 'affirmationList' => [], 'trackList' => $favList);
                            }  else {
                                $newArr = array('background_affirmation_img' =>isset($affDays->affirmation_img)?$imgPath.$affDays->affirmation_img:$imgPath.$defaultImg, 'affirmationList' => [], 'trackList' => []);
                            }    
                        }    
                    endforeach;
                    
                    $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $newArr, 'code' => Response::HTTP_OK];
                }  else {
                    $newArr = array('background_affirmation_img' => isset($affDays->affirmation_img)?$imgPath.$affDays->affirmation_img:$imgPath.$defaultImg, 'affirmationList' => [], 'trackList' => []);
                    $response = ['success' => true, 'message' => __('messages.dataNotFound'), 'data' => $newArr,  'code' => Response::HTTP_OK];
                } 
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }

    public function getAffirmatonByTrackId(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);
           
            if(!empty($userDetail)) {
                $trackID = $request->trackId;
                
                $resultArr = DB::table('affirmations')
                ->join('track_affirmations', 'track_affirmations.aff_id', '=', 'affirmations.id') 
                ->select('affirmations.*')
                ->where(['track_affirmations.track_id' => $trackID,'affirmations.status' => 'active'])
                ->get(); 
                
                if(!empty($resultArr)) { 
                    $imgDir  = '/background_track_img/';
                    $imgDir2 = '/background_track_audio/';
                    $imgDir4 = '/speakers/';
                    // $imgPath = url('/public').$imgDir;
                    // $audioPath = url('/public').$imgDir2;
                    // $speakerPath4 = url('/public').$imgDir4;

                    $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

                    $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";
                    $speakerPath4 = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/speakers/";

                    
                    $amazonUrl = "amazonaws.com/";
                    /*    
                    $objAwsS3Client = new S3Client([
                        'version' => getenv("AWS_VERSION"),
                        'region'  => getenv("AWS_REGION"),
                        'credentials' => [
                            'key'    => getenv("AWS_KEY"),
                            'secret' => getenv("AWS_SECRET")
                        ]
                    ]);
                    */
                    $completeUrl = 'https://'.env("AWS_BUCKET","hemappaffirmationstorage").'.s3.'.env("AWS_DEFAULT_REGION","eu-central-1").'.'.$amazonUrl;
                    
                    $trackDetail = array();
                    
                    $totalDuration = $this->gettotalDuration($trackID);
                    $trackData = $this->track::where(['id' => $trackID])->first()->toArray();
                    
                    $catData = DB::table('tracks')
                    ->join('categories', 'tracks.track_category_id', '=', 'categories.id')
                    ->select('categories.category_name') 
                    ->where(['tracks.id' => $trackID])
                    ->first();
                    
                    $trackDetail['id']      = $trackID;
                    $trackDetail['category_name'] = $catData->category_name;
                   
                    $trackDetail['track_title']   = $trackData['track_title'];
                    $trackDetail['track_desc']    = $trackData['track_desc'];
                    $trackDetail['track_thumbnail']   = ($trackData['track_thumbnail']!="")?$imgPath.$trackData['track_thumbnail']:"";
                    $trackDetail['track_thumbnail_first']   = ($trackData['track_thumbnail_first']!="")?$imgPath.$trackData['track_thumbnail_first']:"";
                    $trackDetail['track_thumbnail_second']   = ($trackData['track_thumbnail_second']!="")?$imgPath.$trackData['track_thumbnail_second']:"";
                    $trackDetail['total_track_duration'] = $totalDuration;
                    $trackDetail['background_music_id']  = $trackData['background_music_id'];
                    $trackDetail['background_img_id']    = $trackData['background_img_id'];
                    $trackAudioList = $this->backgroundaudio->getBackgroundAudiobyTrack($trackID);
                    // $trackImgList   = $this->backgroundthemeimage->getBackgroundImagebyTrack($trackID);
                    
                    $trackDetail['background_track_music'] = (isset($trackAudioList))?$audioPath.$trackAudioList->background_audio:"";
                    // $trackDetail['background_track_img']   = $imgPath.$trackImgList->background_theme_img;
                    $favStatus  = $this->favouriteaffirmation->favouriteStatus($userDetail['id'], $trackID, $type="track");
                    
                    $trackDetail['is_favourite']           = $favStatus;
                    
                    foreach($resultArr as $k => $res) :
                        $files = DB::table('affirmation_files')->where(['aff_id' => $res->id])->orderBy('type','asc')->get();
                        $fileArr=[];
                        if($files) {
                            foreach($files as $key => $file) :
                  
                            $subStr = substr($file->aff_german,0,2);
                            $getspeakerData = $this->speaker::where(['speaker_title' => $subStr,'speaker_status' => 'active'])->first();
                            if($file->type==1){
                                if($getspeakerData) {
                                    $file->speaker_id  = $getspeakerData->id;
                                    $file->speaker_name  = $getspeakerData->speaker_name;
                                    $file->speaker_img   = $speakerPath4.$getspeakerData->speaker_img;
                                    $file->speaker_type  = $getspeakerData->speaker_type;
                                    
                                    $file->aff_english = $completeUrl.$file->aff_english;
                                    $file->aff_german  = $completeUrl.$file->aff_german;
                                    
                                    $fileArr[]=$file;
                                } 
                            }else{
                                $file->speaker_id  = null;
                                $file->speaker_name  = null;
                                $file->speaker_img   = null;
                                $file->speaker_type  = null;
                                
                                $file->aff_english = $completeUrl.$file->aff_english;
                                $file->aff_german  = $completeUrl.$file->aff_german;
                                
                                $fileArr[]=$file;
                            }
                            
                            endforeach;

                            usort($fileArr, function($a, $b) {
                              
                                $order = ['free' => 0, 'paid' => 1];
                                return ($order[$a->speaker_type] ?? 2) <=> ($order[$b->speaker_type] ?? 2);
                            });
                            
                        }


                        $resultArr[$k]->audioFiles = $fileArr;
                    endforeach;
                    
                    $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $resultArr, 'trackDetails' => $trackDetail, 'code' => Response::HTTP_OK];
                }  else {
                    $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => [], 'trackDetails' => [],  'code' => Response::HTTP_OK];
                }    
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }

    public function suggestAffirmate(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                    $data = array(
                        'suggest_name'  => $request->name,
                        'suggest_email' => $request->email,
                        'suggest_msg'   => $request->msg,
                        'user_id'       => $userDetail['id'],
                        'created_at'    => utcTime()
                    );
                    
                    $result = $this->suggestaffirmation::create($data);
                    
                    $lastInsertId = $result->id;
                    
                    $email = $request->email;
                
                    /* START OTP E-MAIL VERIFICATION */
                        $receiverEmail = env('ADMIN_MAIL_ADDRESS',"appsupport@highenergymind.com");
                        
                        $dataArr['blade'] = 'suggest';
                        $dataArr['subject'] = 'HEM App Neue Affirmationen eingereicht';
                        $dataArr['title'] = 'Suggest an affirmation';
                        $dataArr['first_name'] = $request->name;
                        $dataArr['sender_email'] =  $email;
                        $dataArr['appVersion'] =  $userDetail['appVersion'];
                        $dataArr['device_name'] =$userDetail['device_name'];
                        $dataArr['is_subscription'] =$userDetail['is_subscription'];
                        $dataArr['subscription_status'] =$userDetail['subscription_status'];
                        $message  = $request->msg;
                        $dataArr['message'] = $message;
                        
                        // parent::sendEmail($receiverEmail,$dataArr);

                        $type = 5;
                        parent::sendGridEmail($receiverEmail, $type, $dataArr);
                    
                    /* END OTP E-MAIL VERIFICATION */

                $suggestData = $this->suggestaffirmation::where(['id' => $lastInsertId])->first();
                
                $response = ['success' => true, 'message' => __('messages.dataAddedSuccess'), 'data' => $suggestData, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }

    public function delSubCategory(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $userSubCatData = $this->usersubcategory::where(['user_id' => $userDetail['id'], 'sub_category_id' => $request->subcatId])->first();
                
                if($userSubCatData) {
                    $mainCatData = $this->subcategory::where(['id' => $request->subcatId])->first();
                    
                    if($mainCatData) {
                        $mainCatId = $mainCatData->category_id;

                        $this->usersubcategory::where('id', $userSubCatData->id)->delete();
                        
                        if($request->main == 1) {
                            $this->usercategory::where(['user_id' => $userDetail['id'], 'category_id' => $mainCatId])->delete();
                            $msg = __('messages.catAndSubCatDeleted');
                        } else {
                            $msg = __('messages.subCatDeleted');
                        }  
                        
                        $userCats = $this->usercategory->getUserCategories($userDetail['id']);
                        $response = ['success' => true, 'message' => $msg, 'data' => $userCats, 'code' => Response::HTTP_OK];
                    }  else {
                        $response = ['success' => false, 'message' => __('messages.subNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];
                    } 
                }  else {
                    $response = ['success' => false, 'message' => __('messages.subCategoryNotAssign'), 'data' => NULL, 'code' => Response::HTTP_OK];
                }  
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }

    public function exploreSection(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $request->limit=5;
                $trackList  = parent::gettrackList($userDetail['id'],$request);
                $getPopularTracks  = parent::getPopularTracks($userDetail['id'],$request);
                
                $resultArr =  array('popular' => $getPopularTracks, 'curated' => $trackList);

                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $resultArr, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }

    public function updateUserCategory(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $this->usercategory::where('user_id', $userDetail['id'])->delete();
                $this->usersubcategory::where('user_id', $userDetail['id'])->delete();
                
                $catArr = explode (",", $request->category);
                
                foreach($catArr as $cat) :
                    $data = array(
                        'user_id'     => $userDetail['id'],
                        'category_id' => $cat
                    );
                    $this->usercategory::create($data);
                endforeach;
               
                if(isset($request->subcategory) && !empty($request->subcategory) ) {
                    $subcatArr = explode (",", $request->subcategory);
                    
                    foreach($subcatArr as $subcat) :
                        $subCatdata = array(
                            'user_id'         => $userDetail['id'],
                            'sub_category_id' => $subcat
                        );
                        $this->usersubcategory::create($subCatdata);
                    endforeach;
                }  
                
                $affList = parent::getaffirmationofthedayList($userDetail['id']);
                $currentUtcTime = utcTime();
                if(!empty($affList)) {
                    $arrList = implode(",", array_column($affList, "id"));
                    shuffle($affList);
                    $firstArr = $affList[0];
    
                    $affData = array(
                        'affirmation_id'   => $firstArr->id,
                        'affirmation_list' => $arrList,
                        'created_at'       => $currentUtcTime
                    );
                }  else {
                    $affData = $this->affirmation::where('status','active')->limit(3)->get()->toArray();
                    $arrList = implode(",", array_column($affData, "id"));

                    $affData = array(
                        'affirmation_id'   => $arrList[0],
                        'affirmation_list' => $arrList,
                        'created_at'       => $currentUtcTime
                    );
                }
               
                
                $this->affirmationofday::where('user_id',$userDetail['id'])->update($affData);
                
                $userCats = $this->usercategory->getUserCategories($userDetail['id']);
               
                $response = ['success' => true, 'message' => __('messages.catAndSubCatUpdated'), 'data' => $userCats,  'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }

    public function seeallTracks(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                if( (isset($request->keyword) && !empty($request->keyword) ) ) { 
                   
                    $lists = parent::filteraffTrackList($type='track', $request->keyword, $categories='', $userDetail['id'], $subcategories='',$request);
                    
                    $trackList = $lists['trackList']->toArray();
                }  else {     
                    $type = $request->type;
                    
                      $imgDir  = '/background_track_img/';
                    // $imgDir2 = '/background_track_audio/';
                    // $imgPath = url('/public').$imgDir;
                    // $audioPath = url('/public').$imgDir2;
                    $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

                    $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";

                    if($type == "last") {
                        $limit=10;
                        $offset = self::pagination($limit,$request);

                        // $trackList  = parent::gettrackList($userDetail['id']);
                        
                        $trackList = DB::table('user_categories')
                        ->join('tracks', 'user_categories.category_id', '=', 'tracks.track_category_id')
                        ->join('categories', 'user_categories.category_id', '=', 'categories.id')
                        ->join('background_audio', 'tracks.background_music_id', '=', 'background_audio.id')
                        ->join('play_tracks', 'play_tracks.track_id', '=', 'tracks.id')
                        ->select('tracks.id', 'tracks.track_title', 'tracks.track_desc', 'tracks.track_thumbnail','tracks.track_thumbnail_first','tracks.track_thumbnail_second', 'categories.category_name', 'background_audio.background_audio as background_track_music') 
                        ->where(['play_tracks.user_id' => $userDetail['id'],'tracks.track_status'=>'active'])
                        ->groupBy('play_tracks.track_id')
                        ->orderBy('play_tracks.id', 'desc')
                        ->skip($offset)
                        ->take($limit)
                        ->get()->toArray();
                        
                if(!empty($trackList)) {
                    foreach($trackList as $key => $res) :
                        $trackId = $res->id;
                        $totalDuration = $this->gettotalDuration($trackId);
                        $favStatus  = $this->favouriteaffirmation->favouriteStatus($userDetail['id'], $trackId, $type="track");
                        
                        $trackList[$key]->total_track_duration   = $totalDuration;
                        
                        $trackList[$key]->background_track_music = $audioPath.$res->background_track_music;
                        $trackList[$key]->track_thumbnail        = ($res->track_thumbnail!="")?$imgPath.$res->track_thumbnail:'';
                        $trackList[$key]->track_thumbnail_first        = ($res->track_thumbnail_first!="")?$imgPath.$res->track_thumbnail_first:'';
                        $trackList[$key]->track_thumbnail_second        = ($res->track_thumbnail_second!="")?$imgPath.$res->track_thumbnail_second:'';
                        $trackList[$key]->is_favourite           = $favStatus;
                    endforeach;
                }
                        
                    }  elseif($type == "recommend") {
                        $trackList  = parent::gettrackList($userDetail['id'],$request);
                    }  elseif($type == "playlist") {
                        $trackList  = parent::getPlaylistTrack($userDetail['id'],$request);
                    }  elseif($type == "popular") {
                        $trackList  = parent::getPopularTracks($userDetail['id'],$request);
                       
                    }  else {
                        $trackList  = [];
                    }
                }  

                if(!empty($trackList)) {   
                    $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $trackList, 'code' => Response::HTTP_OK];
                }  else {
                    $response = ['success' => true, 'message' => __('messages.dataNotFound'), 'data' => $trackList, 'code' => Response::HTTP_OK];
                }    
            } else {
                $response = ['success' => false, 'message' => __('messages.UserNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }  
           return parent::finalResponse($response);    
    }
    
   
    
    public function searchAffirmationTrack(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $keyword    = $request->keyword;
                $categories = $request->category;
                $subcategories = $request->subcategory;
                $type       = $request->type;
                
                if( (isset($keyword) && !empty($keyword) ) && (isset($categories) && !empty($categories) ) ) {
                    $listing  = parent::filteraffTrackList($type, $keyword, $categories, $userDetail['id'],$subcategories='',$request);
                }else if( (isset($keyword) && !empty($keyword) ) && (isset($subcategories) && !empty($subcategories) ) ) {
                    $listing  = parent::filteraffTrackList($type, $keyword, $categories='', $userDetail['id'], $subcategories,$request);
                }else if( (!isset($keyword) || empty($keyword) ) && (isset($subcategories) && !empty($subcategories) ) ) {
                    $listing  = parent::filteraffTrackList($type, $keyword='', $categories='', $userDetail['id'],$subcategories,$request);
                }else if( (!isset($keyword) || empty($keyword) ) && (isset($categories) && !empty($categories) ) ) {
                    $listing  = parent::filteraffTrackList($type, $keyword='', $categories, $userDetail['id'],$subcategories='',$request);
                } else if ((isset($keyword) && !empty($keyword)) && (!isset($categories) || empty($categories)) && (!isset($subcategories) || empty($subcategories))) {
                    $listing = parent::filteraffTrackList($type, $keyword, '', $userDetail['id'],$subcategories='',$request);
                } else {
                    $listing  = parent::filteraffTrackList($type, $keyword='', $categories='', $userDetail['id'],$subcategories='',$request);
                }
                    $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $listing, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
           return parent::finalResponse($response);    
    }

    public function getBackgroundAudioLibrary(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                if( (isset($request->keyword) && !empty($request->keyword) ) )  {
                    $backgroundMusicCats = parent::searchBackgroundAudio($request->keyword);
                    
                    $response = ['success' => true, 'message' => 'Background audios found', 'data' => $backgroundMusicCats,  'code' => Response::HTTP_OK];
                }  else {
                    $backgroundMusicCats = $this->backgroundmusiccategory::all()->take(10);
                    
                    $newArr = array();
                    
                    if($backgroundMusicCats) {
                        $imgDir  = '/background_track_img/';
                     
                        $imgDir2 = '/background_track_audio/';
                        // $imgPath = url('/public').$imgDir;
                        // $audioPath = url('/public').$imgDir2;
                        $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

                        $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";

                        
                        foreach($backgroundMusicCats as $k => $backmusic) :
                            $backMusicCatID = $backmusic->id;

                            $backgroundAudios = $this->backgroundaudio::where(['background_category_id' => $backMusicCatID])->limit(10)->get();
                             
                            if(!empty($backgroundAudios->toArray() )) {
                                $newArr[$k]['id'] = $backMusicCatID;
                                $newArr[$k]['background_music_category_name'] = $backmusic->background_music_category_name;
                                
                                foreach($backgroundAudios as $key => $audio) :
                                    $backgroundAudios[$key]->background_audio = $audioPath.$audio->background_audio;
                                    $backgroundAudios[$key]->background_img   = ($audio->background_img != "")?$imgPath.$audio->background_img:"";
                                    $backgroundAudios[$key]->background_img_first   = ($audio->background_img_first != "")?$imgPath.$audio->background_img_first:"";
                                endforeach;
        
                                $newArr[$k]['backgroundAudios'] = $backgroundAudios;
                            } /* else {
                                unset($backgroundMusicCats[$k]);
                            }  */   
                        endforeach;
                        
                        $newArr = array_values($newArr);
                        $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => array_values($newArr),  'code' => Response::HTTP_OK];
                    }  else {
                        $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
                    }        
                } 
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            }      
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }  
           return parent::finalResponse($response);     
    }
    
    public function getBackgroundThemeImageLibrary(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $backgroundThemeCats = $this->backgroundthemecategory::all();
                
                $newArr = array();
                
                if($backgroundThemeCats) {
                    $imgDir  = '/background_track_img/';
                    
                    // $imgPath = url('/public').$imgDir;
                    $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

        
                    foreach($backgroundThemeCats as $k => $backimg) :
                        $backThemeCatID = $backimg->id;
                        
                        $backgroundImages = $this->backgroundthemeimage::where(['background_theme_category_id' => $backThemeCatID])->get();

                        if(!empty($backgroundImages->toArray() )) {
                            $newArr[$k]['id'] = $backThemeCatID;
                            $newArr[$k]['background_theme_category_name'] = $backimg->background_theme_category_name;
                        
                            foreach($backgroundImages as $key => $img) :
                                $backgroundImages[$key]->only_img = $img->background_theme_img;
                                $backgroundImages[$key]->background_theme_img = $imgPath.$img->background_theme_img;
                            endforeach;
    
                            $newArr[$k]['backgroundImages']  = $backgroundImages;
                        } 
                    endforeach; 
                    
                    $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => array_values($newArr), 'code' => Response::HTTP_OK];
                }  else {
                    $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
                } 
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            }  
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }   
           return parent::finalResponse($response);     
    }
    
    
    public function scrollAffirmation(Request $request) {
        try {
            $imgDir  = '/background_track_img/';
            // $imgPath = url('/public').$imgDir;
            $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

            $defaultImg="defaultImg.jpeg";
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                if( (isset($request->category) && !empty($request->category) ) ) {
                    $affList = parent::filteraffTrackList($type='affirmation', $request->keyword='', $request->category, $userDetail['id'],$subcategories='',$request);
                }  else {
                    $affList = parent::getaffirmationList($userDetail['id'],$request);
                }   
               

                if (isset($request->id) && !empty($request->id)) {
                
                    $item = array_filter($affList, function ($list) use ($request) {
                        return $list->id == $request->id;
                    });
                
                    if (!empty($item)) {
                        
                        $item = reset($item);
                       
                        $affList = array_values(array_filter($affList, function ($list) use ($request) {
                            return $list->id != $request->id;
                        }));
                        
                        array_unshift($affList, $item);
                    }else {
                            if(isset($request->id)){
                            $affObj = parent::getaffirmation($request->id,$userDetail['id']);
                            // return $affObj;
                            if($affObj){
                            array_unshift($affList, $affObj);    
                            }
                        }
                    }
                }

                 if(!empty($affList)) {
           
               

                    $affDays = $this->affirmationofday::where(['user_id' => $userDetail['id']])->first();
                    
                    if( (isset($request->category) && !empty($request->category) ) ) {
                        $arrList = $affList;
                        $arrList['background_affirmation_img'] = isset($affDays->affirmation_img)?$imgPath.$affDays->affirmation_img:$imgPath.$defaultImg;
                        $arrList['background_theme_category_name'] = isset($affDays->background_theme_category_name)?$affDays->background_theme_category_name:null;
                        $arrList['affirmation_style'] = $userDetail['affirmation_style'];
                        
                        //$arrList = array('background_affirmation_img' => $imgPath.$affDays->affirmation_img, 'affirmationList' => $affList);
                    }  else {
                        $arrList = array('affirmation_style'=>$userDetail['affirmation_style'],'background_affirmation_img' => isset($affDays->affirmation_img)?$imgPath.$affDays->affirmation_img:$imgPath.$defaultImg,'background_theme_category_name' => isset($affDays->background_theme_category_name)?$affDays->background_theme_category_name:null, 'affirmationList' => $affList);
                    }    
                    
                    $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $arrList, 'code' => Response::HTTP_OK];
                }  else {
                    $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
                }
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }  
           return parent::finalResponse($response);     
    }
    
    public function changeAffirmationDayBackgroundImage(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $imageName = $request->img;
                $catName = $request->background_theme_category_name;
                $data =  array(
                    'affirmation_img' => $imageName,
                    'background_theme_category_name' => $catName,
                );
                
                $this->affirmationofday::where(['user_id' => $userDetail['id']])->update($data);
                
                $affirmationData = $this->affirmationofday::where(['user_id' => $userDetail['id']])->first();

                $response = ['success' => true, 'message' => __('messages.dataUpdatedSuccess'), 'data' => $affirmationData, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
           return parent::finalResponse($response);    
    }
    
    public function getNotificationList(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
            
            $limit=10;
        
            $offset = self::pagination($limit,$request);
            
                $readStatus = $request->readStatus;
                
                $notifications = $this->notification::where(['receiver_id' => $userDetail['id'], 'notification_read_status' => $readStatus])->orderBy('id', 'desc')->offset($offset)
                ->take($limit)->get();
                
                $unreadCount = $this->notification::where(['receiver_id' => $userDetail['id'], 'notification_read_status' => "unread"])->count();


                if(!empty($notifications)) {
                    $filterNotifications=[];
                     $subdir = '/subcategories/';
                    // $subImgPath = url('/public').$subdir;
                    $subImgPath="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/subcategories/";
                
                    foreach($notifications as $key => $notify) :
                      $affirmation= $this->affirmation::where('id',$notify->aff_id)->where('status','active')->first();
                      if($affirmation){
                          if(isset($userDetail['language']) && $userDetail['language'] == "de"){
                      $msg   = $affirmation->affirmation_text_german;
                      }else{
                          $msg   = $affirmation->affirmation_text_german;
                      }
                      $notify->notification_msg=$msg;
                      $notify->notification_image = $subImgPath.$notify->notification_image;
                      $filterNotifications[]=$notify;
                      }
                     
                       
                    endforeach;
                    
                    
                    $response = ['success' => true, 'message' =>  __('messages.dataFound'), 'data' => $filterNotifications,'unreadCount'=>$unreadCount ,'code' => Response::HTTP_OK];
                }  else {
                    $response = ['success' => false, 'message' =>  __('messages.dataNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
                }
            } else {
                $response = ['success' => false, 'message' =>  __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
           return parent::finalResponse($response);    
    }

    
     public function changeNotificationStatus(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                
                $notification = $this->notification::where(['id' => $request->id])->first();
                
                if(!empty($notification)) {
                   $notification->notification_read_status=$request->status;
                   $notification->save();
                   
                    $response = ['success' => true, 'message' =>  __('messages.dataUpdatedSuccess'), 'code' => Response::HTTP_OK];
                }  else {
                    $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
                }
            } else {
                $response = ['success' => false, 'message' =>  __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
           return parent::finalResponse($response);     
    }
    public function notificationStatus(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                
                $notification = $this->notification::where(['receiver_id' => $userDetail['id'],'notification_read_status'=>'unread'])->update(['notification_read_status'=>'read']);
            //    foreach($notification as $key => $notify) :
            //        $find=$this->notification::where(['id' => $notify->id])->first();
            //          $find->notification_read_status="read";
            //        $find->save();
            //    endforeach;
                
                $response = ['success' => true, 'message' =>  __('messages.dataUpdatedSuccess'), 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' =>  __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
           return parent::finalResponse($response);     
    }
   
    public function addsubscriptionStatus(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $data = array('payment_token' => $request->paymentToken, 'subscription_status' => 'subscription', 'is_subscription' => $request->tenure, 'subscription_plan' => '', 'subscription_start_date' => utcTime());
                
                $this->user::where(['id' => $userDetail['id']])->update($data);
                
                
                $completeData = $this->user->getUserData($userDetail['id']);

                $response = ['success' => true, 'message' => 'Subscription added successfully', 'data' => $completeData, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => 'User not found', 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
           return parent::finalResponse($response);    
    }

    public function seeAllMusicLibrary(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $imgDir  = '/background_track_img/';
                
                $imgDir2 = '/background_track_audio/';
                // $imgPath = url('/public').$imgDir;
                // $audioPath = url('/public').$imgDir2;
                $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

                $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";

                $backMusicCatID = $request->musiccatId;

                $backgroundAudios = $this->backgroundaudio::where(['background_category_id' => $backMusicCatID]);
                if(isset($request->keyword)){
                    $backgroundAudios=$backgroundAudios->where('background_title', 'like', '%' . $request->keyword . '%');
                }

                $backgroundAudios=$backgroundAudios->offset($request->offset)->limit($request->limit)->get();
        
                if(!empty($backgroundAudios->toArray() )) {
                    foreach($backgroundAudios as $key => $audio) :
                        $backgroundAudios[$key]->background_audio = $audioPath.$audio->background_audio;
                        $backgroundAudios[$key]->background_img   =  ($audio->background_img != "")?$imgPath.$audio->background_img:"";

                        $backgroundAudios[$key]->background_img_first   = ($audio->background_img_first != "")?$imgPath.$audio->background_img_first:"";
                    endforeach;
                }  else {
                    $backgroundAudios = [];
                }
                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $backgroundAudios, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            }   
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
           return parent::finalResponse($response);    
    }
    
    
    public function playTrack(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);
    
            if(!empty($userDetail)) {
                $arr = [
                    'track_id' => $request->trackId,
                    'user_id'  => $userDetail['id']
                ]; 

                $trackArr = $this->playtrack::create($arr);
                
                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $trackArr, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
           return parent::finalResponse($response);     
    }

    public function recentTrackList(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);
    
            if(!empty($userDetail)) {
                $imgDir  = '/background_track_img/';
                // $imgDir2 = '/background_track_audio/';
                // $imgPath = url('/public').$imgDir;
                // $audioPath = url('/public').$imgDir2; 
                $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";
                $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";

                $limit=10;
                $offset = self::pagination($limit,$request);

                if(isset($request->keyword) && !empty($request->keyword) ) {
                    $keyword = $request->keyword;
                    
                    $result = DB::table('user_categories')
                        ->join('tracks', 'user_categories.category_id', '=', 'tracks.track_category_id')
                        ->join('categories', 'user_categories.category_id', '=', 'categories.id')
                        
                        ->join('background_audio', 'tracks.background_music_id', '=', 'background_audio.id')
                        ->join('play_tracks', 'play_tracks.track_id', '=', 'tracks.id')
                        ->select('tracks.id', 'tracks.track_title', 'tracks.track_desc', 'tracks.track_thumbnail','tracks.track_thumbnail_first','tracks.track_thumbnail_second', 'categories.category_name','background_audio.background_audio as background_track_music') 
                        ->where(['play_tracks.user_id' => $userDetail['id'],'tracks.track_status'=>'active'])
                        ->where(function($query) use ($keyword) {
                            $query->where('tracks.track_title', 'like', '%' . $keyword . '%')->orWhere('tracks.track_desc', 'like', '%' . $keyword . '%');
                        })
                        ->groupBy('play_tracks.track_id')
                        ->orderBy('play_tracks.id', 'desc')
                        ->skip($offset)
                        ->take($limit)
                        ->get()->toArray();
                } else {
                   
                 
                        $result = DB::table('user_categories')
                        ->join('tracks', 'user_categories.category_id', '=', 'tracks.track_category_id')
                        ->join('categories', 'user_categories.category_id', '=', 'categories.id')
                        ->join('background_audio', 'tracks.background_music_id', '=', 'background_audio.id')
                        ->join('play_tracks', 'play_tracks.track_id', '=', 'tracks.id')
                        ->select('tracks.id', 'tracks.track_title', 'tracks.track_desc', 'tracks.track_thumbnail','tracks.track_thumbnail_first','tracks.track_thumbnail_second', 'categories.category_name', 'background_audio.background_audio as background_track_music') 
                        ->where(['play_tracks.user_id' => $userDetail['id'],'tracks.track_status'=>'active'])
                        ->groupBy('play_tracks.track_id')
                        ->orderBy('play_tracks.id', 'desc')
                        ->skip($offset)
                        ->take($limit)
                        ->get()->toArray();
                }
               
                if(!empty($result)) {
                    foreach($result as $key => $res) :
                        $trackId = $res->id;
                        $totalDuration = $this->gettotalDuration($trackId);
                        $favStatus  = $this->favouriteaffirmation->favouriteStatus($userDetail['id'], $trackId, $type="track");
                        
                        $result[$key]->total_track_duration   = $totalDuration;
                        // $result[$key]->background_track_img   = $imgPath.$res->background_track_img;
                        $result[$key]->background_track_music = $audioPath.$res->background_track_music;
                        $result[$key]->track_thumbnail        = ($res->track_thumbnail!="")?$imgPath.$res->track_thumbnail:'';
                        $result[$key]->track_thumbnail_first        = ($res->track_thumbnail_first!="")?$imgPath.$res->track_thumbnail_first:'';
                        $result[$key]->track_thumbnail_second        = ($res->track_thumbnail_second!="")?$imgPath.$res->track_thumbnail_second:'';
                        $result[$key]->is_favourite           = $favStatus;
                    endforeach;
                }
                
                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $result, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
           return parent::finalResponse($response);     
    }
    
    public function getBackgroundAudioDetail(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $newArr = array();
                
                $imgDir  = '/background_track_img/';
                $imgDir2 = '/background_track_audio/';
                
                // $imgPath = url('/public').$imgDir;
                // $audioPath = url('/public').$imgDir2;
                $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

                $audioPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";

                $backgroundAudio = $this->backgroundaudio::where(['id' => $request->audioId])->first();
                
                if($backgroundAudio) {
                    $backgroundAudio->background_audio = $audioPath."".$backgroundAudio->background_audio;
                    $backgroundAudio->background_img   = ($backgroundAudio->background_img != "")?$imgPath."".$backgroundAudio->background_img:"";
                    $backgroundAudio->background_img_first   = ($backgroundAudio->background_img_first != "")?$imgPath."".$backgroundAudio->background_img_first:"";

                    $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $backgroundAudio,  'code' => Response::HTTP_OK];
                }  else {
                    $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
                } 
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            }      
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }  
           return parent::finalResponse($response);     
    }
   
    public function redeemedCode(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);
    
            if(!empty($userDetail)) {
                $code = $request->code;

                $referCode = $this->user::where(['invite_code' => $code])->first();  
                $giftCode = $this->giftcode::where(['code' => $code])->first(); 

                if($referCode) {
                    if($userDetail['id']== $referCode->id){
                        
                        $response = ['success' => false, 'message' => __('messages.notRedeemOwnCode'), 'data' => NULL, 'code' => Response::HTTP_OK];
                   }else{
                         $redCode = $this->redeemcode::where(['user_id' => $userDetail['id'], 'code' => $code])->first();
   
                   if($redCode) {
                       
                       $response = ['success' => false, 'message' => __('messages.alreadyRedeemCode'), 'data' => NULL, 'code' => Response::HTTP_OK];
                   }  else { 
                       $userRedemedCodes = $this->redeemcode::where(['user_id' => $userDetail['id']])->count();
                       
                       $redemedCount = $this->redeemcode::where(['code' => $code])->count();
                       
                       if($userRedemedCodes > 9) {
                         
                           $response = ['success' => false, 'message' => __('messages.alreadyRedeemCodeLimit'), 'data' => NULL, 'code' => Response::HTTP_OK];
                       }  else { 
                           
                           if($redemedCount > 9){
                               $response = ['success' => false, 'message' => __('messages.retchRedeemCodeLimit'), 'data' => NULL, 'code' => Response::HTTP_OK];
                           }else{
                           
                           if(($userDetail['is_subscription'] == 'monthly' && ($userDetail['subscription_status'] == 'subscription' || $userDetail['subscription_status'] == 'subscription trial' )) || ($userDetail['is_subscription'] == 'yearly' && ($userDetail['subscription_status'] == 'subscription' || $userDetail['subscription_status'] == 'subscription trial' )) || ($userDetail['is_subscription'] == 'lifetime' && ($userDetail['subscription_status'] == 'subscription' || $userDetail['subscription_status'] == 'subscription trial' )) ) {
                              
                                $response = ['success' => false, 'message' => __('messages.alreadySubscribed'), 'data' => NULL, 'code' => Response::HTTP_OK];
                           }  else { 
                            
                                   $data = array(
                                       'user_id'    => $userDetail['id'],
                                       'code'       => $code,
                                       'created_at' => utcTime()
                                   );
               
                                   $result = $this->redeemcode::create($data);
                               
                                   $lastInsertId = $result->id;
                                   
                                   if(empty($userDetail['is_subscription'])){
                                          $dt = utcTime();
                                  }else{
                                      if(!empty($userDetail['subscription_last_date'])){
                                
                                          $singleUtcTime = utcTime();
                                          $utctimeStamp          = strtotime($singleUtcTime); 
                                          $subscriptiontimeStamp = strtotime($userDetail['subscription_last_date']); 
                                           if($utctimeStamp>$subscriptiontimeStamp){
                                               $dt = utcTime();
                                           }else{
                                            //    $dt = $userDetail['subscription_last_date'];
                                               $dt = date('Y-m-d H:i:s', strtotime($userDetail['subscription_last_date']. ' +1 days'));
                                           }
                                       
                                       }else{
                                           $dt = utcTime();
                                       }
                                  } 
                                  
                                   $accepted_invitations=$userDetail['accepted_invitations']+1;
                                   $updatedTime = date('Y-m-d H:i:s', strtotime($dt. ' +6 days'));
                                   $total_days=$userDetail['total_days']+7;
                                   $dataArr = array('subscription_status' => 'trial', 'accepted_invitations' => $accepted_invitations,'total_days' => $total_days, 'is_subscription' => '7days', 'subscription_last_date' => $updatedTime);
                                   
                                   $this->user::where(['id' => $userDetail['id']])->update($dataArr);
                                
                                  
                                //   give free trail sender
                                  
                                    if(($referCode->is_subscription == 'monthly' && ($referCode->subscription_status == 'subscription'|| $referCode->subscription_status == 'subscription trial' )) || ($referCode->is_subscription == 'yearly' && ($referCode->subscription_status == 'subscription' || $referCode->subscription_status == 'subscription trial' )) || ($referCode->is_subscription == 'lifetime' && ($referCode->subscription_status == 'subscription'|| $referCode->subscription_status == 'subscription trial' )) ) {
                                        
                                    }else{
                                      if(empty($referCode->is_subscription)){
                                          $dt = utcTime();
                                      }else{
                                      
                                          if(!empty($referCode->subscription_last_date)){
                                
                                                  $singleUtcTime = utcTime();
                                                  $utctimeStamp          = strtotime($singleUtcTime); 
                                                  $subscriptiontimeStamp = strtotime($referCode->subscription_last_date); 
                                               
                                              if($utctimeStamp>$subscriptiontimeStamp){
                                                  $dt = utcTime();
                                              }else{
                                                //   $dt = $referCode->subscription_last_date;
                                                  $dt = date('Y-m-d H:i:s', strtotime($referCode->subscription_last_date. ' +1 days'));
                                              }
                                       
                                          }else{
                                              $dt = utcTime();
                                          }
                                  } 
                                   
                                  $updatedTime = date('Y-m-d H:i:s', strtotime($dt. ' +6 days'));
                                   
                                  $total_days=$referCode->total_days+7;
                                  $dataArr = array('subscription_status' => 'trial', 'is_subscription' => '7days','total_days' => $total_days, 'subscription_last_date' => $updatedTime);
                                  $this->user::where(['id' => $referCode->id])->update($dataArr);
                                }
                                   
                                   
                                   
                                //    $updateduserData = $this->user::where(['id' => $userDetail['id']])->first();
                                   $updateduserData =  $this->user->getUserData($userDetail['id']);
                                   $response = ['success' => true, 'message' => __('messages.subscriptionStarted'), 'data' => $updateduserData, 'code' => Response::HTTP_OK];
                               
                           } 
                         }
                           
                         
                        }    
                      }
                   
                   }
                }else if($giftCode){
                    if($giftCode->is_used == 1){
                        $response = ['success' => false, 'message' => __('messages.alreadyRedeemCode'), 'data' => NULL, 'code' => Response::HTTP_OK];
                   }else{
                        if(($userDetail['is_subscription'] == 'monthly' && ($userDetail['subscription_status'] == 'subscription' || $userDetail['subscription_status'] == 'subscription trial' )) || ($userDetail['is_subscription'] == 'yearly' && ($userDetail['subscription_status'] == 'subscription' || $userDetail['subscription_status'] == 'subscription trial' )) || ($userDetail['is_subscription'] == 'lifetime' && ($userDetail['subscription_status'] == 'subscription' || $userDetail['subscription_status'] == 'subscription trial' )) ) {
                                    
                            $response = ['success' => false, 'message' => __('messages.alreadySubscribed'), 'data' => NULL, 'code' => Response::HTTP_OK];
                        }  else { 
                            
                            if(empty($userDetail['is_subscription'])){
                                    $dt = utcTime();
                            }else{
                                if(!empty($userDetail['subscription_last_date'])){
                        
                                    $singleUtcTime = utcTime();
                                    $utctimeStamp          = strtotime($singleUtcTime); 
                                    $subscriptiontimeStamp = strtotime($userDetail['subscription_last_date']); 
                                    if($utctimeStamp>$subscriptiontimeStamp){
                                        $dt = utcTime();
                                    }else{
                                    //    $dt = $userDetail['subscription_last_date'];
                                        $dt = date('Y-m-d H:i:s', strtotime($userDetail['subscription_last_date']. ' +1 days'));
                                    }
                                
                                }else{
                                    $dt = utcTime();
                                }
                            } 
                            
                            if($giftCode->type=="30days"){
                                $updatedTime = date('Y-m-d H:i:s', strtotime($dt. ' +29 days'));
                                $dataArr = array('subscription_status' => 'gift code', 'is_subscription' => 'monthly', 'subscription_last_date' => $updatedTime);
                            
                            }else if($giftCode->type=="12months"){
                                $updatedTime = date('Y-m-d H:i:s', strtotime($dt. ' +364 days'));
                                $dataArr = array('subscription_status' => 'gift code', 'is_subscription' => 'yearly', 'subscription_last_date' => $updatedTime);

                            }else{
                                $updatedTime = date('Y-m-d H:i:s', strtotime($dt. ' +6 days'));
                                $dataArr = array('subscription_status' => 'gift code', 'is_subscription' => '7days', 'subscription_last_date' => $updatedTime);
                            }
                           
                           
                            
                            $this->user::where(['id' => $userDetail['id']])->update($dataArr);
                          
                            $updateGiftCode = $this->giftcode::where(['code' => $code])->first(); 
                            $updateGiftCode->is_used=1;
                            $updateGiftCode->used_by=$userDetail['id'];
                            $updateGiftCode->save();

                            $updateduserData =  $this->user->getUserData($userDetail['id']);

                            /* START FLUENT CRM  */

                            $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                        
                            $fluentKey = "ec203536-f4eb-414d-bb3b-6ac9c6990d6d";
                            
                            $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                            
                            $crmArr = array('first_name' => $userDetail['first_name'], 'email' => $userDetail['email'], 'gender' => $userDetail['gender'], 'language' => ($userDetail['language']=="en")?"English":"German", 'age' => $userDetail['min_age']."-".$userDetail['max_age']);
                            
                            $headers = array (
                            'Authorization : BASIC '.env("FLUENT_CRM_USERNAME","Apps Developer").':'.env("FLUENT_CRM_PASSWORD","70qx Xzys YjD6 q1tz Ql8X FgFi"),
                            'Content-Type: application/json'
                            );
                            
                            $ch = curl_init ();
                            curl_setopt ( $ch, CURLOPT_URL, $completeUrl );
                            curl_setopt ( $ch, CURLOPT_POST, true );
                            curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
                            curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
                            curl_setopt ( $ch, CURLOPT_POSTFIELDS, json_encode ( $crmArr ) );
                            
                            $result = curl_exec ( $ch );

                            /* END FLUENT CRM  */


                            $response = ['success' => true, 'message' => __('messages.subscriptionStarted'), 'data' => $updateduserData, 'code' => Response::HTTP_OK];
                               
                        }
                   }
                }else  {
                    $response = ['success' => false, 'message' => __('messages.redeemCodeNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
                }    
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
           return parent::finalResponse($response);     
    }
   
  
}
