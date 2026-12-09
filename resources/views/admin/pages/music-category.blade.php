@extends('admin.layouts.default')
    @section('content')
 <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addMusicCat">+ Add a New
                        </button>
                    </div>
					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="musicTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th>S.No.</th>
                                                <th width="30%">Music Category</th>
                                                <!--<th width="35%">Free/Premium</th>-->
                                                <th>Action</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 0 ?>
                                             @foreach($musiccategories as $musicCat)
                                            <?php $i++ ?>
                                             
                                            <tr>
                                                <td>{{$i}}</td>
                                                <td>{{ $musicCat->background_music_category_name}}</td>
                                                <!--<td>-->
                                                <!--    <div class="btn-group btn-group-toggle" data-toggle="buttons">-->
                                                <!--        <label class="btn btn-secondary">-->
                                                <!--          <input type="radio" name="options" id="option1" checked> Free-->
                                                <!--        </label>-->
                                                <!--        <label class="btn btn-secondary btn-secondary-two active">-->
                                                <!--          <input type="radio" name="options" id="option2"> Premium -->
                                                <!--        </label>-->
                                                <!--      </div>-->
                                                <!--</td>-->
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editmusicmodalBtn" data-toggle="modal" data-target="#editMusicModal" data-music-name="{{ $musicCat->background_music_category_name }}"  data-music-id="{{ $musicCat->id }}">Edit</a>
                                                        @if($musicCat->is_used==1)
                                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 deleteTrackmodalBtn" data-toggle="modal" data-target="#delMusicCatModal1" >Delete </button>

                                                        @else
                                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 delMusicmodalBtn" data-toggle="modal" data-target="#delmusicModal" data-music-id="{{ $musicCat->id }}">Delete</button>
                                                        @endif

                                                        
                                                       
                                                        <a href="{{ url('admin/musiccategorydetail').'/'.$musicCat->id }}" class="btn btn-rounded btn-success btn-sm px-3 fs-14 mx-1" >View detail</a>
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

                     <!--Delete modal-->
<div class="modal fade" id="delMusicCatModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Music Category</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="head-title">You can't delete this music category!</p>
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
            var tableId="musicTable";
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