@extends('admin.layouts.default')
    @section('content')
           	<div class="col-xl-6 col-xxl-6">
                       <div class="card Shadow_01 cardPrimary py-3">
                  <div class="card-body pt-2">
                      
                    <h5 class="pb-0">Change Password</h5>
                    <hr>
                    @if(\Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" id="alertSuccess">
                        <div class="alert-body">
                            {{ \Session::get('success') }}
                        </div>
                     
                    </div>
                    @endif
                    {{ \Session::forget('success') }}
                    @if(\Session::get('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" id="alertError">
                        <div class="alert-body">
                            {{ \Session::get('error') }}
                        </div>
                        
                    </div>
                @endif
                    
                    
                    <form id="passwordForm" method="post" action="{{url('admin/save-changed-password')}}">
                     @csrf
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input name="current_password" id="current_password" autocomplete="off" type="text" class="form-control" placeholder="" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="text" name="password"  autocomplete="off" id="password"class="form-control" placeholder="" required>
                      </div>  
                      <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="text"  name="password_confirmation" id="password_confirmation" class="form-control" placeholder="" required> 
                      </div>   
                      <div class="mt-4">
                        <button type="submit" class="btnRed border py-2 rounded px-4">Save</button>
                      </div> 
                       </form>
                  </div>
                </div>
					</div>
					
					
    @stop
    
   