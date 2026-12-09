<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\V1\AuthController;
use App\Http\Controllers\API\V1\ApiController;
use App\Http\Controllers\API\V1\UserController;
use App\Http\Controllers\API\V1\AdminController;

// use URL;
// URL::forceScheme('https');


Route::group(['middleware' => ['localization']], function() {
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);
    Route::post('auth/resendOtp', [AuthController::class, 'resendOtp']);
    Route::post('auth/socialRegister', [AuthController::class, 'socialRegister']);
    Route::post('auth/socialLogin', [AuthController::class, 'socialLogin']);
});



Route::get('notificationReminder', [ApiController::class, 'notificationReminder']);
Route::get('sendFluentcrmMail', [AuthController::class, 'sendFluentcrmMail']);

Route::group(['prefix' => 'auth', 'middleware' => ['jwt.verify','localization']], function() {
    Route::post('getProfile', [AuthController::class, 'getProfile']);
    Route::post('logOut', [AuthController::class, 'logOut']);
    Route::post('deleteAccount', [AuthController::class, 'deleteAccount']);
});

Route::group(['prefix' => 'api', 'middleware' => ['localization']], function() {

    Route::post('helpspacesidebar', [ApiController::class, 'helpspaceSidebar']);
    Route::post('mailWebhook', [ApiController::class, 'mailWebhook']);

    Route::get('getChoices', [ApiController::class, 'getChoices']);
    Route::get('getCategories', [ApiController::class, 'getCategories']);
    Route::post('getSubCategories', [ApiController::class, 'getSubCategories']);
    Route::post('forgotPassword', [ApiController::class, 'forgotPassword']);
    Route::post('emailVerification', [ApiController::class, 'emailVerification']);
    Route::post('resetPassword', [ApiController::class, 'resetPassword']);
    Route::get('getFaqs', [ApiController::class, 'getFaqs']);
    Route::post('getpageContent', [ApiController::class, 'getpageContent']);
    Route::post('changeAffDay', [ApiController::class, 'changeAffDay']);
   
    Route::post('checkuserSubscriptionAndroid', [ApiController::class, 'checkuserSubscriptionAndroid']);
    Route::post('checkuserSubscriptionIos', [ApiController::class, 'checkuserSubscriptionIos']);
    Route::post('changeActualSubscriptionPlan', [ApiController::class, 'changeActualSubscriptionPlan']);
    // Route::post('testing', [ApiController::class, 'testing']);

    Route::post('followUsLink', [ApiController::class, 'followUsLink']);
    Route::get('inviteLink/{id}', [ApiController::class, 'inviteLink']);
    Route::get('inviteMusicLink/{id}', [ApiController::class, 'inviteMusicLink']);
    Route::get('downloadApp', [ApiController::class, 'downloadApp']);
   
    Route::get('getSpeakers', [ApiController::class, 'getSpeakers']);


    Route::post('uploadfiletest', [ApiController::class, 'uploadfiletest']);
});

Route::group(['prefix' => 'user', 'middleware' => ['jwt.verify','localization']], function() {
    Route::post('changePassword', [UserController::class, 'changePassword']);
    Route::post('editProfile', [UserController::class, 'editProfile']);
    Route::post('updateDefaultSetting', [UserController::class, 'updateDefaultSetting']);
    Route::post('changeAffirmationStyle', [UserController::class, 'changeAffirmationStyle']);
    Route::post('addReminder', [UserController::class, 'addReminder']);
    Route::post('getReminder', [UserController::class, 'getReminder']);
    Route::post('postContact', [UserController::class, 'postContact']);
    Route::post('homeDashboard', [UserController::class, 'homeDashboard']);
    Route::post('markFavourite', [UserController::class, 'markFavourite']);
    Route::post('getFavouriteList', [UserController::class, 'getFavouriteList']);
    Route::post('getAffirmatonByTrackId', [UserController::class, 'getAffirmatonByTrackId']);
    Route::post('suggestAffirmate', [UserController::class, 'suggestAffirmate']);
    Route::post('shareInvitationCode', [UserController::class, 'shareInvitationCode']);
    Route::post('delSubCategory', [UserController::class, 'delSubCategory']);
    Route::post('exploreSection', [UserController::class, 'exploreSection']);
    Route::post('updateUserCategory', [UserController::class, 'updateUserCategory']);
    Route::post('seeallTracks', [UserController::class, 'seeallTracks']);
    Route::post('searchAffirmationTrack', [UserController::class, 'searchAffirmationTrack']);
    Route::post('getBackgroundAudioLibrary', [UserController::class, 'getBackgroundAudioLibrary']);
    Route::post('getBackgroundThemeImageLibrary', [UserController::class, 'getBackgroundThemeImageLibrary']);
    Route::post('searchBackgroundAudio', [UserController::class, 'searchBackgroundAudio']);
    Route::post('scrollAffirmation', [UserController::class, 'scrollAffirmation']);
    Route::post('changeAffirmationDayBackgroundImage', [UserController::class, 'changeAffirmationDayBackgroundImage']);
    Route::post('getNotificationList', [UserController::class, 'getNotificationList']);
    Route::post('changeNotificationStatus', [UserController::class, 'changeNotificationStatus']);
    Route::post('notificationStatus', [UserController::class, 'notificationStatus']);
    Route::post('addsubscriptionStatus', [UserController::class, 'addsubscriptionStatus']);
    Route::post('seeAllMusicLibrary', [UserController::class, 'seeAllMusicLibrary']);
    Route::post('playTrack', [UserController::class, 'playTrack']);
    Route::post('recentTrackList', [UserController::class, 'recentTrackList']);
    Route::post('getBackgroundAudioDetail', [UserController::class, 'getBackgroundAudioDetail']);
    Route::post('redeemedCode', [UserController::class, 'redeemedCode']);
    Route::post('reloadAffDay', [ApiController::class, 'reloadAffDay']);

    Route::post('setPlayTime', [UserController::class, 'setPlayTime']);
});


