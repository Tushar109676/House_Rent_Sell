@extends('admin.dashboard-master')
@section("content_section")

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Property List</h3>

                <div class="card-tools">
                    <div class="input-group input-group-sm" style="width: 150px;">
                        <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Property Type</th>
                            <th>Address</th>
                            <th>Space</th>
                            <th>No. of Bed</th>
                            <th>No. of Bath</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $property)
                        <tr>
                            <td>{{ $property->id }}</td>
                            <td>
                                <img src="{{$property->image}}" alt="" height="64px">
                            </td>
                            <td>{{ $property->title }}</td>
                            <td>{{ $property->type }}</td>
                            <td>{{ $property->price }}</td>
                            <td>{{ $property->property_type }}</td>
                            <td>{{ $property->address }}</td>
                            <td>{{ $property->space }}</td>
                            <td>{{ $property->bed }}</td>
                            <td>{{ $property->bath }}</td>
                            <td class="{{$property->isActive == 0 ?  "text-danger" : "text-success"}}">{{ $property->isActive == 0 ?  "Inactive" : "Active" }}</td>
                            <td>
                                <a href="{{ route('edit.property', $property->id) }}" class="border border-primary p-2 rounded"><i class="fas fa-pen-nib"></i></a>
                                <a href="{{ route('deleteProperty', $property->id)}}" class="border border-danger p-2 rounded ml-1"><i class="fas fa-trash text-danger"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>

@endsection