<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Exception;

use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

use Aws\S3\S3Client;
use Aws\Exception\AwsException;
use Illuminate\Support\Arr;
use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;
use Illuminate\Support\Facades\Http;
use App\Models\User;
class ApiController extends Controller
{
    public function getChoices() {
        try {
            $choiceData = $this->choice::All()->toArray();

            if(!empty($choiceData)) {
                $dir = '/choices/';
                // $imgPath = url('/public').$dir;
                $imgPath="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/choices/";
       
                foreach($choiceData as $key => $choice) :
                    $choiceData[$key]['choice_img_path'] = $imgPath.$choice['choice_img'];
                    $choiceData[$key]['choice_img_active_path'] = $imgPath.$choice['choice_img_active'];
                endforeach;
                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $choiceData, 'code' => Response::HTTP_OK];
            }  else {
                $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => [], 'code' => Response::HTTP_OK];
            }
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);    
    }
    
    public function getCategories() {
        try {
            $catsData = $this->category::where(['category_status' => 'active'])->get()->toArray();

            if(!empty($catsData)) {
                $dir = '/categories/';
                // $imgPath = url('/public').$dir;
                $imgPath="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/categories/";
       
                
                foreach($catsData as $key => $cat) :
                    $catsData[$key]['category_img_path'] = $imgPath.$cat['category_img'];
                    $catsData[$key]['category_img_active_path'] = $imgPath.$cat['category_img_active'];
                endforeach;
                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $catsData, 'code' => Response::HTTP_OK];
            }  else {
                $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => [], 'code' => Response::HTTP_OK];
            }
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);    
    }
    
    public function getSubCategories(Request $request) {
        try {
            $subCatsData = $this->subcategory::where(['category_id' => $request->categoryId])->get()->toArray();

            if(!empty($subCatsData)) {
                $dir = '/subcategories/';
                // $imgPath = url('/public').$dir;
                $imgPath="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/subcategories/";
                
                foreach($subCatsData as $key => $subcat) :
                    $subCatsData[$key]['sub_category_img_path'] = $imgPath.$subcat['sub_category_img'];
                endforeach;
                
                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $subCatsData, 'code' => Response::HTTP_OK];
            }  else {
                $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => [], 'code' => Response::HTTP_OK];
            }
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);    
    }
    
    public function forgotPassword(Request $request) {
        try {
            $userDetail = $this->user->getUserData($request->email);

            if(!empty($userDetail)) {
                $otp = substr(str_shuffle("0123456789"), 0, 4);
                
                $data =  array(
                    'email_otp' => $otp,
                );
                
                //$request->type = 1/2 /(1=forgot password, 2=resend Otp)
                /* START OTP E-MAIL VERIFICATION */
                    $email = $request->email;
                    if(isset($userDetail->language)&& $userDetail->language=="de"){
                       $subject="Passwort zurücksetzen";
                       $title="Passwort zurücksetzen";
                       
                    }else{
                       $subject="Reset password";
                       $title="Reset password";  
                    }
                    if($request->type == 1) {
                        $dataArr['blade']   = 'forgot';
                        $dataArr['language'] =$userDetail->language??"en";
                        $dataArr['subject'] = $subject;
                        $dataArr['title']   = $title;
                    }  else {
                        $dataArr['blade']   = 'resend';
                        $dataArr['language'] =$userDetail->language??"en";
                        $dataArr['subject'] = $subject;
                        $dataArr['title']   = $title;
                    } 
                    
                    $dataArr['first_name'] = $userDetail->first_name;
                    $dataArr['otp'] = $otp;
                    $message  = 'Here is your updated username and password';
                    $dataArr['message'] = $message;
                    // parent::sendEmail($email,$dataArr);

                    $type = 2;
                    parent::sendGridEmail($email, $type, $dataArr);

                /* END OTP E-MAIL VERIFICATION */
                    
                $this->user::where(['id' => $userDetail->id])->update($data);
                
                $updateduserData = $this->user->getUserData($userDetail->id);

                $response = ['success' => true, 'message' => __('messages.otpSent'), 'data' => $updateduserData,  'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);    
    }
    
    public function emailVerification(Request $request)
    {
        try {
            $userData = $this->user::where(['email' => $request->email])->first();

            if(!empty($userData)) {
                if($userData->email_otp == $request->otp) {
                    $data =  array(
                        'email_otp' => '',
                        'is_email_verify' => 1,
                        'is_user_active' => 'active',
                    );
                    
                    $this->user::where(['id' => $userData->id])->update($data);

                    $updateduserData = $this->user->getUserData($userData->id);
                    
                    $response = ['success' => true, 'message' => __('messages.otpVerifiedSuccess'), 'data' => $updateduserData,  'code' => Response::HTTP_OK];
                }  else {
                    $response = ['success' => false, 'message' => __('messages.otpVerifiedFailed'), 'data' => NULL, 'code' => Response::HTTP_OK];   
                } 
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }
    
    public function resetPassword(Request $request)
    {
        try {
            $userDetail = $this->user::where(['email' => $request->email])->first();

            if(!empty($userDetail)) {
                $pwd = $request->pwd;

                $data =  array(
                    'password' => bcrypt($pwd),
                );
                
                $this->user::where(['id' => $userDetail->id])->update($data);
                    
                $response = ['success' => true, 'message' => __('messages.changePasswordSuccess'), 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }

    public function getFaqs(Request $request)
    {
        try {
            $faqs = $this->faq::orderBy('question','asc')->get()->toArray();

            if(!empty($faqs)) {
                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $faqs, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }
    
    public function getpageContent(Request $request)
    {
        try {
            $pageContent = $this->page::where(['url' => $request->page])->first();

            if($pageContent) {
                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $pageContent, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }
    public function getSpeakers(Request $request)
    {
        try {
            $pageContent = $this->speaker::orderBy('speaker_type','asc')->get();

            if($pageContent) {
                $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $pageContent, 'code' => Response::HTTP_OK];
            } else {
                $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => NULL, 'code' => Response::HTTP_OK];    
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }
    

     public function changeAffDay() {
        // $currentUtcTime = utcTime();
        // $utcAr = explode(' ', $currentUtcTime);

        // DB::table('affirmation_of_days')->whereDate('created_at','!=',$utcAr[0])->orderBy('id')->chunk(10, function ($allRecord) use ($currentUtcTime) {

        //     foreach($allRecord as $record) :
             
        //             $lastValue = $record->affirmation_id;
        //             $affArr = explode (",", $record->affirmation_list);
        //             $nextValue = getNextValue($affArr, $lastValue);
                    
                   

        //             if (!empty($affArr)) {
        //                 $attempts = count($affArr); 
        //                 $checkedValues = 0; 
                    
        //                 while ($checkedValues < $attempts) {
        //                     $checkaff = DB::table('affirmations')
        //                                   ->where('id', $nextValue)
        //                                   ->where('status', 'active')
        //                                   ->first();

                        
                    
        //                     if (!empty($checkaff)) {
        //                         break;
        //                     }
                    
        //                     $nextValue = getNextValue($affArr, $nextValue);
        //                     $checkedValues++; 
        //                 }
                    
        //                 if ($checkedValues >= $attempts) {
                          
        //                     $nextValue = ''; 

                           
        //                 }
        //             } else {
                       
        //                 $nextValue = ''; 
                       
        //             }

        //             $affList = parent::getaffirmationofthedayList($record->user_id);
                    
        //             shuffle($affList);
        //             $arrList = implode(",", array_column($affList, "id"));
                   
        //             $data = array(
        //                 'affirmation_id'   => $nextValue,
        //                 'affirmation_list' => $arrList,
        //                 'created_at'       => $currentUtcTime
        //             );

                    
        //             $this->affirmationofday::where(['id' => $record->id])->update($data); 
                 
        //     endforeach;
        // });
    }

    public function reloadAffDay(Request $request) {
        try {
            
            $userDetail = parent::decodeToken($request->token);
            $currentUtcTime = utcTime();
            if(!empty($userDetail)) {
                $record= $this->affirmationofday::where(['user_id' => $userDetail['id']])->first();
                if($record){

                    $lastValue = $record->affirmation_id;
                    $affArr = explode (",", $record->affirmation_list);
                    $nextValue = getNextValue($affArr, $lastValue);
                    
                   
    
                    if (!empty($affArr)) {
                        $attempts = count($affArr); 
                        $checkedValues = 0; 
                    
                        while ($checkedValues < $attempts) {
                            $checkaff = DB::table('affirmations')
                                          ->where('id', $nextValue)
                                          ->where('status', 'active')
                                          ->first();
    
                            if (!empty($checkaff)) {
                                break;
                            }
                    
                            $nextValue = getNextValue($affArr, $nextValue);
                            $checkedValues++; 
                        }
                    
                        if ($checkedValues >= $attempts) {
                          
                            $nextValue = ''; 
    
                        }
                    } else {
                       
                        $nextValue = ''; 
                        
                    }
    
                    $affList = parent::getaffirmationofthedayList($record->user_id);
                    
                    shuffle($affList);
                    $arrList = implode(",", array_column($affList, "id"));
                   
                    $data = array(
                        'affirmation_id'   => $nextValue,
                        'affirmation_list' => $arrList,
                        'created_at'       => $currentUtcTime
                    );
    
                    
                    $this->affirmationofday::where(['id' => $record->id])->update($data); 

                    $thoughtList = DB::table('affirmation_of_days')
                    ->rightJoin('affirmations', 'affirmation_of_days.affirmation_id', '=', 'affirmations.id')
                    ->join('affirmation_categories', 'affirmation_categories.aff_id', '=', 'affirmations.id')
                    ->join('categories', 'affirmation_categories.category_id', '=', 'categories.id')
                    ->select('affirmations.*', 'categories.category_name','affirmation_of_days.affirmation_img') 
                    ->where(['affirmation_of_days.user_id' => $userDetail['id'], 'categories.category_status' => 'active','affirmation_categories.category_type'=>'cat','affirmations.status' => 'active'])
                    ->first();
    
                    $imgDir  = '/background_track_img/';
                    $defaultImg="defaultImg.jpeg";
                    // $imgPath = url('/public').$imgDir;
                    $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

                    if(!empty($thoughtList)) {
                       
                        $thoughtList->today_date = utcTime();
      
                        $favStatus = $this->favouriteaffirmation->favouriteStatus($userDetail['id'], $thoughtList->id, $type="affirmation");
                        $thoughtList->is_favourite = $favStatus;
                    }  else {
                       
                    } 
                    
                    if(isset($thoughtList->affirmation_img)){
                        $newImgPath= $imgPath.$thoughtList->affirmation_img;
                    }else{
                        $newImgPath= $imgPath.$defaultImg;
                    }
                    $resultArr =  array('background_affirmation_img' => $newImgPath, 'affDay' => $thoughtList);
                    $response = ['success' => true, 'message' => __('messages.affirmationFound'), 'data' => $resultArr, 'code' => Response::HTTP_OK];
                   
                }else{
                    $response = ['success' => false, 'message' => __('messages.affirmationNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
                }
             
            } else {
                $response = ['success' => false, 'message' => __('messages.userNotFound'), 'data' => NULL,  'code' => Response::HTTP_OK];
            }    
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }    
           return parent::finalResponse($response);    
    }
   
    // public function checkuserSubscriptionAndroid() {
    //     sleep(8);
    //     $data = file_get_contents("php://input");
        
    //     $dataArr = array(
    //         'webhook'  => $data,
    //     );
                
    //     $result = $this->userwebhook::create($dataArr);
        
    //     if ( ! empty ( $data ) ) {
    //         $res1 = json_decode( $data );
            
    //         $trasansactionID = $res1->event->original_transaction_id;
            
    //         $subscribeData = $this->user::where(['payment_token' => $trasansactionID])->first();
            
    //         if(!empty($subscribeData)) {
    //             $userID = $subscribeData->id;
    //             $userDetail=$this->user::where(['id' => $userID])->first();

    //             if($res1->event->type == "EXPIRATION") {
                
    //                 $data4 = array('subscription_status' => 'cancelled',  'is_subscription' => '', 'subscription_start_date' => '', 'subscription_last_date' => '');
    //                 $this->user::where(['id' => $userID])->update($data4);
               
    //                 /* START FLUENT CRM  */

    //                 $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                 
    //                 if($res1->event->period_type == "TRIAL"){
    //                     // $fluentKey = "4a3f9d10-474f-4b5e-98da-d686049a873f";
    //                     // $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age, 'status' => 'subscribed');
                    
    //                 }else{
    //                     $fluentKey = "a809b30e-6cd7-4d16-9215-85ac96e976cd";
    //                     $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['SUBSCRIPTION: Active','SUBSCRIPTION: Cancelled']);
    //                     $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                    
                    
    //                     $headers = array (
    //                     'Authorization : BASIC '.env("FLUENT_CRM_USERNAME","Apps Developer").':'.env("FLUENT_CRM_PASSWORD","70qx Xzys YjD6 q1tz Ql8X FgFi"),
    //                     'Content-Type: application/json'
    //                     );
                        
    //                     $ch = curl_init ();
    //                     curl_setopt ( $ch, CURLOPT_URL, $completeUrl );
    //                     curl_setopt ( $ch, CURLOPT_POST, true );
    //                     curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
    //                     curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
    //                     curl_setopt ( $ch, CURLOPT_POSTFIELDS, json_encode ( $crmArr ) );
                        
    //                     $result = curl_exec ( $ch );
                    
    //                 }
                  
    //                 /* END FLUENT CRM  */

    //             }else if($res1->event->type == "RENEWAL") {
                    
    //                 $expirationAtMs = $res1->event->expiration_at_ms;

    //                 $dateTime = Carbon::createFromTimestampMsUTC($expirationAtMs);
    //                 $formattedDateTime = $dateTime->format('Y-m-d H:i:s');

    //                 $data4 = array('subscription_status' => 'subscription','price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
    //                 $this->user::where(['id' => $userID])->update($data4);
               
    //                  /* START FLUENT CRM  */

    //                  $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
    //                  $fluentKey = "d228162d-7ff5-4e89-8328-989906452668";
                     
    //                  $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                     
    //                  $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial started']);
                     
    //                  $headers = array (
    //                  'Authorization : BASIC '.env("FLUENT_CRM_USERNAME","Apps Developer").':'.env("FLUENT_CRM_PASSWORD","70qx Xzys YjD6 q1tz Ql8X FgFi"),
    //                  'Content-Type: application/json'
    //                  );
                     
    //                  $ch = curl_init ();
    //                  curl_setopt ( $ch, CURLOPT_URL, $completeUrl );
    //                  curl_setopt ( $ch, CURLOPT_POST, true );
    //                  curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
    //                  curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
    //                  curl_setopt ( $ch, CURLOPT_POSTFIELDS, json_encode ( $crmArr ) );
                     
    //                  $result = curl_exec ( $ch );

    //                  /* END FLUENT CRM  */

    //             }else if($res1->event->type == "INITIAL_PURCHASE") {
                    
    //                 $expirationAtMs = $res1->event->expiration_at_ms;

    //                 $dateTime = Carbon::createFromTimestampMsUTC($expirationAtMs);
    //                 $formattedDateTime = $dateTime->format('Y-m-d H:i:s');
                     
                    
    //                 if($res1->event->period_type == "TRIAL"){
    //                     $data4 = array('subscription_status' => 'subscription trial','is_trial_used'=>1,'price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
    //                     $this->user::where(['id' => $userID])->update($data4);
                    

    //                     /* START FLUENT CRM  */

    //                     $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
    //                     $fluentKey = "0b43f77e-e412-4cfa-a047-381320d81b2f";
                        
    //                     $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                        
    //                     $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age, 'detach_tags' => ['SUBSCRIPTION: Gift Code','SUBSCRIPTION: Admin Active']);
                        
    //                     $headers = array (
    //                     'Authorization : BASIC '.env("FLUENT_CRM_USERNAME","Apps Developer").':'.env("FLUENT_CRM_PASSWORD","70qx Xzys YjD6 q1tz Ql8X FgFi"),
    //                     'Content-Type: application/json'
    //                     );
                        
    //                     $ch = curl_init ();
    //                     curl_setopt ( $ch, CURLOPT_URL, $completeUrl );
    //                     curl_setopt ( $ch, CURLOPT_POST, true );
    //                     curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
    //                     curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
    //                     curl_setopt ( $ch, CURLOPT_POSTFIELDS, json_encode ( $crmArr ) );
                        
    //                     $result = curl_exec ( $ch );

    //                     /* END FLUENT CRM  */

    //                 }else if($res1->event->period_type == "NORMAL"){
    //                       $data4 = array('subscription_status' => 'subscription','is_trial_used'=>1,'price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
    //                       $this->user::where(['id' => $userID])->update($data4);

    //                      /* START FLUENT CRM  */

    //                      $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
    //                      $fluentKey = "e139093a-5e5f-4305-bdd5-6d56047c5326";
                         
    //                      $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                         
    //                      $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial started','SUBSCRIPTION: Gift Code','SUBSCRIPTION: Admin Active']);
                         
    //                      $headers = array (
    //                      'Authorization : BASIC '.env("FLUENT_CRM_USERNAME","Apps Developer").':'.env("FLUENT_CRM_PASSWORD","70qx Xzys YjD6 q1tz Ql8X FgFi"),
    //                      'Content-Type: application/json'
    //                      );
                         
    //                      $ch = curl_init ();
    //                      curl_setopt ( $ch, CURLOPT_URL, $completeUrl );
    //                      curl_setopt ( $ch, CURLOPT_POST, true );
    //                      curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
    //                      curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
    //                      curl_setopt ( $ch, CURLOPT_POSTFIELDS, json_encode ( $crmArr ) );
                         
    //                      $result = curl_exec ( $ch );
 
    //                      /* END FLUENT CRM  */

    //                 }
                    
    //             }else if($res1->event->type == "CANCELLATION") {

    //                   /* START FLUENT CRM  */

    //                   $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                        
    //                   if($res1->event->period_type == "TRIAL"){
    //                     $fluentKey = "5c9a0006-4038-4d4b-b46c-caf6c9fbbfde";
    //                     $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial started']);
                    
    //                   }else if($res1->event->period_type == "NORMAL"){
    //                     $fluentKey = "5e2c2af1-412f-4c94-8fc5-e3e255cee72c";
    //                     $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial Ended']);
    //                   }

    //                   $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                      
                      
    //                   $headers = array (
    //                   'Authorization : BASIC '.env("FLUENT_CRM_USERNAME","Apps Developer").':'.env("FLUENT_CRM_PASSWORD","70qx Xzys YjD6 q1tz Ql8X FgFi"),
    //                   'Content-Type: application/json'
    //                   );
                      
    //                   $ch = curl_init ();
    //                   curl_setopt ( $ch, CURLOPT_URL, $completeUrl );
    //                   curl_setopt ( $ch, CURLOPT_POST, true );
    //                   curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
    //                   curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
    //                   curl_setopt ( $ch, CURLOPT_POSTFIELDS, json_encode ( $crmArr ) );
                      
    //                   $result = curl_exec ( $ch );

    //                   /* END FLUENT CRM  */

                   
    //             }

    //         }
            
    //         if ( isset ( $res1->message->data ) ) {
    //             $res2 = json_decode( base64_decode( $res1->message->data ) );

    //             $cancel_types = array ( 12, 13 ); // don't delete entry in case of 3
    //             if ( isset ( $res2->subscriptionNotification ) ) {
    //                 $res = $res2->subscriptionNotification;
    //                 if ( in_array ( $res->notificationType, $cancel_types ) ) {
    //                     $purchaseToken = $res->purchaseToken;
                       
    //                     $subscriptionData = $this->user::where(['payment_token' => $purchaseToken])->first();
                        
    //                     if(!empty($subscriptionData)) {
    //                         $user_id = $subscriptionData->id;
        
    //                         $data3 = array('subscription_status' => 'cancelled', 'is_subscription' => '', 'subscription_start_date' => '', 'subscription_last_date' => '');
    //                         $this->user::where(['id' => $user_id])->update($data3);
    //                     } 
    //                 }
    //             }
    //         }
    //     }
    // }

    public function checkuserSubscriptionAndroid() {
        sleep(8);
        $data = file_get_contents("php://input");
        
        $dataArr = array(
            'webhook'  => $data,
        );
                
        $result = $this->userwebhook::create($dataArr);
        
        if ( ! empty ( $data ) ) {
            $res1 = json_decode( $data );
            
            $trasansactionID = $res1->event->original_transaction_id;
            
            $subscribeData = $this->user::where(['payment_token' => $trasansactionID])->first();
            
            if(!empty($subscribeData)) {
                $userID = $subscribeData->id;
                $userDetail=$this->user::where(['id' => $userID])->first();

                if($res1->event->type == "EXPIRATION") {
                
                    $data4 = array('subscription_status' => 'cancelled',  'is_subscription' => '', 'subscription_start_date' => '', 'subscription_last_date' => '');
                    $this->user::where(['id' => $userID])->update($data4);
               
                    /* START FLUENT CRM  */

                    $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                 
                    if($res1->event->period_type == "TRIAL"){
                        // $fluentKey = "4a3f9d10-474f-4b5e-98da-d686049a873f";
                        // $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age, 'status' => 'subscribed');
                    
                    }else{
                        $fluentKey = "a809b30e-6cd7-4d16-9215-85ac96e976cd";
                        $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['SUBSCRIPTION: Active','SUBSCRIPTION: Cancelled']);
                        $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                    
                    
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
                    
                    }
                  
                    /* END FLUENT CRM  */

                }else if($res1->event->type == "RENEWAL") {
                    
                    $expirationAtMs = $res1->event->expiration_at_ms;

                    $dateTime = Carbon::createFromTimestampMsUTC($expirationAtMs);
                    $formattedDateTime = $dateTime->format('Y-m-d H:i:s');

                    $data4 = array('subscription_status' => 'subscription','price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
                    $this->user::where(['id' => $userID])->update($data4);
               
                     /* START FLUENT CRM  */

                     $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                     $fluentKey = "d228162d-7ff5-4e89-8328-989906452668";
                     
                     $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                     
                     $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial started']);
                     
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

                }else if($res1->event->type == "INITIAL_PURCHASE") {
                    
                    $expirationAtMs = $res1->event->expiration_at_ms;

                    $dateTime = Carbon::createFromTimestampMsUTC($expirationAtMs);
                    $formattedDateTime = $dateTime->format('Y-m-d H:i:s');
                     
                    
                    if($res1->event->period_type == "TRIAL"){
                        $data4 = array('subscription_status' => 'subscription trial','is_trial_used'=>1,'price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
                        $this->user::where(['id' => $userID])->update($data4);
                    

                        /* START FLUENT CRM  */

                        $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                        $fluentKey = "0b43f77e-e412-4cfa-a047-381320d81b2f";
                        
                        $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                        
                        $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age, 'detach_tags' => ['SUBSCRIPTION: Gift Code','SUBSCRIPTION: Admin Active']);
                        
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

                    }else if($res1->event->period_type == "NORMAL"){
                          $data4 = array('subscription_status' => 'subscription','is_trial_used'=>1,'price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
                          $this->user::where(['id' => $userID])->update($data4);

                         /* START FLUENT CRM  */

                         $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                         $fluentKey = "e139093a-5e5f-4305-bdd5-6d56047c5326";
                         
                         $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                         
                         $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial started','SUBSCRIPTION: Gift Code','SUBSCRIPTION: Admin Active']);
                         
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

                    }
                    
                }else if($res1->event->type == "CANCELLATION") {

                      /* START FLUENT CRM  */

                      $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                        
                      if($res1->event->period_type == "TRIAL"){
                        $fluentKey = "5c9a0006-4038-4d4b-b46c-caf6c9fbbfde";
                        $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial started']);
                    
                      }else if($res1->event->period_type == "NORMAL"){
                        $fluentKey = "5e2c2af1-412f-4c94-8fc5-e3e255cee72c";
                        $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial Ended']);
                      }

                      $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                      
                      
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

                   
                }

            }else{

                $UID = $res1->event->app_user_id;
            
                $subscribeData = $this->user::where(['id' => $UID])->first();
                if(!empty($subscribeData)){
                    
                    $userID = $subscribeData->id;
                    $userDetail=$this->user::where(['id' => $userID])->first();

                if($res1->event->type == "INITIAL_PURCHASE") {
                    
                    $expirationAtMs = $res1->event->expiration_at_ms;

                    $dateTime = Carbon::createFromTimestampMsUTC($expirationAtMs);
                    $formattedDateTime = $dateTime->format('Y-m-d H:i:s');
                    
                    $tenure=null;
                    
                    if($res1->event->product_id=="com.highEnergyMindLive.annual" || $res1->event->product_id=="hem_yearly:hem-base-yearly-plan"){
                        $tenure="yearly";
                    }else if ($res1->event->product_id=="com.highEnergyMindLive.monthly" || $res1->event->product_id=="hem_monthly:hem-base-monthly-plan") {
                        $tenure="monthly";
                    }else{
                        $tenure="lifetime";
                    }

                    $paymentToken=$res1->event->original_transaction_id;
                    
                    if($res1->event->period_type == "TRIAL"){

                        $data4 = array('subscription_status' => 'subscription trial','subscription_plan' => '', 'subscription_start_date' => utcTime(),'payment_token' => $paymentToken,'is_subscription' => $tenure, 'is_trial_used'=>1,'price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
                        $this->user::where(['id' => $userID])->update($data4);
                    

                        /* START FLUENT CRM  */

                        $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                        $fluentKey = "0b43f77e-e412-4cfa-a047-381320d81b2f";
                        
                        $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                        
                        $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age, 'detach_tags' => ['SUBSCRIPTION: Gift Code','SUBSCRIPTION: Admin Active']);
                        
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

                    }else if($res1->event->period_type == "NORMAL"){

                          $data4 = array('subscription_status' => 'subscription','subscription_plan' => '', 'subscription_start_date' => utcTime(),'payment_token' => $paymentToken,'is_subscription' => $tenure,'is_trial_used'=>1,'price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
                          $this->user::where(['id' => $userID])->update($data4);

                         /* START FLUENT CRM  */

                         $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                         $fluentKey = "e139093a-5e5f-4305-bdd5-6d56047c5326";
                         
                         $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                         
                         $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial started','SUBSCRIPTION: Gift Code','SUBSCRIPTION: Admin Active']);
                         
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

                    }
                    
                  }
                }
            }
            
            if ( isset ( $res1->message->data ) ) {
                $res2 = json_decode( base64_decode( $res1->message->data ) );

                $cancel_types = array ( 12, 13 ); // don't delete entry in case of 3
                if ( isset ( $res2->subscriptionNotification ) ) {
                    $res = $res2->subscriptionNotification;
                    if ( in_array ( $res->notificationType, $cancel_types ) ) {
                        $purchaseToken = $res->purchaseToken;
                       
                        $subscriptionData = $this->user::where(['payment_token' => $purchaseToken])->first();
                        
                        if(!empty($subscriptionData)) {
                            $user_id = $subscriptionData->id;
        
                            $data3 = array('subscription_status' => 'cancelled', 'is_subscription' => '', 'subscription_start_date' => '', 'subscription_last_date' => '');
                            $this->user::where(['id' => $user_id])->update($data3);
                        } 
                    }
                }
            }
        }
    }

    public function checkuserSubscriptionIos() {
        sleep(8);
        $data = file_get_contents("php://input");
        
        $dataArr = array(
            'webhook'  => $data,
        );
                
        $result = $this->userwebhook::create($dataArr);
        
        if ( ! empty ( $data ) ) {
            $res1 = json_decode( $data );
            
            $trasansactionID = $res1->event->original_transaction_id;
            
            $subscribeData = $this->user::where(['payment_token' => $trasansactionID])->first();
            
            if(!empty($subscribeData)) {
                $userID = $subscribeData->id;
                $userDetail=$this->user::where(['id' => $userID])->first();

                if($res1->event->type == "EXPIRATION") {
                
                    $data4 = array('subscription_status' => 'cancelled',  'is_subscription' => '', 'subscription_start_date' => '', 'subscription_last_date' => '');
                    $this->user::where(['id' => $userID])->update($data4);
               
                    /* START FLUENT CRM  */

                    $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                 
                    if($res1->event->period_type == "TRIAL"){
                        // $fluentKey = "4a3f9d10-474f-4b5e-98da-d686049a873f";
                        // $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age, 'status' => 'subscribed');
                    
                    }else{
                        $fluentKey = "a809b30e-6cd7-4d16-9215-85ac96e976cd";
                        $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['SUBSCRIPTION: Active','SUBSCRIPTION: Cancelled']);
                        $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                    
                    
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
                    
                    }
                  
                    /* END FLUENT CRM  */

                }else if($res1->event->type == "RENEWAL") {
                    
                    $expirationAtMs = $res1->event->expiration_at_ms;

                    $dateTime = Carbon::createFromTimestampMsUTC($expirationAtMs);
                    $formattedDateTime = $dateTime->format('Y-m-d H:i:s');

                    $data4 = array('subscription_status' => 'subscription','price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
                    $this->user::where(['id' => $userID])->update($data4);
               
                     /* START FLUENT CRM  */

                     $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                     $fluentKey = "d228162d-7ff5-4e89-8328-989906452668";
                     
                     $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                     
                     $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial started']);
                     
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

                }else if($res1->event->type == "INITIAL_PURCHASE") {
                    
                    $expirationAtMs = $res1->event->expiration_at_ms;

                    $dateTime = Carbon::createFromTimestampMsUTC($expirationAtMs);
                    $formattedDateTime = $dateTime->format('Y-m-d H:i:s');
                     
                    
                    if($res1->event->period_type == "TRIAL"){
                        $data4 = array('subscription_status' => 'subscription trial','is_trial_used'=>1,'price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
                        $this->user::where(['id' => $userID])->update($data4);
                    

                        /* START FLUENT CRM  */

                        $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                        $fluentKey = "0b43f77e-e412-4cfa-a047-381320d81b2f";
                        
                        $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                        
                        $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['SUBSCRIPTION: Gift Code','SUBSCRIPTION: Admin Active']);
                        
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

                    }else if($res1->event->period_type == "NORMAL"){
                          $data4 = array('subscription_status' => 'subscription','is_trial_used'=>1,'price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
                          $this->user::where(['id' => $userID])->update($data4);

                         /* START FLUENT CRM  */

                         $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                         $fluentKey = "e139093a-5e5f-4305-bdd5-6d56047c5326";
                         
                         $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                         
                         $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial started','SUBSCRIPTION: Gift Code','SUBSCRIPTION: Admin Active']);
                         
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

                    }
                    
                }else if($res1->event->type == "CANCELLATION") {

                      /* START FLUENT CRM  */

                      $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                        
                      if($res1->event->period_type == "TRIAL"){
                        $fluentKey = "5c9a0006-4038-4d4b-b46c-caf6c9fbbfde";
                        $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age, 'detach_tags' => ['TRIAL: 7 Day Trial started']);
                    
                      }else if($res1->event->period_type == "NORMAL"){
                        $fluentKey = "5e2c2af1-412f-4c94-8fc5-e3e255cee72c";
                        $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age, 'detach_tags' => ['TRIAL: 7 Day Trial Ended']);
                      }

                      $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                      
                      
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

                   
                }

            }else{

                $UID = $res1->event->app_user_id;
            
                $subscribeData = $this->user::where(['id' => $UID])->first();
                if(!empty($subscribeData)){
                    
                    $userID = $subscribeData->id;
                    $userDetail=$this->user::where(['id' => $userID])->first();

                if($res1->event->type == "INITIAL_PURCHASE") {
                    
                    $expirationAtMs = $res1->event->expiration_at_ms;

                    $dateTime = Carbon::createFromTimestampMsUTC($expirationAtMs);
                    $formattedDateTime = $dateTime->format('Y-m-d H:i:s');
                    
                    $tenure=null;
                    
                    if($res1->event->product_id=="com.highEnergyMindLive.annual" || $res1->event->product_id=="hem_yearly:hem-base-yearly-plan"){
                        $tenure="yearly";
                    }else if ($res1->event->product_id=="com.highEnergyMindLive.monthly" || $res1->event->product_id=="hem_monthly:hem-base-monthly-plan") {
                        $tenure="monthly";
                    }else{
                        $tenure="lifetime";
                    }

                    $paymentToken=$res1->event->original_transaction_id;
                    
                    if($res1->event->period_type == "TRIAL"){

                        $data4 = array('subscription_status' => 'subscription trial','subscription_plan' => '', 'subscription_start_date' => utcTime(),'payment_token' => $paymentToken,'is_subscription' => $tenure, 'is_trial_used'=>1,'price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
                        $this->user::where(['id' => $userID])->update($data4);
                    

                        /* START FLUENT CRM  */

                        $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                        $fluentKey = "0b43f77e-e412-4cfa-a047-381320d81b2f";
                        
                        $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                        
                        $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age, 'detach_tags' => ['SUBSCRIPTION: Gift Code','SUBSCRIPTION: Admin Active']);
                        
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

                    }else if($res1->event->period_type == "NORMAL"){

                          $data4 = array('subscription_status' => 'subscription','subscription_plan' => '', 'subscription_start_date' => utcTime(),'payment_token' => $paymentToken,'is_subscription' => $tenure,'is_trial_used'=>1,'price' => $res1->event->price_in_purchased_currency, 'currency' => $res1->event->currency, 'subscription_last_date' => $formattedDateTime);
                          $this->user::where(['id' => $userID])->update($data4);

                         /* START FLUENT CRM  */

                         $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                      
                         $fluentKey = "e139093a-5e5f-4305-bdd5-6d56047c5326";
                         
                         $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                         
                         $crmArr = array('first_name' => $userDetail->first_name, 'email' => $userDetail->email, 'gender' => $userDetail->gender, 'language' => ($userDetail->language=="en")?"English":"German", 'age' => $userDetail->min_age."-".$userDetail->max_age,'detach_tags' => ['TRIAL: 7 Day Trial started','SUBSCRIPTION: Gift Code','SUBSCRIPTION: Admin Active']);
                         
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

                    }
                    
                  }
                }
            }
            
            if ( isset ( $res1->message->data ) ) {
                $res2 = json_decode( base64_decode( $res1->message->data ) );

                $cancel_types = array ( 12, 13 ); // don't delete entry in case of 3
                if ( isset ( $res2->subscriptionNotification ) ) {
                    $res = $res2->subscriptionNotification;
                    if ( in_array ( $res->notificationType, $cancel_types ) ) {
                        $purchaseToken = $res->purchaseToken;
                       
                        $subscriptionData = $this->user::where(['payment_token' => $purchaseToken])->first();
                        
                        if(!empty($subscriptionData)) {
                            $user_id = $subscriptionData->id;
        
                            $data3 = array('subscription_status' => 'cancelled', 'is_subscription' => '', 'subscription_start_date' => '', 'subscription_last_date' => '');
                            $this->user::where(['id' => $user_id])->update($data3);
                        } 
                    }
                }
            }
        } 
    }
    
    public function testing() {
        $user = $this->user::where(['id' => 557])->first();
        if (!$user) {
            return "User not found.";
        }
    
        /* START FLUENT CRM */
        $fluentUrl = env('FLUENT_CRM_URL', "https://club.highenergymind.app/");
        $fluentKey = "5329a46b-2cbe-4f4a-8364-4b8ae11cce6f";
    
        // Construct the complete URL
        $completeUrl = $fluentUrl . "?fluentcrm=1&route=contact&hash=" . $fluentKey;
    
        // Prepare the request payload
        $crmArr = [
            'first_name' => $user->first_name,
            'email' => $user->email,
            'gender' => $user->gender,
            'language' => ($user->language == "en") ? "English" : "German",
            'age' => $user->min_age . "-" . $user->max_age,
           
            'detach_tags' => ['SUBSCRIPTION: Gift Code Ended'],
        ];
    
        // Prepare headers
        $authCredentials = env("FLUENT_CRM_USERNAME", "Apps Developer") . ':' . env("FLUENT_CRM_PASSWORD", "70qx Xzys YjD6 q1tz Ql8X FgFi");
        $headers = [
            'Authorization: Basic ' . base64_encode($authCredentials),
            'Content-Type: application/json',
        ];
    
        // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $completeUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($crmArr));
    
        // Execute cURL request
        $result = curl_exec($ch);
    
        // Check for cURL errors
        if ($result === false) {
            $error = curl_error($ch);
            curl_close($ch);
            return "cURL Error: " . $error;
        }
    
        curl_close($ch);
    
        // Decode and return API response for debugging
        return json_decode($result, true);
        /* END FLUENT CRM */
    }

    public function changeActualSubscriptionPlan() {
    
        DB::table('users')
            ->whereIn('subscription_status', ['trial', 'gift code'])
            ->where('is_subscription',"!=","lifetime")
            ->orderBy('id') 
            ->chunk(100, function($users) { 
                // $currentUtcTime = utcTime();
               
                foreach ($users as $user) {
                    if ($user->subscription_status == "trial" || $user->subscription_status == "gift code") {
                        $subscriptionLastDate = $user->subscription_last_date;
    
                        if (!empty($subscriptionLastDate)) {
                            $singleUtcTime = utcTime();
                            $utctimeStamp = date('Y-m-d', strtotime($singleUtcTime));
                            $subscriptiontimeStamp = date('Y-m-d', strtotime($subscriptionLastDate));
    
                            if ($utctimeStamp > $subscriptiontimeStamp) {
                                $dataArr = [
                                    'is_subscription' => '',
                                    'subscription_last_date' => '',
                                    'subscription_status' => '',
                                    'subscription_start_date' => '',
                                ];
    
                                $this->user::where(['id' => $user->id])->update($dataArr);

                                if($user->subscription_status == "gift code"){
                                      /* START FLUENT CRM  */

                                        $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                                    
                                        $fluentKey = "ec203536-f4eb-414d-bb3b-6ac9c6990d6d";
                                        
                                        $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                                        
                                        $crmArr = array('first_name' => $user->first_name, 'email' => $user->email, 'gender' => $user->gender, 'language' => ($user->language=="en")?"English":"German", 'age' => $user->min_age."-".$user->max_age,'detach_tags' => ['SUBSCRIPTION: Gift Code']);
                                        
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
                                }else if ($user->subscription_status == "trial" && ($user->is_subscription == "monthly" || $user->is_subscription == "yearly" || $user->is_subscription == "lifetime")){

                                    /* START FLUENT CRM  */
                                    $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                                    $fluentKey = "a708e614-352d-40fc-ba17-a52c5efe8c8f";
                                    
                                    $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                                    
                                    $crmArr = array('first_name' => $user->first_name, 'email' => $user->email, 'gender' => $user->gender, 'language' => ($user->language=="en")?"English":"German", 'age' => $user->min_age."-".$user->max_age,'detach_tags' => ['SUBSCRIPTION: Admin Active']);
                                       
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
                                }
                            }
                        } else {
                            $dataArr = [
                                'is_subscription' => '',
                                'subscription_last_date' => '',
                                'subscription_status' => '',
                                'subscription_start_date' => '',
                            ];
    
                            $this->user::where(['id' => $user->id])->update($dataArr);

                            if($user->subscription_status == "gift code"){
                                /* START FLUENT CRM  */

                                  $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                              
                                  $fluentKey = "ec203536-f4eb-414d-bb3b-6ac9c6990d6d";
                                  
                                  $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                                  
                                  $crmArr = array('first_name' => $user->first_name, 'email' => $user->email, 'gender' => $user->gender, 'language' => ($user->language=="en")?"English":"German", 'age' => $user->min_age."-".$user->max_age);
                                  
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
                          }
                        }
                    }
                }
            });
    }

 
    
    public function followUsLink(Request $request) {
        $socialLinks = DB::table('socials')->get()->toArray();
        
        if(!empty($socialLinks)) {
            $imgDir  = '/social_link_img/';
            // $imgPath = url('/public').$imgDir;
            $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/social_link/";

            foreach($socialLinks as $key => $social) :
                $socialLinks[$key]->link_img = $imgPath.$social->link_img;
            endforeach;
            $response = ['success' => true, 'message' => __('messages.dataFound'), 'data' => $socialLinks, 'code' => Response::HTTP_OK];
        }  else {
            $response = ['success' => false, 'message' => __('messages.dataNotFound'), 'data' => [], 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);
    }
   
    public function inviteLink($track_id) { 
        $baseUrl   = url('/');
        $imgDir    = '/background_track_img/';
        // $imgPath   = url('/public').$imgDir;
        $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

        $trackdata = $this->track::where(['id' => $track_id])->first();
        if(!$trackdata){
            return abort(404);
        }
        $track_id  = $trackdata->id;
        $title     = $trackdata->track_title;
        $photo     = $imgPath.$trackdata->track_thumbnail;
        $desc      = $trackdata->track_desc;
        $url       = "highmindenergy://{$baseUrl}/api/v1/api/inviteLink?trackId={$track_id}";
        ?>
        <script>
            var userAgent = navigator.userAgent || navigator.vendor || window.opera;
            function changeLink(applink) 
            {
                window.location.href=applink;
            }
    
            if( userAgent.match( /iPad/i ) || userAgent.match( /iPhone/i ) || userAgent.match( /iPod/i ) ) 
            {
                changeLink("highmindenergy://<?php echo $baseUrl; ?>/api/v1/api/inviteLink?trackId=<?php echo $track_id; ?>");
                    setInterval(function () {
                        // window.location.replace("https://www.apple.com/in/app-store/");
                        window.location.replace("https://apps.apple.com/app/id6502279387");
                        
                    }); 
            } else if( userAgent.match( /Android/i ) ) {
                changeLink("highmindenergy://<?php echo $baseUrl; ?>/api/v1/api/inviteLink?trackId=<?php echo $track_id; ?>");

                    setInterval(function () {
                        // window.location.replace("https://play.google.com/store/apps");
                        window.location.replace("https://play.google.com/store/apps/details?id=com.highenergymind");
                    }); 
            } else {
                changeLink("https://highenergymind.app/download");
               
            }
        </script> 
            <?php
            ob_start(); ?>
            <!DOCTYPE html>  
                <html>  
                    <head>  
                        <title><?php echo $title; ?></title>  
                        <meta property="og:title" content="<?php echo $title; ?>"/>
                        <meta property="og:type" content="track" />
                        <meta property="og:image" content="<?php echo $photo; ?>"/>
                        <meta property="og:URL" content="<?php echo $url; ?>"/>
                        <meta property="og:description" content="<?php echo $desc; ?>" />
                    </head>  
                </html>  
            <?php
    		$html = ob_get_contents();
            ob_end_clean();
            echo $html;
    }

    public function testinviteLink($track_id) { 
        $baseUrl   = url('/');
        $imgDir    = '/background_track_img/';
        // $imgPath   = url('/public').$imgDir;
        $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

        $trackdata = $this->track::where(['id' => $track_id])->first();
        if(!$trackdata){
            return abort(404);
        }
        $track_id  = $trackdata->id;
        $title     = $trackdata->track_title;
        $photo     = $imgPath.$trackdata->track_thumbnail;
        $desc      = $trackdata->track_desc;
        $device = self::get_user_device();
        $url       = "highmindenergy://{$baseUrl}/api/v1/api/inviteLink?trackId={$track_id}";
        ?>
        <script>
            var device = '<?php echo $device; ?>';
           
            function changeLink(applink) 
            {
                window.location.href=applink;
            }
    
            if( device == "ios") 
            {
                changeLink("highmindenergy://<?php echo $baseUrl; ?>/api/v1/api/inviteLink?trackId=<?php echo $track_id; ?>");
                    setInterval(function () {
                        // window.location.replace("https://www.apple.com/in/app-store/");
                        window.location.replace("https://apps.apple.com/app/id6502279387");
                        
                    }); 
            } else if( device == "ios" ) {
                changeLink("highmindenergy://<?php echo $baseUrl; ?>/api/v1/api/inviteLink?trackId=<?php echo $track_id; ?>");

                    setInterval(function () {
                        // window.location.replace("https://play.google.com/store/apps");
                        window.location.replace("https://play.google.com/store/apps/details?id=com.highenergymind");
                    }); 
            } else {
                changeLink("https://highenergymind.app/download");
               
            }
        </script> 
            <?php
            ob_start(); ?>
            <!DOCTYPE html>  
                <html>  
                    <head>  
                        <title><?php echo $title; ?></title>  
                        <meta property="og:title" content="<?php echo $title; ?>"/>
                        <meta property="og:type" content="track" />
                        <meta property="og:image" content="<?php echo $photo; ?>"/>
                        <meta property="og:URL" content="<?php echo $url; ?>"/>
                        <meta property="og:description" content="<?php echo $desc; ?>" />
                    </head>  
                </html>  
            <?php
    		$html = ob_get_contents();
            ob_end_clean();
            echo $html;
    }

    public function get_user_device() {
        //Detect special conditions devices
       $iPod = stripos($_SERVER['HTTP_USER_AGENT'],"iPod");
       $iPhone = stripos($_SERVER['HTTP_USER_AGENT'],"iPhone");
       $iPad = stripos($_SERVER['HTTP_USER_AGENT'],"iPad");
       $Android = stripos($_SERVER['HTTP_USER_AGENT'],"Android");
       $webOS = stripos($_SERVER['HTTP_USER_AGENT'],"webOS");
       //do something with this information
       if( $iPod || $iPhone || $iPad ){
       return 'ios';
        } else if($Android){
       return 'android';
        } else {
       return 'web';
        }
    }


    public function inviteMusicLink($music_id) { 
        $baseUrl   = url('/');
        $imgDir    = '/background_track_img/';
        // $imgPath   = url('/public').$imgDir;
        $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";

        $musicdata = $this->backgroundaudio::where(['id' => $music_id])->first();
        $music_id  = $musicdata->id;
        $title     = $musicdata->background_title;
        $photo     = $imgPath.$musicdata->background_img;
        $desc      = $musicdata->background_desc;
        $url       = "highmindenergy://{$baseUrl}/api/v1/api/inviteMusicLink?musicId={$music_id}";
        ?>
        <script>
            var userAgent = navigator.userAgent || navigator.vendor || window.opera;
            function changeLink(applink) 
            {
                window.location.href=applink;
            }
    
            if( userAgent.match( /iPad/i ) || userAgent.match( /iPhone/i ) || userAgent.match( /iPod/i ) ) 
            {
                changeLink("highmindenergy://<?php echo $baseUrl; ?>/api/v1/api/inviteMusicLink?musicId=<?php echo $music_id; ?>");
                    setInterval(function () {
                        window.location.replace("https://apps.apple.com/app/id6502279387");
                    }); 
            } else if( userAgent.match( /Android/i ) ) {
                changeLink("highmindenergy://<?php echo $baseUrl; ?>/api/v1/api/inviteMusicLink?musicId=<?php echo $music_id; ?>");

                    setInterval(function () {
                        window.location.replace("https://play.google.com/store/apps/details?id=com.highenergymind");
                    }); 
            } else {
                changeLink("https://highenergymind.app/download");
               
            }
        </script> 
            <?php
            ob_start(); ?>
            <!DOCTYPE html>  
                <html>  
                    <head>  
                        <title><?php echo $title; ?></title>  
                        <meta property="og:title" content="<?php echo $title; ?>"/>
                        <meta property="og:type" content="music" />
                        <meta property="og:image" content="<?php echo $photo; ?>"/>
                        <meta property="og:URL" content="<?php echo $url; ?>"/>
                        <meta property="og:description" content="<?php echo $desc; ?>" />
                    </head>  
                </html>  
            <?php
    		$html = ob_get_contents();
            ob_end_clean();
            echo $html;
    } 
    
    public function downloadApp() { 
        $baseUrl   = url('/');
        $imgDir    = '/background_track_img/';
        // $imgPath   = url('/public').$imgDir;
        $imgPath = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";
       
        $title     = "HighEnergyMind App";
        $desc      = "Der Schlüssel zu mehr Glück und Erfolg in deinem Leben mit positiven Affirmationen und Silent Subliminals. Lass dich von positiven Affirmationen inspirieren, die dir helfen, deine Ziele zu erreichen. Höre dir Silent Subliminals an und bekomme neue Impulse für dein Unterbewusstsein.";
        $photo     = $imgPath.'hem_app_social_share.jpg';
        $url       = "https://apps.apple.com/app/id6502279387";
        ?>
        <script>
            var userAgent = navigator.userAgent || navigator.vendor || window.opera;
            function changeLink(applink) 
            {
                window.location.href=applink;
            }
    
            if( userAgent.match( /iPad/i ) || userAgent.match( /iPhone/i ) || userAgent.match( /iPod/i ) ) 
            {
                
                changeLink("highmindenergy://<?php echo $baseUrl; ?>/api/v1/api/downloadApp/");
                    setInterval(function () {
                        window.location.replace("https://apps.apple.com/app/id6502279387");
                    }); 
            } else if( userAgent.match( /Android/i ) ) {
                changeLink("https://play.google.com/store/apps/details?id=com.highenergymind");
                    setInterval(function () {
                        window.location.replace("https://play.google.com/store/apps/details?id=com.highenergymind");
                    },1000); 
            } else {
                changeLink("https://highenergymind.app/download");
    
            }
        </script> 
            <?php
            ob_start(); ?>
            <!DOCTYPE html>  
                <html>  
                    <head>  
                        <title><?php echo $title; ?></title>  
                        <meta property="og:title" content="<?php echo $title; ?>"/>
                        <meta property="og:type" content="track" />
                        <meta property="og:image" content="<?php echo $photo; ?>"/>
                        <meta property="og:URL" content="<?php echo $url; ?>"/>
                        <meta property="og:description" content="<?php echo $desc; ?>" />
                    </head>  
                </html>  
            <?php
    		$html = ob_get_contents();
            ob_end_clean();
            echo $html;
    }
    


    public function notificationReminder() {
        try {
            
            $this->notificationreminder::join('users', 'notification_reminders.user_id', '=', 'users.id')
            ->where('users.is_notification', 1)
            ->select('notification_reminders.*')->chunk(100, function ($reminderData) {

                foreach($reminderData as $reminder){
                    $myDayArray = explode(',', $reminder->days);
        
                    // $timezone = new \DateTimeZone('Asia/Kolkata');
                    $timezone = new \DateTimeZone(!empty($reminder->timezone)?$reminder->timezone:"UTC");
                    $currentTimeZone = new \DateTime('now', $timezone);
                    $currentDate = $currentTimeZone->format('Y-m-d');
        
                    $currentTime = $currentTimeZone->format('H:i'); 
                    $currentDay = strtolower($currentTimeZone->format('D'));
        
                    if(in_array($currentDay, $myDayArray)){
                        $intervals = $this->generateEqualIntervals($reminder->start_time, $reminder->end_time, $reminder->times_per_day);
                        $reminder->intervals=$intervals;
        
                        foreach($intervals as $interval){
                            
                            if($interval==$currentTime){
                                
                                $dateTime=$currentDate." ".$interval;
                                
                                $checkOldNotification=$this->notification::where('receiver_id',$reminder->user_id)->where('date_time',$dateTime)->where('notification_type',"schedule")->first();
                              if(!$checkOldNotification){
                                
                                $affirmation= $this->affirmation::where('status','active')->inRandomOrder()->first();
                                $affSubCat=$this->affirmationcategory::where('aff_id',$affirmation->id)->where('category_type','subcat')->inRandomOrder()->first();
                                if($affirmation && $affSubCat){
                                    
                                    
                                    $subCat=$this->subcategory::where(['id' => $affSubCat->category_id])->first();
                                    
                                    $NotificationType = "schedule";
                                    $title = "HighEnergyMind";
                                    $msg   = $affirmation->affirmation_text_german;
                                
                                    $notifyData = array('senderId' => 1, 'receiverId' => $reminder->user_id, 'notification_title' => $title, 'notification_msg' => $msg, 'date_time' => $dateTime, 'background_affirmation_img' => $subCat->sub_category_img??"", 'affId' => $affirmation->id, 'notification_type' => $NotificationType, 'created_at' => utcTime());
                                    $resp = parent::sendNotification($NotificationType, $notifyData);
                                
                                }
                                
                              }
                            }
                        }
                    }
                }
            });
         
            $response = ['success' => true, 'message' => 'Success', 'code' => Response::HTTP_OK];
            
        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage(), 'code' => $e->getCode()]; 
        }
            return parent::finalResponse($response);    
    }


    public function generateEqualIntervals($startTime, $endTime, $count) {
 
        $start = Carbon::createFromFormat('H:i', $startTime);
        $end = Carbon::createFromFormat('H:i', $endTime);
        
        $totalDuration = (int) $start->diffInMinutes($end, true);
        
        $interval = $totalDuration / ($count + 1);
        
        $times = [];
        for ($i = 1; $i <= $count; $i++) {
            $times[] = $start->copy()->addMinutes((int) ($interval * $i))->format('H:i');
        }
        
        return $times;
   }

   public function mailWebhook(Request $request) {
   
        $data = file_get_contents("php://input");
        
        $dataArr = array(
            'webhook'  => $data,
            'type'  => "mail",
        );
                
        $result = $this->userwebhook::create($dataArr);

  
}

public function helpspaceSidebar(Request $request) {
   
    $data = file_get_contents("php://input");

    $decodedData = json_decode($data, true);

    if (isset($decodedData['from_contact']['value'])) {
        $email = $decodedData['from_contact']['value'];
        $userDetail = $this->user::where('email', $email)
            ->first();

        if ($userDetail) {
            if($userDetail->is_subscription == ''){
               $status="Free Trial"; 
            }else if($userDetail->is_subscription == '7days' && $userDetail->subscription_status == 'trial'){
                $status="Premium Code"; 
            }elseif($userDetail->subscription_status == 'gift code'){
                $status="Gift Code"; 
            }else {
                $status=   ucfirst($userDetail->is_subscription);
            } 
            $response = [
                'first_name' => $userDetail->first_name,
                'email' => $userDetail->email,
                'gender' => $userDetail->gender,
                'language' => ($userDetail->language=="en")?"English":"German",
                'age' =>  $userDetail->min_age."-".$userDetail->max_age,
                'subscription'=>$status,
                'subscription_last_date'=>$userDetail->subscription_last_date,
                'device_name'=>$userDetail->device_name,
                'device_type'=>$userDetail->device_type,
                'app version'=>$userDetail->appVersion,
            ];
        }else{
            $response = [];
        }
    } else {
        $response = [];
    }

    return response()->json($response);
}


public function uploadfiletest(Request $request) {
    $file = $request->file('file');
    $filePath = time() . '_' . $file->getClientOriginalName();

    $path = Storage::disk('s3')->put('audios/' .$filePath, file_get_contents($file));

    // Get file URL
    $url = Storage::disk('s3')->url('audios/' .$filePath);

    return response()->json([
        'message' => 'File uploaded successfully',
        'file_url' => $url,
    ]);
    
}


}
