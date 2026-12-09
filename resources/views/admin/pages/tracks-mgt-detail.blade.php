@extends('admin.layouts.default')
    @section('content')
                     <div class="col-xl-12 col-xxl-12 pb-3 card pt-3">
                         <div id="updateTrackMusicResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                        <div class="d-flex align-items-center">
                            <label for="inputEmail3" class="col-form-label text-black">Select Music Category</label>
                            <div class="col-sm-2">
                                <select id="backgroundMusicCat"   class="form-select form-control text-black" aria-label="Default select example">
                                    <!--@if(!sizeof($backgroundMusicAudio)) <option>select music category</option>@endif-->
                                    <option>select category</option>
                                    @foreach($backgroundmusiccategories as $musiccat)
                                        <option @if(isset($backgroundMusicCatId) && $backgroundMusicCatId==$musiccat->id)selected @endif value="{{$musiccat->id }}">{{$musiccat->background_music_category_name }}</option>
                                    @endforeach
                                  </select>
                            </div>
                            <label for="inputEmail3" class="col-form-label text-black ms-2">Select Music Audio</label>
                            <div class="col-sm-4 ms-1">
                                <select id="backgroundmusicAudio" class="form-select form-control text-black" aria-label="Default select example">
                                    @foreach($backgroundMusicAudio as $musicaudio)
                                        <option @if(isset($backgroundMusicId) && $backgroundMusicId==$musicaudio->id)selected @endif value="{{$musicaudio->id }}">{{$musicaudio->background_title }}</option>
                                    @endforeach
                                  </select>
                            </div>
                            
                            <div>
                                <a href="javascript:void(0)" id="saveTrackMusicBtn" data-id="{{$trackData->id}}" class="btn btn-rounded btn-success btn-sm px-3 fs-14 mx-2">Save</a>
                            </div>
                          </div>
                         
                    </div> 

                    <div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <h2 style="text-align:center; color:#111111;">{{ $trackData->track_title }}</h2>
                                <form>
                                <div class="table-responsive">
                                    <table id="trackDetailTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th>Aff ID</th>
                                                <th>Affirmation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($trackaffirmations as $aff)
                                            <tr>
                                                <td>{{$aff->affirmation->affirmation_id }}</td>
                                                <td>{{$aff->affirmation->affirmation_text_german}}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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
            var tableId="trackDetailTable";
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