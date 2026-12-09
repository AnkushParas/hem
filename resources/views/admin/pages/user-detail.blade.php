@extends('admin.layouts.default')
    @section('content')
        <div class="container-fluid">
				<div class="row mt-4">
					<div class="col-xl-4 col-xxl-4">
                        <div class="profile card card-body px-3 pt-3 pb-0">
                            <div class="profile-head">
                                <div class="photo-content">
                                    @php
                                    $bg = '';
                                    if (isset($affirmation->affirmation_img) && ! empty($affirmation->affirmation_img) ) {
                                        $image = "https://hemappaffirmationstorage.s3.eu-central-1.amazonaws.com/images/background_images/".$affirmation->affirmation_img;
                                        $bg = "background-image:url('".$image."')";
                                    }
                                    @endphp
                                    <div class="cover-photo" style="{{$bg}}">
                                       
                                    </div>
                                </div>
                                <div class="profile-info d-block text-center">
									<div class="profile-photo mx-auto rounded">
									    @if(isset($user->user_img) && $user->user_img != "")    
                                            <img src="{{ $imagepath.$user->user_img }}" alt="img" class="img-fluid rounded-circle">
                                        @else 
                                            <img class="img-fluid rounded-circle" src="{{ URL('public/assets/images/profile/user.jpeg') }}" alt="">
                                        @endif
									</div>
                                    <h3 class="mt-4 mb-1">{{ $user->first_name." ".$user->last_name }}</h3>
                                    <p class="text-muted pb-0 mb-0">Name</p>
                                </div>
                            </div>
                        </div>
						</div>

                        <div class="col-xl-8 col-xxl-8">
                            <div class="card">
                                <div class="card-body text-black">
                                        <h4 class="text-black font-w600">Personal Detail</h4>
                                        <hr>
                                        
                                        <ul class="list-group list-group-flush px-0">
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Email ID :</span><strong>{{ $user->email }}</strong></li>
                                            <!-- <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Subscription Status :</span><strong>{{ $user->is_subscription == ''? 'Free Trial': ($user->is_subscription == '7days'? 'Premium Code': ucfirst($user->is_subscription))}}</strong></li> -->
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Subscription Status :</span><strong>@if($user->is_subscription == '') Free Trial @elseif($user->is_subscription == '7days' && $user->subscription_status == 'trial')  Premium Code @elseif($user->subscription_status == 'gift code')Gift Code @else   {{ucfirst($user->is_subscription)}}   @endif</strong></li>
                                            
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Gender :</span><strong>{{ ucfirst($user->gender) }}</strong></li>
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Age Group :</span><strong>{{ $user->min_age }}-{{ $user->max_age }}</strong></li>
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Selected Language :</span><strong>@if($user->language=="de")German @elseif($user->language=="en")English @else @endif</strong></li>
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">User Last Seen :</span><strong>{{ $user->last_login_at }}</strong></li>
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Signup Date :</span><strong>
                                            @php
                                                $dt = $user->created_at;
                                                echo $newDate = date("d M Y", strtotime($dt));
                                            @endphp
                                            </strong></li>
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Subscription End Date :</span><strong>{{ (!empty($user->subscription_last_date))? date("d M Y", strtotime($user->subscription_last_date)):"" }}</strong></li>
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Device :</span><strong>{{ $user->device_name }}</strong></li>
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Operating System :</span><strong>{{ $user->device_type }}</strong></li>
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">Time Left :</span><strong>@if($user->is_subscription == '') {{ floor($user->play_time / 60) }} min @else --  @endif </strong></li>
                                            <li class="list-group-item d-flex justify-content-between px-0"><span class="mb-0">App Version :</span><strong>{{ $user->appVersion }}</strong></li>
                                            
                                        </ul>
                                </div>
                            </div>
                            </div>

				</div>
            </div>
    
    
    
    @stop