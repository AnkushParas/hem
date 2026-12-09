@extends('admin.layouts.default')
    @section('content')
 <div class="col-xl-12 col-xxl-12 text-right mb-3">
                        <a class="btn btn-rounded btn-info btn-sm download position-relative" href="exportCsv">Download CSV
                            
                        </a>
                    </div>
					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                <form method="GET" action="{{ route('userManagement') }}" class="mb-3">
                                    <div class="input-group flex items-center gap-4 me-auto" style="margin-left:auto">
                                        
                                        <!-- Verification Select -->
                                        <select name="verification_status" class="form-control">
                                            <option value="">All (Verification)</option>
                                            <option value="2" {{ request('verification_status')=='2' ? 'selected' : '' }}>Not Verified</option>
                                            <option value="1" {{ request('verification_status')=='1' ? 'selected' : '' }}>Verified</option>
                                        </select>

                                        <!-- Activation Select -->
                                        <select name="activation_status" class="form-control">
                                            <option value="">All (Activation)</option>
                                            <option value="pending" {{ request('activation_status')=='pending' ? 'selected' : '' }}>Not Activated</option>
                                            <option value="active" {{ request('activation_status')=='active' ? 'selected' : '' }}>Activated</option>
                                        </select>

                                        <input type="text" name="search" autocomplete="off" id="searchInput" class="form-control" placeholder="Search by Name or Email" value="{{ request()->search }}">
                                        <button type="submit" class="btn btn-primary">Search</button>
                                        <button type="button" class="btn btn-secondary" id="clearSearch">Clear</button>
                                    </div>
                                </form>
                                
                                    <table id="userTable" class="display min-w850">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>E-mail Address</th>
                                                <th>Account Created</th>
                                                <th>Time Left</th>
                                                <th>Subscription Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($users as $user) 
                                                <tr>
                                                    <td>
                                                     	<div class="d-flex align-items-center">
    													    @if($user->user_img != "")    
                                                                <img src="{{ $imagepath.$user->user_img }}" width="60" alt="" class="rounded-lg mr-2">
                                                            @else 
                                                                <img class="rounded-lg mr-2" src="{{ URL('public/assets/images/8.jpg') }}" width="60" alt="">
                                                            @endif
                                                             <span class="w-space-no">{{ $user->first_name." ".$user->last_name }}</span>
                                                        </div>
    												</td>
    												<td>{{ $user->email }}</td>
                                                    <td>{{ $user->created_at }}</td>
                                                    <td>@if($user->is_subscription == '') {{ floor($user->play_time / 60) }} min @else --  @endif</td>
                                                    <td>
                                                     
                                                         <select class="form-select form-select-block user_select{{$user['id']}}" id="user_status" onchange="updateStatus({{$user['id']}},this.selectedIndex)" name="user_status">
                                                             <option value="" @if($user['is_subscription']=='') selected @endif>Free Trial</option>
                                                             @if($user['is_subscription']=='7days' && $user['subscription_status']=='trial') <option value="premium_option" selected>Premium Code</option> @endif
                                                             @if($user['subscription_status']=='gift code') <option value="premium_option" selected>Gift Code</option> @endif
                                                             
                                                             <option value="monthly" @if($user['is_subscription']=='monthly' && ($user['subscription_status']=='subscription' || $user['subscription_status']=='subscription trial' || $user['subscription_status']=='trial' ) ) selected @endif>Monthly</option>
                                                             <option value="yearly" @if($user['is_subscription']=='yearly' && ($user['subscription_status']=='subscription' || $user['subscription_status']=='subscription trial'  || $user['subscription_status']=='trial'  ) ) selected @endif>Yearly</option>
                                                             <option value="lifetime" @if($user['is_subscription']=='lifetime' && ($user['subscription_status']=='subscription' || $user['subscription_status']=='subscription trial'  || $user['subscription_status']=='trial'  ) ) selected @endif>Lifetime</option>
                                                             <!-- @if($user['is_subscription']=='lifetime' && ($user['subscription_status']=='subscription' || $user['subscription_status']=='subscription trial'))
                                                              <option value="lifetime" @if($user['is_subscription']=='lifetime' && ($user['subscription_status']=='subscription' || $user['subscription_status']=='subscription trial'   ) ) selected @endif>Lifetime</option>
                                                             @endif -->
                                                            
                                                         </select>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-3">
                                                            <a role="button" class="btn btn-rounded btn-success btn-sm px-3 fs-14 mx-1" href="{{ URL('admin/userdetail/'.$user->id) }}">View Detail</a>
                                                            <a type="button"  class="btn btn-rounded btn-primary btn-sm px-3 fs-14 mx-1 userModalBtn"  data-email="{{ $user->email }}" data-min="{{ $user->min_age }}" data-gender="{{ $user->gender }}" data-max="{{ $user->max_age }}"  data-id="{{ $user->id }}">Edit</a>
                                
                                                            @if($user->is_email_verify == 1) 
                                                                <button type="button" class="btn btn-rounded btn-success btn-sm px-4 fs-14 mx-1 " >Verified</button>
                                                            @else 
                                                            <a href="{{ url('admin/userVerify').'/'.$user->id.'/'.'verify' }}" data-success="User verifyed successfully" data-title="Alert" data-msg="Are you sure you want to verifyed this user account?"  class="btn btn-rounded btn-warning btn-sm px-4 fs-14 mx-1 customModalBtn">Verify</a>
                                                            @endif
                                                            @if($user->is_user_active == "active") 
                                                                <button type="button" class="btn btn-rounded btn-warning btn-sm px-4 fs-14 mx-1 suspendmodalBtn" data-toggle="modal" data-target="#suspenduserModal" data-suspenduserid="{{ $user->id }}" data-user-active="deactive">Deactivate</button>
                                                            @else 
                                                                <button type="button" class="btn btn-rounded btn-success btn-sm px-4 fs-14 mx-1 suspendmodalBtn" data-toggle="modal" data-target="#suspenduserModal" data-suspenduserid="{{ $user->id }}" data-user-active="active">Active</button>
                                                            @endif
                                                            <button type="button" class="btn btn-rounded btn-danger btn-sm px-4 fs-14 mx-1 removeusermodalBtn" data-toggle="modal" data-target="#deluserModal" data-user-id="{{ $user->id }}">Delete</button>
                                                    </div>
    												</td>												
                                                </tr>
                                           @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div>
                                       
                                        
                                          {{ $users->appends(request()->all())->links('vendor.pagination.bootstrap-4') }}

                                    </div>
                            </div>
                        </div>
					</div>

                    <div class="modal fade" id="editUserModal">
            <div class="modal-dialog" role="document">
            <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User Details</h5>
                        <button type="button" class="close" data-bs-dismiss="modal"><span>&times;</span>
                        </button>
                          
                    </div>
                    <div class="modal-body">
                        <div class="card Shadow_01 border_01 cardPrimary table_card">
                            <form id='editUserForm' >
                            @csrf   
                            <div class="card-body p-0">  
                            <input type="hidden" id="editUserId"  name="id"  required>
                                
                                <div class="mb-3">
                                    <label class="customInputLable">Email</label>
                                    <input type="text" id="editUserEmail"  name="email"  class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="customInputLable">Gender</label>
                                     <!-- <input type="text" id="editUserGender"  name="gender"  class="form-control" required> -->

                                    <select id="editUserGender" name="gender" class="form-control" required>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="others">Others</option>
                                        <option value="normalenorfemale">Normalenorfemale</option>
                                    </select>
                                </div>
                                 <div class="mb-3">
                                    <label class="customInputLable">Minimum Age</label>
                                    <input type="text" id="editUserMinAge"  name="min_age"  class="form-control" required>
                                </div>
                                 <div class="mb-3">
                                    <label class="customInputLable">Maximum Age</label>
                                    <input type="text" id="editUserMaxAge"  name="max_age"  class="form-control" required>
                                </div>
                            </div>
                          </div>
                    </div>
                   
                    <div class="modal-footer flex-column align-items-end">
                        <div>
                        <button type="button" id="submitEditUserBtn" class="btn btn-primary">Submit</button>
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                    
                        </div>
                        <div id="editUserResponse" class="alert alert-success form-msg" role="alert"><span class="alert-link"></span></div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    @stop
    @section('script')
    <script>
    document.getElementById('clearSearch').addEventListener('click', function() {
        window.location.href = "{{ route('userManagement') }}"; // Reload without query params
    });
</script>
     <script type="text/javascript">
        // $(document).ready(function() {
           
        //     var tableId="userTable";
        //      $('#'+tableId).DataTable().destroy();
        //     var localStorageItem = tableId+"pageLength";
            
        //         var savedPageLength = localStorage.getItem(localStorageItem) ? parseInt(localStorage.getItem(localStorageItem)) : 10;
  
        //         var table = $('#'+tableId).DataTable({
        //             "aaSorting": [],
        //             "pageLength": savedPageLength,
        //             columnDefs: [{
        //               orderable: false,
        //               targets: "no-sort"
        //             }]
        //             });

        //         $('#'+tableId+'_length select').on('change', function() {

        //             var pageLength = $(this).val();
        //             localStorage.setItem(localStorageItem, pageLength);
        //         });

        // });

        $(document).ready(function() {
           
           var tableId="userTable";
            $('#'+tableId).DataTable().destroy();
          
            var table = $('#'+tableId).DataTable({
                "paging": false,    
                "ordering": false,  
                "info": false,  
                "searching": false 
                });
       });

            
          $(document).on("click", ".userModalBtn", function() {
                   var email = $(this).data('email');
                   var min = $(this).data('min');
                   var gender = $(this).data('gender');
                   var max = $(this).data('max');
                   var id = $(this).data('id');
                    $("#editUserId").val('');
                    $('#editUserEmail').val('');

                    $("#editUserMinAge").val('');
                    $('#editUserMaxAge').val('');
                    $('#editUserGender').val('');

                    $("#editUserId").val(id);
                    $('#editUserEmail').val(email);
                    $("#editUserMinAge").val(min);
                    $('#editUserMaxAge').val(max);
                    $('#editUserGender').val(gender);

                    $('#editUserModal').modal('show');
                }); 

              
                 $(document).on("click", "#submitEditUserBtn", function() {
                    $.ajaxSetup({
                            headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            }
                        });
                        var formData = new FormData($("#editUserForm")[0]); 
                        $.ajax({ 
                            url: 'editUserDetails', 
                            type: 'POST', 
                            data: formData, 
                            async: false, 
                            cache: false, 
                            contentType: false, 
                            processData: false, 
                            success: function(data) {
                                
                                const obj = JSON.stringify(data)
                                var response = JSON.parse(obj);
                            
                                if(response.success==true) {
                                    $("#editUserResponse .alert-link").html(response.message);
                                    $('#editUserResponse').show();
                                    setTimeout(function() {
                                        $('#editUserResponse').fadeOut('slow');
                                        window.location.href= "";
                                    }, 1000); 
                                                
                                } else {
                                    $("#editUserResponse .alert-link").html(response.message);  
                                    $('#editUserResponse').show();
                                    setTimeout(function() {
                                        $('#editUserResponse').fadeOut('slow');
                                    }, 2500); 
                                } 
                            }
                        });
            
                    
            });
    </script>
     @endsection