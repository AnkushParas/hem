@extends('admin.layouts.default')
    @section('content')
  <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addchoiceModal">+ Add a New
                        </button>
                    </div>
					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="choiceTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th class="w-25">Image</th>
                                                <th>Total No. of Users Selected</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($choices as $choice) 
                                            <tr>
                                                <td>{{ $choice->choice_name }}</td>
                                                <td>
													<div class="d-flex align-items-center">
													    @if($choice->choice_img != "")    
                                                            <img src="{{ $imagepath.$choice->choice_img }}" class="rounded-lg mr-2" width="60" alt="">
                                                        @else 
                                                            <img src="{{ URL('public/assets/images/catergory-icon1.svg') }}" class="rounded-lg mr-2" width="60" alt="">
                                                        @endif
                                                 </div>
												</td>
												<td>
                                                    @php
                                                        echo $user = \App\Models\UserChoice::where(['choice_id' => $choice->id])->count(); 
                                                    @endphp
												</td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <button type="button"  class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 choicemodalBtn" data-toggle="modal" data-target="#choiceModal" data-choice-name="{{ $choice->choice_name }}"  data-choice-id="{{ $choice->id }}">Edit</button>
                                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 deleteChoicemodalBtn" data-toggle="modal" data-target="#delchoiceModal" data-choice-id="{{ $choice->id }}">Delete </button>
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
    @stop
      @section('script')
     <script type="text/javascript">
        $(document).ready(function() {
           
            // Check if the DataTable is already initialized
            var tableId="choiceTable";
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