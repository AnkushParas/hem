@extends('admin.layouts.default')
    @section('content')
        @if(session()->has('is_admin'))
                @if(!empty($events)) 
                    @foreach($events as $eve)
                        @php
                            if($eve->user_id != 0) {
                                 $user = \App\Models\User::where(['id' => $eve->user_id])->first(); 
                            } else {
                                 $user = \App\Models\Admin::where(['id' => 1])->first(); 
                            }  
                        @endphp
        <div class="row mt-4">
              <div class="col-lg-12">
                <div class="profile card card-body px-3 pt-3 pb-0">
                  <div class="profile-head">
                    <div class="photo-content position-relative">
                            @if($eve->event_img != "")    
                             <div class="cover-photo rounded" style="background-image:url('{{ getenv('APP_URL') }}public/eventImages/{{ $eve->event_img }}')"></div>
                            @else 
                             <div class="cover-photo rounded" style="background-image:url('{{ getenv('APP_URL') }}public/assets/images/banner_event.png')"></div>
                            @endif
                        <!--    
                      <div class="upload_btn_edit">
                       <svg xmlns="http://www.w3.org/2000/svg" id="Layer_2" data-name="Layer 2" width="20" height="20" viewBox="0 0 24 24">
                          <path d="M22,13a1,1,0,0,0-1,1v4.213A2.79,2.79,0,0,1,18.213,21H5.787A2.79,2.79,0,0,1,3,18.213V14a1,1,0,0,0-2,0v4.213A4.792,4.792,0,0,0,5.787,23H18.213A4.792,4.792,0,0,0,23,18.213V14A1,1,0,0,0,22,13Z" fill="white"/>
                          <path d="M6.707,8.707,11,4.414V17a1,1,0,0,0,2,0V4.414l4.293,4.293a1,1,0,0,0,1.414-1.414l-6-6a1,1,0,0,0-1.414,0l-6,6A1,1,0,0,0,6.707,8.707Z" fill="white"/></svg>
                          <input class="form-control" type="file" id="formFile">
                          Upload Cover Photo
                      </div> -->
                    </div>
                      <div class="profile-info">
                        <div class="profile-photo">
                            @if($user['profile_img'] != "")    
                             <img src="{{ URL('public/userImages/'.$user['profile_img']) }}" class="img-fluid rounded-circle" alt="profile">
                            @else 
                             <img src="{{ URL('public/assets/images/profile_vector.svg') }}" class="img-fluid rounded-circle" alt="profile">
                            @endif 
                        </div>
                        <div class="profile-details">
                          <div class="profile-name px-3 pt-2">
                            <h5 class="text-primary mb-0">{{ ($eve->user_id != 0) ? $user->first_name : $user->name }}</h5>
                            <p>Event Host</p>
                          </div> 

               </div>
              </div>
            </div>
          </div>
        </div>
      </div>
            <div class="row pt-4">
       
                <div class="col-lg-4">
                  <div class="border-0">
                      <div class="card global-shadow p-2 w-100">
                        <ol class="list-group">
                          <li class="list-group-item d-flex justify-content-between align-items-start border-0">
                            <div class="ms-2 me-auto">
                              <div class="fw-bold">Privacy</div>
                                {{ $eve->event_privacy }}
                            </div>
                          </li>
                          <li class="list-group-item d-flex justify-content-between align-items-start border-0">
                            <div class="ms-2 me-auto">
                              <div class="fw-bold">Gender</div>
                                {{ $eve->event_gender }}
                            </div>
                          </li>
                          <li class="list-group-item d-flex justify-content-between align-items-start border-0">
                            <div class="ms-2 me-auto">
                              <div class="fw-bold">Location</div>
                              {{ $eve->event_address ? $eve->event_address : '-' }}
                            </div>
                          </li>
                        </ol>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-8">
                    <div class="border-0">
                        <div class="card global-shadow p-2 w-100">
                          <div class="d-flex justify-content-between">
                          <ol class="list-group w-50">
                            <li class="list-group-item d-flex justify-content-between align-items-start border-0">
                              <div class="ms-2 me-auto">
                                <div class="fw-bold">Time/Date</div>
                                @php
                                    $dt = $eve->event_date;
                                    $tim = $eve->event_start_time;            
                                    echo $newDate = date("D d, F", strtotime($dt));
                                    echo " | ";
                                    echo date("g:i A", strtotime($tim));
                                @endphp
                              </div>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-start border-0">
                              <div class="ms-2 me-auto">
                                <div class="fw-bold">Age Range</div>
                                    {{ $eve->event_min_age }} - {{ $eve->event_max_age }} Years
                              </div>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-start border-0">
                              <div class="ms-2 me-auto">
                                <div class="fw-bold">Calendar</div>
                                 {{  date("F d, Y", strtotime($dt)) }}
                              </div>
                            </li>
                          </ol>
                          <ol class="list-group w-50">
                              <li class="list-group-item d-flex justify-content-between align-items-start border-0">
                              <div class="ms-2 me-auto">
                                <div class="fw-bold">Interest Name</div>
                                <ul class="d-flex align-items-center listing_block mt-2">
                                    <li>{{ $eve->interest_name }}</li>
                                </ul>
                              </div>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-start border-0">
                              <div class="ms-2 me-auto">
                                <div class="fw-bold">Attendees List</div>
                                <ul class="d-flex align-items-center listing_block mt-2">
                                        @if(!empty($invitees)) 
                                            @foreach($invitees as $inv)
                                                @if($inv->profile_img != "")    
                                                    <li><img src="{{ URL('public/userImages/'.$inv->profile_img) }}" alt=""/></li>
                                                @else 
                                                    <li><img src="{{ URL('public/assets/images/user_photo.svg') }}" alt=""/></li>
                                                @endif
                                            @endforeach
                                        @else 
                                            <li><img src="{{ URL('public/assets/images/user_photo.svg') }}" alt=""/></li>
                                        @endif
                                   </ul>
                              </div>
                            </li>
                          </ol>
                        </div>
                        </div>
                      </div>
                    </div>
                </div>
          </div>
            @endforeach
           @else
           
           @endif
        @else 
            echo "NO Permisiion";
        @endif           
    @stop