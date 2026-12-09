@extends('admin.layouts.default')
    @section('content')
             <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addCategoryModal">+ Add a New
                        </button>
                    </div>
					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="categoryTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th width="30%">Title</th>
                                                <th width="35%">Icon</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             @foreach($categories as $category) 
                                            <tr>
                                                <td>{{ $category->category_name }}</td>
                                                <td>
													<div class="d-flex align-items-center">
                                                        @if($category->category_name != "")    
                                                            <img src="{{ $imagepath.$category->category_img }}" class="rounded-lg mr-2" width="60" alt="">
                                                        @else 
                                                            <img src="{{ URL('public/assets/images/catergory-icon1.svg') }}" class="rounded-lg mr-2" width="60" alt="">
                                                        @endif
                                                 </div>
												</td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editcatmodalBtn" data-toggle="modal" data-target="#editcatModal" data-cat-name="{{ $category->category_name }}"  data-cat-id="{{ $category->id }}">Edit</button>
                                                        @if($category->category_status == "active") 
                                                                <button type="button" class="btn btn-rounded btn-warning btn-sm px-4 fs-14 mx-1 suspendmodalcatBtn" data-toggle="modal" data-target="#suspendcategoryModal" data-suspendcatid="{{ $category->id }}" data-user-active="pending">Deactivate</button>
                                                            @else 
                                                                <button type="button" class="btn btn-rounded btn-success btn-sm px-4 fs-14 mx-1 suspendmodalcatBtn" data-toggle="modal" data-target="#suspendcategoryModal" data-suspendcatid="{{ $category->id }}" data-user-active="active">Active</button>
                                                               
                                                            @endif
                                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 delcatmodalBtn" data-toggle="modal" data-target="#delcatModal" data-cat-id="{{ $category->id }}">Delete</button>
                                                        <a href="{{ url('admin/categorydetail').'/'.$category->id }}" class="btn btn-rounded btn-success btn-sm px-3 fs-14 mx-1" >View detail</a>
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
					
					
					
					<div class="modal fade" id="suspendcategoryModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Active/Suspend category</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="suspendUserForm" id="suspendUserForm">
                        <p class="head-title">Are you sure you want to Active/Suspend this category?</p>
                        <input type="hidden" name="suspendCatId" id="suspendCatId" value="">
                        <input type="hidden" name="suspendCatStatus" id="suspendCatStatus" value="">
                    </form>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                    <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="submitsuspendCatBtn">Save</button>
                    </div>
                    <div id="suspendCatFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </div>
        </div>
    </div>

    @stop
       @section('script')
     <script type="text/javascript">
        $(document).ready(function() {
           
            // Check if the DataTable is already initialized
            var tableId="categoryTable";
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