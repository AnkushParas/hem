@extends('admin.layouts.default') @section('content')
<div class="col-xl-12 col-xxl-12 text-right mb-3">
    <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addThemeCat">+ Add a New
    </button>
</div>
<div class="col-xl-12 col-xxl-12">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="themeTable" class="display min-w850">
                    <thead>
                        <tr>
                            <th>S.NO.</th>
                            <th width="30%">Title</th>
                            <!--<th width="30%">Free/Premium</th>-->
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0 ?>
                            @foreach($backgroundthemes as $themeCat)
                            <?php $i++ ?>
                                <tr>
                                    <td>{{$i}}</td>
                                    <td>{{$themeCat->background_theme_category_name}}</td>
                                    <!--<td>-->
                                    <!--    <div class="btn-group btn-group-toggle" data-toggle="buttons">-->
                                    <!--        <label class="btn btn-secondary" name="choseopt" id="choseopt">-->
                                    <!--          <input type="radio" name="option1" id="option1" checked> Free-->
                                    <!--        </label>-->
                                    <!--        <label class="btn btn-secondary btn-secondary-two active">-->
                                    <!--          <input type="radio" name="option2" id="option2"> Premium -->
                                    <!--        </label>-->
                                    <!--      </div>-->
                                    <!--</td>-->
                                    <td>
                                        <div class="d-flex align-items-center gap-4">
                                            <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editthememodalBtn" data-toggle="modal" data-target="#editThemeModal" data-theme-name="{{ $themeCat->background_theme_category_name }}" data-theme-id="{{ $themeCat->id }}">Edit</button>
                                            <a role="button" class="btn btn-rounded btn-danger btn-sm px-3 fs-14 mx-1 addthemeModal" data-toggle="modal" data-target="#addnewThemeModal" data-theme-id="{{ $themeCat->id }}">Add Theme</a>
                                            <a href="{{ url('admin/themeManagementdetail').'/'.$themeCat->id }}" class="btn btn-rounded btn-success btn-sm px-3 fs-14 mx-1">View detail</a>
                                            <a href="{{ url('admin/themeDelete').'/'.$themeCat->id }}" data-success="Theme deleted successfully" data-title="Alert" data-msg="Are you sure you want to delete this theme?" class="btn btn-rounded btn-danger btn-sm px-3 fs-14 mx-1 customModalBtn">Delete</a>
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
            var tableId="themeTable";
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