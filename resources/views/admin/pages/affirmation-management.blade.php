@extends('admin.layouts.default')
    @section('content')
  <div class="col-xl-12 col-xxl-12 text-right mb-3">

        <form name="uploadcsvForm" id="uploadcsvForm">
            <a href="{{ url('/public/dwld_aff_sheet.csv') }}" class="download-format">Download CSV</a>
        	<label for="imageUpload" class="btn upload-sv">
        	   <span>Upload CSV</span>
        	    <input type="file" name="imageUpload" id="imageUpload" class="form-control btn btn-info px-0 mx-1" accept="text/csv">
        	</label>
        	<button type="button" class="btn btn-info border-0" id="csvuploadBtn">SUBMIT</button> 
        	<div id="uploadcsvFormResponse" class="alert alert-success form-msg" role="alert">
        	    <span class="alert-link"></span>
        	</div>
        </form>
    </div>
					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="trackTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th>Aff ID</th>
                                                <th>Category</th>
                                                <th>Sub Category</th>
                                                <th>Track Group</th>
                                                <th>Affirmation<span class="fs-12">(Text German)</span></th>
                                                <th>Affirmation<span class="fs-12">(Text English)</span></th>
                                                <th>Audio Speaker 1</th>
                                                <th>Audio Speaker 2</th>
                                                <th>Audio Speaker 3</th>
                                                <th>Audio Speaker 4</th>
                                                <th>Audio Speaker 5</th>
                                                <th>Audio Speaker 6</th>
                                                <th>Audio Speaker 7</th>
                                                <th>Audio Speaker 8</th>
                                                <th>Audio Speaker 9</th>
                                                <th>Audio Speaker 10</th>
                                                <th>Subliminal Audio</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($affirmations as $affirmation)
                                            <tr>
                                                <td>{{$affirmation['affirmation_id']}}</td>
                                                <td>
                                                    @php
                                                    $category = array();
                                                     foreach($affirmation['category'] as $cat) {
                                                        $category[] = $cat['category_name'];
                                                    }
                                                    echo implode(', ',$category);
                                                    @endphp
                                                </td>
                                                <td>
                                                    @php
                                                    $subcategory = array();
                                                     foreach($affirmation['sub_category'] as $subcat) {
                                                        $subcategory[] = $subcat['sub_category_name'];
                                                    }
                                                    echo implode(', ',$subcategory);
                                                    @endphp
                                                </td>
                                                <td> 
                                                    @php
                                                    $tracktitle = array();
                                                     foreach($affirmation['tracks'] as $track) {
                                                        $tracktitle[] = $track['track_title'];
                                                    }
                                                    echo implode(', ',$tracktitle);
                                                    @endphp
                                                </td>
                                                <td>{{$affirmation['affirmation_text_german']}}</td>
                                                <td>{{$affirmation['affirmation_text_english']}}</td>
                                                   
                                                    
                                @php
                                    $fileCount = count($affirmation['files']);
                                    $totalTds = 10;
                                
                                    for ($i = 0; $i < $totalTds; $i++) {
                                        if ($i < $fileCount) {
                                            $file = $affirmation['files'][$i];
                                            echo "<td>" . $file['aff_english'] . $file['aff_german'] . "</td>";
                                        } else {
                                            echo "<td></td>";
                                        }
                                    }
                                @endphp
                                
                                             <td>@if(isset($affirmation['subliminalfiles'])) {{ $affirmation['subliminalfiles']['aff_english'].$affirmation['subliminalfiles']['aff_german']}} @endif </td>
                                             <td>
                                                  <div class="d-flex align-items-center gap-3">
                                                  @if($affirmation['status'] == "active") 
                                                  <a href="{{ url('admin/affirmationstatus').'/'.$affirmation['id'].'/'.'inactive' }}" data-success="affirmation deactivated successfully" data-title="Deactivate affirmation" data-msg="Are you sure you want to deactivate this affirmation?"  class="btn btn-rounded btn-warning btn-sm px-4 fs-14 mx-1 customModalBtn">Deactivate</a>
                                                @else 
                                                  <a href="{{ url('admin/affirmationstatus').'/'.$affirmation['id'].'/'.'active' }}" data-success="affirmation active successfully" data-title="Active affirmation" data-msg="Are you sure you want to active this affirmation?"  class="btn btn-rounded btn-success btn-sm px-4 fs-14 mx-1 customModalBtn">Active</a>
                                                 @endif
                                               </div>
                                              </td>
                                            </tr>
                                             @endforeach
                                        </tbody>
                                    </table>

                                </div>
                                <div>
                                        {{ $affirmations->links('vendor.pagination.bootstrap-4') }}
                                    </div>
                            </div>
                        </div>
					</div>
					
    @stop
     @section('script')

    
     <script type="text/javascript">

        $(document).ready(function() {
            $('#trackTable').DataTable().destroy();
            $('#trackTable').DataTable({
                "paging": false,        // Disable pagination
                "ordering": false,      // Disable ordering
                "info": false,          // Disable info text (showing entries text)
                "searching": false       // Enable search
            });
        });


        // $(document).ready(function() {
        //     $('#trackTable').DataTable().destroy();
        //     // Check if the DataTable is already initialized
        //         var savedPageLength = localStorage.getItem('pageLength') ? parseInt(localStorage.getItem('pageLength')) : 10;
  
        //         var table = $('#trackTable').DataTable({
        //             "ordering": true,
        //             "pageLength": savedPageLength,
        //             columnDefs: [{
        //               orderable: false,
        //               targets: "no-sort"
        //             }]
        //             });

        //         $('#trackTable_length select').on('change', function() {

        //             var pageLength = $(this).val();
        //             localStorage.setItem('pageLength', pageLength);
        //         });
        // });
    </script>
    
     @endsection