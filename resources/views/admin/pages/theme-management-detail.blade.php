@extends('admin.layouts.default')
    @section('content')
<style>
    .user-detail-block img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.user-detail-block {
  width:100%;
  height: 200px;
  border-radius: 6px;
  overflow: hidden;
  position: relative;
  margin-bottom:35px;
}
.cross-block {
	position: absolute;
	top: 5px;
	right: 2px;
	cursor: pointer;
}
</style>    
   <div class="card-body">
       
                            <div class="row">
                                @if(count($backgroundimages) > 0)
                                 @foreach($backgroundimages as $themes)
                            <div class="col-md-3">
                             <div class="user-detail-block">
                                  <!-- <img src="{{ URL('public/background_track_img/'.$themes->background_theme_img) }}" alt="img" width="200px" height= "200px"> -->
                                  <img src="{{ $imagepath.$themes->background_theme_img }}" alt="img" width="200px" height= "200px">
                                  @if($themes->background_theme_type != "free")  
                                    <span class="img-block-poll"><img src="{{ URL('public/assets/images/paid.svg') }}" alt=""></span>
                                  @endif
                                        <div class="cross-block">
                                            <a href="javascript:void(0);" class="deleteThemeImg" data-url="{{ url('admin/deleteThemeImg', $themes->id) }}">
                                            <svg height="35px" viewBox="0 0 24 24" width="35px" xmlns="http://www.w3.org/2000/svg" id="fi_8359080">
                                                <g id="Layer_2" data-name="Layer 2"><circle cx="12" cy="12" fill="#ff6174" r="10.75"></circle>
                                                <g fill="#fff"><path d="m9 15.75a.75.75 0 0 1 -.53-1.28l6-6a.75.75 0 0 1 1.06 1.06l-6 6a.744.744 0 0 1 -.53.22z"></path>
                                                <path d="m15 15.75a.744.744 0 0 1 -.53-.22l-6-6a.75.75 0 0 1 1.06-1.06l6 6a.75.75 0 0 1 -.53 1.28z"></path>
                                                </g></g>
                                                </svg>
                                            </a>
                                        </div>
                                        </div>
                                        </div>
                                         @endforeach    
                                          @else
                                           <p class= "text-box">Data not found</p>
                                           @endif 
                                    </div>
    </div>
    @stop