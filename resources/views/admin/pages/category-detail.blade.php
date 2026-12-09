@extends('admin.layouts.default')
@section('content')
    
    
                    <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addSubCategoryModal">+ Add Sub Category
                        </button>
                    </div>
                    <div class="col-xl-4 col-xxl-4 mx-auto">
                        <div class="card justify-content-center align-items-center">
                            <div class="card-body text-center">
                                    <div class="catergory_img pb-5">
                                        <img src="{{ $categoryimagepath.$category->category_img }}" alt="img" width="60px">
                                    </div>
                                    <h4 class="pt-3 font-weight-bold pb-2">{{ $category->category_name }}</h4>
                            </div>
                        </div>
                        </div>
					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="categoryDetailTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th width="30%">Title</th>
                                                <th width="35%">Image</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                             @foreach($subcategories as $sub_cat) 
                                            <tr>
                                                <td>{{$sub_cat->sub_category_name}}</td>
                                                <td>
													<div class="d-flex align-items-center">
                                                        <img src="{{ $scategoryimagepath.$sub_cat->sub_category_img }}" class="rounded-lg mr-2" width="60" alt="">
                                                 </div>
												</td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editsubcatmodalBtn" data-toggle="modal" data-target="#editsubcatModal" data-sub-cat-name="{{ $sub_cat->sub_category_name  }}"  data-sub-cat-id="{{ $sub_cat->id }}">Edit</a>
                                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 delSubcatmodalBtn" data-toggle="modal" data-target="#delSubcatModal" data-sub-cat-id ="{{ $sub_cat->id }}">Delete</button>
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
					
					
					
			<div class="modal fade" id="addSubCategoryModal">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add SubCategory</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                        </button>
                            <p class="replySuccess" style="color:green"></p>
                          <p class="replyError" style="color:red"></p>
                    </div>
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <form id="addSubCategoryForm" name="addSubCategoryForm">
                                <div class="card-body p-0">  
                                    <div class="mb-3">
                                        <label for="" class="customInputLable">Title</label>
                                        <input type="text" name="addsubcatname" id="addsubcatname" class="form-control">
                                        <div id="Esubcatname" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                    </div>                    
                                    <div class="mb-3">
                                          <label for="" class="customInputLable">Upload Image</label>
                                          <input class="form-control" name='addsubcatimg' type="file" id="addsubcatimg" accept="image/*">
                                          <div id="Esubaddcatimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                    </div>
                                    <input type="hidden" name="subcategoryID" value="{{ $category->id }}">
                                </div>
                            </form>    
                          </div>
                    </div>
                    <div class="modal-footer  flex-column align-items-end">
                        <div>
                        <button type="button" class="btn btn-primary" id="addSubcatBtn">Add</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="addSubCategoryFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="modal fade show" id="editsubcatModal">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit SubCategory</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                        </button>
                            <p class="replySuccess" style="color:green"></p>
                          <p class="replyError" style="color:red"></p>
                    </div>
               <form name="editsubcatForm" id='editsubcatForm'>
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                                <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Title</label>
                                    <input type="text" name="editsubcatname" id="editsubcatname" class="form-control" value="">
                                </div>  
                                <div class="mb-3">
                                      <label for="" class="customInputLable">Edit Image</label>
                                      <input class="form-control" name='editSubcatimg' type="file" id="editSubcatimg" accept="image/*">
                                </div>
                                <input name='editsubcatId' type="hidden" id="editsubcatId" value="">
                            </div>
                          </div>
                    </div>
                    <div class="modal-footer  flex-column align-items-end">
                        <div>
                        <button type="button" class="btn btn-primary" id="submiteditsubcatBtn">Done</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="editsubcatFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
        
        
         <div class="modal fade" id="delSubcatModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Delete SubCategory</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                </button>
                      </div>
                    <div class="modal-body">
                      <form name="delSubcatForm" id="delSubcatForm">
                        <p class="head-title">Are you sure you want to delete this subcategory?</p>
                        <input type="hidden" name="delSubcatId" id="delSubcatId" value="">
                      </form>
                    </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delSubcatBtn">Delete</button>
                          <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                          <div id="delcatsubFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                      </div>
            </div>
          </div>
        </div>
			
@stop
   @section('script')
     <script type="text/javascript">
        $(document).ready(function() {
           
            // Check if the DataTable is already initialized
            var tableId="categoryDetailTable";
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