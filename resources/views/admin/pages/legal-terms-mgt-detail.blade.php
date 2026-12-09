@extends('admin.layouts.default')
    @section('content')
    <div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <h3>{{$pages->slug}}</h3>
                                <p>@php echo nl2br($pages->description) @endphp</p>
                            </div>
                        </div>
					</div>
     @stop