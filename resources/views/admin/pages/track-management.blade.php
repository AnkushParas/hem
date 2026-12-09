@extends('admin.layouts.default') 
@section('content')
<div class="col-xl-12 col-xxl-12 text-right mb-3">
    <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addTrackModal">+ Add a New</button>
</div>

<div class="col-xl-12 col-xxl-12">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="trackTable" class="display min-w850">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Featured Image (4:3)</th>
                            <th>Featured Image (9:16)</th>
                            <th>Featured Image (16:9)</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                       
                        @foreach($tracks as $track)
                        <tr>
                            <td>{{$track->track_title}}</td>
                            <!--<td>-->
                            <!--    <div class="d-flex align-items-center">-->
                            <!--        @if($track->background_theme_img != "")-->
                            <!--        <img src="{{ URL('public/background_track_img/'.$track->background_theme_img) }}" class="rounded-lg mr-2" width="60" alt="img">-->
                            <!--        @else-->
                            <!--        <img src="{{ URL('public/assets/images/gallergyimg.jpg') }}" class="rounded-lg mr-2" width="60" alt="">-->
                            <!--        @endif-->
                            <!--    </div>-->
                            <!--</td>-->
                             <td>
                                <div class="d-flex align-items-center">
                                    @if($track->track_thumbnail != "")
                                    <img src="{{ $imagepath.$track->track_thumbnail }}" class="rounded-lg mr-2" width="60" alt="img">
                                    @else
                                    <!--<img src="{{ URL('public/assets/images/gallergyimg.jpg') }}" class="rounded-lg mr-2" width="60" alt="">-->
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($track->track_thumbnail_first != "")
                                    <img src="{{ $imagepath.$track->track_thumbnail_first }}" class="rounded-lg mr-2" width="60" alt="img">
                                    @else
                                  
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($track->track_thumbnail_second != "")
                                    <img src="{{ $imagepath.$track->track_thumbnail_second }}" class="rounded-lg mr-2" width="60" alt="img">
                                    @else
                                    
                                    @endif
                                </div>
                            </td>
                            <td>{{$track->category_name}}</td>
                            <td>{{$track->sub_category_name}}</td>
                            <td>
                                <p class="pargh_block">{{$track->track_desc}}</p>
                                @if(strlen($track->track_desc) > 50)
                                <a href="javascript:;"><span class="readmore_btn" data-description="{{$track->track_desc}}" data-toggle="modal" data-target="#readModal">Read More..</span></a>
                                @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($track->track_status=="active")
                                            <a class="btn btn-rounded btn-warning btn-sm px-4 fs-14 mx-1 customModalBtn" href="{{ url('admin/trackstatus').'/'.$track->id.'/'.'deactive' }}" data-success="Track deactivated successfully" data-title="Alert"  data-msg="Are you sure you want to deactivate this track?" >Deactivate</a>
                                        @else
                                            <a  class="btn btn-rounded btn-success btn-sm px-4 fs-14 mx-1 customModalBtn" href="{{ url('admin/trackstatus').'/'.$track->id.'/'.'active' }}" data-success="Track active successfully" data-title="Alert"   data-msg="Are you sure you want to active this track?">Active</a>
                                        @endif
                                        <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editTrackmodalBtn" data-toggle="modal" data-target="#editTrackModal" data-track-cat-id="{{ $track->track_category_id }}" data-track-sub-cat-id="{{ $track->track_sub_category_id }}" data-track-title="{{ $track->track_title }}" data-desc="{{$track->track_desc}}" data-track-id="{{ $track->id }}">Edit</button>
                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 deleteTrackmodalBtn" data-toggle="modal" data-target="#deltrackModal2" data-track-id="{{ $track->id }}">Delete </button>
                                        
                                        <!-- @if(!empty($track->category_name) && !empty($track->sub_category_name))
                                            <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 deleteTrackmodalBtn" data-toggle="modal" data-target="#deltrackModal1" data-track-id="{{ $track->id }}">Delete </button>
                                        @else
                                            <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 deleteTrackmodalBtn" data-toggle="modal" data-target="#deltrackModal2" data-track-id="{{ $track->id }}">Delete </button>
                                        @endif -->
                                        <a href="{{ url('admin/trackdetail').'/'.$track->id }}" class="btn btn-rounded btn-success btn-sm px-3 fs-14 mx-1">View detail</a>
                                    </div>
                                </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

 <!--Add modal-->
<div class="modal fade" id="addTrackModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Track</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
                <p class="replySuccess" style="color:green"></p>
                <p class="replyError" style="color:red"></p>
            </div>
            <form id="addtrackForm" name="addtrackForm">
            <div class="modal-body">
                <div class="card Shadow_01 border_01 cardPrimary table_card">
                        <div class="card-body p-0">
                            <div class="mb-3">
                                <label for="" class="customInputLable">Title</label>
                                <input type="text" name="addtrackname" id="addtrackname" class="form-control">
                                <div id="Etrackname" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                             <div class="mb-3">
                                   <label for="" class="customInputLable">Upload Featured Image (4:3)</label>
                                    <input class="form-control" name='addtrackimg' type="file" id="addtrackimg" accept="image/*">
                                   <div id="Eaddtrackimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                             </div>
                             <div class="mb-3">
                                   <label for="" class="customInputLable">Upload Featured Image (9:16)</label>
                                    <input class="form-control" name='addtrackimgone' type="file" id="addtrackimgone" accept="image/*">
                                   <div id="Eaddtrackimgone" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                             </div>
                             <div class="mb-3">
                                   <label for="" class="customInputLable">Upload Featured Image (16:9)</label>
                                    <input class="form-control" name='addtrackimgtwo' type="file" id="addtrackimgtwo" accept="image/*">
                                   <div id="Eaddtrackimgtwo" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                             </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable">Category</label>
                                <select class="form-control" name="TrackCatid" id="TrackCatid">
                                    @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable">SubCategory</label>
                                <select class="form-control" name="TrackSubCatid" id="TrackSubCatid"></select>
                                 <div id="ETrackSubCatid" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable">Description</label>
                                <textarea class="form-control" name="intdesc" id="intdesc" rows="3"></textarea>
                                 <div id="Eintdesc" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                        </div>
                </div>
            </div>
            <div class="modal-footer flex-column align-items-end">
                <div>
                <button type="button" class="btn btn-primary" id="addTrackBtn">Add</button>
                <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                </div>
                <div id="addtrackFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
            </div>
             </form>
        </div>
    </div>
</div>

 <!--Edit modal-->
<div class="modal fade" id="editTrackModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Track</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
                <p class="replySuccess" style="color:green"></p>
                <p class="replyError" style="color:red"></p>
            </div>
            <form id="edittrackForm" name="edittrackForm">
                <div class="modal-body">
                    <div class="card Shadow_01 border_01 cardPrimary table_card">
                        <div class="card-body p-0">

                            <div class="mb-3">
                                <label for="" class="customInputLable">Edit Title</label>
                                <input type="text" name="editTrackname" id="editTrackname" class="form-control" value="">
                            </div>
                            <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Featured Image (4:3)</label>
                                    <input class="form-control" name="edittrackimg" type="file" id="edittrackimg" accept="image/*">
                                    <div id="Eedittrackimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                            <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Featured Image (9:16)</label>
                                    <input class="form-control" name="edittrackimgone" type="file" id="edittrackimgone" accept="image/*">
                                    <div id="Eedittrackimgone" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                            <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Featured Image (16:9)</label>
                                    <input class="form-control" name="edittrackimgtwo" type="file" id="edittrackimgtwo" accept="image/*">
                                    <div id="Eedittrackimgtwo" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable">Category</label>
                                <select class="form-control" name="editTrackCatid" id="editTrackCatid" value="">
                                    @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable">SubCategory</label>
                                <select class="form-control" name="editTrackSubCatid" id="editTrackSubCatid">
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable"> Edit Description</label>
                                <textarea class="form-control" name="desc" id="desc" rows="3" value=""></textarea>
                            </div>
                            <input name='edittrackId' type="hidden" id="edittrackId" value="">
                        </div>
                    </div>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                    <button type="button" class="btn btn-primary" id="submitEditTrackBtn">Done</button>
                    <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="edittrackFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>

                </div>
            </form>
        </div>
    </div>
</div>

 <!--Delete modal-->
<div class="modal fade" id="deltrackModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Track</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <form name="delTrackForm" id="delTrackForm">
            <div class="modal-body">
                    <p class="head-title">Are you sure you want to delete this track?</p>
                    <input type="hidden" name="delTrackId" id="delTrackId" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delTrackBtn">Delete</button>
                <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                <div id="delTrackFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
            </div>
            </form>
        </div>
    </div>
</div>

 <!--Delete modal-->
<div class="modal fade" id="deltrackModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Track</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="head-title">You can't delete this!</p>
            </div>
             <div class="modal-footer">
                <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


 <!--Readmore modal-->
<div class="modal fade" id="readModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Track Description</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                    <p class="head-title" id="readMoreDesc"></p>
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
            var tableId="trackTable";
             $('#'+tableId).DataTable().destroy();
            var localStorageItem = tableId+"pageLength";
            
                var savedPageLength = localStorage.getItem(localStorageItem) ? parseInt(localStorage.getItem(localStorageItem)) : 10;
  
                var table = $('#'+tableId).DataTable({
                    "ordering": true,
                    "pageLength": savedPageLength,
                    "aaSorting":[],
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