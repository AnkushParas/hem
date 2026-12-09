@extends('admin.layouts.default')
@section('content')


                    <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addMusicModal">+ Add Music
                        </button>
                    </div>
                    <div class="col-xl-4 col-xxl-4 text-center mx-auto">
                        <div class="card">
                            <div class="card-body">
                                     <!--<div class="img-block-box">-->
                                     <!--   <img src="assets/images/gallergyimg.jpg" class="rounded-lg mr-2" width="300" alt="">-->
                                     <!--</div>-->
                                     <h4 class="pt-3">{{$musiccategories->background_music_category_name}}</h4>   
                                    </div>
                                </div>
                    </div>
					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive table-block">
                                    <table id="musicDetailTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th>Background Title</th>
                                                <th style="width:10%">Image (4:3)</th>
                                                <th style="width:10%">Image (9:16)</th>
                                                <!-- <th style="width:10%">Image (16:9)</th> -->
                                                <th>Music</th>
                                                <th>Description</th>
                                                <th>Subscription</th>
                                                <th style="padding-left:17px !important;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                           @if(count($backgroundaudios) > 0)
                                           @foreach($backgroundaudios as $musicCatDetail)
                                            <tr>
                                                <td>{{$musicCatDetail->background_title}}</td>
                                                
                                                <td> @if($musicCatDetail->background_img)<img src="{{ $imagepath.$musicCatDetail->background_img }}" class="rounded-lg mr-2" width="80" alt="image">@else @endif</td>
                                                <td>@if($musicCatDetail->background_img_first)<img src="{{ $imagepath.$musicCatDetail->background_img_first }}" class="rounded-lg mr-2" width="80" alt="image">@else @endif</td>
                                                 <td>
                                                <audio controls="">
                                                    <source src="{{ $baseurl.$musicCatDetail->background_audio }}" type="audio/ogg">
                                                </audio>

                                                    <!-- <audio controls="">
                                                    <source src="{{URL('public/background_track_audio/'.$musicCatDetail->background_audio) }}" type="audio/ogg">
                                                </audio> -->
                                            </td>
                                             <td><p class="pargh_block">{{$musicCatDetail->background_desc}}</p>
                                              @if(strlen($musicCatDetail->background_desc) > 50)
                                             <span class="readmore_btn" data-toggle="modal" data-description="{{$musicCatDetail->background_desc}}" data-target="#readModal"><a href="javascript:;">Read More..</a></span>
                                             @endif
                                             </td>
                                            <td>
                                                   <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                       <button type="button" class= "btn-rounded btn-success btn-sm px-4 fs-14">{{$musicCatDetail->background_type}}</button>
                                                     </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                    <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editMusicCatModalBtn" data-toggle="modal" data-target="#editMusicCatModal" data-music-audio-id="{{ $musicCatDetail->id }}" data-background-title="{{ $musicCatDetail->background_title }}" data-background-desc="{{ $musicCatDetail->background_desc }}" data-background-type="{{ucfirst($musicCatDetail->background_type)}}" data-music-categorie-id="{{ $musiccategories->id }}">Edit</button>
                                                        @if($musicCatDetail->is_used==1)
                                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 " data-toggle="modal" data-target="#delmusicModal1" >Delete </button>
                                                        @else
                                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 deletemusicDetailmodalBtn" data-toggle="modal" data-target="#delmusicDetailModal" data-music-id="{{ $musicCatDetail->id }}">Delete</button>
                                                        @endif
                                                </div>
												</td>												
                                            </tr>
                                           @endforeach
                                           @else
                                           <tr> 
                                           <td colspan="6" style="text-align: center; padding-top: 30px;">Data not found</td> 
                                           </tr>
                                           @endif 
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
					</div>
					
     <div class="modal fade" id="editMusicCatModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Music</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <form id="editMusicCatForm" name="editMusicCatForm">
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Background Title</label>
                                    <input type="text" name="addmusiccatname" id="editmusiccatname" class="form-control">
                                    <div id="Emusiccatname" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Image (4:3)</label>
                                    <input class="form-control" name='addMusiccatimg' type="file" id="editMusiccatimg" accept="image/*">
                                    <div id="EaddMusiccatimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Image (9:16)</label>
                                    <input class="form-control" name='addMusiccatimgone' type="file" id="editMusiccatimgone" accept="image/*">
                                    <div id="EaddMusiccatimgone" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <!-- <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Image (16:9)</label>
                                    <input class="form-control" name='addMusiccatimgtwo' type="file" id="addMusiccatimgtwo" accept="image/*">
                                    <div id="EaddMusiccatimgtwo" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div> -->
                               <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Music</label>
                                    <input class="form-control" name='addmusictrack' type="file" id="editmusictrack" accept="mimes:application/octet-stream,audio/mpeg,mpga,mp3,wav">
                                    <div id="Eaddmusictrack" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                <label for="" class="customInputLable">Description</label>
                                <textarea class="form-control" name="adddesc" id="editdesc" rows="3"></textarea>
                                </div>
                                <label for="" class="customInputLable">Subscription Plan</label>
                                <select class="form-control" name='choseOpt' id='editChoseOpt'>
                                    <option value="Free">Free</option>
                                    <option value="Premium">Premium</option>
                                </select>
                               <input type="hidden" name="MusiccategoryID" value="{{ $musiccategories->id }}">
                               <input type="hidden" name="backgroundAudioID" id="backgroundAudioID" value="">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                        <button type="button" class="btn btn-primary" id="EditMusiccatBtn">Submit</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="editMusicCatformResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </form>
            </div>
        </div>
    </div>				
					
	<div class="modal fade" id="addMusicModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Music</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <form id="addMusicCatForm" name="addMusicCatForm">
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Background Title</label>
                                    <input type="text" name="addmusiccatname" id="addmusiccatname" class="form-control">
                                    <div id="Emusiccatname" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Image (4:3)</label>
                                    <input class="form-control" name='addMusiccatimg' type="file" id="addMusiccatimg" accept="image/*">
                                    <div id="EaddMusiccatimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Image (9:16)</label>
                                    <input class="form-control" name='addMusiccatimgone' type="file" id="addMusiccatimgone" accept="image/*">
                                    <div id="EaddMusiccatimgone" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <!-- <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Image (16:9)</label>
                                    <input class="form-control" name='addMusiccatimgtwo' type="file" id="addMusiccatimgtwo" accept="image/*">
                                    <div id="EaddMusiccatimgtwo" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div> -->
                               <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Music</label>
                                    <input class="form-control" name='addmusictrack' type="file" id="addmusictrack" accept="mimes:application/octet-stream,audio/mpeg,mpga,mp3,wav">
                                    <div id="Eaddmusictrack" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                <label for="" class="customInputLable">Description</label>
                                <textarea class="form-control" name="adddesc" id="adddesc" rows="3"></textarea>
                                </div>
                                <label for="" class="customInputLable">Subscription Plan</label>
                                <select class="form-control" name='choseOpt' id='choseOpt'>
                                    <option value="Free">Free</option>
                                    <option value="Premium">Premium</option>
                                </select>
                               <input type="hidden" name="MusiccategoryID" value="{{ $musiccategories->id }}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                        <button type="button" class="btn btn-primary" id="addMusiccatBtn">Add</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="addMusicCatformResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    
       <div class="modal fade" id="delmusicDetailModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Music</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="delchoiceForm" id="delchoiceForm">
                        <p class="head-title">Are you sure you want to delete this music?</p>
                        <input type="hidden" name="delMusicDetailId" id="delMusicDetailId" value="">
                    </form>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                    <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delMusicDetailBtn">Delete</button>
                    <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="delMusicDetailFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </div>
        </div>
    </div>
    
         <!--read more-->
           <div class="modal fade" id="readModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Music Description</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p id = "readmoreDesc"></p>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
    </div>
			
<!--Delete modal-->
<div class="modal fade" id="delmusicModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Music</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="head-title">You can't delete this music!</p>
            </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@stop
@section('script')
     <script type="text/javascript">
        $(document).ready(function() {
           
            // Check if the DataTable is already initialized
            var tableId="musicDetailTable";
             $('#'+tableId).DataTable().destroy();
            var localStorageItem = tableId+"pageLength";
            
                var savedPageLength = localStorage.getItem(localStorageItem) ? parseInt(localStorage.getItem(localStorageItem)) : 10;
  
                var table = $('#'+tableId).DataTable({
                    "ordering": true,
                    "pageLength": savedPageLength,
                    columnDefs: [{
                      orderable: false,
                      targets: "no-sort"
                    }]
                    });

                $('#'+tableId+'_length select').on('change', function() {

                    var pageLength = $(this).val();
                    localStorage.setItem(localStorageItem, pageLength);
                });
        });
    </script>
     @endsection