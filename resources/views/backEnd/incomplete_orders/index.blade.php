@extends('backEnd.layouts.master')
@section('title','Incomplete Orders')
@section('content')
<div class="container-fluid">
    
    <!-- Page Title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    Incomplete Orders ({{$show_data->total()}})
                </h4>
            </div>
        </div>
    </div>       

   <div class="row order_page">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <!-- Search -->
                <div class="row mb-3">
                    <div class="col-sm-4 offset-sm-8">
                        <form method="GET">
                            <div class="form-group d-flex">
                                <input type="text" name="keyword" 
                                       value="{{request('keyword')}}" 
                                       class="form-control"
                                       placeholder="Search by name or phone">
                                <button class="btn btn-info rounded-pill ms-2">
                                    Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-striped w-100">
                        <thead>
                            <tr>
                                <th style="width:5%">SL</th>
                                <th style="width:15%">Date</th>
                                <th style="width:20%">Customer</th>
                                <th style="width:15%">Phone</th>
                                <th style="width:20%">Email</th>
                                <th style="width:10%">Products</th>
                                <th style="width:10%">Status</th>
                                <th style="width:5%">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($show_data as $key => $value)
                            <tr>
                                <td>{{$loop->iteration}}</td>

                                <td>
                                    {{date('d-m-Y', strtotime($value->created_at))}} <br>
                                    {{date('h:i:s a', strtotime($value->created_at))}}
                                </td>

                                <td>
                                    <strong>{{$value->name}}</strong>
                                </td>

                                <td>{{$value->phone}}</td>

                                <td>{{$value->email ?? 'N/A'}}</td>

                                <td>
                                    @if($value->cart)
                                        {{count($value->cart)}} Items
                                    @else
                                        0
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        INCOMPLETE
                                    </span>
                                </td>

                                <td>
                                    <div class="button-list custom-btn-list">
                                        <a href="{{route('admin.incomplete_orders.show',$value->id)}}" 
                                           title="View">
                                           <i class="fe-eye"></i>
                                        </a>

                                        <form method="POST" 
                                              action="{{route('admin.incomplete_orders.destroy')}}" 
                                              class="d-inline">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$value->id}}">
                                            <button type="submit" 
                                                    class="delete-confirm"
                                                    title="Delete">
                                                <i class="fe-trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    No Incomplete Orders Found
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="custom-paginate">
                    {{$show_data->links('pagination::bootstrap-4')}}
                </div>

            </div>
        </div>
    </div>
   </div>
</div>
@endsection
