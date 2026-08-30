@extends('admin.dashboard-master')
@section("content_section")

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Appointment List</h3>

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
                            <th>Appointment User</th>
                            <th>System User</th>
                            <th>Property</th>
                            <th>Date</th>
                            <th>Message</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $property)
                        <tr>
                            <td>{{ $property->id }}</td>
                            <td>
                                <p><span>Name: </span><span>{{ $property->name }}</span></p>
                                <p><span>Email: </span><span>{{ $property->email }}</span></p>
                                <p><span>Phone: </span><span>{{ $property->phone }}</span></p>
                            </td>
                            <td>
                                <p><span>Name: </span><span>{{ $property->user->name }}</span></p>
                                <p><span>Email: </span><span>{{ $property->user->email }}</span></p>
                                <p><span>Phone: </span><span>{{ $property->user->phone }}</span></p>
                            </td>
                            <td>{{ $property->property->title }}</td>
                            <td>{{ $property->date }}</td>
                            <td>{{ $property->message }}</td>
                            <td class="{{$property->status == "pending" ?  "text-warning"  : "text-success"}}">{{ $property->status }}</td>
                            <td>
                                @if($property->status === "approved")
                                <a href="{{route("appointmentDecline", $property->id)}}" class="btn btn-danger border border-danger p-2 rounded ml-1">Decline</a>
                                @elseif($property->status === "declined")
                                <a href="{{route("appointmentApprove", $property->id)}}" class="btn btn-primary border border-primary p-2 rounded">Approve</a>
                                @else
                                <a href="{{route("appointmentApprove", $property->id)}}" class="btn btn-primary border border-primary p-2 rounded">Approve</a>
                                <a href="{{route("appointmentDecline", $property->id)}}" class="btn btn-danger border border-danger p-2 rounded ml-1">Decline</a>
                                @endif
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