@extends('admin.layouts.default')
    @section('content')

<style>
.select2-container--default .select2-search--inline .select2-search__field {
    background: transparent;
    border: none;
    outline: 0;
    box-shadow: none;
    -webkit-appearance: textfield;
    width: 100% !important;
}
.select2-container {
  min-width: 400px;
}

.select2-results__option {
  padding-right: 20px;
  vertical-align: middle;
}
.select2-results__option:before {
  content: "";
  display: inline-block;
  position: relative;
  height: 20px;
  width: 20px;
  border: 2px solid #e9e9e9;
  border-radius: 4px;
  background-color: #fff;
  margin-right: 20px;
  vertical-align: middle;
}
.select2-results__option[aria-selected=true]:before {
  font-family:fontAwesome;
  content: "\f00c";
  color: #fff;
  background-color: #f77750;
  border: 0;
  display: inline-block;
  padding-left: 3px;
}
.select2-container--default .select2-results__option[aria-selected=true] {
	background-color: #fff;
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
	background-color: #eaeaeb;
	color: #272727;
}
.select2-container--default .select2-selection--multiple {
	margin-bottom: 10px;
}
.select2-container--default.select2-container--open.select2-container--below .select2-selection--multiple {
	border-radius: 4px;
}
.select2-container--default.select2-container--focus .select2-selection--multiple {
	border-color: #f77750;
	border-width: 2px;
}
.select2-container--default .select2-selection--multiple {
	border-width: 2px;
}
.select2-container--open .select2-dropdown--below {
	
	border-radius: 6px;
	box-shadow: 0 0 10px rgba(0,0,0,0.5);

}
.select2-selection .select2-selection--multiple:after {
	content: 'hhghgh';
}
/* select with icons badges single*/
.select-icon .select2-selection__placeholder .badge {
	display: none;
}
.select-icon .placeholder {
/* 	display: none; */
}
.select-icon .select2-results__option:before,
.select-icon .select2-results__option[aria-selected=true]:before {
	display: none !important;
	/* content: "" !important; */
}
.select-icon  .select2-search--dropdown {
	display: none;
}
    </style>    
    
  <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        @php 
                            $slug = collect(request()->segments())->last();
                            $innerslug = request()->segment(2);
                        @endphp
                    </div>
                    
                    <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" 
                        data-toggle="modal" data-target="#basicModal">+ Add Track
                    </div>
                    
					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                               <!-- <form> -->
                                <div class="table-responsive">
                                    
                                    <table id="playlistTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th>Title Track</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(count($playlists) > 0)
                                                @foreach($playlists as $list)
                                                    <tr>
                                                        <td>{{ $list->track_title }}</td>
                                                        <td>
                                                            <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 submitremovetrackBtn" data-rem-track="{{ $list->id }}" data-toggle="modal" data-target="#remtrackPlaylistModal">Remove</button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <div id="removePlayTrackFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                                <tr>
                                                    <td colspan="2">Playlist not found</td>
                                                </tr>
                                           @endif 
                                        </tbody>
                                    </table>
                                    
                                    
                                </div>
                            <!-- </form> -->
                            </div>
                        </div>
					</div>
					
					
		 <div class="modal fade" id="basicModal">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Track</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                         <p class="replySuccess" style="color:green"></p>
                          <p class="replyError" style="color:red"></p>
                    </div>
                    <form name="addTrackPlaylistForm" id="addTrackPlaylistForm">
                        <div class="modal-body">
                                <div class="cardPrimary table_card mb-0 pb-0">
                                    <label>Select Track</label>
                                        @php
                                        $sql = "SELECT id, track_title 
        FROM tracks 
        WHERE track_status = 'active' 
        AND NOT EXISTS (
            SELECT track_id 
            FROM playlists 
            WHERE playlists.track_id = tracks.id
        )";
                                            $playtracks = DB::select($sql);
                                        @endphp
        
                                    <select class="js-select2" name="addcheck[]" multiple="multiple">
                                        @if(count($playtracks) > 0)
                                            @foreach($playtracks as $track))
                                                <option value="{{ $track->id }}" data-badge="{{ $track->track_title }}">{{ $track->track_title }}</option>
                                            @endforeach
                                        @endif    
                                    </select>
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" id="addtrackPlaylistBtn">Add</button>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="addTrackPlaylistFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </form>
                </div>
            </div>
        </div>	
        
        

    @stop
    @section('script')
     <script type="text/javascript">
        $(document).ready(function() {
           
            // Check if the DataTable is already initialized
            var tableId="playlistTable";
             $('#'+tableId).DataTable().destroy();
            var localStorageItem = tableId+"pageLength";
            
                var savedPageLength = localStorage.getItem(localStorageItem) ? parseInt(localStorage.getItem(localStorageItem)) : 10;
  
                var table = $('#'+tableId).DataTable({
                    "ordering": false,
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