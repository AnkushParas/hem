<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Exception;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
class AuthController extends Controller
{
    
    public function register(Request $request)
    {
        try {
        
            $userData = $this->user::where(['email' => $request->email])->first();
            
            $otp = substr(str_shuffle("0123456789"), 0, 4);
            
            if(!empty($userData)) {
                
                $response = ['success' => false, 'message' => __('messages.userExists'), 'data' => NULL, 'code' => Response::HTTP_OK];  
            }   else  {
                $removeOldToken=$this->user::where('device_token',$request->devtoken)->update(['device_token'=>null]);

                $user = $this->user::create([
                    'first_name'      => $request->name,
                    'email'           => $request->email,
                    'password'        => bcrypt($request->password),
                    'gender'          => $request->gender,
                    'min_age'         => $request->min,
                    'max_age'         => $request->max,
                    'device_id'       => $request->devId,
                    'device_name'       => $request->device_name??null,    
                    'device_type'     => $request->devtype,
                    'device_token'    => $request->devtoken,
                    'language'        => $request->language??"de",
                    'email_otp'       => $otp,
                    'user_type'       => 'normal',
                    'social_type'     => '',
                    'invite_code'     => $this->random_code(6),
                    'is_subscription' => '',
                    'timezone'        => $request->timezone,
                    'last_login_at'      => utcTime(),
                    'created_at'      => utcTime()
                ]); 

                $lastInsertId = $user->id;
                
                if(isset($request->choice) && !empty($request->choice) ) {
                    $choiceArr = explode (",", $request->choice);
                    
                    foreach($choiceArr as $choice) :
                        $choiceData = array(
                            'user_id'     => $lastInsertId,
                            'choice_id'   => $choice
                        );
                        $this->userchoice::create($choiceData);
                    endforeach;
                }    
                
                $catArr = explode (",", $request->category);
                
                foreach($catArr as $cat) :
                    $data = array(
                        'user_id'     => $lastInsertId,
                        'category_id' => $cat
                    );
                    $this->usercategory::create($data);
                endforeach;
                
                if(isset($request->subcategory) && !empty($request->subcategory) ) {
                    $subcatArr = explode (",", $request->subcategory);
                    
                    foreach($subcatArr as $subcat) :
                        $subCatdata = array(
                            'user_id'     => $lastInsertId,
                            'sub_category_id' => $subcat
                        );
                        $this->usersubcategory::create($subCatdata);
                    endforeach;
                }

                $token = parent::createEncodeToken($request->email, $request->password);
                
                $affList = parent::getaffirmationofthedayList($lastInsertId);
               
                if(!empty($affList)) {
                    $arrList = implode(",", array_column($affList, "id"));
                    shuffle($affList);
                    $firstArr = $affList[0];
    
                    $affData = array(
                        'affirmation_id'   => $firstArr->id,
                        'affirmation_list' => $arrList,
                        'affirmation_img'  => 'defaultImg.jpeg', 
                        'user_id'          => $lastInsertId,
                        'created_at'       => utcTime()
                    );
                }  else {
                    $affData = $this->affirmation::where('status','active')->limit(3)->get()->toArray();
                    $arrList = implode(",", array_column($affData, "id"));

                    $affData = array(
                        'affirmation_id'   => $arrList[0],
                        'affirmation_list' => $arrList,
                        'affirmation_img'  => 'defaultImg.jpeg', 
                        'user_id'          => $lastInsertId,
                        'created_at'       => utcTime()
                    );
                }
                
                $this->affirmationofday->create($affData);
                
                $this->usertoken::create([
                    'user_id' => $lastInsertId,
                    'token' => $token,
                ]);

            
                /* START OTP E-MAIL VERIFICATION */
                    $email = $request->email;
                    $dataArr['blade'] = 'signup';
                    $dataArr['language'] = $request->language??"de";
                    if(isset($request->language) && $request->language=="de"){
                    $dataArr['subject'] = 'Bestätige jetzt deine E-Mail, um die Anmeldung abzuschließen';
                    $dataArr['title'] = 'Deine Anmeldung in der HighEnergyMind App'; 
                    }else{
                    $dataArr['subject'] = 'Confirm your email now to complete the registration';
                    $dataArr['title'] = 'Your registration in the HighEnergyMind app';
                    }
                   
                    $dataArr['first_name'] = $request->name;
                    $dataArr['otp'] = $otp;
                    $message  = 'Here is your updated username and password';
                    $dataArr['message'] = $message;
                   
                    // parent::sendEmail($email,$dataArr);
                   
                     $type = 1;
                     parent::sendGridEmail($email, $type, $dataArr);
                    
                /* END OTP E-MAIL VERIFICATION */
                $updateduserData = $this->user->getUserData($lastInsertId);
                $response = ['success' => true, 'message' => __('messages.registerSuccess'), 'data' => $updateduserData, 'token' => $token, 'code' => Response::HTTP_OK];  
            } 
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    } 

    public function sendFluentcrmMail(Request $request)
{
    try {
        $chunkSize = 10; // Adjust based on your server memory limits
        
        $this->user::where('is_fluentcrm_mail', 0)->chunk($chunkSize, function ($userData) {
             
            foreach ($userData as $user) {
                
                    $createdAt = $user->created_at;
                    $updateddate = Carbon::parse($createdAt)->addMinutes(10);
                    
                    $now=utcTime();
                    $formattedDate = $updateddate->format('Y-m-d H:i:s'); 
                    
                if($updateddate<$now){
                
                    /* START FLUENT CRM  */
                    $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                    $fluentKey = env('FLUENT_CRM_SIGNUP_HASH',"8e0d8e21-7777-44fe-83f4-f783ec39470d");
                    
                    $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                    
                    $crmArr = array('first_name' => $user->first_name, 'email' => $user->email, 'gender' => $user->gender, 'language' => ($user->language=="en")?'English':'German', 'age' => $user->min_age."-".$user->max_age);
            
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

                    $user->is_fluentcrm_mail=1;
                    $user->save();

                }
            }
        });

        $response = ['success' => true, 'code' => Response::HTTP_OK];
    } catch (Exception $e) {
        $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()];
    }

    return parent::finalResponse($response);
}

 
    public function login(Request $request)
    {
        try {
           
            $userData = $this->user::where(['email' => $request->email])->first();
            
            if(!empty($userData)) {
                
                if($userData->user_type == "social"){
                    $response = ['success' => false, 'message' =>  __('messages.userWithSocialLogin'), 'data' => NULL, 'code' => Response::HTTP_OK];  
                     return parent::finalResponse($response);
                }

                $token = parent::createEncodeToken($request->email, $request->password);
              
                if($token != 400) {

                    // $this->userlogin::create([
                    //     'email' => $userData->email,
                    //     'user_id' => $userData->id,
                    //     'time' => utcTime(),
                    // ]);

                    //Credentials Case
                    $completeData = $this->user->getUserData($userData->id);
                   
                    $oldTokens=$this->usertoken::where('user_id',$completeData->id)->get();
                    foreach ($oldTokens as $oldToken) {
                        
                        if(!empty($oldToken->token)){
                           
                            try {
                                if (JWTAuth::setToken($oldToken->token)->check()) {
                                        JWTAuth::invalidate($oldToken->token);
                                        $this->usertoken::where('id',$oldToken->id)->delete();
                                } else {
                                        $this->usertoken::where('id',$oldToken->id)->delete();
                                }
                            } catch (\Exception $e) {
                                $this->usertoken::where('id',$oldToken->id)->delete();
                            }
                        }else{
                            $this->usertoken::where('id',$oldToken->id)->delete();
                        }
                        
                    }
                   
                    $checkToken=$this->usertoken::where('user_id',$completeData->id)->where('token',$token)->first();
                    if(empty($checkToken)){
                         $this->usertoken::create([
                            'user_id' => $completeData->id,
                            'token' => $token,
                        ]);
                    }
                   
                    
                    if($userData->is_email_verify == 1) {
                        //Email Verified Case
                        if($userData->is_user_active == 'active') {

                            $removeOldToken=$this->user::where('device_token',$request->devtoken)->update(['device_token'=>null]);
                            //User Active Case
                            $data = array(
                                'device_id'    => $request->devId,
                                'device_name'       => $request->device_name??null,    
                                'device_type'  => $request->devtype,
                                'device_token' => $request->devtoken,
                                'timezone'     => $request->timezone
                            );
                            
                            $this->user::where(['id' => $userData->id])->update($data);
                            
                            $response = ['success' => true, 'message' => __('messages.loginSuccess'), 'token' => $token, 'data' => $completeData, 'code' => Response::HTTP_OK];
                        } else {
                            $response = ['success' => false, 'message' => __('messages.accountSuspend'), 'data' => NULL, 'code' => Response::HTTP_OK];   
                        }
                    }  else {
                        //Email Not Verified Case

                        $otp = substr(str_shuffle("0123456789"), 0, 4);
                        $data = array(
                            'email_otp'       => $otp,
                        );
                        
                    /* START OTP E-MAIL VERIFICATION */
                        $email = $request->email;
                        $dataArr['blade'] = 'signup';
                        $dataArr['language'] = $userData->language??"de";
                        if(isset($userData->language) && $userData->language=="de"){
                        $dataArr['subject'] = 'Bestätige jetzt deine E-Mail, um die Anmeldung abzuschließen';
                        $dataArr['title'] = 'Deine Anmeldung in der HighEnergyMind App'; 
                        }else{
                        $dataArr['subject'] = 'Confirm your email now to complete the registration';
                        $dataArr['title'] = 'Your registration in the HighEnergyMind app';
                        }
                    
                        $dataArr['first_name'] = $userData->first_name;
                        $dataArr['otp'] = $otp;
                        $message  = 'Here is your updated username and password';
                        
                        $dataArr['message'] = $message;

                        // parent::sendEmail($email,$dataArr);
                        
                        $type = 1;
                        parent::sendGridEmail($email, $type, $dataArr);

                    /* END OTP E-MAIL VERIFICATION */

                        $this->user::where(['id' => $userData->id])->update($data);
                        $response = ['success' => true, 'message' => __('messages.emailNotVerify'), 'token' => $token, 'data' => $completeData, 'code' => Response::HTTP_OK];
                    }     
                }  else {
                    $response = ['success' => false, 'message' => __('messages.incorrectCredentials'), 'data' => NULL, 'code' => Response::HTTP_OK];    
                }    
            }   else  {
                $response = ['success' => false, 'message' =>  __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];                       
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
            return parent::finalResponse($response);
    }
    
    public function resendOtp(Request $request)
    {
        try {
           
            $userData = $this->user::where(['email' => $request->email])->first();
            
            if(!empty($userData)) {
                
                  //Email Not Verified Case

                  $otp = substr(str_shuffle("0123456789"), 0, 4);
                  $data = array(
                      'email_otp'       => $otp,
                  );
                  
              /* START OTP E-MAIL VERIFICATION */
                  $email = $request->email;
                  $dataArr['blade'] = 'signup';
                  $dataArr['language'] = $userData->language??"de";
                  if(isset($userData->language) && $userData->language=="de"){
                  $dataArr['subject'] = 'Bestätige jetzt deine E-Mail, um die Anmeldung abzuschließen';
                  $dataArr['title'] = 'Deine Anmeldung in der HighEnergyMind App'; 
                  }else{
                  $dataArr['subject'] = 'Confirm your email now to complete the registration';
                  $dataArr['title'] = 'Your registration in the HighEnergyMind app';
                  }
              
                  $dataArr['first_name'] = $userData->first_name;
                  $dataArr['otp'] = $otp;
                  $message  = 'Here is your updated username and password';
                  $dataArr['message'] = $message;
                  
                //   parent::sendEmail($email,$dataArr);
                
                    $type = 1;
                    parent::sendGridEmail($email, $type, $dataArr);
              
                /* END OTP E-MAIL VERIFICATION */

                  $this->user::where(['id' => $userData->id])->update($data);
                  $response = ['success' => true, 'message' => __('messages.otpSent'), 'code' => Response::HTTP_OK];
                     
                   
            }   else  {
                $response = ['success' => false, 'message' =>  __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];                       
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        } 
            return parent::finalResponse($response);
    }

    public function getProfile(Request $request)
    {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                $updateduserData = $this->user->getUserData($userDetail['id']);

                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $updateduserData,  'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }

    public function logOut(Request $request)
    {
        try {

            $userDetail = parent::decodeToken($request->token);
            $this->user::where('id',$userDetail['id'])->update(['device_token'=>null,'device_type'=>'','device_id'=>null]);
            $result = parent::UserLogOut($request->token);
            
            if($result == 1) {
                $response = ['success' => true, 'message' => __('messages.logoutSuccess'), 'data' => NULL, 'code' => Response::HTTP_OK];
            }  else {
                $response = ['success' => false, 'message' => __('messages.wrong'), 'data' => NULL, 'code' => Response::HTTP_INTERNAL_SERVER_ERROR];
            }
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }       
            return $this->finalResponse($response);
    }
    
    public function socialRegister(Request $request) {
        try {
            $socialId = $request->socialId; 

            $userData = $this->user::where(['social_id' => $socialId])->first();
        
            if($userData) {
                $response = ['success' => false, 'message' => __('messages.userExists'), 'data' => NULL, 'code' => Response::HTTP_OK];
            }  else {
                $emailData = $this->user::where(['email' => $request->email])->first();
                
                if($emailData) {
                    $response = ['success' => false, 'message' => __('messages.emailExists'), 'data' => NULL, 'code' => Response::HTTP_OK];
                } else { 
                    $otp = substr(str_shuffle("0123456789"), 0, 4);
                    
                    $pwd = "highEnergyMind".$socialId."@*&)($%#";
                    $removeOldToken=$this->user::where('device_token',$request->devtoken)->update(['device_token'=>null]);

                    $user = $this->user::create([
                        'first_name'      => $request->name,
                        'email'           => $request->email,
                        'password'        => bcrypt($pwd),
                        'gender'          => $request->gender,
                        'min_age'         => $request->min,
                        'max_age'         => $request->max,
                        'device_id'       => $request->devId,
                        'device_name'       => $request->device_name??null,    
                        'device_type'     => $request->devtype,
                        'device_token'    => $request->devtoken,
                        'email_otp'       => $otp,
                        'user_type'       => 'social',
                        'language'        => $request->language??"de",
                        'social_type'     => $request->socialtype,
                        'social_id'       => $request->socialId,
                        'invite_code'     => $this->random_code(6),
                        'is_subscription' => '',
                        'created_at'      => utcTime()
                    ]); 
    
                    $lastInsertId = $user->id;
                    
                    $data = array(
                        'email_otp'       => '',
                        'is_email_verify' => 1,
                        'is_user_active'  => 'active'
                    );
                        
                    $this->user::where(['id' => $lastInsertId])->update($data);
                    
                    if(isset($request->choice) && !empty($request->choice) ) {
                        $choiceArr = explode (",", $request->choice);
                        
                        foreach($choiceArr as $choice) :
                            $choiceData = array(
                                'user_id'     => $lastInsertId,
                                'choice_id'   => $choice
                            );
                            $this->userchoice::create($choiceData);
                        endforeach;
                    }    
                    
                    $catArr = explode (",", $request->category);
                    
                    foreach($catArr as $cat) :
                        $data = array(
                            'user_id'     => $lastInsertId,
                            'category_id' => $cat
                        );
                        $this->usercategory::create($data);
                    endforeach;
                    
                    if(isset($request->subcategory) && !empty($request->subcategory) ) {
                        $subcatArr = explode (",", $request->subcategory);
                        
                        foreach($subcatArr as $subcat) :
                            $subCatdata = array(
                                'user_id'         => $lastInsertId,
                                'sub_category_id' => $subcat
                            );
                            $this->usersubcategory::create($subCatdata);
                        endforeach;
                    }
    
                    $token = parent::createEncodeToken($request->email, $pwd);
                    
                    $affList = parent::getaffirmationofthedayList($lastInsertId);
               
                    if(!empty($affList)) {
                        $arrList = implode(",", array_column($affList, "id"));
                        shuffle($affList);
                        $firstArr = $affList[0];
        
                        $affData = array(
                            'affirmation_id'   => $firstArr->id,
                            'affirmation_list' => $arrList,
                            'affirmation_img'  => 'defaultImg.jpeg', 
                            'user_id'          => $lastInsertId,
                            'created_at'       => utcTime()
                        );
                    }  else {
                        $affData = $this->affirmation::where('status','active')->limit(3)->get()->toArray();
                        $arrList = implode(",", array_column($affData, "id"));
    
                        $affData = array(
                            'affirmation_id'   => $arrList[0],
                            'affirmation_list' => $arrList,
                            'affirmation_img'  => 'defaultImg.jpeg', 
                            'user_id'          => $lastInsertId,
                            'created_at'       => utcTime()
                        );
                    }
                    
                    $this->affirmationofday->create($affData); 
                    
                    $this->usertoken::create([
                        'user_id' => $lastInsertId,
                        'token' => $token,
                    ]);


                        /* START FLUENT CRM  */
                        // $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                        // $fluentKey = env('FLUENT_CRM_SIGNUP_HASH',"8e0d8e21-7777-44fe-83f4-f783ec39470d");
                        
                        // $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                        
                        // $crmArr = array('first_name' => $request->name, 'email' => $request->email, 'gender' => $request->gender, 'language' => 'English', 'age' => $request->min."-".$request->max, 'status' => 'pending');
                
                        // $headers = array (
                        //   'Authorization : BASIC '.env("FLUENT_CRM_USERNAME","Apps Developer").':'.env("FLUENT_CRM_PASSWORD","70qx Xzys YjD6 q1tz Ql8X FgFi"),
                        //   'Content-Type : application/json'
                        // );
                        
                        // $ch = curl_init ();
                        // curl_setopt ( $ch, CURLOPT_URL, $completeUrl );
                        // curl_setopt ( $ch, CURLOPT_POST, true );
                        // curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
                        // curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
                        // curl_setopt ( $ch, CURLOPT_POSTFIELDS, json_encode ( $crmArr ) );
                        
                        // $result = curl_exec ( $ch );
                        /* END FLUENT CRM  */
    
                    $updateduserData = $this->user->getUserData($lastInsertId);
                    
                    $response = ['success' => true, 'message' => __('messages.registerSuccess'), 'data' => $updateduserData, 'token' => $token, 'code' => Response::HTTP_OK];
                }
            }
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }       
            return $this->finalResponse($response);    
    }

    public function socialLogin(Request $request) {
        try {
            $socialId = $request->socialId; 

            $userData = $this->user::where(['social_id' => $socialId])->first();
        
            if($userData) {
                if($userData->is_user_active == 'active') {
                    $socialId = $userData->social_id;
                    $pwd = "highEnergyMind".$socialId."@*&)($%#";
                    $removeOldToken=$this->user::where('device_token',$request->devtoken)->update(['device_token'=>null]);

                    $data = array(
                        'device_id'    => $request->devId,
                        'password'        => bcrypt($pwd),
                        'device_name'       => $request->device_name??null,    
                        'device_type'  => $request->devtype,
                        'device_token' => $request->devtoken,
                        'timezone'     => $request->timezone
                    );
                            
                    $this->user::where(['id' => $userData->id])->update($data);
                    
                    $token = parent::createEncodeToken($userData->email, $pwd);
                    $updateduserData = $this->user->getUserData($userData->id);
                    
                    $oldTokens=$this->usertoken::where('user_id',$updateduserData->id)->get();
                    foreach ($oldTokens as $oldToken) {
                         try {
                            if (JWTAuth::setToken($oldToken->token)->check()) {
                                    JWTAuth::invalidate($oldToken->token);
                                    $this->usertoken::where('id',$oldToken->id)->delete();
                            } else {
                                    $this->usertoken::where('id',$oldToken->id)->delete();
                            }
                        } catch (\Exception $e) {
                            $this->usertoken::where('id',$oldToken->id)->delete();
                        }
                        
                    }

                    $checkToken=$this->usertoken::where('user_id',$updateduserData->id)->where('token',$token)->first();
                    if(empty($checkToken)){
                        $this->usertoken::create([
                            'user_id' => $updateduserData->id,
                            'token' => $token,
                        ]);
                    }
                    
                    
                    $response = ['success' => true, 'message' => __('messages.loginSuccess'), 'data' => $updateduserData, 'token' => $token, 'code' => Response::HTTP_OK];
                } else {
                    $response = ['success' => false, 'message' => __('messages.accountSuspend'), 'data' => NULL, 'code' => Response::HTTP_OK];   
                }    
            }  else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];
            }
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }       
            return $this->finalResponse($response);    
    }
    
    
    public function deleteAccount(Request $request) {
        try {
            $userDetail = parent::decodeToken($request->token);

            if(!empty($userDetail)) {
                //$updateduserData = $this->user->getUserData($userDetail['id']);
                $this->contact::where('user_id', $userDetail['id'])->delete();
                $this->affirmationofday::where('user_id', $userDetail['id'])->delete();
                $this->notificationreminder::where('user_id', $userDetail['id'])->delete();
                $this->usercategory::where('user_id', $userDetail['id'])->delete();
                $this->userchoice::where('user_id', $userDetail['id'])->delete();
                $this->usersubcategory::where('user_id', $userDetail['id'])->delete();
               
                 /* START FLUENT CRM  */

                 $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                 $fluentKey = "dc8732aa-cb4c-4403-ae8d-9576eb427921";
                 
                 $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                 
                 $crmArr = array('first_name' => $userDetail['first_name'], 'email' => $userDetail['email'], 'gender' => $userDetail['gender'], 'language' => ($userDetail['language']=="en")?"English":"German", 'age' => $userDetail['min_age']."-".$userDetail['max_age'], 'status' => 'Unsubscribed','detach_tags' => ['SUBSCRIPTION: Ended']);
                 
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

                $this->user::where('id', $userDetail['id'])->delete();
                $response = ['success' => true, 'message' => __('messages.accountDeleted'), 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }       
            return $this->finalResponse($response);    
    }

}
