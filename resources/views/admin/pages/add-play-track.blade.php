@extends('admin.layouts.default')
@section('content')

        <div class="col-xl-4 col-xxl-4 text-center mx-auto">
            <div class="card">
                <div class="card-body">
                         <h4 class="pt-3">Playlist Track List</h4>   
                </div>
            </div>
        </div>
            
    	<div class="col-xl-12 col-xxl-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive table-block">
                        <form id="addPlayTrackForm" name="addPlayTrackForm">
                            <table class="display min-w850">
                                <thead>
                                    <tr>
                                        <th>Title Track</th>
                                        <th style="padding-left:17px !important;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        @if(count($playlists) > 0)
                                            @foreach($playlists as $list)
                                                <tr>
                                                    <td><p>{{ $list->track_title }}</p></td>
                                                    <td><input type="checkbox" name="addcheck[]" id="addcheck[]" value="{{ $list->id }}"></td>
                                                </tr>
                                            @endforeach
                                            <button type="button" id="submitaddtrackBtn">Add Track</button>
                                        @else
                                            <div>
                                                <p style="text-align:center;">Playlist not found</p>
                                            </div>
                                       @endif
                                </tbody>
                            </table>
                        </form>
                            <div id="addPlayTrackFormResponse" class="alert alert-success form-msg" role="alert">
        	                    <span class="alert-link"></span>
        	                </div>
                    </div>
                </div>
            </div>
    	</div>
@stop