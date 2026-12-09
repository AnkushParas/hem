<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\V1\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('https://highenergymind.app');
});

Route::get('/admin', [AdminController::class, 'adminLogin']);
Route::post('/checkLogin', [AdminController::class, 'checkLogin']);

//Route::post('/changepassword', [AdminController::class, 'changePassword']);

//Route::prefix('admin')->group(function () {
Route::middleware(['adminsession'])->controller(AdminController::class)->prefix('admin')->group(function() {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/usermanagement', [AdminController::class, 'userManagement'])->name('userManagement');
    Route::post('/editUserDetails',[AdminController::class, 'editUserDetails']);
    Route::get('/userVerify/{id}/{status}', [AdminController::class, 'userVerify']);
    Route::get('/choicemanagement', [AdminController::class, 'choiceManagement']);
    Route::get('/categorymanagement', [AdminController::class, 'categoryManagement']);
    Route::get('/categorydetail/{id}', [AdminController::class, 'categoryDetail']);
    Route::get('/thememanagement', [AdminController::class, 'themeManagement']);
    Route::get('/musiccategory', [AdminController::class, 'musicCategory']);
    Route::get('/musiccategorydetail/{id}', [AdminController::class, 'musiccategorydetail']);
    Route::get('/trackmanagement', [AdminController::class, 'trackManagement']);
    Route::get('/trackstatus/{id}/{status}', [AdminController::class, 'trackStatus']);
    Route::get('/trackdetail/{id}', [AdminController::class, 'trackDetail']);
    Route::get('/speakermanagement', [AdminController::class, 'speakerManagement']);
    Route::get('/playlistmanagement', [AdminController::class, 'playlistManagement']);
    Route::get('/playlistmanagement/addplaytrack', [AdminController::class, 'addPlayTrack']);
    Route::get('/legaltermmanagement', [AdminController::class, 'legaltermManagement']);
    Route::get('/legalTermdetail/{id}', [AdminController::class, 'legalTermdetail']);
    Route::get('/sociallinkmanagement', [AdminController::class, 'sociallinkManagement']);
    Route::get('/affirmationmanagement', [AdminController::class, 'affirmationManagement']);
    Route::get('/affirmationstatus/{id}/{status}', [AdminController::class, 'affirmationStatus']);
    Route::get('/faq', [AdminController::class, 'faq']);
    Route::get('/logout', [AdminController::class, 'logOut']);
    Route::get('/change-password', [AdminController::class, 'changePassword']);
    Route::post('/save-changed-password', [AdminController::class, 'saveChangedPassword']);
    
    Route::get('/userdetail/{id}',[AdminController::class, 'userDetail']);
    // Route::get('/appsFlyer',[AdminController::class, 'appsFlyer']);
    Route::get('/contentstatistics',[AdminController::class, 'topManagement']);
    
    Route::post('/addChoice',[AdminController::class, 'addChoice']);
    Route::post('/editchoiceDetail',[AdminController::class, 'editchoiceDetail']);
    Route::post('/deletechoiceDetail',[AdminController::class, 'deletechoiceDetail']);
    
    Route::post('/deleteuserDetail',[AdminController::class, 'deleteuserDetail']);
    Route::post('/userstatusUpdate',[AdminController::class, 'userstatusUpdate']);
    Route::post('/suspendUser',[AdminController::class, 'suspendUser']);
    Route::post('/suspendCat',[AdminController::class, 'suspendCat']);
    
    Route::post('/addCategory',[AdminController::class, 'addCategory']);
    Route::post('/editcatDetail',[AdminController::class, 'editcatDetail']);
    Route::post('/deletecatDetail',[AdminController::class, 'deletecatDetail']);
    
    Route::post('/addSubCategory',[AdminController::class, 'addSubCategory']);
    Route::post('/editsubcatDetail',[AdminController::class, 'editsubcatDetail']);
    Route::post('/categorydetail/deleteSubcatDetail',[AdminController::class, 'deleteSubcatDetail']);
    
    Route::post('/addTrackManagement',[AdminController::class, 'addTrackManagement']);
    Route::post('/editTrackManagement',[AdminController::class, 'editTrackManagement']);
    Route::post('/updateTrackAudio',[AdminController::class, 'updateTrackAudio']);
    Route::post('/deleteTrackDetail',[AdminController::class, 'deleteTrackDetail']);
    Route::post('/getSubCats',[AdminController::class, 'getSubCats']);
    
    Route::post('/addThemeCategory',[AdminController::class, 'addThemeCategory']);
    Route::post('/editthemeDetail',[AdminController::class, 'editthemeDetail']);
    
    Route::post('/addnewTheme',[AdminController::class, 'addnewTheme']);
    Route::get('/deleteThemeImg/{id}',[AdminController::class, 'deleteThemeImg']);
    Route::get('/themeManagementdetail/{id}', [AdminController::class, 'themeManagementdetail']);
    Route::get('/themeDelete/{id}', [AdminController::class, 'themeDelete']);
    
    Route::post('/addMusicCategory',[AdminController::class, 'addMusicCategory']);
    Route::post('/editmusicDetail',[AdminController::class, 'editmusicDetail']);
    Route::post('/deleteMusicDetail',[AdminController::class, 'deleteMusicDetail']);
    
    Route::post('/addMusic',[AdminController::class, 'addMusic']);
    Route::post('/editMusic',[AdminController::class, 'editMusic']);
    Route::post('/deleteMusic',[AdminController::class, 'deleteMusic']);
    Route::post('/getMusic',[AdminController::class, 'getMusic']);
     
    Route::post('/addSpeaker',[AdminController::class, 'addSpeaker']);
    Route::post('/editSpeakerDetail',[AdminController::class, 'editSpeakerDetail']);
    Route::post('/deletespeakerDetail',[AdminController::class, 'deletespeakerDetail']);
    Route::get('/speakerstatus/{id}/{status}', [AdminController::class, 'speakerStatus']);

    Route::post('/addFAQ',[AdminController::class, 'addFAQ']);
    Route::post('/editFaqDetail',[AdminController::class, 'editFaqDetail']);
    Route::post('/deleteFaqDetail',[AdminController::class, 'deleteFaqDetail']);
    
    Route::post('/addLegalTerm',[AdminController::class, 'addLegalTerm']);
    Route::post('/editlegalTermDetail',[AdminController::class, 'editlegalTermDetail']);
    Route::post('/deleteLegalTerm',[AdminController::class, 'deleteLegalTerm']);
    
    Route::post('/addSocialLink',[AdminController::class, 'addSocialLink']);
    Route::post('/editSocialLink',[AdminController::class, 'editSocialLink']);
    Route::post('/deleteSocialLink',[AdminController::class, 'deleteSocialLink']);

    Route::get('/exportCsv',[AdminController::class, 'exportCsv']);

    Route::post('/importCsvToDb',[AdminController::class, 'importCsvToDb']);
    
    Route::post('/addPlaylist',[AdminController::class, 'addPlaylist']);
    
    Route::post('/removePlaylist',[AdminController::class, 'removePlaylist']);
    
    Route::post('/filterAffirmation',[AdminController::class, 'filterAffirmation']);

    Route::get('/giftcodes-management', [AdminController::class, 'giftcodesManagement']);
    Route::post('/addGiftCodes',[AdminController::class, 'addGiftCodes']);
    Route::post('/editGiftCode',[AdminController::class, 'editGiftCode']);
    Route::post('/deleteGiftCodes',[AdminController::class, 'deleteGiftCodes']);


});
