@extends('admin.layouts.default')
    @section('content')
    <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        <button type="button" class="btn btn-rounded btn-info btn-sm download position-relative" data-toggle="modal" data-target="#basicModal">+ Add Gift Code
                        </button>
                        <a href="{{url('admin/giftcodes-management')}}?csvdownload=1" class="btn btn-rounded btn-primary btn-sm px-4 fs-14 position-relative">
                            <svg height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg" id="fi_5859742">
                                <g id="Layer_24" data-name="Layer 24">
                                <path d="m23 11v7.2a2.91 2.91 0 0 1 -3 2.8h-16a2.91 2.91 0 0 1 -3-2.8v-7.2a1 1 0 0 1 2 0v7.2a.93.93 0 0 0 1 .8h16a.93.93 0 0 0 1-.8v-7.2a1 1 0 0 1 2 0zm-13.41-3.17 1.41-1.42v8.59a1 1 0 0 0 2 0v-8.59l1.41 1.42a1 1 0 0 0 1.42 0 1 1 0 0 0 .29-.71 1 1 0 0 0 -.29-.71l-3.12-3.12a1 1 0 0 0 -.64-.29h-.19a1 1 0 0 0 -.54.24h-.05l-3.12 3.17a1 1 0 1 0 1.42 1.42z" fill="#fff">
                                </path></g></svg> Export
                        </a>
                    </div>

    <div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="giftcodeTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th>S.No.</th>
                                                <th>Gift Code</th>
                                                <th>Validity</th>
                                                <th>Status</th>
                                                <th>Created At</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($codes as $key => $code)
                                            <tr>
                                                <td>{{$key+1}}</td>
                                                <td>{{$code->code}}</td>
                                                <td>{{$code->type}}</td>
                                                <td>{{($code->is_used==1)?"Redeemed":"Available"}}</td>		
                                                <td>{{$code->created_at}}</td>	
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <button type="button" class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 editGiftCodeBtn" data-toggle="modal" data-target="#editGiftCodeModal"   data-code="{{ $code->code }}" data-type="{{$code->type}}" data-id="{{ $code->id }}">Edit</button>
                                                        <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 deleteGiftCodeBtn" data-toggle="modal" data-target="#deleteGiftCodeModal" data-id="{{ $code->id }}">Delete </button>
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

                    <div class="modal fade" id="deleteGiftCodeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Delete Gift Code</h5>
                                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                    </button>
                                </div>
                                <form  id="deleteGiftCodeForm">
                                <div class="modal-body">
                                        <p class="head-title">Are you sure you want to delete this gift code?</p>
                                        <input type="hidden" name="id" id="deleteGiftCode" value="">
                                </div>
                         
                                <div class="modal-footer flex-column align-items-end">
                                    <div>
                                    <button type="button" class="btn btn-40 btnGray px-4 fw-500 Shadow-none del-theme-btn" id="deleteGiftCodeFormBtn">Delete</button>
                                    <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                                    </div>
                                    <div id="deleteGiftCodeFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>

         <div class="modal fade" id="basicModal">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Gift Codes</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                        </button>
                            <p class="replySuccess" style="color:green"></p>
                          <p class="replyError" style="color:red"></p>
                    </div>
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <form id='addGiftCodeForm' >
                            @csrf   
                            <div class="card-body p-0">  
                                <div class="mb-3">
                                    <label class="customInputLable">Select Gift Code validity</label>
                                    <select name="type" class="form-select form-control">
                                        <option value="7days">7 days</option>
                                        <option value="30days">30 days</option>
                                        <option value="12months">12 Months</option>
                                      </select>
                                </div>   
                                <div class="mb-3">
                                    <label class="customInputLable">Select Quantity</label>
                                    <input type="number" value="1" name="quantity" max="400" min="1"  class="form-control">
                                </div>
                            </div>
                          </div>
                    </div>
                   
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                        <button type="button" id="submitGiftCodeBtn" class="btn btn-primary">Add</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    
                        </div>
                        <div id="addGiftCodeFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="modal fade" id="editGiftCodeModal">
            <div class="modal-dialog" role="document">
            <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Gift Code</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                        </button>
                          
                    </div>
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <form id='editGiftCodeForm' >
                            @csrf   
                            <div class="card-body p-0">  
                            <input type="hidden" id="editId"  name="id"  >
                                <div class="mb-3">
                                    <label class="customInputLable">Select Gift Code validity</label>
                                    <select id="editValidity" name="type" class="form-select form-control">
                                        <option value="7days">7 days</option>
                                        <option value="30days">30 days</option>
                                        <option value="12months">12 Months</option>
                                      </select>
                                </div>   
                                <!-- <div class="mb-3">
                                    <label class="customInputLable">Code</label>
                                    <input type="text" id="editCode"  name="code"  class="form-control">
                                </div> -->
                            </div>
                          </div>
                    </div>
                   
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                        <button type="button" id="submitEditGiftCodeBtn" class="btn btn-primary">Submit</button>
                        <button type="button" class="btn btn-danger light" data-dismiss="modal">Close</button>
                    
                        </div>
                        <div id="editGiftCodeFormResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
					
    @stop
     @section('script')

    
     <script type="text/javascript">

        $(document).ready(function() {
            $('#giftcodeTable').DataTable().destroy();
            $('#giftcodeTable').DataTable({
                
            });
        });

        $("#submitGiftCodeBtn").click(function() { 
             
            $.ajaxSetup({
                   headers: {
                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                   }
                 });
                 var formData = new FormData($("#addGiftCodeForm")[0]); 
                 $.ajax({ 
                     url: 'addGiftCodes', 
                     type: 'POST', 
                     data: formData, 
                     async: false, 
                     cache: false, 
                     contentType: false, 
                     processData: false, 
                     success: function(data) {
                         //var response = JSON.parse(data);
                         const obj = JSON.stringify(data)
                         var response = JSON.parse(obj);
                     
                         if(response.success==true) {
                             $("#addGiftCodeFormResponse .alert-link").html(response.message);
                             $('#addGiftCodeFormResponse').show();
                             setTimeout(function() {
                                 $('#addGiftCodeFormResponse').fadeOut('slow');
                                 window.location.href= "";
                             }, 1000); 
                                         
                         } else {
                             $("#addGiftCodeFormResponse .alert-link").html(response.message);  
                             $('#addGiftCodeFormResponse').show();
                             setTimeout(function() {
                                 $('#addGiftCodeFormResponse').fadeOut('slow');
                             }, 2500); 
                         } 
                     }
                 });
           
                 
         });
         $("#submitEditGiftCodeBtn").click(function() { 
             
             $.ajaxSetup({
                    headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                  });
                  var formData = new FormData($("#editGiftCodeForm")[0]); 
                  $.ajax({ 
                      url: 'editGiftCode', 
                      type: 'POST', 
                      data: formData, 
                      async: false, 
                      cache: false, 
                      contentType: false, 
                      processData: false, 
                      success: function(data) {
                          //var response = JSON.parse(data);
                          const obj = JSON.stringify(data)
                          var response = JSON.parse(obj);
                      
                          if(response.success==true) {
                              $("#editGiftCodeFormResponse .alert-link").html(response.message);
                              $('#editGiftCodeFormResponse').show();
                              setTimeout(function() {
                                  $('#editGiftCodeFormResponse').fadeOut('slow');
                                  window.location.href= "";
                              }, 1000); 
                                          
                          } else {
                              $("#editGiftCodeFormResponse .alert-link").html(response.message);  
                              $('#editGiftCodeFormResponse').show();
                              setTimeout(function() {
                                  $('#editGiftCodeFormResponse').fadeOut('slow');
                              }, 2500); 
                          } 
                      }
                  });
            
                  
          });
         $(".editGiftCodeBtn").click(function() {
            // code = $(this).data('code');
            type = $(this).data('type');
            id = $(this).data('id');
            // $("#editCode").val(code);
            $("#editId").val(id);
            $('#editValidity').val(type);
            $('#editValidity').trigger('change');
            
        });

         $("#deleteGiftCodeFormBtn").click(function() { 
             
             $.ajaxSetup({
                    headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                  });
                  var formData = new FormData($("#deleteGiftCodeForm")[0]); 
                  $.ajax({ 
                      url: 'deleteGiftCodes', 
                      type: 'POST', 
                      data: formData, 
                      async: false, 
                      cache: false, 
                      contentType: false, 
                      processData: false, 
                      success: function(data) {
                          //var response = JSON.parse(data);
                          const obj = JSON.stringify(data)
                          var response = JSON.parse(obj);
                      
                          if(response.success==true) {
                              $("#deleteGiftCodeFormResponse .alert-link").html(response.message);
                              $('#deleteGiftCodeFormResponse').show();
                              setTimeout(function() {
                                  $('#deleteGiftCodeFormResponse').fadeOut('slow');
                                  window.location.href= "";
                              }, 1000); 
                                          
                          } else {
                              $("#deleteGiftCodeFormResponse .alert-link").html(response.message);  
                              $('#deleteGiftCodeFormResponse').show();
                              setTimeout(function() {
                                  $('#deleteGiftCodeFormResponse').fadeOut('slow');
                              }, 2500); 
                          } 
                      }
                  });
            
                  
          });

         $(document).on("click", ".deleteGiftCodeBtn", function() {
            id = $(this).data('id');
            $("#deleteGiftCode").val(id);
        });
    </script>
    
     @endsection