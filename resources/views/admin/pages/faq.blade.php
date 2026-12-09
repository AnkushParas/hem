@extends('admin.layouts.default') @section('content')
<div class="col-xl-12 col-xxl-12 text-right mb-3">
    <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addFaqModal">+ Add a New
    </button>
</div>
<div class="col-xl-12 col-xxl-12">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="faqTable" class="display min-w850">
                    <thead>
                        <tr>
                            <th width="30%">Title</th>
                            <th width="35%">Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faqs as $faq)
                        <tr>
                            <td>{{ $faq->question }}</td>
                            <td>
                                <p class="pargh_block">{{ $faq->answer }} </p>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editFaqmodalBtn" data-toggle="modal" data-target="#editFaqModal" data-faq-title="{{ $faq->question }}" data-faq-desc="{{ $faq->answer }}" data-faq-id="{{ $faq->id }}">Edit</button>
                                    <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 delFaqmodalBtn" data-toggle="modal" data-target="#delFaqModal" data-faq-id="{{ $faq->id }}">Delete</button>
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



<div class="modal fade" id="addFaqModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add FAQ</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
                <p class="replySuccess" style="color:green"></p>
                <p class="replyError" style="color:red"></p>
            </div>

            <form id="addFaqForm" name="addFaqForm">
                <div class="modal-body">
                    <div class="card Shadow_01 border_01 cardPrimary table_card">
                        <div class="card-body p-0">
                            <div class="mb-3">
                                <label for="" class="customInputLable">Title</label>
                                <input type="text" name="addFaqtitle" id="addFaqtitle" class="form-control">
                                <div id="EFaqTitle" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable">Description</label>
                                <textarea class="form-control" name="addFaqDesc" id="addFaqDesc" rows="3"></textarea>
                                <div id="EFaqDesc" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-primary" id="addFaqBtn">Add</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="addFaqFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade show" id="editFaqModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit FAQ</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
                <p class="replySuccess" style="color:green"></p>
                <p class="replyError" style="color:red"></p>
            </div>
            <form name="editFaqForm" id='editFaqForm'>
                <div class="modal-body">
                    <div class="card Shadow_01 border_01 cardPrimary table_card">
                        <div class="card-body p-0">
                            <div class="mb-3">
                                <label for="" class="customInputLable">Edit Title</label>
                                <input type="text" name="editFaqTitle" id="editFaqTitle" class="form-control" value="">
                            </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable">Edit Description</label>
                                <textarea class="form-control" name="editFaqdesc" id="editFaqdesc" rows="3"></textarea>
                            </div>
                            <input name='editFaqId' type="hidden" id="editFaqId" value="">
                        </div>
                    </div>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="submiteditFaqBtn">Done</button>
                    </div>
                    <div id="editFaqFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>

                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="delFaqModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete FAQ</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form name="delcatForm" id="delcatForm">
                    <p class="head-title">Are you sure you want to delete this?</p>
                    <input type="hidden" name="delFaqId" id="delFaqId" value="">
                </form>
            </div>
           <div class="modal-footer flex-column align-items-end">
               <div>
                <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delFaqBtn">Delete</button>
                <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                </div>
                <div id="delFaqFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>

            </div>
        </div>
    </div>
</div>
@stop
 @section('script')
     <script type="text/javascript">
        $(document).ready(function() {
           
            // Check if the DataTable is already initialized
            var tableId="faqTable";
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