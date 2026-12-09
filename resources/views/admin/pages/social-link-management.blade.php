@extends('admin.layouts.default')
    @section('content')
    
    
    <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addmedialink">+ Add a New
                        </button>
                    </div>
					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="socialLinkTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th width="30%">Title</th>
                                                <th>Link</th>
                                                <th>Image</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($socialLinks as $link)
                                            <tr>
                                                <td>{{$link->social_link_title}}</td>
                                                <td>{{$link->link_name}}</td>
                                                <td>
													<div class="d-flex align-items-center">
                                                        @if($link->link_img!= "")    
                                                            <img src="{{ $imagepath.$link->link_img }}" class="rounded-lg mr-2" width="60" alt="">
                                                        @else 
                                                            <img src="{{ URL('public/assets/images/catergory-icon1.svg') }}" class="rounded-lg mr-2" width="60" alt="">
                                                        @endif
                                                 </div>
												</td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editsocialmodalBtn" data-toggle="modal" data-target="#editmedialink" data-link-title="{{ $link->social_link_title }}" data-link-name="{{ $link->link_name }}"  data-link-id="{{ $link->id }}">Edit</a>
                                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 deleteSocialLinkBtn" data-toggle="modal" data-target="#delSocialLinkModal" data-link-id="{{ $link->id }}">Delete</button>
                                                        <a href="{{$link->link_name}}" class="btn btn-rounded btn-success btn-sm px-3 fs-14 mx-1" target= "_blank" >View detail</a>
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
					
					
	<div class="modal fade" id="addmedialink">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Social Link</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
                <p class="replySuccess" style="color:green"></p>
                <p class="replyError" style="color:red"></p>
            </div>
            <form id="addSocialForm" name="addSocialForm">
            <div class="modal-body">
                <div class="card Shadow_01 border_01 cardPrimary table_card">
                        <div class="card-body p-0">
                            <div class="mb-3">
                                <label for="" class="customInputLable">Title</label>
                                <input type="text" name="addLinkTitle" id="addLinkTitle" class="form-control">
                                <div id="EaddLinkTitle" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable">Link</label>
                                <input type="text" name="addsocialLink" id="addsocialLink" class="form-control">
                                <div id="EaddsocialLink" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                             <div class="mb-3">
                                   <label for="" class="customInputLable">Upload Image</label>
                                    <input type="file" class="form-control" name='addLinkimg' id="addLinkimg" accept="image/*">
                                   <div id="EaddLinkimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                             </div>
                        </div>
                </div>
            </div>
            <div class="modal-footer flex-column align-items-end">
                <div>
                <button type="button" class="btn btn-primary" id="addsocialLinkBtn">Add</button>
                <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                </div>
                <div id="addsocialFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
            </div>
             </form>
        </div>
    </div>
</div>

	<div class="modal fade" id="editmedialink">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Social Link</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
                <p class="replySuccess" style="color:green"></p>
                <p class="replyError" style="color:red"></p>
            </div>
            <form id="editSocialForm" name="editSocialForm">
            <div class="modal-body">
                <div class="card Shadow_01 border_01 cardPrimary table_card">
                        <div class="card-body p-0">
                            <div class="mb-3">
                                <label for="" class="customInputLable">Edit Title</label>
                                <input type="text" name="editLinkTitle" id="editLinkTitle" class="form-control">
                                <div id="EaddLinkTitle" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable">Edit Link</label>
                                <input type="text" name="editLinkname" id="editLinkname" class="form-control">
                                <div id="EaddsocialLink" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                             <div class="mb-3">
                                   <label for="" class="customInputLable">Edit Image</label>
                                    <input type="file" class="form-control" name='editLinkimg' id="editLinkimg" accept="image/*">
                                   <div id="EaddLinkimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                             </div>
                             <input name='editLinkId' type="hidden" id="editLinkId" value="">
                        </div>
                </div>
            </div>
             <div class="modal-footer flex-column align-items-end">
                    <div>
                    <button type="button" class="btn btn-primary" id="submitEditsocialLinkBtn">Done</button>
                    <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    
                    </div>
                    <div id="editsocialFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
             </form>
        </div>
    </div>
</div>

<div class="modal fade" id="delSocialLinkModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Social Link</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <form name="delTrackForm" id="delTrackForm">
            <div class="modal-body">
                    <p class="head-title">Are you sure you want to delete this link?</p>
                    <input type="hidden" name="delLinkId" id="delLinkId" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delSocialLinkBtn">Delete</button>
                <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                <div id="delSocialFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
            </div>
            </form>
        </div>
    </div>
</div>
                    
    @stop
    @section('script')
     <script type="text/javascript">
        $(document).ready(function() {
           
            // Check if the DataTable is already initialized
            var tableId="socialLinkTable";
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