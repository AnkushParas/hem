@extends('admin.layouts.default') @section('content')
<!--<div class="col-xl-12 col-xxl-12 text-right mb-3">-->
<!--    <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#addLegalTermModal">+ Add a New-->
<!--    </button>-->
<!--</div>-->
<div class="col-xl-12 col-xxl-12">
    <div class="card">
        <div class="card-body">
            <form>
                <div class="table-responsive">
                    <table id="legalTermTable" class="display min-w850">
                        <thead>
                            <tr>
                                <th style="width:50%">Title</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pages as $page)
                            <tr>
                                <td>{{$page->slug}}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editLegalTermmodalBtn" data-toggle="modal" data-target="#editLegalTermModal" data-legal-term-name="{{ $page->slug }}" data-term-desc="{{ $page->description }}" data-legal-term-id="{{ $page->id }}">Edit</button>
                                        <!--<button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 dellegalTermmodalBtn" data-toggle="modal" data-target="#dellegalTermModal" data-legal-term-id="{{ $page->id }}">Delete</button>-->
                                        <a role="button" class="btn btn-rounded btn-success btn-sm px-3 fs-14 mx-1" href="{{ url('admin/legalTermdetail').'/'.$page->id }}">View Detail</a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>

<!--<div class="modal fade" id="addLegalTermModal">-->
<!--    <div class="modal-dialog" role="document">-->
<!--        <div class="modal-content">-->
<!--            <div class="modal-header">-->
<!--                <h5 class="modal-title">Add Legal Term</h5>-->
<!--                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>-->
<!--                </button>-->
<!--                <p class="replySuccess" style="color:green"></p>-->
<!--                <p class="replyError" style="color:red"></p>-->
<!--            </div>-->
<!--            <form id="addLegalTermForm" name="addLegalTermForm">-->
<!--                <div class="modal-body">-->
<!--                    <div class="card Shadow_01 border_01 cardPrimary table_card">-->
<!--                        <div class="card-body p-0">-->
<!--                            <div class="mb-3">-->
<!--                                <label for="" class="customInputLable">Add Title</label>-->
<!--                                <input type="text" name="addtermname" id="addtermname" class="form-control">-->
<!--                                <div id="Etermname" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>-->
<!--                            </div>-->
<!--                            <div class="mb-3">-->
<!--                                <label for="" class="customInputLable">Add Description</label>-->
<!--                                <textarea class="form-control" name="addDescription" id="addDescription" rows="3"></textarea>-->
<!--                                <div id="EaddDescription" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="modal-footer flex-column align-items-end">-->
<!--                    <div>-->
<!--                        <button type="button" class="btn btn-primary" id="addLegalTermBtn">Add</button>-->
<!--                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>-->
<!--                    </div>-->
<!--                    <div id="addLegalTermformResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>-->
<!--                </div>-->
<!--            </form>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<div class="modal fade show" id="editLegalTermModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Legal Term</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                </button>
                <p class="replySuccess" style="color:green"></p>
                <p class="replyError" style="color:red"></p>
            </div>
            <form name="editlegalTermForm" id='editlegalTermForm'>
                <div class="modal-body">
                    <div class="card Shadow_01 border_01 cardPrimary table_card">
                        <div class="card-body p-0">
                            <div class="mb-3">
                                <label for="" class="customInputLable">Edit Title</label>
                                <input type="text" name="editTermName" id="editTermName" class="form-control" value="">
                            </div>
                            <div class="mb-3">
                                <label for="" class="customInputLable">Edit Description</label>
                                <textarea class="form-control" name="editDescription" id="editDescription" rows="3"></textarea>
                            </div>
                            <input name='editLegalTermId' type="hidden" id="editLegalTermId" value="">
                        </div>
                    </div>
                </div>
                <div class="modal-footer flex-column align-items-end">
                    <div>
                        <button type="button" class="btn btn-primary" id="submiteditLegaltermBtn">Done</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    </div>
                    <div id="editLegalTermResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                </div>
            </form>
        </div>
    </div>
</div>

<!--<div class="modal fade" id="dellegalTermModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">-->
<!--    <div class="modal-dialog">-->
<!--        <div class="modal-content">-->
<!--            <div class="modal-header">-->
<!--                <h5 class="modal-title">Delete legal Term</h5>-->
<!--                <button type="button" class="close" data-dismiss="modal"><span>&times;</span>-->
<!--                </button>-->
<!--            </div>-->
<!--            <div class="modal-body">-->
<!--                <form name="" id="">-->
<!--                    <p class="head-title">Are you sure you want to delete this legal Term?</p>-->
<!--                    <input type="hidden" name="delLegalTermId" id="delLegalTermId" value="">-->
<!--                </form>-->
<!--            </div>-->
<!--            <div class="modal-footer flex-column align-items-end">-->
<!--                <div>-->
<!--                    <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>-->
<!--                    <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="delLegalTermBtn">Delete</button>-->
<!--                </div>-->
<!--                <div id="delLegalTermFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
@stop
@section('script')
     <script type="text/javascript">
        $(document).ready(function() {
           
            // Check if the DataTable is already initialized
            var tableId="legalTermTable";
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