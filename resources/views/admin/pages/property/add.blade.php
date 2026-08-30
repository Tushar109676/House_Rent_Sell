@extends('admin.dashboard-master')
@section('content_section')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Quick Example</h3>
    </div>
    <!-- /.card-header -->
    <!-- form start -->
    <form action="/add-property" method="POST">
        @csrf
        <div class="card-body">

            <div class="form-group">
                <label for="exampleInputEmail1">Image Url</label>
                <input type="text" name="image" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter image url">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Title</label>
                <input type="text" name="title" class="form-control" id="exampleInputEmail1" placeholder="Enter title"
                    required>
            </div>

            <div class="form-group">
                <label>Select Type</label>
                <select class="form-control" name="type">
                    <option>For Sell</option>
                    <option>For Rent</option>
                </select>
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Price</label>
                <input type="number" name="price" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter price">
            </div>

            <div class="form-group">
                <label>Select Property Type</label>
                <select class="form-control" name="property_type">
                    <option>Apartment</option>
                    <option>Villa</option>
                    <option>Office</option>
                </select>
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Address</label>
                <input type="text" name="address" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter address">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Space</label>
                <input type="number" name="space" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter space in sqft">
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1">Bed</label>
                <input type="number" name="bed" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter the number of bed">
            </div>
            <div class="form-group">
                <label for="exampleInputEmail1">Bath</label>
                <input type="number" name="bath" class="form-control" id="exampleInputEmail1"
                    placeholder="Enter the number of bath">
            </div>

            <div class="form-check">
                <input type="checkbox" name="isActive" class="form-check-input" id="exampleCheck2">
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