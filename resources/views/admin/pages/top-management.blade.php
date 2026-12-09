@extends('admin.layouts.default')
    @section('content')

					<div class="col-xl-12 col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="panel panel-primary">
                                    <div class="tab-menu-heading">
                                        <div class="tabs-menu ">
                                            <!-- Tabs -->
                                            <ul class="nav panel-tabs">
                                                <li ><a href="#tab1" class="active me-1" data-bs-toggle="tab">Top Selected Categories</a></li>
                                                <li><a href="#tab2" data-bs-toggle="tab" class="me-1">Top Selected Sub Categories</a></li>
                                                <li><a href="#tab3" data-bs-toggle="tab" class="me-1">Top Listened Track</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="panel-body tabs-menu-body">
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="tab1">
                                                <div class="d-flex justify-content-end">
                                                    <div><form action="{{ url('admin/contentstatistics') }}" method="get">
                                                        <input type="hidden" name="rdownload" value="1">
                                                        <button type="submit"  class="btn btn-rounded btn-info btn-sm download position-relative mb-3" >Export CSV</button>
                                                    </form></div>
                                                </div>
                                                
                                                <div class="table-responsive">
                                                    <table id="topManagementTable" class="display min-w850">
                                                        <thead>
                                                            <tr>
                                                                <th>S. No.</th>
                                                               <th width="30%">Total Number of Users Selected</th>
                                                                <th>Main Category</th>
                                                                <th>Image</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @if( $topCats > 0 )
                                                                @php $i = 0; @endphp
                                                                    @foreach($topCats as $cat)
                                                                        @php $i++;  @endphp
                                                                        <tr>
                                                                            <td><?= $i; ?></td>
                                                                            <td>{{ $cat->cnt}}</td>
                                                                            <td>{{ $cat->category_name }}</td>
                                                                            <td>
                                                                               <div class="d-flex align-items-center">
                                                                                @if($cat->category_img != "")    
                                                                                    <img src="{{ $categoriesimagepath.$cat->category_img }}" class="rounded-lg mr-2" width="60" alt="">
                                                                                @else 
                                                                                    <img src="" class="rounded-lg mr-2" width="60" alt="">
                                                                                @endif
                                                                             </div>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                            @else 
                                                                <tr><td colspan="4">Data not found</td></tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="tab2">
                                                 <div class="d-flex justify-content-end">
                                                    <div> <form action="{{ url('admin/contentstatistics') }}" method="get">
                                                        <input type="hidden" name="rdownload" value="2">
                                                       <button type="submit"  class="btn btn-rounded btn-info btn-sm download position-relative mb-3" >Export CSV</button>
                                                    </form></div>
                                                </div>
                                                <div class="table-responsive">
                                                    
                                                    <table id="topManagementTable" class="display min-w850">
                                                        <thead>
                                                            <tr>
                                                                <th>S. No.</th>
                                                                <th width="30%">Total Number of Users Selected</th>
                                                                <th>Main Category</th>
                                                                <th>Sub Category</th>
                                                                <th>Image</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @if( $topSubCats > 0 )
                                                                @php $i = 0; @endphp
                                                                    @foreach($topSubCats as $subcat)
                                                                        @php $i++;  @endphp
                                                            <tr>
                                                                <td><?= $i; ?></td>
                                                                <td>{{ $subcat->cnt}}</td>
                                                                <td>{{ $subcat->category_name }}</td>
                                                                <td>{{ $subcat->sub_category_name }}</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        @if($cat->category_img != "")    
                                                                            <img src="{{ $subcategoriesimagepath.$subcat->sub_category_img }}" class="rounded-lg mr-2" width="60" alt="">
                                                                        @else 
                                                                            <img src="{{ URL('public/subcategories/catergory-icon1.svg') }}" class="rounded-lg mr-2" width="60" alt="">
                                                                        @endif
                                                                    </div>
                                                                </td>									
                                                            </tr>
                                                            	    @endforeach
                                                            @else 
                                                                <tr><td colspan="4">Data not found</td></tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="tab-pane" id="tab3">
                                                 <div class="d-flex justify-content-end">
                                                    <div> <form action="{{ url('admin/contentstatistics') }}" method="get">
                                                        <input type="hidden" name="rdownload" value="3">
                                                        <button type="submit"  class="btn btn-rounded btn-info btn-sm download position-relative mb-3" >Export CSV</button>
                                                    </form></div>
                                                </div>
                                                <div class="table-responsive">
                                                     
                                                    <table id="topManagementTable" class="display min-w850">
                                                        <thead>
                                                            <tr>
                                                                <th>S. No.</th>
                                                                <th width="30%">Total Number of Users Listened</th>
                                                                <th>Main Category</th>
                                                                <th>Sub Category</th>
                                                                <th>Title Track</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @if( $listenTracks > 0 )
                                                                @php $i = 0; @endphp
                                                                    @foreach($listenTracks as $track)
                                                                        @php $i++;  @endphp
                                                            <tr>
                                                                <td><?= $i; ?></td>
                                                                <td>{{ $track->cnt }}</td>
                                                                <td>{{ $track->category_name }}</td>
                                                                <td>{{ $track->sub_category_name }}</td>
                                                                <td>{{ $track->track_title }}</td>
                                                            </tr>
                                                                    @endforeach
                                                            @else 
                                                                <tr><td colspan="4">Data not found</td></tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
						</div>

    @stop
  