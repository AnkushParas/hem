<!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <a href="{{ URL('/admin/dashboard') }}" class="brand-logo">
               <img class="brand-title" src="{{ URL('public/assets/images/logo_2bliss.png') }}" alt="">
            </a>

            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->
		
		<!--**********************************
            Header start
        ***********************************-->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                            <div class="dashboard_bar">
                                
                                 @php 
                                    $slug = collect(request()->segments())->last();
                                    $innerslug = request()->segment(2);
                                @endphp
                        
                                    @if($slug == "dashboard")
                                        Dashboard
                                    @elseif($slug == "usermanagement")
                                        User Management
                                    @elseif($slug == "choicemanagement")
                                        Choice Management 
                                    @elseif($slug == "categorymanagement")
                                        Category Management 
                                    @elseif($innerslug == "categorydetail")
                                        Category Detail 
                                    @elseif($slug == "affirmationmanagement")
                                        Affirmation Management 
                                    @elseif($slug == "thememanagement")
                                        Theme Management
                                    @elseif($innerslug == "themeManagementdetail")
                                        Theme Detail 
                                    @elseif($innerslug == "musiccategorydetail")
                                        Music Detail
                                    @elseif($innerslug == "trackdetail")
                                        Track Detail
                                    @elseif($slug == "musiccategory")
                                        Music Category 
                                    @elseif($slug == "contentstatistics")
                                        Content Statistics     
                                    @elseif($slug == "trackmanagement")
                                        Track Management 
                                    @elseif($slug == "speakermanagement")
                                        Speaker Management
                                    @elseif($slug == "giftcodes-management")
                                        Gift Codes Management
                                    @elseif($slug == "playlistmanagement")
                                        Playlist Management
                                    @elseif($slug == "legaltermmanagement")
                                        Legal Term Management
                                    @elseif($innerslug == "legalTermdetail")
                                        Legal Terms Detail
                                    @elseif($slug == "sociallinkmanagement")
                                        Social Link Management  
                                    @elseif($slug == "faq")
                                        FAQ Management 
                                    @elseif($slug == "addplaytrack")
                                        Add Play Track 
                                    @elseif($slug == "appsFlyer")
                                        Apps Flyer Statistics
                                    @elseif($slug == "change-password")
                                        Change Password 
                                    @elseif(is_numeric($slug))  
                                        {{ ($innerslug == "eventdetail") ? "Event Details" : "User Details" }}
                                    @else
                                        No Page
                                    @endif
                            </div>
                        </div>
                         @if(session()->has('is_admin'))
    						<ul class="navbar-nav header-right">
                                <li class="nav-item dropdown header-profile">
                                    <a class="nav-link" href="javascript:void(0)" role="button" data-toggle="dropdown">
                                        <img src="{{ URL('public/assets/images/pic1.jpg') }}" width="20" alt="">
    									<div class="header-info">
    										<span class="text-black"><strong>{{ session('admin_name') }}</strong></span>
    										<p class="fs-12 mb-0">Super Admin</p>
    									</div>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                   <a href="{{ url('/admin/change-password') }}" class="dropdown-item ai-icon">
                                            <svg id="Layer_1" enable-background="new 0 0 512 512" height="18" viewBox="0 0 512 512" width="18" xmlns="http://www.w3.org/2000/svg"><g fill="rgb(0,0,0)"><path d="m367.35 173.666h-11.171v-51.94c0-42.253-34.376-76.628-76.629-76.628h-47.1c-42.253 0-76.628 34.375-76.628 76.628v51.94h-11.172c-33.084 0-60 26.916-60 60v173.237c0 33.084 26.916 60 60 60h222.7c33.084 0 60-26.916 60-60v-173.237c0-33.084-26.916-60-60-60zm-191.528-51.94c0-31.225 25.403-56.628 56.628-56.628h47.1c31.226 0 56.629 25.403 56.629 56.628v51.94h-160.357zm231.528 285.176c0 22.056-17.944 40-40 40h-222.7c-22.056 0-40-17.944-40-40v-173.236c0-22.056 17.944-40 40-40h222.7c22.056 0 40 17.944 40 40z"/><path d="m256 266.678c-17.358 0-31.48 14.122-31.48 31.479 0 13.863 9.011 25.653 21.48 29.843v25.648c0 5.522 4.477 10 10 10 5.522 0 10-4.478 10-10v-25.648c12.469-4.19 21.48-15.98 21.48-29.843 0-17.357-14.122-31.479-31.48-31.479zm10 37.099v-5.62c0-5.522-4.478-10-10-10-5.523 0-10 4.478-10 10v5.62c-.938-1.663-1.48-3.578-1.48-5.62 0-6.33 5.15-11.479 11.48-11.479s11.48 5.149 11.48 11.479c0 2.042-.541 3.957-1.48 5.62z"/></g></svg>
                                            <span class="ml-2">Change Password </span>
                                        </a>
                                        <a href="{{ url('/admin/logout') }}" class="dropdown-item ai-icon">
                                            <svg id="icon-logout" xmlns="http://www.w3.org/2000/svg" class="text-danger" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                                            <span class="ml-2">Logout </span>
                                        </a>
                                    </div>
                                </li>
                            </ul>
                        @else
            
                        @endif
                    </div>
                </nav>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->
