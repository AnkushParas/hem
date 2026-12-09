<!DOCTYPE html>
<html lang="en">

<head>
    @include('admin.includes.head')
</head>

<body>
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        @include('admin.includes.header')

        <!--<script src="{{ URL('public/assets/js/jquery-3.6.1.min.js') }}"></script>-->
        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="deznav">
            <div class="deznav-scroll">
                @include('admin.includes.sidebar')
            </div>
        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
                <div class="row">
                    @yield('content')
                </div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
        @include('admin.includes.footer')
        <!--**********************************
           Support ticket button start
        ***********************************-->

        <!--**********************************
           Support ticket button end
        ***********************************-->


    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->

    <script src="{{ URL('public/assets/js/global.min.js') }}"></script>
    <script src="{{ URL('public/assets/js/custom.min.js') }}"></script>
    <script src="{{ URL('public/assets/js/deznav-init.js') }}"></script>
    <!-- Chart piety plugin files -->
    <script src="{{ URL('public/assets/js/jquery.peity.min.js') }}"></script>
    <!-- Apex Chart -->
    <script src="{{ URL('public/assets/js/Chart.bundle.min.js') }}"></script>
    <script src="{{ URL('public/assets/js/apexchart.js') }}"></script>
    <!-- Datatable -->
    <script src="{{ URL('public/assets/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL('public/assets/js/datatables.init.js') }}"></script>
    <script src="{{ URL('public/assets/js/tab-content.js') }}"></script>
    <!-- Dashboard 1 -->
    <script src="{{ URL('public/assets/js/dashboard/dashboard-1.js') }}"></script>
    <script src="{{ URL('public/assets/js/adminscript.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    
    <div class="modal fade" id="addchoiceModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Choice</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>

                <form id="addChoiceForm" name="addChoiceForm">
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Title</label>
                                    <input type="text" name="addchoicename" id="addchoicename" class="form-control">
                                    <div id="Echoicename" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Image</label>
                                    <input class="form-control" name='addchoiceimg' type="file" id="addchoiceimg" accept="image/*">
                                    <div id="Eaddchoiceimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                            <button type="button" class="btn btn-primary" id="addchoiceBtn">Add</button>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="addChoiceFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade show" id="choiceModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Choice</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <form name="editchoiceForm" id='editchoiceForm'>
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Title</label>
                                    <input type="text" name="editchoicename" id="editchoicename" class="form-control" value="">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Image</label>
                                    <input class="form-control" name='editchoiceimg' type="file" id="editchoiceimg" accept="image/*">
                                </div>
                                <input name='editchoiceId' type="hidden" id="editchoiceId" value="">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                            <button type="button" class="btn btn-primary" id="submiteditchoiceBtn">Done</button>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                            
                        </div>
                        <div id="editchoiceFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="delchoiceModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Choice</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="delchoiceForm" id="delchoiceForm">
                        <p class="head-title">Are you sure you want to delete this choice?</p>
                        <input type="hidden" name="delchoiceId" id="delchoiceId" value="">
                    </form>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delchoiceBtn">Delete</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="delchoiceFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="suspenduserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Active/Suspend User</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="suspendUserForm" id="suspendUserForm">
                        <p class="head-title">Are you sure you want to Active/Suspend this user?</p>
                        <input type="hidden" name="suspendUserId" id="suspendUserId" value="">
                        <input type="hidden" name="suspendUserStatus" id="suspendUserStatus" value="">
                    </form>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="submitsuspendUserBtn">Save</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="suspendUserFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addCategoryModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Category</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <div class="modal-body">
                    <div class="card Shadow_01 border_01 cardPrimary table_card">
                        <form id="addCategoryForm" name="addCategoryForm">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Title</label>
                                    <input type="text" name="addcatname" id="addcatname" class="form-control">
                                    <div id="Ecatname" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Image</label>
                                    <input class="form-control" name='addcatimg' type="file" id="addcatimg" accept="image/*">
                                    <div id="Eaddcatimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-primary" id="addcatBtn">Add</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="addCategoryFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </div>
        </div>
    </div>

  <div class="modal fade show" id="editcatModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <form name="editcatForm" id='editcatForm'>
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Title</label>
                                    <input type="text" name="editcatname" id="editcatname" class="form-control" value="">
                                </div>
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Image</label>
                                    <input class="form-control" name='editcatimg' type="file" id="editcatimg" accept="image/*">
                                </div>
                                <!--<div class="mb-3">-->
                                <!--    <select class="form-select form-control" id="catstatus" name="catstatus" aria-label="Default select example">-->
                                <!--        <option value="active" selected>Active</option>-->
                                <!--        <option value="pending">Pending</option>-->
                                <!--    </select>-->
                                <!--</div>-->
                                <input name='editcatId' type="hidden" id="editcatId" value="">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                            <button type="button" class="btn btn-primary" id="submiteditcatBtn">Done</button>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                            
                        </div>
                        <div id="editcatFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>

                    </div>
                </form>
            </div>
        </div>
    </div>
    
      <div class="modal fade" id="delcatModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Category</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="delcatForm" id="delcatForm">
                        <p class="head-title">Are you sure you want to delete this category?</p>
                        <input type="hidden" name="delcatId" id="delcatId" value="">
                    </form>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delcatBtn">Delete</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="delcatFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deluserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete User</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="deluserForm" id="deluserForm">
                        <p class="head-title">Are you sure you want to delete this user?</p>
                        <input type="hidden" name="deluserId" id="deluserId" value="">
                    </form>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="deluserBtn">Delete</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="deluserFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addThemeCat">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Theme</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <form id="addthemeForm" name="addthemeForm">
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Title</label>
                                    <input type="text" name="addthemename" id="addthemename" class="form-control">
                                    <div id="Ethemename" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                            <button type="button" class="btn btn-primary" id="addThemeBtn">Add</button>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="addThemeFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade show" id="editThemeModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Theme</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <form name="editThemeForm" id='editThemeForm'>
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Title</label>
                                    <input type="text" name="editthemename" id="editthemename" class="form-control" value="">
                                </div>
                                <input name='editthemeId' type="hidden" id="editthemeId" value="">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                            <button type="button" class="btn btn-primary" id="submiteditthemeBtn">Done</button>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                            
                        </div>
                        <div id="editthemeFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addnewThemeModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Theme</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <form id="addnThemeForm" name="addnThemeForm">
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Upload Image</label>
                                    <input class="form-control" name='addnewThemeimg' type="file" id="addnewThemeimg" accept="image/*">
                                    <div id="Eaddnthemeimg" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                <input name='newthemeCat' type="hidden" id="newthemeCat" value="">
                                <label for="" class="customInputLable">Subscription Plan</label>
                                <select class="form-control" name='choseOpt' id='choseOpt'>
                                    <option name='option1' id="option1" value="free">Free</option>
                                    <option name='option2' id="option2" value="premium">Premium</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                            <button type="button" class="btn btn-primary" id="addnewThemeBtn">Add</button>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="addnThemeFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="addMusicCat">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Music</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <form id="addMusicForm" name="addMusicForm">
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Music Name</label>
                                    <input type="text" name="addMusicname" id="addMusicname" class="form-control">
                                    <div id="Emusicname" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                            <button type="button" class="btn btn-primary" id="addMusicBtn">Add</button>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="addMusicFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade show" id="editMusicModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Music</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                    <p class="replySuccess" style="color:green"></p>
                    <p class="replyError" style="color:red"></p>
                </div>
                <form name="editMusicForm" id='editMusicForm'>
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <div class="card-body p-0">
                                <div class="mb-3">
                                    <label for="" class="customInputLable">Edit Music Name</label>
                                    <input type="text" name="editmusicname" id="editmusicname" class="form-control" value="">
                                </div>
                                <input name='editmusicId' type="hidden" id="editmusicId" value="">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                            <button type="button" class="btn btn-primary" id="submiteditmusicBtn">Done</button>
                            <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        </div>
                        <div id="editmusicFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="delmusicModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Music</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="delMusicForm" id="delMusicForm">
                        <p class="head-title">Are you sure you want to delete this music?</p>
                        <input type="hidden" name="delMusicId" id="delMusicId" value="">
                    </form>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delmusicBtn">Delete</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="delMusicFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="subscriptionUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Subscription Status</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="head-title" id="subscriptionUser"></p>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--delete theme image modal-->
    <div class="modal fade" id="delthemeImgModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Theme Image</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="head-title" id="delthemeImgId"></p>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <a href="" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delthemeImgBtn">Delete</a>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="delthemeImgresponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="remtrackPlaylistModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Remove Track</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="remPlaylistForm" id="remPlaylistForm">
                        <p class="head-title">Are you sure you want to remove this track?</p>
                        <input type="hidden" name="remtrackId" id="remtrackId" value="">
                    </form>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="remtrackBtn">Remove</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="removePlayTrackFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="activetrackModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Active/Deactive Track</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form name="activeTrackForm" id="activeTrackForm">
                        <p class="head-title">Are you sure you want to activate/Deactive this track?</p>
                        <input type="hidden" name="acttrackId" id="acttrackId" value="">
                    </form>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="acttrackBtn">Activate/Deactive</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="activeTrackFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </div>
        </div>
    </div>

<!--<div class="modal fade" id="customModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">-->
<!--    <div class="modal-dialog modal-dialog-centered">-->
<!--        <div class="modal-content py-5">-->
<!--            <div class="modal-body text-center pt-0">-->
                <!--<img src="{{ asset('public/assets/images/tick.png') }}" alt="" class="img-fluid mb-3">-->
<!--                <h5 class="fw-600 text_dark mb-3" id="customMsg"></h5>-->
<!--            </div>-->
<!--            <div class="d-flex align-items-center justify-content-center">-->
<!--                <button type="button" class="btn btn-danger mx-3" data-dismiss="modal">No</button>-->
<!--                <a href="#">-->
<!--                    <button type="button" class="btn btn-info ">Yes</button>-->
<!--                </a>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
 <div class="modal fade" id="customModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="customTitle"></h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                     <p class="head-title" id="customMsg"></p>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                       
                          <a class="customModelActionBtn" data-success="Successfull" href="#">
                           <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" >Yes</button>
                        </a>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="customResponse" class="alert alert-success form-msg mt-3" role="alert"><span class="alert-link"></span></div>
                </div>
            </div>
        </div>
    </div>
    <script> 
  $(document).on("click", ".editMusicCatModalBtn", function() {
    	
        musicAudioID = $(this).data('music-audio-id');
        backgroundTitle = $(this).data('background-title');
        backgroundDesc = $(this).data('background-desc');
        backgroundType = $(this).data('background-type');
        
       
        $("#editmusiccatname").val(backgroundTitle);
        $("#editdesc").val(backgroundDesc);
        $('#editChoseOpt').val(backgroundType);
        $('#backgroundAudioID').val(musicAudioID);
        // $('#editTrackCatid').trigger('change');
        //  setTimeout(function() {
        //      $('#editTrackSubCatid').val(trackSubCatID);
        //     }, 500);
    });  
    $("#EditMusiccatBtn").click(function() {
        var valid;
        valid = true; 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#editMusicCatForm")[0]);
            
            $.ajax({ 
                url: '../editMusic', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#editMusicCatformResponse .alert-link").html(response.message);
                        $('#editMusicCatformResponse').show();
                        setTimeout(function() {
                            $('#editMusicCatformResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#editMusicCatformResponse .alert-link").html(response.message);  
                        $('#editMusicCatformResponse').show();
                        setTimeout(function() {
                            $('#editMusicCatformResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    </script>

    <script>

        function updateStatus(id, selectedId) {
            var _token = $('meta[name="csrf-token"]').attr('content');
            var user_status = document.getElementById('user_status').options[selectedId].value;
            var qs = {
                id: id,
                status: user_status,
                _token: _token
            };
            $.ajax({
                url: "userstatusUpdate",
                method: "POST",
                data: qs,
                success: function(result) {
                    if (result) {
                        $('#subscriptionUserModal').modal('show');
                        $("#subscriptionUser").text(result.message);
                        $('.user_select'+id+' option[value="premium_option"]').remove();
                    } else {
                        alert("Please Try Again!");
                    }
                },
                error: function(request, status, error) {
                    console.log('Error is' + request.responseText);
                }
            });
        }
        
        //delete theme image
        $('.deleteThemeImg').click(function(){
            var url = $(this).data('url');
            $('#delthemeImgModal').modal('show');
            $("#delthemeImgId").text("Are you sure you want to delete this image?");
            $('#delthemeImgModal').find('a').attr('href', url);
        });

        $(document).on('click', '.addthemeModal', function() {
        themeID = $(this).data('theme-id');
       
        $("#newthemeCat").val(themeID);
    });
    </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.4/js/select2.min.js"></script>

        <script>
    		$(".js-select2").select2({
    			closeOnSelect : false,
    			placeholder : "Name Track",
    			// allowHtml: true,
    			allowClear: true,
    			tags: true // создает новые опции на лету
    		});
        </script>
        @yield('script')
</body>

</html>