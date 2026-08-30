@extends('admin.dashboard-master')
@section('content_section')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Edit Property</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="{{route("property.update")}}" method="POST">
        @csrf
        <div class="card-body">

        <input type="hidden" name="propertyId" value="{{$data->id}}">

            <div class="form-group">
                <label for="exampleInputEmail1">Image Url</label>
                <input type="text" name="image" value="{{$data->image}}" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter image url">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Title</label>
                <input type="text" name="title" value="{{$data->title}}" class="form-control" id="exampleInputEmail1" placeholder="Enter title"
                    required>
            </div>

            <div class="form-group">
                <label>Select Type</label>
                <select class="form-control" name="type" value="{{$data->type}}">
                    <option value="For Sell" selected={{$data->type == "For Sell" ? true : false}}>For Sell</option>
                    <option value="For Rent" selected={{$data->type == "For Rent" ? true : false}}>For Rent</option>
                </select>
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Price</label>
                <input type="number" name="price" value="{{ $data->price }}" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter price">
            </div>

            <div class="form-group">
                <label>Select Property Type</label>
                <select class="form-control" name="property_type">
                    <option selected={{$data->property_type == "Apartment" ? true : false}}>Apartment</option>
                    <option selected={{$data->property_type == "Villa" ? true : false}}>Villa</option>
                    <option selected={{$data->property_type == "Office" ? true : false}}>Office</option>
                </select>
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Address</label>
                <input type="text" name="address" value="{{ $data->address }}" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter address">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Space</label>
                <input type="number" name="space" value="{{ $data->space }}" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter space in sqft">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Bed</label>
                <input type="number" name="bed" value="{{ $data->bed }}" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter the number of bed">
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Bath</label>
                <input type="number" name="bath" value="{{ $data->bath }}" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter the number of bath">
            </div>

            <div class="form-check">
                <input type="checkbox" name="isActive" {{$data->isActive == 1 ? "checked" : ""}} class="form-check-input" id="exampleCheck2">
                <label class="form-check-label" for="exampleCheck2">Is Active</label>
            </div>

        </div>


        <!-- /.card-body -->

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>
@endsection