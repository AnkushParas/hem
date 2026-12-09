@extends('admin.layouts.default')
    @section('content')
 <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addSpeakerModal">+ Add a New
                        </button>
                    </div>
					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="speakerTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Name</th>
                                                <th>Subscription</th>
                                                <th>Image</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($speakers as $speaker) 
                                            <tr>
                                                <td>{{ $speaker->speaker_title }}</td>
                                                <td>{{ $speaker->speaker_name }}</td>
                                                <td>@if($speaker->speaker_type == "paid")Premium @else Free @endif</td>
                                                <td>
													<div class="d-flex align-items-center">
                                                        @if($speaker->speaker_img != "")    
                                                            <img src="{{ $imagepath.$speaker->speaker_img }}" class="rounded-lg mr-2" width="60" alt="">
                                                        @else 
                                                            <img src="{{ URL('public/assets/images/8.jpg') }}" class="rounded-lg mr-2" width="80" alt="">
                                                        @endif
                                                 </div>
												</td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editSpeakermodalBtn" data-toggle="modal" data-target="#editspeakerModal" data-speaker-title="{{ $speaker->speaker_title }}" data-speaker-name="{{ $speaker->speaker_name }}" data-speaker-type="{{ $speaker->speaker_type }}" data-speaker-id="{{ $speaker->id }}">Edit</button>
                                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 delspeakermodalBtn" data-toggle="modal" data-target="#delspeakerModal"  data-speaker-id="{{ $speaker->id }}" >Delete</button>
                                                        @if($speaker->speaker_status == "active") 
                                                  <a href="{{ url('admin/speakerstatus').'/'.$speaker->id.'/'.'inactive' }}" data-success="Speaker deactivated successfully" data-title="Deactivate Speaker" data-msg="Are you sure you want to deactivate this speaker?"  class="btn btn-rounded btn-warning btn-sm px-4 fs-14 mx-1 customModalBtn">Deactivate</a>
                                                @else 
                                                  <a href="{{ url('admin/speakerstatus').'/'.$speaker->id.'/'.'active' }}" data-success="Speaker active successfully" data-title="Active Speaker" data-msg="Are you sure you want to active this speaker?"  class="btn btn-rounded btn-success btn-sm px-4 fs-14 mx-1 customModalBtn">Active</a>
                                                 @endif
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
					
	 <div class="modal fade" id="addSpeakerModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Speaker</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>

                <form id="addSpeakerForm" name="addSpeakerForm">
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Title</label>
                                    <input type="text" name="addSpeakertitle" id="addSpeakertitle" class="form-control">
                                    <div id="EspeakerTitle" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Name</label>
                                    <input type="text" name="addSpeakername" id="addSpeakername" class="form-control">
                                    <div id="ESpeakername" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Image</label>
                                    <input class="form-control" name='addSpeakerimg' type="file" id="addSpeakerimg" accept="image/*">
                                    <div id="EaddSpeakerimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Subscription Plan</label>
                                    <select class="form-select form-control" id="addspeakertype" name="type" aria-label="Default select example">
                                        <option value="free" selected>Free</option>
                                        <option value="paid">Premium</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                            <button type="button" class="btn btn-primary" id="addspeakerBtn">Add</button>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="addSpeakerFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    
       <div class="modal fade show" id="editspeakerModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                     <h5 class="modal-title">Edit Speaker</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <form name="editspeakerForm" id='editspeakerForm'>
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Title</label>
                                    <input type="text" name="editspeakerTitle" id="editspeakerTitle" class="form-control" value="">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Name</label>
                                    <input type="text" name="editspeakername" id="editspeakername" class="form-control" value="">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Image</label>
                                    <input class="form-control" name='editspeakerimg' type="file" id="editspeakerimg" accept="image/*">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Subscription Plan</label>
                                    <select class="form-select form-control" id="editspeakertype" name="type" aria-label="Default select example">
                                        <option value="free" selected>Free</option>
                                        <option value="paid">Premium</option>
                                    </select>
                                </div>
                                
                                <input name='editspeakerId' type="hidden" id="editspeakerId" value="">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submiteditSpeakerBtn">Done</button>
                        </div>
                        <div id="editSpeakerFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>

                    </div>
                </form>
            </div>
        </div>
    </div>
    
    
       <div class="modal fade" id="delspeakerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Speaker</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="delcatForm" id="delcatForm">
                        <p class="head-title">Are you sure you want to delete this Speaker?</p>
                        <input type="hidden" name="delspeakerId" id="delspeakerId" value="">
                    </form>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                    <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delspeakerBtn">Delete</button>
                    <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="delspeakerFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>

                </div>
            </div>
        </div>
    </div>
    
    @stop
    @section('script')
     <script type="text/javascript">
        $(document).ready(function() {
           
            // Check if the DataTable is already initialized
            var tableId="speakerTable";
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