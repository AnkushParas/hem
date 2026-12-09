<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Response;
// use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function adminLogin()
    {
      return view('admin/pages/login-page');
    }
    
    public function createAdmin(Request $request) {
        $admin = $this->admin::create([
            'email'           => $request->email,
            'password'        => bcrypt($request->password),
            'created_at'      => utcTime()
        ]); 

        $lastInsertId = $admin->id;
        
        $checkAdmin = $this->admin::where(['id' => $lastInsertId])->first();
        
        $response = ['success'=>'true','message'=>'Admin created successfully','data'=>$checkAdmin];
    }
    
    public function checkLogin(Request $request) {
       $email = $request->loginemail;
       $pwd   = $request->loginpwd;

        $checkAdmin = $this->admin::where(['email' => $email])->first();

        if( $checkAdmin ) {
            $hashedtext = bcrypt($pwd);

            if (Hash::check($pwd, $checkAdmin->password)) {

                //if($checkAdmin->user_type == "admin") {
                $request->session()->put('is_admin', $checkAdmin->id);
                $request->session()->put('admin_email', $checkAdmin->email);
                $request->session()->put('admin_name', "Admin");
                
                $adminData = $this->admin::where(['id' => $checkAdmin->id])->first();
                
                $response = ['success'=>'true','message'=>'Successfully logged In','data'=>$adminData];
            } else {
                $response = ['success'=>'false','message'=>'You have entered incorrect password','data'=>NULL];
            } 
        } else {
            $response = ['success'=>'false','message'=>'You have entered incorrect e-mail','data'=>NULL];
        } 
            return $this->finalResponse($response); 
    } 
    
    public function dashboard(Request $request) {
       
        $data['registereduserCount'] = $this->user::count();
        $data['userCount'] = $this->user::where(['is_user_active' => 'active'])->count();
        // $data['subscriptionCount'] = $this->user::where('is_subscription' , 'monthly')->count();
         
        $data['subscriptionCount'] = $this->user::whereIn('subscription_status',['trial','subscription','subscription trial','gift code'])->count();
        
        $data['affirmationCount'] = $this->affirmation::count();
        
        $data['trackCount'] = $this->track::count();
        
           
        $data['usersubcategoryCount'] = $this->usersubcategory::count();
        
        // $data['subcategoryCount'] = DB::select('select sub_category_name, count(id) as c from `sub_categories` group by category_id order by c DESC limit 1');
        
        $musicCategoriesId= $this->backgroundmusiccategory::pluck('id')->toArray();
        
        $data['musicTrackCount'] = $this->backgroundaudio::whereIn('background_category_id', $musicCategoriesId)->count();
       
        
        $topCats     = DB::select('SELECT categories.id, categories.category_name, categories.category_img, count(user_categories.category_id) AS cnt FROM `categories` INNER JOIN `user_categories` ON categories.id = user_categories.category_id GROUP BY user_categories.category_id ORDER BY cnt DESC')[0];
        $data['topCats']=isset($topCats)?$topCats->category_name:"";
        $topSubCats  = DB::select('SELECT sub_categories.id, sub_categories.sub_category_name, sub_categories.sub_category_img, count(user_sub_categories.sub_category_id) AS cnt, categories.category_name FROM `sub_categories` INNER JOIN `user_sub_categories` ON sub_categories.id = user_sub_categories.sub_category_id INNER JOIN `categories` ON sub_categories.category_id = categories.id GROUP BY user_sub_categories.sub_category_id ORDER BY cnt DESC')[0];
        $data['topSubCats']=isset($topSubCats)?$topSubCats->sub_category_name:"";
        
     
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $monthlyData = array_fill(0, 12, 0);
        $months = [
            'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
        ];
     
        for ($i = 1; $i <= 12; $i++) {
            
             $totalCount = $this->user::whereYear(DB::raw('STR_TO_DATE(subscription_start_date, "%Y-%m-%d %H:%i:%s")'), $currentYear)
                            ->whereMonth(DB::raw('STR_TO_DATE(subscription_start_date, "%Y-%m-%d %H:%i:%s")'), $i)
                            ->where('subscription_status', "subscription")
                            ->count();
                            
            $monthlyData[$i - 1] = $totalCount;
        }
        $data['months']=$months;
        $data['monthlyData']=$monthlyData;
        return view('admin/pages/dashboard', $data);   
    }
    
    public function userManagement(Request $request) {
        $query = $this->user::orderBy('id', 'DESC');

     
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }
        if ($request->has('verification_status') && !empty($request->verification_status)) {
            
            if($request->verification_status==1){
                $query->where('is_email_verify',1);
            }else{
                $query->where('is_email_verify',0);
            }
            
        }
        if ($request->has('activation_status') && !empty($request->activation_status)) {
            $activationStatus = $request->activation_status;
            $query->where('is_user_active',$activationStatus);
        }

        $data['users'] = $query->paginate(20);
        
       
        $data['users']->appends(['search' => $request->search]);

        
        $data['imagepath'] = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/users_images/";

        return view('admin/pages/user-management', $data);   
    }
    public function editUserDetails(Request $request) {
        $validator = Validator::make($request->all(), [
            'email'     => 'required',
            'id' => 'required',
        ]);
    
        if ($validator->fails()) {
            $error = $validator->messages()->first();
            $response = [
                'success'     => 0,
                'message'     => $error,
                'http_status' => 400
            ];
        } else {
            $data=$this->user::where('id',$request->id)->first();
            if($data){
                if($data->subscription_status=="subscription"||$data->subscription_status=="subscription trial"){
                    if ($request->email==$data->email) {
                        if (isset($request->gender) && !empty($request->gender)) {
                            $data->gender=$request->gender;
                        }
                        if (isset($request->min_age) && !empty($request->min_age)) {
                            $data->min_age=$request->min_age;
                        }
                        if (isset($request->max_age) && !empty($request->max_age)) {
                            $data->max_age=$request->max_age;
                        }
                        $data->save();
                        
                        $response = [
                            'success' => true,
                            'message' => 'User data update successfully',
                        ];

                    }else{
                            $response = [
                                'success' => false,
                                'message' => 'User has paid subscription you can not change email',
                            ];
                    }
                }else{
                    $checkEmail=$this->user::where('email',$request->email)->where('id','!=',$request->id)->first();
                    if($checkEmail){
                        $response = [
                            'success' => false,
                            'message' => 'Email already exist',
                        ];
                    }else{
                        $data->email=$request->email;
                        if (isset($request->gender) && !empty($request->gender)) {
                            $data->gender=$request->gender;
                        }
                        if (isset($request->min_age) && !empty($request->min_age)) {
                            $data->min_age=$request->min_age;
                        }
                        if (isset($request->max_age) && !empty($request->max_age)) {
                            $data->max_age=$request->max_age;
                        }
                        $data->save();
                        $response = [
                            'success' => true,
                            'message' => 'User data update successfully',
                        ];
                    }
                }
            }else{
                    $response = [
                        'success' => false,
                        'message' => 'User not found',
                    ];
            }
           
        }
    
        return $this->finalResponse($response);
    }
    public function userVerify($id,$status) 
    {
        $user = $this->user::where('id',$id)->first();
        if ( ! empty ($user)) {
            
            $user->is_email_verify=1;
            $user->save();
           
            return redirect()->back();
        }else{
            return abort(404);
        }
    
    }
    public function choiceManagement(Request $request) 
    {
        $data['choices'] = $this->choice::orderBy('id', 'DESC')->get();
        $data['imagepath']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/choices/";
       
        return view('admin/pages/choice-management', $data);   
    }
    
    public function categoryManagement(Request $request) 
    {
         $data['categories'] = $this->category::orderBy('id', 'DESC')->get();
         $data['imagepath']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/categories/";
       
         return view('admin/pages/category-management', $data);   
    }
    
    public function categoryDetail($id)
    {
        $data['category'] = $this->category::where('id', $id)->first();
        $data['subcategories'] = $this->subcategory::where('category_id', $id)->get();
        $data['categoryimagepath']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/categories/";
        $data['scategoryimagepath']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/subcategories/";
       
        return view('admin/pages/category-detail', $data);
    }    

    public function themeManagement(Request $request) 
    {
        $data['backgroundthemes'] = $this->backgroundthemecategory::orderBy('id', 'DESC')->get();
        return view('admin/pages/theme-management', $data);   
    }
    
    public function themeManagementdetail($id)
    {
        $data['backgroundimages'] = $this->backgroundthemeimage::where('background_theme_category_id', $id)->get();
        $data['imagepath']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";
        return view('admin/pages/theme-management-detail', $data); 
    } 
      public function themeDelete($id) 
    {
        $theme = $this->backgroundthemecategory::where('id',$id)->first();
        if ( ! empty ($theme)) {
            
          $this->backgroundthemeimage::where('background_theme_category_id', $id)->delete();

          $this->backgroundthemecategory::where('id',$id)->delete();
           
            return redirect()->back()->withSuccess("Theam deleted successfully.");
        }else{
            return abort(404);
        }
    
    }
    public function musicCategory(Request $request) 
    {
        
        $musiccategories = $this->backgroundmusiccategory::orderBy('id', 'DESC')->get();
        foreach($musiccategories as $musiccategorie){
            $backgroundaudios = $this->backgroundaudio::where('background_category_id', $musiccategorie->id)->get();
            $musiccategorie->is_used=0;
            foreach($backgroundaudios as $backgroundaudio){
                $track=$this->track::where('background_music_id',$backgroundaudio->id)->first();
                if($track){
                    $musiccategorie->is_used=1;
                    break;
                }
            }
        }
        
        $data['musiccategories']=$musiccategories;
       
        return view('admin/pages/music-category', $data);   
    }
    
    public function musiccategorydetail($id)
    {
        $data['musiccategories'] = $this->backgroundmusiccategory::where('id', $id)->first();
        $backgroundaudios = $this->backgroundaudio::where('background_category_id', $id)->get();
        foreach($backgroundaudios as $backgroundaudio){
            $track=$this->track::where('background_music_id',$backgroundaudio->id)->first();
            $backgroundaudio->is_used=isset($track)?1:0;
        }
        $data['backgroundaudios']=$backgroundaudios;
        $data['baseurl']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/audios/";
        $data['imagepath']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";
        
        return view('admin/pages/music-category-detail', $data);
    }  
    
    public function trackManagement(Request $request) {
        $data['tracks'] = $this->track::select('tracks.*', 'categories.category_name', 'sub_categories.sub_category_name', 'background_theme_images.background_theme_img')
                ->leftJoin('categories', 'categories.id', 'tracks.track_category_id')
                ->leftJoin('sub_categories', 'sub_categories.id', 'tracks.track_sub_category_id')
                ->leftJoin('background_theme_images', 'background_theme_images.id', 'tracks.background_img_id')
                ->orderBy('id', 'DESC')
                ->get();
        
        $data['imagepath']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/";
        
        $data['categories'] = $this->category::orderBy('id', 'DESC')->get();      
        $data['subcategories'] = $this->subcategory::orderBy('id', 'DESC')->get();

       return view('admin/pages/track-management', $data);   
    }
    
    public function trackDetail($id)
    {
        $data['backgroundmusiccategories'] = $this->backgroundmusiccategory::get();
        
        
        $data['trackaffirmations'] = $this->trackaffirmation::where('track_id', $id)->with('affirmation')->get();
        $data['trackData'] = $this->track::where('id', $id)->first();
        $data['backgroundMusicAudio'] =[];
        $data['backgroundMusicCatId']="";
        if(isset($data['trackData']->background_music_id)){
            $backgroundMusic=$this->backgroundaudio::where('id',$data['trackData']->background_music_id)->first();
            if(isset($backgroundMusic)){
                $data['backgroundMusicId']=$data['trackData']->background_music_id;
                $data['backgroundMusicCatId']=$backgroundMusic->background_category_id;
                $data['backgroundMusicAudio'] = $this->backgroundaudio::where('background_category_id',$backgroundMusic->background_category_id)->get();
            }
        }
        
        return view('admin/pages/tracks-mgt-detail', $data);
    } 
    public function trackStatus($id,$status)
    {
      
        $data= $this->track::where('id', $id)->first();
        if($data){
             $data= $this->track::where('id', $id)->update(['track_status'=>$status]);
              return redirect()->back();
        }else{
            return abort(404);
        }
        
    } 
    public function updateTrackAudio(Request $request) {
                    $arr = ([
                        'background_music_id' => $request->background_music_id,
                    ]);
                      $data=  $this->track::where('id', $request->trackId)->first();
           
            if($data){
                 $this->track::where('id', $request->trackId)->update($arr);
                return response()->json(['success' => true, 'message' => 'Track updated successfully.']);
            }else{
                 return response()->json(['success' => false, 'message' => 'Something want wrong.']);
            }
           
            
    }
    
    public function speakerManagement(Request $request) 
    {
        $data['speakers'] = $this->speaker::orderBy('id', 'DESC')->get();
        $data['imagepath']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/speakers/";
       
        return view('admin/pages/speaker-management', $data);   
    }
    
    public function playlistManagement(Request $request) 
    {
        $data['playlists'] = DB::table('playlists')
        ->join('tracks', 'playlists.track_id', '=', 'tracks.id')
        ->select('tracks.id', 'tracks.track_title')
        ->orderBy('playlists.id', 'DESC')
        ->get();
        return view('admin/pages/playlist-management', $data);   
    }
    
    public function legaltermManagement(Request $request) 
    {
        $data['pages'] = $this->page::All();
        return view('admin/pages/legalterm-management', $data);   
    }
    
      public function legalTermdetail($id)
    {
        $data['pages'] = $this->page::where('id', $id)->first();
        return view('admin/pages/legal-terms-mgt-detail', $data);
    } 
    
    public function sociallinkManagement(Request $request) 
    {
        $data['socialLinks'] =  $this->social::All();
        $data['imagepath'] = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/social_link/";

        return view('admin/pages/social-link-management', $data);   
    }
    
    public function affirmationManagement(Request $request) 
    {
        $affirmations = $this->affirmation::paginate(10);
        if ( ! empty ($affirmations)) {
            foreach ($affirmations as $k=> $affirmation) {
                $affirmations[$k]['category']     = $this->affirmationcategory::where(['aff_id' =>$affirmation['id'],'affirmation_categories.category_type' =>'cat'])->leftJoin('categories', 'affirmation_categories.category_id', 'categories.id')->get()->toArray();
                $affirmations[$k]['sub_category'] = $this->affirmationcategory::where(['aff_id' =>$affirmation['id'],'affirmation_categories.category_type' =>'subcat'])->leftJoin('sub_categories', 'affirmation_categories.category_id', 'sub_categories.id')->get()->toArray();
                $affirmations[$k]['tracks']       = $this->trackaffirmation::where(['aff_id' =>$affirmation['id']])->leftJoin('tracks', 'track_affirmations.track_id', 'tracks.id')->get()->toArray();
                $affirmations[$k]['files']        = $this->affirmationfile::where('type',1)->where(['aff_id' =>$affirmation['id']])->get()->toArray();
                $affirmations[$k]['subliminalfiles']        = $this->affirmationfile::where('type',2)->where(['aff_id' =>$affirmation['id']])->first();
            }
        }
        $data['affirmations'] =  $affirmations;
        return view('admin/pages/affirmation-management', $data);   
    }
    public function affirmationStatus($id,$status) 
    {
        $affirmations = $this->affirmation::where('id',$id)->first();
        if ( ! empty ($affirmations)) {
            
            $affirmations->status=$status;
            $affirmations->save();
           
            return redirect()->back();
        }else{
            return abort(404);
        }
    
    }
    
    public function faq(Request $request) 
    {
        $data['faqs'] = $this->faq::orderBy('question','asc')->get();
        return view('admin/pages/faq', $data);   
    }
    
    public function deleteTestData(Request $request) 
    {
        $users = $this->user::where('email', 'like', '%@yopmail.com')->get();
    
        return  $users->count();
        if ($users->count()) {
            foreach ($users as $userData) {
                $userInfo = $userData->toArray();
    
                if (!empty($userInfo['user_img'])) {
                    $s3Path = 'images/users_images/' . $userInfo['user_img'];
                    if (Storage::disk('s3')->exists($s3Path)) {
                        Storage::disk('s3')->delete($s3Path);
                    }
                }
    
                
                $userId = $userInfo['id'];
                $this->notification::where('sender_id', $userId)->orWhere('receiver_id', $userId)->delete();
                $this->playtrack::where('user_id', $userId)->delete();
                $this->redeemcode::where('user_id', $userId)->delete();
                $this->usersubcategory::where('user_id', $userId)->delete();
                $this->userchoice::where('user_id', $userId)->delete();
                $this->usercategory::where('user_id', $userId)->delete();
                $this->suggestaffirmation::where('user_id', $userId)->delete();
                $this->notificationreminder::where('user_id', $userId)->delete();
                $this->favouriteaffirmation::where('user_id', $userId)->delete();
                $this->contact::where('user_id', $userId)->delete();
                $this->affirmationofday::where('user_id', $userId)->delete();
                $this->usertoken::where('user_id', $userId)->delete();
    
                $userData->delete();
            }
    
            $response = ['success' => 'true', 'message' => 'All @yopmail.com users deleted successfully'];
        } else {
            $response = ['success' => 'false', 'message' => 'No users found with @yopmail.com email'];
        }
    
        return $this->finalResponse($response); 
    }

    public function logOut(Request $request) 
    {
        $request->session()->forget('is_admin');
        $request->session()->forget('admin_email');
        $request->session()->forget('admin_name');
        return redirect('admin');
    }
      public function changePassword(Request $request) 
    {
       return view('admin/pages/change-password'); 
    }
    
      public function saveChangedPassword(Request $request) 
    {
       $validator = Validator::make( $request->all(), [
            'current_password' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);
        
         if ( $validator->fails() ) {
            return redirect()->back()->withError($validator->messages()->first())->withInput();
        } else {
             $user = $this->admin::where('id',$request->session()->get('is_admin'))->first();
            
           
                if (!Hash::check($request->current_password, $user->password)) {
                    return redirect()->back()->with('error', 'The current password does not match our records.');
                }
                $user->password = Hash::make($request->password);
                $user->save();
                 return redirect()->back()->with('success', 'Password changed successfully.');
        }
    }
    
    public function userDetail($id) 
    {
        $user = $this->user::where(['id' => $id])->first();
        if($user){
            $data['affirmation'] = $this->affirmationofday::where(['user_id' => $id])->first();
                    
            $data['user']=$user;
            $data['imagepath'] = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/users_images/";
             
            return view('admin/pages/user-detail', $data);
        }else{
        return abort(404);
        }
        
    }
    
    public function editchoiceDetail(Request $request) 
    {
        $validator = Validator::make( $request->all(), 
            [
                'editchoicename' => 'required',
                'editchoiceimg'  => 'image'
            ],
            [
                'editchoicename.required' => 'Choice name is required',
                'editchoiceimg.image' => 'Images are allowed only'
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value)
                {
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            }  else  {
                $choicename = $request->editchoicename;
                $choiceid   = $request->editchoiceId;
        
                $choiceData = $this->choice::where(['id' => $choiceid])->first();
                
                if ( ! empty ( $request->file('editchoiceimg') ) ) {   
                    if($choiceData['choice_img'] != "") {
                        // $image_path = public_path('choices/'.$choiceData['choice_img']);
                        // @unlink($image_path);
                        if (Storage::disk('s3')->exists('images/choices/'.$choiceData['choice_img'])) {
                            Storage::disk('s3')->delete('images/choices/'.$choiceData['choice_img']);
                    
                        }
                    } 
                    
                    $imgName = $request->file('editchoiceimg')->getClientOriginalName();
                    $imageName = time().'_'.$imgName;
                 
                    // $request->editchoiceimg->move(public_path('choices'), $imageName);
                    $path = Storage::disk('s3')->put('images/choices/' .$imageName, file_get_contents($request->file('editchoiceimg')));    

                } else {
                    $imageName = "";
                } 
        
                if ( ! empty ( $request->file('editchoiceimg') ) ) { 
                    $arr = ([
                        'choice_img'  => $imageName,
                        'choice_name' => $choicename
                    ]);
                } else {
                    $arr = ([
                        'choice_name' => $choicename
                    ]);
                } 
                
                $this->choice::where(['id' => $choiceid])->update($arr);
                $response = ['success'=>'true','message'=>'Choice updated successfully'];
            }
            return $this->finalResponse($response);  
    }
    
    public function deletechoiceDetail(Request $request) 
    {
        $choiceData = $this->choice::where(['id' => $request->choice_id])->first();

        if($choiceData) {
            $choiceInfo = $choiceData->toArray();
            if($choiceInfo['choice_img'] != "") {
                // $image_path = public_path('choices/'.$choiceInfo['choice_img']);
                // @unlink($image_path);
                if (Storage::disk('s3')->exists('images/choices/'.$choiceInfo['choice_img'])) {
                    Storage::disk('s3')->delete('images/choices/'.$choiceInfo['choice_img']);
            
                }
            }  
         
            $this->userchoice::where(['choice_id' => $request->choice_id])->delete();
            $this->choice::where(['id' => $request->choice_id])->delete();
            $response = ['success'=>'true','message'=>'Choice deleted successfully'];
        } else {
            $response = ['success'=>'false','message'=>'Choice not found'];
        }
        
        return $this->finalResponse($response); 
    }
    
    public function addChoice(Request $request) 
    {
         $validator = Validator::make( $request->all(), 
            [
                'addchoicename' => 'required',
                'addchoiceimg'  => 'required|image'
            ],[
                'addchoicename.required' => 'choice name is required',
                'addchoiceimg.image' => 'Images are allowed only'
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value){
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            }  else {
                $choicename = $request->addchoicename;
                $imgName = $request->file('addchoiceimg')->getClientOriginalName();
                $imageName = time().'_'.$imgName;
             
            //    $choiceimg =  $request->addchoiceimg->move(public_path('choices'), $imageName);
                $path = Storage::disk('s3')->put('images/choices/' .$imageName, file_get_contents($request->file('addchoiceimg')));    

        
                $arr = ([
                    'choice_img'        => $imageName,
                    'choice_img_active' => $imageName,
                    'choice_name'       => $choicename
                ]);
        
                $this->choice::create($arr);
                $response = ['success'=>'true','message'=>'Choice inserted successfully'];
            }
        return $this->finalResponse($response); 
    }

    
    public function suspendUser(Request $request) 
    {
        $suspendUser   = $request->user_id;
        $suspendStatus = $request->user_status;

        $arr = ([
            'is_user_active' => $suspendStatus
        ]);

        $this->user::where(['id' => $suspendUser])->update($arr);
        
        if($suspendStatus == "active") {
            $msg = "User active successfully";
        }  else {
            $msg = "User suspended successfully";
        } 
        $response = ['success'=>'true','message'=> $msg];
        return $this->finalResponse($response); 
    }
    
    public function addCategory(Request $request) 
    {
        // Validate the incoming request data
        $validator = Validator::make($request->all(), [
            'addcatname' => 'required',
            'addcatimg'  => 'required|image'
        ], [
            'addcatname.required' => 'Category name is required',  
            'addcatimg.image' => 'Images are allowed only'
        ]);
    
        // Check if validation fails
        if ($validator->fails()) {
            foreach($validator->messages()->all() as $value){
                $error = $value;
            }
            $response = [
                'success'     => 0,
                'message'     => $error,
                'http_status' => 400
            ];
        } 
        else {
            // Extract the category name and image file from the request
            $catname = $request->addcatname;
            $imgName = $request->file('addcatimg')->getClientOriginalName();
            $imageName = time().'_'.$imgName;
    
            // Move the image to the public categories directory
            // $request->addcatimg->move(public_path('categories'), $imageName);
            $path = Storage::disk('s3')->put('images/categories/' .$imageName, file_get_contents($request->file('addcatimg')));    

            // Prepare the data for database insertion
            $arr = [
                'category_img'        => $imageName,
                'category_img_active' => $imageName,
                'category_name'       => $catname
            ];
    
            // Insert the new category into the database
            $this->category::create($arr);
            $response = ['success' => 'true', 'message' => 'Category inserted successfully'];
        }
    
        // Return the final response
        return $this->finalResponse($response); 
    }
    
    public function editcatDetail(Request $request) 
    {
        $validator = Validator::make( $request->all(), 
            [
                'editcatname' => 'required',
                'editcatimg'  => 'image'
            ], 
            [
                'editcatname.required' => 'Category name is required',
                'editcatimg.image' => 'Images are allowed only'
                ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value){
                     $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            }   else  {
                $catname   = $request->editcatname;
                $catid     = $request->editcatId;
        
                $catData = $this->category::where(['id' => $catid])->first();
                
                if ( ! empty ( $request->file('editcatimg') ) ) {   
                    if($catData['category_img'] != "") {
                        // $image_path = public_path('categories/'.$catData['category_img']);
                        // @unlink($image_path);

                        if (Storage::disk('s3')->exists('images/categories/'.$catData['category_img'])) {
                            Storage::disk('s3')->delete('images/categories/'.$catData['category_img']);
                    
                        }
                    } 
                    
                    $imgName = $request->file('editcatimg')->getClientOriginalName();
                    $imageName = time().'_'.$imgName;
                 
                    // $request->editcatimg->move(public_path('categories'), $imageName);
                    $path = Storage::disk('s3')->put('images/categories/' .$imageName, file_get_contents($request->file('editcatimg')));    

                } else {
                    $imageName = "";
                } 
        
                if ( ! empty ( $request->file('editcatimg') ) ) { 
                    $arr = ([
                        'category_img'    => $imageName,
                        'category_img_active' => $imageName,
                        'category_name'   => $catname,
                        
                    ]);
                } else {
                    $arr = ([
                        'category_name'   => $catname,
                        
                    ]);
                } 
                $this->category::where(['id' => $catid])->update($arr);
                $response = ['success'=>'true','message'=>'Category updated successfully'];
            }
            return $this->finalResponse($response); 
    }

    public function deletecatDetail(Request $request) 
    {
        $catData = $this->category::where(['id' => $request->cat_id])->first();

        if($catData) {
            $catInfo = $catData->toArray();

            $affCount = $this->affirmationcategory::where(['category_type' => 'cat', 'category_id' => $request->cat_id])->count();
            $catCount = $this->usercategory::where(['category_id' => $request->cat_id])->count();
            $subCatCount = $this->subcategory::where(['category_id' => $request->cat_id])->count();
            $trackCount = $this->track::where(['track_category_id' => $request->cat_id])->count();

            if( ($affCount > 0) || ($catCount > 0) || ($subCatCount > 0) || ($trackCount > 0)) {
                $response = ['success'=>'false','message'=>'Cant delete this category because this category used in further tables.'];
            }  else { 
                if($catInfo['category_img'] != "") {
                    // $image_path = public_path('categories/'.$catInfo['category_img']);
                    // @unlink($image_path);
                    if (Storage::disk('s3')->exists('images/categories/'.$catInfo['category_img'])) {
                        Storage::disk('s3')->delete('images/categories/'.$catInfo['category_img']);
                
                    }
                }  
             
                $this->category::where(['id' => $request->cat_id])->delete();
            
                $response = ['success'=>'true','message'=>'Category deleted successfully'];
            }
        } else {
            $response = ['success'=>'false','message'=>'Category not found'];
        }
        return $this->finalResponse($response); 
    }

    public function suspendCat(Request $request) 
    {
        $suspendUser   = $request->cat_id;
        $suspendStatus = $request->cat_status;

        $arr = ([
            'category_status' => $suspendStatus
        ]);

        $this->category::where(['id' => $suspendUser])->update($arr);
        
        if($suspendStatus == "active") {
            $msg = "Category active successfully";
        }  else {
            $msg = "Category suspended successfully";
        } 
        $response = ['success'=>'true','message'=> $msg];
        return $this->finalResponse($response); 
    }

    public function deleteuserDetail(Request $request) 
    {
        $userData = $this->user::where(['id' => $request->user_id])->first();
        if($userData) {
            $userInfo = $userData->toArray();
            if($userInfo['user_img'] != "") {
                // $image_path = public_path('userImages/'.$userInfo['user_img']);
                // @unlink($image_path);

                if (Storage::disk('s3')->exists('images/users_images/'.$userInfo['user_img'])) {
                    Storage::disk('s3')->delete('images/users_images/'.$userInfo['user_img']);
            
                }

            }
            //$this->shareinvitecode::where('sender_id', $request->user_id)->orWhere('receiver_id', $request->user_id)->delete();
            $this->notification::where('sender_id', $request->user_id)->orWhere('receiver_id', $request->user_id)->delete();
            $this->playtrack::where(['user_id' => $request->user_id])->delete();
            $this->redeemcode::where(['user_id' => $request->user_id])->delete();
            $this->usersubcategory::where(['user_id' => $request->user_id])->delete();
            $this->userchoice::where(['user_id' => $request->user_id])->delete();
            $this->usercategory::where(['user_id' => $request->user_id])->delete();
            $this->suggestaffirmation::where(['user_id' => $request->user_id])->delete();
            $this->notificationreminder::where(['user_id' => $request->user_id])->delete();
            $this->favouriteaffirmation::where(['user_id' => $request->user_id])->delete();
            $this->contact::where(['user_id' => $request->user_id])->delete();
            $this->affirmationofday::where(['user_id' => $request->user_id])->delete();
            $this->usertoken::where(['user_id' => $request->user_id])->delete();
            $this->user::where(['id' => $request->user_id])->delete();
            $response = ['success'=>'true','message'=>'User deleted successfully'];
        
        } else {
            $response = ['success'=>'false','message'=>'User not found'];
        }
        
        return $this->finalResponse($response); 
    }


    public function userstatusUpdate(Request $request) {
        $userData = $this->user::where(['id' => $request->id])->first();
        if ($userData) {
       
        if(($userData->is_subscription=='monthly' && ($userData->subscription_status=='subscription' || $userData->subscription_status=='subscription trial')) || ($userData->is_subscription=='yearly' && ($userData->subscription_status=='subscription'|| $userData->subscription_status=='subscription trial')) || ($userData->is_subscription=='lifetime' && ($userData->subscription_status=='subscription'|| $userData->subscription_status=='subscription trial')) ){
             $response = ['success'=>'false','message'=>'User already has paid subscription.'];
        }else{
             if(empty($userData->is_subscription)){
                      $dt = utcTime();
        }else{
                  if(!empty($userData->subscription_last_date)){
            
                      $singleUtcTime = utcTime();
                      $utctimeStamp          =date('Y-m-d', strtotime($singleUtcTime)); 
                      $subscriptiontimeStamp =date('Y-m-d', strtotime($userData->subscription_last_date)); 
                     
                       if($utctimeStamp>$subscriptiontimeStamp){
                           $dt = utcTime();
                       }else{
                           $dt = $userData->subscription_last_date;
                       }
                   
                   }else{
                       $dt = utcTime();
                   }
        } 
        
        if($request->status=="monthly"){
            $updatedTime = date('Y-m-d H:i:s', strtotime($dt. ' +1 month'));
             $dataArr = array('subscription_status' => 'trial', 'is_subscription' => 'monthly', 'subscription_last_date' => $updatedTime);
        }else if($request->status=="yearly"){
            $updatedTime = date('Y-m-d H:i:s', strtotime($dt. ' +1 year'));
             $dataArr = array('subscription_status' => 'trial', 'is_subscription' => 'yearly', 'subscription_last_date' => $updatedTime);
        }else if($request->status=="lifetime"){
            $updatedTime = date('Y-m-d H:i:s', strtotime($dt. ' +100 year'));
             $dataArr = array('subscription_status' => 'trial', 'is_subscription' => 'lifetime', 'subscription_last_date' => $updatedTime);
        }else{
            
             $dataArr = array('subscription_status' => '', 'is_subscription' => '', 'subscription_last_date' => '');
        }    
            $this->user::where(['id' => $request->id])->update($dataArr);

            if($request->status=="monthly" || $request->status=="yearly" || $request->status=="lifetime"){
             
                /* START FLUENT CRM  */
                   $fluentUrl = env('FLUENT_CRM_URL',"https://club.highenergymind.app/");
                   $fluentKey = env('FLUENT_CRM_ADMIN_SUBSCRIPTION_HASH',"a708e614-352d-40fc-ba17-a52c5efe8c8f");
                   
                   $completeUrl = $fluentUrl."?fluentcrm=1&route=contact&hash=".$fluentKey;
                  
                   $crmArr = array('first_name' => $userData->first_name, 'email' => $userData->email, 'language' => ($userData->language=="en")?'English':'German', 'age' => $userData->min_age."-".$userData->max_age);
           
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

            $response = ['success'=>'true','message'=>'Data updated successfully.'];
        }
        
        
        } else {
            $response = ['success'=>'false','message'=>'Something went wrong.'];
        }
        return $this->finalResponse($response); 
    }
    
     public function addSubCategory(Request $request) {
         
         $validator = Validator::make( $request->all(), 
            [
                'addsubcatname' => 'required',
                'addsubcatimg'  => 'required|image'
            ],
            ['addsubcatname.required' => 'Sub category name is required',
             'addsubcatimg.image' => 'Images are allowed only'
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value){
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            }  else {
                $catsubname = $request->addsubcatname;
                $categoryID = $request->subcategoryID;
                $imgName = $request->file('addsubcatimg')->getClientOriginalName();
                $imageName = time().'_'.$imgName;
             
                // $request->addsubcatimg->move(public_path('subcategories'), $imageName);
                $path = Storage::disk('s3')->put('images/subcategories/' .$imageName, file_get_contents($request->file('addsubcatimg'))); 
                $arr = ([
                    'sub_category_img'  => $imageName,
                    'sub_category_name' => $catsubname,
                    'category_id'=>$categoryID
                ]);
        
                $this->subcategory::create($arr);
                $response = ['success'=>'true','message'=>'Sub Category inserted successfully'];
            }
        return $this->finalResponse($response); 
    }
    
    public function editsubcatDetail(Request $request) {
        $validator = Validator::make( $request->all(), 
            [   'editsubcatname' => 'required',
                'editSubcatimg'  => 'image'
            ],
            [
                'editsubcatname.required' => 'Sub category name is required',
                'editSubcatimg.image' => 'Images are allowed only'
                ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value)
                {
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            } else {
                $catname   = $request->editsubcatname;
                $catid     = $request->editsubcatId;
        
                $catData = $this->subcategory::where(['id' => $catid])->first();
                if ( ! empty ( $request->file('editSubcatimg') ) ) {   
                    if($catData['sub_category_img'] != "") {
                        // $image_path = public_path('subcategories/'.$catData['sub_category_img']);
                        // @unlink($image_path);
                        if (Storage::disk('s3')->exists('images/subcategories/'.$catData['sub_category_img'])) {
                            Storage::disk('s3')->delete('images/subcategories/'.$catData['sub_category_img']);
                    
                        }
                    } 
                    
                    $imgName = $request->file('editSubcatimg')->getClientOriginalName();
                    $imageName = time().'_'.$imgName;
                 
                    // $request->editSubcatimg->move(public_path('subcategories'), $imageName);
                    $path = Storage::disk('s3')->put('images/subcategories/' .$imageName, file_get_contents($request->file('editSubcatimg'))); 
                
                } else {
                    $imageName = "";
                } 

                if ( ! empty ( $request->file('editSubcatimg') ) ) { 
                    $arr = ([
                        'sub_category_img'    => $imageName,
                        // 'category_img_active' => $imageName,
                        'sub_category_name'   => $catname
                    ]);
                } else {
                    $arr = ([
                        'sub_category_name'   => $catname
                    ]);
                } 
                $this->subcategory::where(['id' => $catid])->update($arr);
                $response = ['success'=>'true','message'=>'Sub Category updated successfully'];
            }
            return $this->finalResponse($response); 
    }
    
    public function deleteSubcatDetail(Request $request) {

       $subcategory= $this->subcategory::where(['id' => $request->sub_cat_id])->first();

       if($subcategory){
        $catInfo = $subcategory->toArray();
        $trackCount = $this->track::where(['track_sub_category_id' => $request->sub_cat_id])->count();
        $affCount = $this->affirmationcategory::where(['category_type' => 'subcat', 'category_id' => $request->sub_cat_id])->count();
        $subcatCount = $this->usersubcategory::where(['sub_category_id' => $request->sub_cat_id])->count();

        if( ($affCount > 0) || ($trackCount > 0) || ($subcatCount > 0)) {
            $response = ['success'=>'false','message'=>'Cant delete this sub-category because this sub-category used in further tables.'];
        }  else { 
            if($catInfo['sub_category_img'] != "") {
                
                if (Storage::disk('s3')->exists('images/subcategories/'.$catInfo['sub_category_img'])) {
                    Storage::disk('s3')->delete('images/subcategories/'.$catInfo['sub_category_img']);
                }
            }  
             $this->usersubcategory::where(['sub_category_id' => $request->sub_cat_id])->delete();  
            $this->subcategory::where(['id' => $request->sub_cat_id])->delete();
            $response = ['success'=>'true','message'=>'Sub Category deleted successfully'];
        }

       }else{
        $response = ['success'=>'false','message'=>'Category not found'];
       }
        return $this->finalResponse($response); 
    }
    
    public function addTrackManagement(Request $request) {
        $validator = Validator::make( $request->all(), 
            [
                'addtrackname'   => 'required',
                'addtrackimg'    => 'required|image|dimensions:ratio=4/3',
                'addtrackimgone' => 'required|image|dimensions:ratio=9/16',
                'addtrackimgtwo' => 'required|image|dimensions:ratio=16/9'
            ],
            [
                'addtrackname.required'     => 'Track title is required',
                'addtrackimg.image'         => 'Images are allowed only',
                'addtrackimg.dimensions'    => 'Please use 4:3 image',
                'addtrackimgone.required'      => 'Image 9:16 is required',
                'addtrackimgone.image'      => 'Images are allowed only',
                'addtrackimgone.dimensions' => 'Please use 9:16 image',
                'addtrackimgtwo.image'      => 'Images are allowed only',
                'addtrackimgtwo.required'      => 'Image 16:9 is required',
                'addtrackimgtwo.dimensions' => 'Please use 16:9 image'
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value)
                {
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            } else {
                $catTracktitle = $request->addtrackname;
                $desc = $request->intdesc;
                $trackCatId = $request->TrackCatid;
                $TrackSubCatID = $request->TrackSubCatid;
                
                $imgName = $request->file('addtrackimg')->getClientOriginalName();
                $imageName = time().'_'.$imgName;
                
                $imgNameOne = $request->file('addtrackimgone')->getClientOriginalName();
                $imageNameOne = time().'_'.$imgNameOne;
                
                $imgNameTwo = $request->file('addtrackimgtwo')->getClientOriginalName();
                $imageNameTwo = time().'_'.$imgNameTwo;
             
                // $request->addtrackimg->move(public_path('background_track_img'), $imageName);
                // $request->addtrackimgone->move(public_path('background_track_img'), $imageNameOne);
                // $request->addtrackimgtwo->move(public_path('background_track_img'), $imageNameTwo);
               
                $path = Storage::disk('s3')->put('images/background_images/' .$imageName, file_get_contents($request->file('addtrackimg')));    
                $path = Storage::disk('s3')->put('images/background_images/' .$imageNameOne, file_get_contents($request->file('addtrackimgone')));    
                $path = Storage::disk('s3')->put('images/background_images/' .$imageNameTwo, file_get_contents($request->file('addtrackimgtwo')));    

                
                $arr = ([
                    'track_title' => $catTracktitle,
                    'track_desc'  => $desc,
                    'track_category_id' => $trackCatId,
                    'track_sub_category_id'  => $TrackSubCatID,
                    'track_thumbnail' => $imageName,
                    'track_thumbnail_first'  => $imageNameOne,
                    'track_thumbnail_second' => $imageNameTwo,
                    'background_img_id'  => 1,
                    'background_music_id'=>173,
                    'created_at'      => utcTime()
                    
                ]);
        
                $this->track::create($arr);
                $response = ['success'=>'true','message'=>'Track inserted successfully'];
            }
        return $this->finalResponse($response); 
    }
    
    public function getSubCats(Request $request)
    {
        $data['subcategories'] = $this->subcategory::where("category_id", $request->cat_id)->get();
        return response()->json($data);
    }

    public function editTrackManagement(Request $request) {
        $validator = Validator::make( $request->all(), 
            [
                'editTrackname'   => 'required',
                'edittrackimg'    => 'image|dimensions:ratio=4/3',
                'edittrackimgone' => 'image|dimensions:ratio=9/16',
                'edittrackimgtwo' => 'image|dimensions:ratio=16/9 ',
            ],
            [
                'editTrackname.required'   => 'Track title is required',
                'edittrackimg.image'       => 'Images are allowed only',
                'edittrackimg.dimensions'  => 'Please use 4:3 image',
                'edittrackimgone.image'       => 'Images are allowed only',
                'edittrackimgone.dimensions'  => 'Please use 9:16 image',
                'edittrackimgtwo.image'       => 'Images are allowed only',
                'edittrackimgtwo.dimensions'  => 'Please use 16:9 image',
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value)
                {
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            }  else  {
                $id = $request->edittrackId;
                $trackData = $this->track::where(['id' => $id])->first();

                if ( ! empty ( $request->file('edittrackimg') ) ) {   
                    if($trackData['track_thumbnail'] != "") {

                        if (Storage::disk('s3')->exists('images/background_images/'.$trackData['track_thumbnail'])) {
                            Storage::disk('s3')->delete('images/background_images/'.$trackData['track_thumbnail']);
                    
                        }

                        // $image_path = public_path('background_track_img/'.$trackData['track_thumbnail']);
                        // @unlink($image_path);
                    } 
                    
                    $imgName = $request->file('edittrackimg')->getClientOriginalName();
                    $imageName = time().'_'.$imgName;
                 
                    // $request->edittrackimg->move(public_path('background_track_img'), $imageName);
                    $path = Storage::disk('s3')->put('images/background_images/' .$imageName, file_get_contents($request->file('edittrackimg')));    

                    $trackData->track_thumbnail=$imageName;
                } 
                
                if ( ! empty ( $request->file('edittrackimgone') ) ) {   
                    if($trackData['track_thumbnail_first'] != "") {
                        if (Storage::disk('s3')->exists('images/background_images/'.$trackData['track_thumbnail_first'])) {
                            Storage::disk('s3')->delete('images/background_images/'.$trackData['track_thumbnail_first']);
                    
                        }
                        // $image_path = public_path('background_track_img/'.$trackData['track_thumbnail_first']);
                        // @unlink($image_path);
                    } 
                    
                    $imgName = $request->file('edittrackimgone')->getClientOriginalName();
                    $image2Name = time().'_'.$imgName;
                 
                    // $request->edittrackimgone->move(public_path('background_track_img'), $image2Name);
                    $path = Storage::disk('s3')->put('images/background_images/' .$image2Name, file_get_contents($request->file('edittrackimgone')));    

                    $trackData->track_thumbnail_first=$image2Name;
                } 
                if ( ! empty ( $request->file('edittrackimgtwo') ) ) {   
                    if($trackData['track_thumbnail_second'] != "") {
                        if (Storage::disk('s3')->exists('images/background_images/'.$trackData['track_thumbnail_second'])) {
                            Storage::disk('s3')->delete('images/background_images/'.$trackData['track_thumbnail_second']);
                    
                        }
                        // $image_path = public_path('background_track_img/'.$trackData['track_thumbnail_second']);
                        // @unlink($image_path);
                    } 
                    
                    $imgName = $request->file('edittrackimgtwo')->getClientOriginalName();
                    $image3Name = time().'_'.$imgName;
                 
                    // $request->edittrackimgtwo->move(public_path('background_track_img'), $image3Name);
                    $path = Storage::disk('s3')->put('images/background_images/' .$image3Name, file_get_contents($request->file('edittrackimgtwo')));    

                    $trackData->track_thumbnail_second=$image3Name;
                
                } 

                $trackData->track_title = $request->editTrackname;
                $trackData->track_desc  = $request->desc;
                $trackData->track_category_id = $request->editTrackCatid;
                $trackData->track_sub_category_id = $request->editTrackSubCatid;
                $trackData->background_img_id = 1;
                $trackData->created_at = utcTime();
                $trackData->save();
          
            
            $response = ['success'=>'true','message'=>'Track updated successfully'];
            }
        return $this->finalResponse($response); 
    }
    
    public function deleteTrackDetail(Request $request)
    {
        $userData = $this->trackaffirmation::where(['track_id' => $request->track_id])->delete();
        $userData = $this->favouriteaffirmation::where(['def_id' => $request->track_id,'fav_type'=>'track'])->delete();
        $userData = $this->playtrack::where(['track_id' => $request->track_id])->delete();
        $userData = $this->playlist::where(['track_id' => $request->track_id])->delete();
        $userData = $this->track::where(['id' => $request->track_id])->delete();
        $response = ['success'=>'true','message'=>'Track deleted successfully'];
        
        return $this->finalResponse($response); 
    }

    public function addThemeCategory(Request $request) {
         $validator = Validator::make( $request->all(), 
            [
                'addthemename'  => 'required'
            ]);
            if ( $validator->fails() ) {
                $response = [
                    'success'       => 0,
                    'message'       => "Theme title is required",
                    'http_status'   => 400
                ];
            } else {
                $themename = $request->addthemename;
        
                $arr = ([
                    'background_theme_category_name' => $themename
                ]);
        
                $this->backgroundthemecategory::create($arr);
                $response = ['success'=>'true','message'=>'Theme inserted successfully'];
            }
        return $this->finalResponse($response); 
    }
    
      public function editthemeDetail(Request $request) 
      {
            $validator = Validator::make( $request->all(), 
            [
                'editthemename'  => 'required'
            ]);
            
            if ( $validator->fails() ) {
                $response = [
                    'success'     => 0,
                    'message'     => "Theme title is required",
                    'http_status' => 400
                ];
            }  else {
                $themename   = $request->editthemename;
                $themeId     = $request->editthemeId;
          
                $arr = ([
                    'background_theme_category_name' => $themename
                ]);
       
                $this->backgroundthemecategory::where(['id' => $themeId])->update($arr);
                $response = ['success'=>'true','message'=>'Theme updated successfully'];
            }
            return $this->finalResponse($response); 
    }
    
    public function addnewTheme(Request $request) 
    {
        $validator = Validator::make( $request->all(), 
            [
                'addnewThemeimg'  => 'required|image'
            ]);
            
            if ( $validator->fails() ) {
                $response = [
                    'success'     => 0,
                    'message'     => "Only images are allowed",
                    'http_status' => 400
                ];
            } else {
                $themetype = $request->choseOpt;
                $themecat = $request->newthemeCat;
                $imgName = $request->file('addnewThemeimg')->getClientOriginalName();
                $imageName = time().'_'.$imgName;
             
                // $request->addnewThemeimg->move(public_path('background_track_img'), $imageName);
                $path = Storage::disk('s3')->put('images/background_images/' .$imageName, file_get_contents($request->file('addnewThemeimg')));    

                $arr = ([
                    'background_theme_img'  => $imageName,
                    'background_theme_category_id' => $themecat,
                    'background_theme_type'  => $themetype
                ]);
        
                $this->backgroundthemeimage::create($arr);
                $response = ['success'=>'true','message'=>'Theme inserted successfully'];
            }
        return $this->finalResponse($response); 
    }

    public function addMusicCategory(Request $request)
    {
           $validator = Validator::make( $request->all(), 
            [
                'addMusicname'  => 'required'
            ]);
            if ( $validator->fails() ) {
                $response = [
                    'success'     => 0,
                    'message'     => "Music category name is required",
                    'http_status' => 400
                ];
            }  else {
                $musicname = $request->addMusicname;
        
                $arr = ([
                    'background_music_category_name' => $musicname
                ]);
        
                $this->backgroundmusiccategory::create($arr);
                $response = ['success'=>'true','message'=>'Music inserted successfully'];
            }
        return $this->finalResponse($response); 
    }
    
    
    public function addMusic(Request $request) {
        $validator = Validator::make( $request->all(), 
            [
                'addmusiccatname'   => 'required|max:100',
                'addmusictrack'     => 'required|mimes:application/octet-stream,audio/mpeg,mpga,mp3,wav',
                'addMusiccatimg'    => 'required|image|dimensions:ratio=4/3',
                'addMusiccatimgone' => 'required|image|dimensions:ratio=9/16',
            ],
            [
               'addmusiccatname.required' => 'music name is required', 
               'addmusiccatname.max' => 'Track name must not be greater than 100 characters',
               'addmusictrack' => 'Mp3 are allowed only',
               'addMusiccatimg.image' => 'Images are allowed only',
               'addMusiccatimg.dimensions' => 'Please use 4:3 image',
               'addMusiccatimg.required' => 'Image 4:3 is required',
               'addMusiccatimgone.required' => 'Image 9:16 is required',
               'addMusiccatimgone.image' => 'Images are allowed only',
               'addMusiccatimgone.dimensions' => 'Please use 9:16 image',
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value){
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            } else {
                $musicname = $request->addmusiccatname;
                $backgroundCat = $request->MusiccategoryID;
                $backgroundtype = $request->choseOpt;
                $desc = $request->adddesc;
                $musicimgName = $request->file('addmusictrack')->getClientOriginalName();
                $trackName = time().'_'.$musicimgName;
             
                $path = Storage::disk('s3')->put('audios/' .$trackName, file_get_contents($request->file('addmusictrack')));    
                // $request->addmusictrack->move(public_path('background_track_audio'), $trackName);

                
                $imgName = $request->file('addMusiccatimg')->getClientOriginalName();
                $imageName = time().'_'.$imgName;
                
                $imgNameOne = $request->file('addMusiccatimgone')->getClientOriginalName();
                $imageNameOne = time().'_'.$imgNameOne;
             
                // $request->addMusiccatimg->move(public_path('background_track_img'), $imageName);
                // $request->addMusiccatimgone->move(public_path('background_track_img'), $imageNameOne);
               
                $path = Storage::disk('s3')->put('images/background_images/' .$imageName, file_get_contents($request->file('addMusiccatimg')));    
                $path = Storage::disk('s3')->put('images/background_images/' .$imageNameOne, file_get_contents($request->file('addMusiccatimgone')));    

                
                
                $arr = ([
                    'background_title'  => $musicname,
                    'background_img' => $imageName,
                    'background_img_first' => $imageNameOne,
                    'background_category_id' => $backgroundCat,
                    'background_type' => $backgroundtype,
                    'background_desc' => $desc,
                    'background_audio' => $trackName,
                    
                ]);
        
                $this->backgroundaudio::create($arr);
                $response = ['success'=>'true','message'=>'Music inserted successfully'];
            }
        return $this->finalResponse($response); 
    }
    public function editMusic(Request $request) {
        $validator = Validator::make( $request->all(), 
            [
                'addmusiccatname'   => 'required|max:100',
                'addmusictrack'     => 'mimes:application/octet-stream,audio/mpeg,mpga,mp3,wav',
                'addMusiccatimg'    => 'image|dimensions:ratio=4/3',
                'addMusiccatimgone' => 'image|dimensions:ratio=9/16',
            ],
            [
               'addmusiccatname.required' => 'music name is required', 
               'addmusiccatname.max' => 'Track name must not be greater than 100 characters',
               'addmusictrack' => 'Mp3 are allowed only',
               'addMusiccatimg.image' => 'Images are allowed only',
               'addMusiccatimg.dimensions' => 'Please use 4:3 image',
               'addMusiccatimgone.image' => 'Images are allowed only',
               'addMusiccatimgone.dimensions' => 'Please use 9:16 image',
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value){
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            } else {
                $musicname = $request->addmusiccatname;
                
                $backgroundAudio = $request->backgroundAudioID;
                $backgroundtype = $request->choseOpt;
                $desc = $request->adddesc;
                
                $backgroundaudios = $this->backgroundaudio::where('id', $backgroundAudio)->first();
                
                $backgroundaudios->background_title=$musicname;
                $backgroundaudios->background_type=$backgroundtype;
                $backgroundaudios->background_desc=$desc;

                if($request->hasFile('addmusictrack')){
                    if($backgroundaudios->background_audio != "") {
                        // $image_path = public_path('background_track_audio/'.$backgroundaudios->background_audio);
                        // @unlink($image_path);

                        if (Storage::disk('s3')->exists('audios/'.$backgroundaudios->background_audio)) {
                            Storage::disk('s3')->delete('audios/'.$backgroundaudios->background_audio);
                    
                        }
                    }

                    $musicimgName = $request->file('addmusictrack')->getClientOriginalName();
                    $trackName = time().'_'.$musicimgName;
                    $path = Storage::disk('s3')->put('audios/' .$trackName, file_get_contents($request->file('addmusictrack')));    

                    // $request->addmusictrack->move(public_path('background_track_audio'), $trackName);
                    $backgroundaudios->background_audio=$trackName;
                }
                if($request->hasFile('addMusiccatimg')){
                    if($backgroundaudios->background_img != "") {
                        if (Storage::disk('s3')->exists('images/background_images/'.$backgroundaudios->background_img)) {
                            Storage::disk('s3')->delete('images/background_images/'.$backgroundaudios->background_img);
                    
                        }

                        // $image_path = public_path('background_track_img/'.$backgroundaudios->background_img);
                        // @unlink($image_path);
                    }
                    $imgName = $request->file('addMusiccatimg')->getClientOriginalName();
                    $imageName = time().'_'.$imgName;
                    // $request->addMusiccatimg->move(public_path('background_track_img'), $imageName);
                    $path = Storage::disk('s3')->put('images/background_images/' .$imageName, file_get_contents($request->file('addMusiccatimg')));    

                    $backgroundaudios->background_img=$imageName;
                }
                if($request->hasFile('addMusiccatimgone')){
                    if($backgroundaudios->background_img_first != "") {
                        if (Storage::disk('s3')->exists('images/background_images/'.$backgroundaudios->background_img_first)) {
                            Storage::disk('s3')->delete('images/background_images/'.$backgroundaudios->background_img_first);
                    
                        }
                        // $image_path = public_path('background_track_img/'.$backgroundaudios->background_img_first);
                        // @unlink($image_path);
                    }
                    $imgNameOne = $request->file('addMusiccatimgone')->getClientOriginalName();
                    $imageNameOne = time().'_'.$imgNameOne;
                    // $request->addMusiccatimgone->move(public_path('background_track_img'), $imageNameOne);
                    $path = Storage::disk('s3')->put('images/background_images/' .$imageNameOne, file_get_contents($request->file('addMusiccatimgone')));    

                    $backgroundaudios->background_img_first=$imageNameOne;
                }
               
                $backgroundaudios->save();
               
        
        
                $response = ['success'=>'true','message'=>'Music updated successfully'];
            }
        return $this->finalResponse($response); 
    }

     public function getMusic(Request $request) {
            $data=  $this->backgroundaudio::where(['background_category_id' => $request->musicCatID])->get();
            return $data; 
    } 
     
    public function editmusicDetail(Request $request) {
         $validator = Validator::make( $request->all(), 
            [
                'editmusicname'  => 'required'
            ]);
            if ( $validator->fails() ) {
                $response = [
                    'success'       => 0,
                    'message'       => "Music name is required",
                    'http_status'   => 400
                ];
            }  else {
                $musicname   = $request->editmusicname;
                $musicId     = $request->editmusicId;
          
                $arr = ([
                    'background_music_category_name'   => $musicname
                ]);
           
                $this->backgroundmusiccategory::where(['id' => $musicId])->update($arr);
                $response = ['success'=>'true','message'=>'Music updated successfully'];
            }
            return $this->finalResponse($response); 
    }
    
    public function deleteMusicDetail(Request $request)
    {
        $userData = $this->backgroundmusiccategory::where(['id' => $request->music_id])->delete();
        $response = ['success'=>'true','message'=>'Music deleted successfully'];
        
        return $this->finalResponse($response);
    }
    
    public function deleteMusic(Request $request) {
            $userData = $this->backgroundaudio::where(['id' => $request->Music_id])->delete();
            $response = ['success'=>'true','message'=>'Music deleted successfully'];  
            return $this->finalResponse($response); 
    }
    
     public function addSpeaker(Request $request) {
        
         $validator = Validator::make( $request->all(), 
            [
                'addSpeakertitle' => 'required',
                'addSpeakername' => 'required',
                'addSpeakerimg'  => 'required|image'
            ],[
                'addSpeakertitle.required' => 'Speaker title is required',
                'addSpeakername.required' => 'Speaker name is required',
                'addSpeakerimg.image' => 'Images are allowed only',
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value){
                    $error = $value;
                }
                $response = [
                    'success'       => 0,
                    'message'       => $error,
                    'http_status'   => 400
                ];
            }  else {
                $speakertitle =  $request->addSpeakertitle;       
                $speakername = $request->addSpeakername;
                $speakertype = $request->type;
                $imgName = $request->file('addSpeakerimg')->getClientOriginalName();
                $imageName = time().'_'.$imgName;

                // $request->addSpeakerimg->move(public_path('speakers'), $imageName);
                $path = Storage::disk('s3')->put('images/speakers/' .$imageName, file_get_contents($request->file('addSpeakerimg')));    

                $arr = ([
                    'speaker_title' => $speakertitle,
                    'speaker_name'  => $speakername,
                    'speaker_img' => $imageName,
                    'speaker_type'=>$speakertype
                ]);
        
                $this->speaker::create($arr);
                $response = ['success'=>'true','message'=>'Speaker inserted successfully'];
            }
        return $this->finalResponse($response); 
    }
    
    
     public function editSpeakerDetail(Request $request) {
         
        $validator = Validator::make( $request->all(), 
            [
                'editspeakerTitle' => 'required',
                'editspeakername' => 'required',
                'editspeakerimg'  => 'image'
            ], 
            [
                'editspeakerTitle.required' => 'Title is required',
                'editspeakername.required' => 'Speaker name is required',
                'editspeakerimg.image' => 'Images are allowed only'
            ]);
            if ( $validator->fails() ) {
                
                foreach($validator->messages()->all() as $value){
                     $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            }  else {
                $speakerTitle = $request->editspeakerTitle;
                $speakerName  = $request->editspeakername;
                $SID   = $request->editspeakerId;
                $cptype = $request->type;
        
                $speakerData = $this->speaker::where(['id' => $SID])->first();
        
                if ( ! empty ( $request->file('editspeakerimg') ) ) {   
                    if($speakerData['speaker_img'] != "") {
                        // $image_path = public_path('speakers/'.$speakerData['speaker_img']);
                        // @unlink($image_path);

                        if (Storage::disk('s3')->exists('images/speakers/'.$speakerData['speaker_img'])) {
                            Storage::disk('s3')->delete('images/speakers/'.$speakerData['speaker_img']);
                    
                        }
                    } 
                    
                    $imgName = $request->file('editspeakerimg')->getClientOriginalName();
                    $imageName = time().'_'.$imgName;
                 
                    // $request->editspeakerimg->move(public_path('speakers'), $imageName);
                    $path = Storage::disk('s3')->put('images/speakers/' .$imageName, file_get_contents($request->file('editspeakerimg')));    

                } else {
                    $imageName = "";
                } 

                if ( ! empty ( $request->file('editspeakerimg') ) ) { 
                    $arr = ([
                        'speaker_title'  => $speakerTitle,
                        'speaker_name'   => $speakerName,
                        'speaker_img'    => $imageName,
                        'speaker_type' => $cptype
                    ]);
                } else {
                    $arr = ([
                        'speaker_title'  => $speakerTitle,
                        'speaker_name'   => $speakerName,
                        'speaker_type' => $cptype
                    ]);
                } 
                $this->speaker::where(['id' => $SID])->update($arr);
                $response = ['success'=>'true','message'=>'Speaker updated successfully'];
            }
            return $this->finalResponse($response); 
    }
    
      public function deletespeakerDetail(Request $request) {
        $speakerData = $this->speaker::where(['id' => $request->speaker_id])->first();

        if($speakerData) {
            $speakerInfo = $speakerData->toArray();
            if($speakerInfo['speaker_img'] != "") {

                if (Storage::disk('s3')->exists('images/speakers/'.$speakerInfo['speaker_img'])) {
                    Storage::disk('s3')->delete('images/speakers/'.$speakerInfo['speaker_img']);
            
                }
                // $image_path = public_path('speakers/'.$speakerInfo['speaker_img']);
                // @unlink($image_path);
            }  
         
            $this->speaker::where(['id' => $request->speaker_id])->delete();
            $response = ['success'=>'true','message'=>'Speaker deleted successfully'];
        
        } else {
            $response = ['success'=>'false','message'=>'Category not found'];
        }
        
        return $this->finalResponse($response); 
    }
    public function speakerStatus($id,$status) 
    {
        $speaker = $this->speaker::where('id',$id)->first();
        if ( ! empty ($speaker)) {
            
            $speaker->speaker_status=$status;
            $speaker->save();
           
            return redirect()->back();
        }else{
            return abort(404);
        }
    
    }
    
    public function addFAQ(Request $request) {
        
         $validator = Validator::make( $request->all(), 
            [
                'addFaqtitle' => 'required',
                'addFaqDesc' => 'required'
               
            ],[
                'addFaqtitle.required' => 'Title is required',
                'addFaqDesc.required' => 'Description is required'
                
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value){
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            } else {
                $faqtitle = $request->addFaqtitle;       
                $faqdesc  = $request->addFaqDesc;
        
                $arr = ([
                    'question'   => $faqtitle,
                    'answer'     => $faqdesc,
                    'created_at' => utcTime()
                ]);
        
               $this->faq::create($arr);
                $response = ['success'=>'true','message'=>'Title inserted successfully'];
            }
        return $this->finalResponse($response); 
    }
    
    
    public function editFaqDetail(Request $request) {   
         
        $validator = Validator::make( $request->all(), 
            [
                'editFaqTitle' => 'required',
                'editFaqdesc' => 'required'
                
            ], 
            [
                'editFaqTitle.required' => 'Title is required',
                'editFaqdesc.required' => 'Description is required'
                
            ]);
            if ( $validator->fails() ) {
                
                foreach($validator->messages()->all() as $value){
                     $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            } else {
                $faqTitle = $request->editFaqTitle;
                $faqDes  = $request->editFaqdesc;
                $FaqID   = $request->editFaqId;
        
                $this->faq::where(['id' => $FaqID])->first();

                $arr = ([
                    'question'   => $faqTitle,
                    'answer'     => $faqDes,
                    'created_at' => utcTime()
                ]);
            
                $this->faq::where(['id' => $FaqID])->update($arr);
                $response = ['success'=>'true','message'=>'category updated successfully'];
            }
            return $this->finalResponse($response); 
    }
    
    public function deleteFaqDetail(Request $request)
    {
       $this->faq::where(['id' => $request->faq_id])->delete();
       $response = ['success'=>'true','message'=>'Category deleted successfully'];
        
        return $this->finalResponse($response); 
    }
    
    public function deleteThemeImg($id)
    {
        if ($id ==1 ) {
            return redirect()->back()->withSuccess("You can't delete this image.");
        } else {
            $trackData = $this->track::where(['background_img_id' => $id])->get()->toArray();
           
            if(!empty($trackData)) {
                foreach($trackData as $track) :
                    $trackID = $track['id'];
                    $arr = array('background_img_id' => 1);
                    $this->track::where(['id' => $trackID])->update($arr);
                endforeach;
            }
            
            $img = $this->backgroundthemeimage::where(['id' => $id])->first();
            if($img['background_theme_img'] != "") {
                $affData = $this->affirmationofday::where(['affirmation_img' => $img['background_theme_img']])->get();

                if(!$affData->isEmpty()) {
                    $affLists = $affData->toArray();
                    
                    foreach($affLists as $key => $list) :
                        $imgArr = array('affirmation_img' => 'beautiful-spring-day.jpg');
                        $this->affirmationofday::where(['id' => $list['id']])->update($imgArr);
                    endforeach;
                }       
                if (Storage::disk('s3')->exists('images/background_images/'.$img['background_theme_img'])) {
                    Storage::disk('s3')->delete('images/background_images/'.$img['background_theme_img']);
            
                }
                // $image_path = public_path('background_track_img/'.$img['background_theme_img']);
                // @unlink($image_path);
            } 
            $img->delete();
            return redirect()->back()->withSuccess("Deleted successfully");
        }
    }
    
    public function exportCsv(Request $request)
    {
        $fileName = 'users.csv';
        $tasks = $this->user::all();
        
        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Full_name ', 'Email', 'Subscription Status', 'Gender', 'Age Group','redeemed Codes', 'Signup Date', 'Subscription End Date','Verification status','Active status','User Last Seen');

        $callback = function() use($tasks, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($tasks as $key => $task) {

                if($task->is_subscription == ''){
                    $res="free";
                }else if($task->is_subscription == '7days' && $task->subscription_status == 'trial'){
                    $res="premium code";
                }else if ($task->is_subscription == 'monthly' && $task->subscription_status == 'trial'){
                    $res= "admin subscription (monthly)";
                }else if ($task->is_subscription == 'yearly' && $task->subscription_status == 'trial'){
                    $res= "admin subscription (yearly)";
                }else if ($task->is_subscription == 'lifetime' && $task->subscription_status == 'trial'){
                    $res= "admin subscription (lifetime)";
                }
                else if($task->subscription_status == 'gift code'){
                    $res="gift code (".$task->is_subscription.")";
                }
                else {
                    $res= $task->is_subscription;
                }

                $userRedemedCodes = $this->redeemcode::where(['user_id' => $task->id])->count();
                if($task->is_email_verify == 1){
                    $isVerify="Verified";
                }else{
                    $isVerify="Not Verified";
                }

                if($task->is_user_active == "active"){
                    $isActive="Active";
                }else{
                    $isActive="Inactive";
                }

                
                
               fputcsv($file, array($task->first_name ." " .$task->last_name, $task->email, $res, $task->gender, $task->min_age.'-'.$task->max_age, $userRedemedCodes,$task->created_at, $task->subscription_last_date,$isVerify,$isActive,$task->last_login_at));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function addLegalTerm(Request $request) {
          
        $validator = Validator::make( $request->all(), 
            [
                'addtermname' => 'required',
                'addDescription'  => 'required'
            ],
            [
               'addtermname.required' => 'Legal Term name is required',  
               'addDescription.required' => 'Description is required'
               
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value){
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            }  else {
                $termname = $request->addtermname;
                $termdesc = $request->addDescription;
                
                $arr = ([
                    'slug'  => $termname,
                    'description' => $termdesc
                ]);
        
                $this->page::create($arr);
                $response = ['success'=>'true','message'=>'Legal term inserted successfully'];
            }
        return $this->finalResponse($response); 
    }
    
    
    public function editlegalTermDetail(Request $request) {
        $validator = Validator::make( $request->all(), 
        [
            'editTermName'  => 'required'
        ]);
        
        if ( $validator->fails() ) {
            $response = [
                'success'     => 0,
                'message'     => "Legal term title is required",
                'http_status' => 400
            ];
        }  else  {
            $legalTermName = $request->editTermName;
            $legalTermdesc = $request->editDescription;
            $legalTermId   = $request->editLegalTermId;
      
            $arr = ([
                'slug'   => $legalTermName,
                'description' => $legalTermdesc
            ]);
       
            $this->page::where(['id' => $legalTermId])->update($arr);
            $response = ['success'=>'true','message'=>'Legal term updated successfully'];
        }
        return $this->finalResponse($response); 
    }
    
    public function deleteLegalTerm(Request $request) {
        $this->page::where(['id' => $request->legalterm_id])->delete();
        $response = ['success'=>'true','message'=>'Legal term deleted successfully'];
        return $this->finalResponse($response); 
    }
    
    
      public function addSocialLink(Request $request) {
        
         $validator = Validator::make( $request->all(), 
            [
                'addLinkTitle'  => 'required',
                'addsocialLink' => 'required|url',
                'addLinkimg'    => 'required|image'
            ],[
                'addLinkTitle.required' => 'Social link title is required',
                'addsocialLink.required' => 'Link is required',
                'addsocialLink.url' => 'Link must be a valid URL',
                'addLinkimg.image' => 'Images are allowed only',
            ]);
            if ( $validator->fails() ) {
                foreach($validator->messages()->all() as $value){
                    $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            }  else {
                $linkTitle =  $request->addLinkTitle;       
                $linkName = $request->addsocialLink;
                $imgName = $request->file('addLinkimg')->getClientOriginalName();
                $imageName = time().'_'.$imgName;
             
            //    $request->addLinkimg->move(public_path('social_link_img'), $imageName);
               $path = Storage::disk('s3')->put('images/social_link/' .$imageName, file_get_contents($request->file('addLinkimg')));    

                $arr = ([
                    'social_link_title' => $linkTitle,
                    'link_name'  => $linkName,
                    'link_img' => $imageName
                ]);
        
                $this->social::create($arr);
                $response = ['success'=>'true','message'=>'Social Link inserted successfully'];
            }
        return $this->finalResponse($response); 
    }
    
     public function editSocialLink(Request $request) {
         
        $validator = Validator::make( $request->all(), 
            [
                'editLinkTitle' => 'required',
                'editLinkname' => 'required',
                'editLinkimg'  => 'image'
            ], 
            [
                'editLinkTitle.required' => 'Title is required',
                'editLinkname.required' => 'Link is required',
                'editLinkimg.image' => 'Images are allowed only'
            ]);
            
            if ( $validator->fails() ) {
                
                foreach($validator->messages()->all() as $value){
                     $error = $value;
                }
                $response = [
                    'success'     => 0,
                    'message'     => $error,
                    'http_status' => 400
                ];
            } 
            else {
                $socialLinkTitle = $request->editLinkTitle;
                $socialLink  = $request->editLinkname;
                $ID   = $request->editLinkId;
                $linkData = $this->social::where(['id' => $ID])->first();
                
                if ( ! empty ( $request->file('editLinkimg') ) ) {   
                    if($linkData['link_img'] != "") {
                        // $image_path = public_path('social_link_img/'.$linkData['link_img']);
                        // @unlink($image_path);

                        if (Storage::disk('s3')->exists('images/social_link/'.$linkData['link_img'])) {
                            Storage::disk('s3')->delete('images/social_link/'.$linkData['link_img']);
                    
                        }
                    } 
                    
                    $imgName = $request->file('editLinkimg')->getClientOriginalName();
                    $imageName = time().'_'.$imgName;
                 
                    // $request->editLinkimg->move(public_path('social_link_img'), $imageName);
                    $path = Storage::disk('s3')->put('images/social_link/' .$imageName, file_get_contents($request->file('editLinkimg')));    

                } else {
                    $imageName = "";
                } 
        
                if ( ! empty ( $request->file('editLinkimg') ) ) { 
                    $arr = ([
                        'social_link_title' => $socialLinkTitle,
                        'link_name'   => $socialLink,
                        'link_img'    => $imageName
                    ]);
                } else {
                    $arr = ([
                        'social_link_title' => $socialLinkTitle,
                        'link_name' => $socialLink
                    ]);
                } 
            $this->social::where(['id' => $ID])->update($arr);
            $response = ['success'=>'true','message'=>'Social link updated successfully'];
            }
            return $this->finalResponse($response); 
    }
    
    public function deleteSocialLink(Request $request) {
        $linkData = $this->social::where(['id' => $request->link_id])->first();

        if($linkData) {
            $linkInfo = $linkData->toArray();
            if($linkInfo['link_img'] != "") {
                if (Storage::disk('s3')->exists('images/social_link/'.$linkInfo['link_img'])) {
                    Storage::disk('s3')->delete('images/social_link/'.$linkInfo['link_img']);
            
                }
            }  
         
            $this->social::where(['id' => $request->link_id])->delete();
            $response = ['success'=>'true','message'=>'Social link deleted successfully'];
        
        } else {
            $response = ['success'=>'false','message'=>'Social link not found'];
        }
        
        return $this->finalResponse($response); 
    }
    

public function importCsvToDb(Request $request) {
    
try {    
        if($request->file('imageUpload') != "") {
			$originalName =  $request->file('imageUpload')->getClientOriginalName();
            $text =  $request->file('imageUpload')->clientExtension();
       
			if($text == "csv" || $text == "xls") {
                $imageName = time().'_'.$originalName; 
                $request->imageUpload->move(public_path('csvfile'), $imageName);
			    
				$file = fopen("public/csvfile/".$imageName,"r");
                $i = 0;
                $numberOfFields = 17;
                $csvArr = array();
                				
				while (($filedata = fgetcsv($file, 1000, ",")) !== FALSE) {
                    $num = count($filedata);
                    
                    if($i > 0 && $num == $numberOfFields) { 
                         
                        $csvArr[$i]['affirmation_id']           = trim($filedata[0]);
                        $csvArr[$i]['sub_category']             = trim($filedata[2]);
                        $csvArr[$i]['track']                    = trim($filedata[3]);
						$csvArr[$i]['affirmation_text_german']  = trim($filedata[4]);
						$csvArr[$i]['affirmation_text_english'] = trim($filedata[5]);
						$csvArr[$i]['audio_speaker_1']          = trim($filedata[6]);
						$csvArr[$i]['audio_speaker_2']          = trim($filedata[7]);
						$csvArr[$i]['audio_speaker_3']          = trim($filedata[8]);
						$csvArr[$i]['audio_speaker_4']          = trim($filedata[9]);
						$csvArr[$i]['audio_speaker_5']          = trim($filedata[10]);
						$csvArr[$i]['audio_speaker_6']          = trim($filedata[11]);
						$csvArr[$i]['audio_speaker_7']          = trim($filedata[12]);
						$csvArr[$i]['audio_speaker_8']          = trim($filedata[13]);
						$csvArr[$i]['audio_speaker_9']          = trim($filedata[14]);
						$csvArr[$i]['audio_speaker_10']         = trim($filedata[15]);
						$csvArr[$i]['subliminal_audio']         = trim($filedata[16]);
						$csvArr[$i]['created_at']               = utcTime();
						
						$catVal = explode(",",$filedata[1]);
						
						$subcatVal = explode(",",$filedata[2]);
						
						$speakerOne = (!empty($filedata[6]))?explode(",",$filedata[6]):'';
                        
						$speakerTwo = (!empty($filedata[7]))?explode(",",$filedata[7]):'';
						
						$speakerThree = (!empty($filedata[8]))?explode(",",$filedata[8]):'';
						
						$speakerFour = (!empty($filedata[9]))?explode(",",$filedata[9]):'';
						
						$speakerFive = (!empty($filedata[10]))?explode(",",$filedata[10]):'';
						
						$speakerSix = (!empty($filedata[11]))?explode(",",$filedata[11]):'';
						
						$speakerSeven = (!empty($filedata[12]))?explode(",",$filedata[12]):'';
						
						$speakerEight = (!empty($filedata[13]))?explode(",",$filedata[13]):'';
						
						$speakerNine = (!empty($filedata[14]))?explode(",",$filedata[14]):'';
					
						$speakerTen = (!empty($filedata[15]))?explode(",",$filedata[15]):'';
					
					
					  
                      $csvArr[$i]['category_id']=[];
						if(!empty($catVal)) {
    					    foreach($catVal as $k => $cat) :
    					        $catData = $this->category::where(['category_name' => $cat])->first();
    					        if(!empty($catData)){
    					            $csvArr[$i]['category_id'][] = $catData->id;
    					        }else{
    					            
    					        }
    						    
    						endforeach;
					    }
					     $csvArr[$i]['sub_category_id']=[];
					    if(!empty($subcatVal)) {
    					    foreach($subcatVal as $k2 => $subcat) :
    					        $subcatData = $this->subcategory::where(['sub_category_name' => $subcat])->first();
    					         if(!empty($subcatData)){
    					            $csvArr[$i]['sub_category_id'][] = $subcatData->id;
    					        }else{
    					            
    					        }
    						    
    						endforeach;
					    }

					    if(!empty($speakerOne)) {
    					    foreach($speakerOne as $k3 => $speaker1) :
    					       $speaker11 = explode("/",$speaker1);
    					       $csvArr[$i]['speaker_1'][] = $speaker11[0];
    					       $csvArr[$i]['duration_1'][]  = $speaker11[1];
    						endforeach;
					    }
					    
					    if(!empty($speakerTwo)) {
    					    foreach($speakerTwo as $k4 => $speaker2) :
    					        $speaker22 = explode("/",$speaker2);
    					        $csvArr[$i]['speaker_2'][] = $speaker22[0];
    					        $csvArr[$i]['duration_2'][]  = $speaker22[1];
    						endforeach;
					    }
					    
					    if(!empty($speakerThree)) {
    					    foreach($speakerThree as $k5 => $speaker3) :
    					        $speaker33 = explode("/",$speaker3);
    					        $csvArr[$i]['speaker_3'][] = $speaker33[0];
    					        $csvArr[$i]['duration_3'][]  = $speaker33[1];
    						endforeach;
					    }
					    
					    if(!empty($speakerFour)) {
    					    foreach($speakerFour as $k6 => $speaker4) :
    					        $speaker44 = explode("/",$speaker4);
    					        $csvArr[$i]['speaker_4'][] = $speaker44[0];
    					        $csvArr[$i]['duration_4'][]  = $speaker44[1];
    						endforeach;
					    }
					     if(!empty($speakerFive)) {
    					    foreach($speakerFive as $k7 => $speaker5) :
    					        $speaker55 = explode("/",$speaker5);
    					        $csvArr[$i]['speaker_5'][] = $speaker55[0];
    					        $csvArr[$i]['duration_5'][]  = $speaker55[1];
    						endforeach;
					    }
					     if(!empty($speakerSix)) {
    					    foreach($speakerSix as $k8 => $speaker6) :
    					        $speaker66 = explode("/",$speaker6);
    					        $csvArr[$i]['speaker_6'][] = $speaker66[0];
    					        $csvArr[$i]['duration_6'][]  = $speaker66[1];
    						endforeach;
					    }
					     if(!empty($speakerSeven)) {
    					    foreach($speakerSeven as $k9 => $speaker7) :
    					        $speaker77 = explode("/",$speaker7);
    					        $csvArr[$i]['speaker_7'][] = $speaker77[0];
    					        $csvArr[$i]['duration_7'][]  = $speaker77[1];
    						endforeach;
					    }
					     if(!empty($speakerEight)) {
    					    foreach($speakerEight as $k10 => $speaker8) :
    					        $speaker88 = explode("/",$speaker8);
    					        $csvArr[$i]['speaker_8'][] = $speaker88[0];
    					        $csvArr[$i]['duration_8'][]  = $speaker88[1];
    						endforeach;
					    }
					     if(!empty($speakerNine)) {
    					    foreach($speakerNine as $k11 => $speaker9) :
    					        $speaker99 = explode("/",$speaker9);
    					        $csvArr[$i]['speaker_9'][] = $speaker99[0];
    					        $csvArr[$i]['duration_9'][]  = $speaker99[1];
    						endforeach;
					    }
					     if(!empty($speakerTen)) {
    					    foreach($speakerTen as $k12 => $speaker10) :
    					        $speaker100 = explode("/",$speaker10);
    					        $csvArr[$i]['speaker_10'][] = $speaker100[0];
    					        $csvArr[$i]['duration_10'][]  = $speaker100[1];
    						endforeach;
					    }
					    
					    $trackData = $this->track::where(['track_title' => $filedata[3]])->first();
					    if(!empty($trackData)){
					         $csvArr[$i]['track_id'] = $trackData->id;
					    }else{
					         $csvArr[$i]['track_id'] = '';
					    }
					   
                    } 
                    $i++;
                } 

                fclose($file);
                $count = 1;
             
                $insertID = 2;
                foreach($csvArr as $k => $arr) {
                    $count++;
                    $checkAff=$this->affirmation::where('affirmation_id',$arr['affirmation_id'])->first();
                    
                    $newArr['affirmation_id'] = $arr['affirmation_id'];
                    $newArr['affirmation_text_german'] = $arr['affirmation_text_german'];
                    $newArr['affirmation_text_english'] = $arr['affirmation_text_english'];

                     
                    if($checkAff){
                        $affUpdate = $this->affirmation::where('id',$checkAff->id)->update($newArr);
                        
                      $lastInsertId = $checkAff->id;
                       
                      $existCat=[];
                      foreach($arr['category_id'] as $key2 => $cat) :
                        $checkAffCat=   $this->affirmationcategory::where('aff_id',$lastInsertId)->where('category_type','cat')->pluck('category_id')->toArray();
                        if(in_array($cat,$checkAffCat)){
                            $existCat[]=$cat;
                        }else{
                        $newArr2['category_id'] = $cat;
                        $newArr2['category_type'] = 'cat';
                        $newArr2['aff_id'] = $lastInsertId;
                        $newAffCat=$this->affirmationcategory::create($newArr2);
                        $existCat[]=$cat;
                        }
                      endforeach;
                      $this->affirmationcategory::where('aff_id',$lastInsertId)->where('category_type','cat')->whereNotIn('category_id',$existCat)->delete();
                       
                        $existSubCat=[];
                      foreach($arr['sub_category_id'] as $key3 => $subcat) :
                        $checkAffCat=   $this->affirmationcategory::where('aff_id',$lastInsertId)->where('category_type','subcat')->pluck('category_id')->toArray();
                        if(in_array($subcat,$checkAffCat)){
                            $existSubCat[]=$subcat;
                        }else{
                        $newArr3['category_id'] = $subcat;
                        $newArr3['category_type'] = 'subcat';
                        $newArr3['aff_id'] = $lastInsertId;
                        $this->affirmationcategory::create($newArr3);
                        $existSubCat[]=$subcat;
                        }
                      endforeach;
                      $this->affirmationcategory::where('aff_id',$lastInsertId)->where('category_type','subcat')->whereNotIn('category_id',$existSubCat)->delete();
                       
                    $newArr9['track_id']      = $arr['track_id'];
                    $newArr9['aff_id']        = $lastInsertId;
                    
                    if(!empty($arr['track_id'])){
                    $checkTrack=$this->trackaffirmation::where('aff_id',$lastInsertId)->first();
                    if($checkTrack){
                      $this->trackaffirmation::where('aff_id',$lastInsertId)->update($newArr9);
                    }else{
                      $this->trackaffirmation::create($newArr9);    
                    }
                    }
                    
                    $existAudio=[];
                    if(!empty($arr['audio_speaker_1'])){
                        
                    $affEnglish=$arr['speaker_1'][0];
                    $affGerman=$arr['speaker_1'][1];
                        
                    if(isset($affEnglish) && isset($affGerman)){

                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where(function($query) use ($affEnglish,$affGerman) {
                            $query->where('aff_english', 'like', '%' . $affEnglish . '%')
                            ->orWhere('aff_german', 'like', '%' . $affGerman . '%');
                        })->first();
                        
                    }elseif(isset($affGerman)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_german', 'like', '%' . $affGerman . '%')->first();
                    }elseif(isset($affEnglish)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_english', 'like', '%' . $affEnglish . '%')->first();
                    }else{
                        $checkAudio=null;
                    }  
                    
                    $newArr4['aff_id']               = $lastInsertId;
                    $newArr4['aff_english']          = (isset($arr['speaker_1'][0]))?$arr['speaker_1'][0]:'';
                    $newArr4['aff_german']           = (isset($arr['speaker_1'][1]))?$arr['speaker_1'][1]:'';
                    $newArr4['aff_duration_english'] = (isset($arr['duration_1'][0]))?$arr['duration_1'][0]:'';
                    $newArr4['aff_duration_german']  = (isset($arr['duration_1'][1]))?$arr['duration_1'][1]:'';
                    $newArr4['type']          = 1;
                    if(!empty($checkAudio)){
                        
                        $this->affirmationfile::where('id',$checkAudio->id)->first()->update($newArr4);
                        $update=$this->affirmationfile::find($checkAudio->id);
                        $existAudio[]=$update->id;
                    }else{
                   
                    $create= $this->affirmationfile::create($newArr4);
                      $existAudio[]=$create->id;
                    }   
                    
                    }
                    
                    

                     if(!empty($arr['audio_speaker_2'])){
                         
                          $affEnglish=$arr['speaker_2'][0];
                    $affGerman=$arr['speaker_2'][1];
                        
                    if(isset($affEnglish) && isset($affGerman)){

                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where(function($query) use ($affEnglish,$affGerman) {
                            $query->where('aff_english', 'like', '%' . $affEnglish . '%')
                            ->orWhere('aff_german', 'like', '%' . $affGerman . '%');
                        })->first();
                        
                    }elseif(isset($affGerman)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_german', 'like', '%' . $affGerman . '%')->first();
                    }elseif(isset($affEnglish)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_english', 'like', '%' . $affEnglish . '%')->first();
                    }else{
                        $checkAudio=null;
                    }  
                    
                    $newArr5['aff_id']        = $lastInsertId;
                    $newArr5['aff_english']   = (isset($arr['speaker_2'][0]))?$arr['speaker_2'][0]:'';
                    $newArr5['aff_german']    = (isset($arr['speaker_2'][1]))?$arr['speaker_2'][1]:'';
                    $newArr5['aff_duration_english'] = (isset($arr['duration_2'][0]))?$arr['duration_2'][0]:'';
                    $newArr5['aff_duration_german']  = (isset($arr['duration_2'][1]))?$arr['duration_2'][1]:'';
                    $newArr5['type']        = 1;
                    if(!empty($checkAudio)){
                        
                        $this->affirmationfile::where('id',$checkAudio->id)->first()->update($newArr5);
                        $update=$this->affirmationfile::find($checkAudio->id);
                        $existAudio[]=$update->id;
                    }else{
                   
                    $create= $this->affirmationfile::create($newArr5);
                      $existAudio[]=$create->id;
                    }   
                        
                     }
                     
                     
                     if(!empty($arr['audio_speaker_3'])){
                         
                         
                               $affEnglish=$arr['speaker_3'][0];
                    $affGerman=$arr['speaker_3'][1];
                        
                    if(isset($affEnglish) && isset($affGerman)){

                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where(function($query) use ($affEnglish,$affGerman) {
                            $query->where('aff_english', 'like', '%' . $affEnglish . '%')
                            ->orWhere('aff_german', 'like', '%' . $affGerman . '%');
                        })->first();
                        
                    }elseif(isset($affGerman)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_german', 'like', '%' . $affGerman . '%')->first();
                    }elseif(isset($affEnglish)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_english', 'like', '%' . $affEnglish . '%')->first();
                    }else{
                        $checkAudio=null;
                    }  
                    
                       $newArr6['aff_id']        = $lastInsertId;
                    $newArr6['aff_english']   = (isset($arr['speaker_3'][0]))?$arr['speaker_3'][0]:'';
                    $newArr6['aff_german']    = (isset($arr['speaker_3'][1]))?$arr['speaker_3'][1]:'';
                    $newArr6['aff_duration_english'] = (isset($arr['duration_3'][0]))?$arr['duration_3'][0]:'';
                    $newArr6['aff_duration_german']  = (isset($arr['duration_3'][1]))?$arr['duration_3'][1]:'';
                    $newArr6['type']        = 1;
                    if(!empty($checkAudio)){
                        
                        $this->affirmationfile::where('id',$checkAudio->id)->first()->update($newArr6);
                        $update=$this->affirmationfile::find($checkAudio->id);
                        $existAudio[]=$update->id;
                    }else{
                   
                    $create= $this->affirmationfile::create($newArr6);
                      $existAudio[]=$create->id;
                    } 
                        
                     }
                     
                     if(!empty($arr['audio_speaker_4'])){
                         
                         
                             $affEnglish=$arr['speaker_4'][0];
                    $affGerman=$arr['speaker_4'][1];
                        
                    if(isset($affEnglish) && isset($affGerman)){

                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where(function($query) use ($affEnglish,$affGerman) {
                            $query->where('aff_english', 'like', '%' . $affEnglish . '%')
                            ->orWhere('aff_german', 'like', '%' . $affGerman . '%');
                        })->first();
                        
                    }elseif(isset($affGerman)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_german', 'like', '%' . $affGerman . '%')->first();
                    }elseif(isset($affEnglish)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_english', 'like', '%' . $affEnglish . '%')->first();
                    }else{
                        $checkAudio=null;
                    }  
                    
                       $newArr7['aff_id']        = $lastInsertId;
                    $newArr7['aff_english']   = (isset($arr['speaker_4'][0]))?$arr['speaker_4'][0]:'';
                    $newArr7['aff_german']    = (isset($arr['speaker_4'][1]))?$arr['speaker_4'][1]:'';
                    $newArr7['aff_duration_english'] = (isset($arr['duration_4'][0]))?$arr['duration_4'][0]:'';
                    $newArr7['aff_duration_german']  = (isset($arr['duration_4'][1]))?$arr['duration_4'][1]:'';
                    $newArr7['type']        = 1;
                    if(!empty($checkAudio)){
                        
                         $this->affirmationfile::where('id',$checkAudio->id)->first()->update($newArr7);
                        $update=$this->affirmationfile::find($checkAudio->id);
                        $existAudio[]=$update->id;
                    }else{
                   
                    $create= $this->affirmationfile::create($newArr7);
                      $existAudio[]=$create->id;
                    } 
            
                     }
                     
                     
                     if(!empty($arr['audio_speaker_5'])){
                         
                         
                    $affEnglish=$arr['speaker_5'][0];
                    $affGerman=$arr['speaker_5'][1];
                        
                    if(isset($affEnglish) && isset($affGerman)){

                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where(function($query) use ($affEnglish,$affGerman) {
                            $query->where('aff_english', 'like', '%' . $affEnglish . '%')
                            ->orWhere('aff_german', 'like', '%' . $affGerman . '%');
                        })->first();
                        
                    }elseif(isset($affGerman)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_german', 'like', '%' . $affGerman . '%')->first();
                    }elseif(isset($affEnglish)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_english', 'like', '%' . $affEnglish . '%')->first();
                    }else{
                        $checkAudio=null;
                    }  
                    
                          
                         
                    $newArr10['aff_id']        = $lastInsertId;
                    $newArr10['aff_english']   = (isset($arr['speaker_5'][0]))?$arr['speaker_5'][0]:'';
                    $newArr10['aff_german']    = (isset($arr['speaker_5'][1]))?$arr['speaker_5'][1]:'';
                    $newArr10['aff_duration_english'] = (isset($arr['duration_5'][0]))?$arr['duration_5'][0]:'';
                    $newArr10['aff_duration_german']  = (isset($arr['duration_5'][1]))?$arr['duration_5'][1]:'';
                    $newArr10['type']        = 1;
                    if(!empty($checkAudio)){
                        
                        $this->affirmationfile::where('id',$checkAudio->id)->first()->update($newArr10);
                        $update=$this->affirmationfile::find($checkAudio->id);
                        $existAudio[]=$update->id;
                    }else{
                   
                    $create= $this->affirmationfile::create($newArr10);
                      $existAudio[]=$create->id;
                    }  
                         
                  
                     }
                     if(!empty($arr['audio_speaker_6'])){
                         
                         $affEnglish=$arr['speaker_6'][0];
                    $affGerman=$arr['speaker_6'][1];
                        
                    if(isset($affEnglish) && isset($affGerman)){

                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where(function($query) use ($affEnglish,$affGerman) {
                            $query->where('aff_english', 'like', '%' . $affEnglish . '%')
                            ->orWhere('aff_german', 'like', '%' . $affGerman . '%');
                        })->first();
                        
                    }elseif(isset($affGerman)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_german', 'like', '%' . $affGerman . '%')->first();
                    }elseif(isset($affEnglish)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_english', 'like', '%' . $affEnglish . '%')->first();
                    }else{
                        $checkAudio=null;
                    }  
                    
                          
                         
                      $newArr11['aff_id']        = $lastInsertId;
                    $newArr11['aff_english']   = (isset($arr['speaker_6'][0]))?$arr['speaker_6'][0]:'';
                    $newArr11['aff_german']    = (isset($arr['speaker_6'][1]))?$arr['speaker_6'][1]:'';
                    $newArr11['aff_duration_english'] = (isset($arr['duration_6'][0]))?$arr['duration_6'][0]:'';
                    $newArr11['aff_duration_german']  = (isset($arr['duration_6'][1]))?$arr['duration_6'][1]:'';
                    $newArr11['type']        = 1;
                    if(!empty($checkAudio)){
                        
                        $this->affirmationfile::where('id',$checkAudio->id)->first()->update($newArr11);
                        $update=$this->affirmationfile::find($checkAudio->id);
                        $existAudio[]=$update->id;
                    }else{
                   
                    $create= $this->affirmationfile::create($newArr11);
                      $existAudio[]=$create->id;
                    }  
                         
                     }
                     if(!empty($arr['audio_speaker_7'])){
                         
                         
                                  $affEnglish=$arr['speaker_7'][0];
                    $affGerman=$arr['speaker_7'][1];
                        
                    if(isset($affEnglish) && isset($affGerman)){

                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where(function($query) use ($affEnglish,$affGerman) {
                            $query->where('aff_english', 'like', '%' . $affEnglish . '%')
                            ->orWhere('aff_german', 'like', '%' . $affGerman . '%');
                        })->first();
                        
                    }elseif(isset($affGerman)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_german', 'like', '%' . $affGerman . '%')->first();
                    }elseif(isset($affEnglish)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_english', 'like', '%' . $affEnglish . '%')->first();
                    }else{
                        $checkAudio=null;
                    }  
                    
                          
                         
                      $newArr12['aff_id']        = $lastInsertId;
                    $newArr12['aff_english']   = (isset($arr['speaker_7'][0]))?$arr['speaker_7'][0]:'';
                    $newArr12['aff_german']    = (isset($arr['speaker_7'][1]))?$arr['speaker_7'][1]:'';
                    $newArr12['aff_duration_english'] = (isset($arr['duration_7'][0]))?$arr['duration_7'][0]:'';
                    $newArr12['aff_duration_german']  = (isset($arr['duration_7'][1]))?$arr['duration_7'][1]:'';
                    $newArr12['type']        = 1;
                    if(!empty($checkAudio)){
                        
                         $this->affirmationfile::where('id',$checkAudio->id)->first()->update($newArr12);
                        $update=$this->affirmationfile::find($checkAudio->id);
                        $existAudio[]=$update->id;
                    }else{
                   
                    $create= $this->affirmationfile::create($newArr12);
                      $existAudio[]=$create->id;
                    }
                         
                     }
                     
                     if(!empty($arr['audio_speaker_8'])){
                         
                         
                         
                     $affEnglish=$arr['speaker_8'][0];
                    $affGerman=$arr['speaker_8'][1];
                        
                    if(isset($affEnglish) && isset($affGerman)){

                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where(function($query) use ($affEnglish,$affGerman) {
                            $query->where('aff_english', 'like', '%' . $affEnglish . '%')
                            ->orWhere('aff_german', 'like', '%' . $affGerman . '%');
                        })->first();
                        
                    }elseif(isset($affGerman)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_german', 'like', '%' . $affGerman . '%')->first();
                    }elseif(isset($affEnglish)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_english', 'like', '%' . $affEnglish . '%')->first();
                    }else{
                        $checkAudio=null;
                    }  
                    
                          
                         
                    $newArr13['aff_id']        = $lastInsertId;
                    $newArr13['aff_english']   = (isset($arr['speaker_8'][0]))?$arr['speaker_8'][0]:'';
                    $newArr13['aff_german']    = (isset($arr['speaker_8'][1]))?$arr['speaker_8'][1]:'';
                    $newArr13['aff_duration_english'] = (isset($arr['duration_8'][0]))?$arr['duration_8'][0]:'';
                    $newArr13['aff_duration_german']  = (isset($arr['duration_8'][1]))?$arr['duration_8'][1]:'';
                    $newArr13['type']        = 1;
                    if(!empty($checkAudio)){
                        
                         $this->affirmationfile::where('id',$checkAudio->id)->first()->update($newArr13);
                        $update=$this->affirmationfile::find($checkAudio->id);
                        $existAudio[]=$update->id;
                    }else{
                   
                    $create= $this->affirmationfile::create($newArr13);
                      $existAudio[]=$create->id;
                    }
                         
                     }
                     
                    if(!empty($arr['audio_speaker_9'])){
                        
                        
                        
                                 $affEnglish=$arr['speaker_9'][0];
                    $affGerman=$arr['speaker_9'][1];
                        
                    if(isset($affEnglish) && isset($affGerman)){

                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where(function($query) use ($affEnglish,$affGerman) {
                            $query->where('aff_english', 'like', '%' . $affEnglish . '%')
                            ->orWhere('aff_german', 'like', '%' . $affGerman . '%');
                        })->first();
                        
                    }elseif(isset($affGerman)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_german', 'like', '%' . $affGerman . '%')->first();
                    }elseif(isset($affEnglish)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_english', 'like', '%' . $affEnglish . '%')->first();
                    }else{
                        $checkAudio=null;
                    }  
                    
                          
                         
                    $newArr14['aff_id']        = $lastInsertId;
                        $newArr14['aff_english']   = (isset($arr['speaker_9'][0]))?$arr['speaker_9'][0]:'';
                        $newArr14['aff_german']    = (isset($arr['speaker_9'][1]))?$arr['speaker_9'][1]:'';
                        $newArr14['aff_duration_english'] = (isset($arr['duration_9'][0]))?$arr['duration_9'][0]:'';
                        $newArr14['aff_duration_german']  = (isset($arr['duration_9'][1]))?$arr['duration_9'][1]:'';
                        $newArr14['type']        = 1;
                    if(!empty($checkAudio)){
                        
                        $this->affirmationfile::where('id',$checkAudio->id)->first()->update($newArr14);
                        $update=$this->affirmationfile::find($checkAudio->id);
                        $existAudio[]=$update->id;
                    }else{
                   
                    $create= $this->affirmationfile::create($newArr14);
                      $existAudio[]=$create->id;
                    }
                        
                     }
                   
                
                    if(!empty($arr['audio_speaker_10'])){
                        
                        
                        
                                 $affEnglish=$arr['speaker_10'][0];
                    $affGerman=$arr['speaker_10'][1];
                        
                    if(isset($affEnglish) && isset($affGerman)){

                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where(function($query) use ($affEnglish,$affGerman) {
                            $query->where('aff_english', 'like', '%' . $affEnglish . '%')
                            ->orWhere('aff_german', 'like', '%' . $affGerman . '%');
                        })->first();
                        
                    }elseif(isset($affGerman)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_german', 'like', '%' . $affGerman . '%')->first();
                    }elseif(isset($affEnglish)){
                        $checkAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->where('aff_english', 'like', '%' . $affEnglish . '%')->first();
                    }else{
                        $checkAudio=null;
                    }  
                    
                          
                         
                    $newArr15['aff_id']        = $lastInsertId;
                    $newArr15['aff_english']   = (isset($arr['speaker_10'][0]))?$arr['speaker_10'][0]:'';
                    $newArr15['aff_german']    = (isset($arr['speaker_10'][1]))?$arr['speaker_10'][1]:'';
                    $newArr15['aff_duration_english'] = (isset($arr['duration_10'][0]))?$arr['duration_10'][0]:'';
                    $newArr15['aff_duration_german']  = (isset($arr['duration_10'][1]))?$arr['duration_10'][1]:'';
                    $newArr15['type']        = 1;
                    if(!empty($checkAudio)){
                        
                         $this->affirmationfile::where('id',$checkAudio->id)->first()->update($newArr15);
                        $update=$this->affirmationfile::find($checkAudio->id);
                        $existAudio[]=$update->id;
                    }else{
                   
                    $create= $this->affirmationfile::create($newArr15);
                      $existAudio[]=$create->id;
                    }
                    
                    }
                   
                    
                    $deleteOldAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',1)->whereNotIn('id',$existAudio)->delete();
                     
                       
                    if(!empty($arr['subliminal_audio'])){
                   
                    $newArr8['aff_id']        = $lastInsertId;
                    $subArr = explode("/",$arr['subliminal_audio']);
                    $affGerman=$subArr[0];
                    
                    if(isset($affGerman)){
                        
                    $checkSubliminalAudio=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',2)->first();
                    if(!empty($checkSubliminalAudio)){
                    $newArr8['aff_german']    = (isset($subArr[0]))?$subArr[0]:'';
                    $newArr8['aff_duration_german']    = (isset($subArr[1]))?$subArr[1]:'';
                    $newArr8['type']        = 2;
                    $update= $this->affirmationfile::where('id',$checkSubliminalAudio->id)->first()->update($newArr8);  
                    $delete=$this->affirmationfile::where('aff_id',$lastInsertId)->where('type',2)->where('id','!=',$checkSubliminalAudio->id)->delete();
                    }else{
                    $newArr8['aff_german']    = (isset($subArr[0]))?$subArr[0]:'';
                    $newArr8['aff_duration_german']    = (isset($subArr[1]))?$subArr[1]:'';
                    $newArr8['type']        = 2;
                    $create=$this->affirmationfile::create($newArr8);  
                    }
                        
                    }
                      
                    } 
                     
                    
                       
                       
                       
                    }else{
                        
                        $newArr['created_at'] = $arr['created_at'];
                        $affArr = $this->affirmation::create($newArr);
                        
                        $lastInsertId = $affArr->id;
               
                    foreach($arr['category_id'] as $key2 => $cat) :
                        $newArr2['category_id'] = $cat;
                        $newArr2['category_type'] = 'cat';
                        $newArr2['aff_id'] = $lastInsertId;
                        $this->affirmationcategory::create($newArr2);
                    endforeach;
                    
                    foreach($arr['sub_category_id'] as $key3 => $subcat) :
                        $newArr3['category_id'] = $subcat;
                        $newArr3['category_type'] = 'subcat';
                        $newArr3['aff_id'] = $lastInsertId;
                        $this->affirmationcategory::create($newArr3);
                    endforeach;
                  
                    $newArr4['aff_id']               = $lastInsertId;
                    $newArr4['aff_english']          = (isset($arr['speaker_1'][0]))?$arr['speaker_1'][0]:'';
                    $newArr4['aff_german']           = (isset($arr['speaker_1'][1]))?$arr['speaker_1'][1]:'';
                    $newArr4['aff_duration_english'] = (isset($arr['duration_1'][0]))?$arr['duration_1'][0]:'';
                    $newArr4['aff_duration_german']  = (isset($arr['duration_1'][1]))?$arr['duration_1'][1]:'';
                    $newArr4['type']        = 1;
                    $this->affirmationfile::create($newArr4);
                    

                     if(!empty($arr['audio_speaker_2'])){
                         $newArr5['aff_id']        = $lastInsertId;
                    $newArr5['aff_english']   = (isset($arr['speaker_2'][0]))?$arr['speaker_2'][0]:'';
                    $newArr5['aff_german']    = (isset($arr['speaker_2'][1]))?$arr['speaker_2'][1]:'';
                    $newArr5['aff_duration_english'] = (isset($arr['duration_2'][0]))?$arr['duration_2'][0]:'';
                    $newArr5['aff_duration_german']  = (isset($arr['duration_2'][1]))?$arr['duration_2'][1]:'';
                    $newArr5['type']        = 1;
                    $this->affirmationfile::create($newArr5); 
                     }
                     if(!empty($arr['audio_speaker_3'])){
                          $newArr6['aff_id']        = $lastInsertId;
                    $newArr6['aff_english']   = (isset($arr['speaker_3'][0]))?$arr['speaker_3'][0]:'';
                    $newArr6['aff_german']    = (isset($arr['speaker_3'][1]))?$arr['speaker_3'][1]:'';
                    $newArr6['aff_duration_english'] = (isset($arr['duration_3'][0]))?$arr['duration_3'][0]:'';
                    $newArr6['aff_duration_german']  = (isset($arr['duration_3'][1]))?$arr['duration_3'][1]:'';
                    $newArr6['type']        = 1;
                    $this->affirmationfile::create($newArr6);
                     }
                     if(!empty($arr['audio_speaker_4'])){
                          $newArr7['aff_id']        = $lastInsertId;
                    $newArr7['aff_english']   = (isset($arr['speaker_4'][0]))?$arr['speaker_4'][0]:'';
                    $newArr7['aff_german']    = (isset($arr['speaker_4'][1]))?$arr['speaker_4'][1]:'';
                    $newArr7['aff_duration_english'] = (isset($arr['duration_4'][0]))?$arr['duration_4'][0]:'';
                    $newArr7['aff_duration_german']  = (isset($arr['duration_4'][1]))?$arr['duration_4'][1]:'';
                    $newArr7['type']        = 1;
                    $this->affirmationfile::create($newArr7);
                     }
                     if(!empty($arr['audio_speaker_5'])){
                          $newArr10['aff_id']        = $lastInsertId;
                    $newArr10['aff_english']   = (isset($arr['speaker_5'][0]))?$arr['speaker_5'][0]:'';
                    $newArr10['aff_german']    = (isset($arr['speaker_5'][1]))?$arr['speaker_5'][1]:'';
                    $newArr10['aff_duration_english'] = (isset($arr['duration_5'][0]))?$arr['duration_5'][0]:'';
                    $newArr10['aff_duration_german']  = (isset($arr['duration_5'][1]))?$arr['duration_5'][1]:'';
                    $newArr10['type']        = 1;
                    $this->affirmationfile::create($newArr10);
                     }
                     if(!empty($arr['audio_speaker_6'])){
                          $newArr11['aff_id']        = $lastInsertId;
                    $newArr11['aff_english']   = (isset($arr['speaker_6'][0]))?$arr['speaker_6'][0]:'';
                    $newArr11['aff_german']    = (isset($arr['speaker_6'][1]))?$arr['speaker_6'][1]:'';
                    $newArr11['aff_duration_english'] = (isset($arr['duration_6'][0]))?$arr['duration_6'][0]:'';
                    $newArr11['aff_duration_german']  = (isset($arr['duration_6'][1]))?$arr['duration_6'][1]:'';
                   $newArr11['type']        = 1;
                    $this->affirmationfile::create($newArr11);
                     }
                     if(!empty($arr['audio_speaker_7'])){
                    $newArr12['aff_id']        = $lastInsertId;
                    $newArr12['aff_english']   = (isset($arr['speaker_7'][0]))?$arr['speaker_7'][0]:'';
                    $newArr12['aff_german']    = (isset($arr['speaker_7'][1]))?$arr['speaker_7'][1]:'';
                    $newArr12['aff_duration_english'] = (isset($arr['duration_7'][0]))?$arr['duration_7'][0]:'';
                    $newArr12['aff_duration_german']  = (isset($arr['duration_7'][1]))?$arr['duration_7'][1]:'';
                   $newArr12['type']        = 1;
                    $this->affirmationfile::create($newArr12);
                     }
                     
                     if(!empty($arr['audio_speaker_8'])){
                    $newArr13['aff_id']        = $lastInsertId;
                    $newArr13['aff_english']   = (isset($arr['speaker_8'][0]))?$arr['speaker_8'][0]:'';
                    $newArr13['aff_german']    = (isset($arr['speaker_8'][1]))?$arr['speaker_8'][1]:'';
                    $newArr13['aff_duration_english'] = (isset($arr['duration_8'][0]))?$arr['duration_8'][0]:'';
                    $newArr13['aff_duration_german']  = (isset($arr['duration_8'][1]))?$arr['duration_8'][1]:'';
                    $newArr13['type']        = 1;
                    $this->affirmationfile::create($newArr13);
                     }
                     
                    if(!empty($arr['audio_speaker_9'])){
                        $newArr14['aff_id']        = $lastInsertId;
                        $newArr14['aff_english']   = (isset($arr['speaker_9'][0]))?$arr['speaker_9'][0]:'';
                        $newArr14['aff_german']    = (isset($arr['speaker_9'][1]))?$arr['speaker_9'][1]:'';
                        $newArr14['aff_duration_english'] = (isset($arr['duration_9'][0]))?$arr['duration_9'][0]:'';
                        $newArr14['aff_duration_german']  = (isset($arr['duration_9'][1]))?$arr['duration_9'][1]:'';
                       $newArr14['type']        = 1;
                        $this->affirmationfile::create($newArr14);
                     }
                   
                
                    if(!empty($arr['audio_speaker_10'])){
                    $newArr15['aff_id']        = $lastInsertId;
                    $newArr15['aff_english']   = (isset($arr['speaker_10'][0]))?$arr['speaker_10'][0]:'';
                    $newArr15['aff_german']    = (isset($arr['speaker_10'][1]))?$arr['speaker_10'][1]:'';
                    $newArr15['aff_duration_english'] = (isset($arr['duration_10'][0]))?$arr['duration_10'][0]:'';
                    $newArr15['aff_duration_german']  = (isset($arr['duration_10'][1]))?$arr['duration_10'][1]:'';
                    $newArr15['type']        = 1;
                    $this->affirmationfile::create($newArr15);
                    }
                   
                    
                    if(!empty($arr['subliminal_audio'])){
                         $newArr8['aff_id']        = $lastInsertId;
                    $subArr = explode("/",$arr['subliminal_audio']);
                    $newArr8['aff_german']    = (isset($subArr[0]))?$subArr[0]:'';
                    $newArr8['aff_duration_german']    = (isset($subArr[1]))?$subArr[1]:'';
                    $newArr8['type']        = 2;
                    $this->affirmationfile::create($newArr8);
                    }
                   

                    if(!empty($arr['track_id'])){
                          $newArr9['track_id']      = $arr['track_id'];
                    $newArr9['aff_id']        = $lastInsertId;
                    $this->trackaffirmation::create($newArr9);
                    }
                  
                    }

                    
                 
                   
                    $insertID++;
					$count++;
                }
                $image_path = public_path('csvfile/'.$imageName);
                unlink($image_path);
                
				$response=array("status"=>1, "message"=>"Updated successfully");

			} else {
				$response=array("status"=>0, "message"=>"Please upload csv file");
			}
		} else {
			$response=array("status"=>0, "message"=>"Please upload File");
		}
        	echo json_encode($response);  
        	
        }catch (Exception $e) {
        		$response=array("status"=>0, "message"=>$e->getMessage());
        		echo json_encode($response);
        }
    }

    public function addPlayTrack() {
        $sql = "SELECT id, track_title FROM tracks WHERE NOT EXISTS (SELECT track_id FROM playlists WHERE playlists.track_id = tracks.id)";

        $data['playlists'] = DB::select($sql);
        return view('admin/pages/add-play-track', $data);   
    }

    public function addPlaylist(Request $request) {
        $tracks = $request->addcheck;
        
        if(!empty($tracks)) {
            foreach($tracks as $track) :
                $trackData = $this->playlist::where(['track_id' => $track])->first();
                
                if(!$trackData) {
                    $arr = array('track_id' => $track);
                    $this->playlist::create($arr);
                }
            endforeach;
            
            $response=array("status"=>1, "message"=>"Tracks added in playlist successfully.");
        }  else {
            $response=array("status"=>0, "message"=>"Tracks not found");
        }
            echo json_encode($response);
    }
    
    public function removePlaylist(Request $request) {
        $track = $request->track_id;
        
        $playData = $this->playlist::where(['track_id' => $track])->first();
        
        if($playData) {
            $this->playlist::where(['id' => $playData->id])->delete();
            
            $response=array("status"=>1, "message"=>"Tracks removed from playlist successfully.");
        }  else {
            $response=array("status"=>0, "message"=>"Tracks not found");
        }
            echo json_encode($response);
    }
    
    public function appsFlyer(Request $request)
    {
        return view('admin/pages/app-flyer');
    }
    
    public function filterAffirmation(Request $request) {
        $musicCatId = $request->music_cat_id;
        
        $playData = $this->playlist::where(['track_id' => $track])->first();
        
        if($playData) {
            $this->playlist::where(['id' => $playData->id])->delete();
            
            $response=array("status"=>1, "message"=>"Tracks removed from playlist successfully.");
        }  else {
            $response=array("status"=>0, "message"=>"Tracks not found");
        }
            echo json_encode($response); 
    }
    
    public function topManagement(Request $request) {
        $data['topCats']      = DB::select('SELECT categories.id, categories.category_name, categories.category_img, count(user_categories.category_id) AS cnt FROM `categories` INNER JOIN `user_categories` ON categories.id = user_categories.category_id WHERE categories.category_status = "active"  GROUP BY user_categories.category_id ORDER BY cnt DESC');
        
        
        $data['topSubCats']   = DB::select('SELECT sub_categories.id, sub_categories.sub_category_name, sub_categories.sub_category_img, count(user_sub_categories.sub_category_id) AS cnt, categories.category_name FROM `sub_categories` INNER JOIN `user_sub_categories` ON sub_categories.id = user_sub_categories.sub_category_id INNER JOIN `categories` ON sub_categories.category_id = categories.id GROUP BY user_sub_categories.sub_category_id ORDER BY cnt DESC');

        $data['listenTracks'] = DB::table('tracks')
    ->leftJoin('play_tracks', 'play_tracks.track_id', '=', 'tracks.id')
    ->join('categories', 'tracks.track_category_id', '=', 'categories.id')
    ->join('sub_categories', 'tracks.track_sub_category_id', '=', 'sub_categories.id')
    ->join('background_audio', 'tracks.background_music_id', '=', 'background_audio.id')
    ->select(
        'tracks.id',
        'tracks.track_thumbnail',
        'tracks.track_title',
        'categories.category_name',
        'sub_categories.sub_category_name',
        DB::raw('COALESCE(COUNT(DISTINCT play_tracks.user_id), 0) as cnt')
    )
    ->groupBy('tracks.id')
    ->orderBy('tracks.id', 'DESC')
    ->get()
    ->toArray();
        
        $value = request('rdownload');
            if($value==1)
            {
              $columns = array('S. No.','Total Number of Users Selected', 'Main Category', 'Image');
              $tt=$this->downloadData('topCats',$data['topCats'],$columns);
              return Response::stream($tt['callback'], 200, $tt['headers']);
            }elseif($value==2)
            {
              $columns = array('S. No.','Total Number of Users Selected', 'Main Category', 'Sub Category','Image');
              $tt=$this->downloadData('topSubCats',$data['topSubCats'],$columns);
              return Response::stream($tt['callback'], 200, $tt['headers']);
            }elseif($value==3)
            {
              $columns = array('Track ID','Total Number of Users Listened','Main Category',  'Sub Category', 'Title Track');
              $tt=$this->downloadData('listenTracks',$data['listenTracks'],$columns);
              return Response::stream($tt['callback'], 200, $tt['headers']);
            }
            $data['categoriesimagepath']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/categories/";
            $data['subcategoriesimagepath']="https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/subcategories/";
       
        return view('admin/pages/top-management', $data);
    }
    public function giftcodesManagement(Request $request)
    {
        $codes=$this->giftcode::orderBy('id','desc')->get();

        if ($request->query('csvdownload') == 1) {
            $fileName = 'giftCodes.csv';
    
            $headers = [
                "Content-type"        => "text/csv",
                "Content-Disposition" => "attachment; filename=$fileName",
                "Pragma"              => "no-cache",
                "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
                "Expires"             => "0",
            ];
    
            $columns = ['S.No', 'Gift Code', 'Validity','Status','Created At'];
    
            $callback = function () use ($codes, $columns) {
                $file = fopen('php://output', 'w');
                fputcsv($file, $columns);
    
                foreach ($codes as $key => $code) {
                    $row = [
                        $key+1,
                        $code->code,
                        $code->type,
                        ($code->is_used==1)?"Redeemed":"Available",
                        $code->created_at,
                    ];
                    fputcsv($file, $row);
                }
    
                fclose($file);
            };
    
            return response()->stream($callback, 200, $headers);
        }

        $data['codes']=$codes;
        return view('admin/pages/gift-codes',$data);
    }
    public function addGiftCodes(Request $request) {
        $validator = Validator::make($request->all(), [
            'type'     => 'required',
            'quantity' => 'required|integer|min:1|max:400',
        ]);
    
        if ($validator->fails()) {
            $error = $validator->messages()->first();
            $response = [
                'success'     => 0,
                'message'     => $error,
                'http_status' => 400
            ];
        } else {
            $quantity = (int) $request->quantity;
            $type = $request->type;
            $time=time();
            $records = [];
            for ($i = 0; $i < $quantity; $i++) {
                do {
                    // Generate a unique 7-character random string
                    $code = strtoupper(Str::random(7));
                } while ($this->giftcode::where('code', $code)->exists());
    
                $records[] = [
                    'type'       => $type,
                    'code'       => $code,
                    'time'       => $time,
                    'is_used' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
    
           
            $this->giftcode::insert($records);
    
            $response = [
                'success' => true,
                'message' => 'Gift codes successfully added.',
            ];
        }
    
        return $this->finalResponse($response);
    }

    public function editGiftCode(Request $request) {
        $validator = Validator::make($request->all(), [
            'type'     => 'required',
            'id' => 'required',
        ]);
    
        if ($validator->fails()) {
            $error = $validator->messages()->first();
            $response = [
                'success'     => 0,
                'message'     => $error,
                'http_status' => 400
            ];
        } else {
            $code=$this->giftcode::where('id',$request->id)->first();
            if($code){
                if($code->is_used==1){
                    $response = [
                        'success' => false,
                        'message' => "The gift code has already been redeemed, so this record cannot be edited",
                    ];
                }else{
                    $record = [
                        'type'       => $request->type,
                    ];
                    $this->giftcode::where('id',$request->id)->update($record);
        
                    $response = [
                        'success' => true,
                        'message' => 'Gift codes edit successfully',
                    ];
                }
                
            }else{

                $response = [
                    'success' => false,
                    'message' => 'Gift Code not found',
                ];
            }
           
        }
    
        return $this->finalResponse($response);
    }

    public function deleteGiftCodes(Request $request) {
        $validator = Validator::make($request->all(), [
            'id'     => 'required',
        ]);
    
        if ($validator->fails()) {
            $error = $validator->messages()->first();
            $response = [
                'success'     => 0,
                'message'     => $error,
                'http_status' => 400
            ];
        } else {
          
            $giftcode=$this->giftcode::where('id',$request->id)->delete();

    
            $response = [
                'success' => true,
                'message' => 'Gift code delete successfully.',
            ];
        }
    
        return $this->finalResponse($response);
    }
}