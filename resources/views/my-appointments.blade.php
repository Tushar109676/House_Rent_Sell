@extends('site-master')
@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <h1 class="mb-4">My Appointment List</h1>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Appointment User</th>
                                <th>Property</th>
                                <th>Date</th>
                                <th>Message</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($myAppointments as $appointment)
                            <tr>
                                <td>1</td>
                                <td>
                                    <div><strong>Name:</strong> {{$appointment->name}}</div>
                                    <div><strong>Email:</strong> john@gmail.com</div>
                                    <div><strong>Phone:</strong> 01920085600</div>
                                </td>
                                <td>{{$appointment->property->title}}</td>
                                <td>2025-08-30</td>
                                <td>dryhftjh</td>
                                <td><span class="badge bg-success">declined</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
