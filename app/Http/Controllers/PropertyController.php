<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index(){
        return view('admin.pages.property.add');
    }

    public function addProperty(Request $request){
        // dd($request->all());

        $data["image"] = $request->image;
        $data["title"] = $request->title;
        $data["type"] = $request->type;
        $data["price"] = $request->price;
        $data["property_type"] = $request->property_type;
        $data["address"] = $request->address;
        $data["space"] = $request->space;
        $data["bed"] = $request->bed;
        $data["bath"] = $request->bath;
        $data["isActive"] = $request->isActive == "on" ? true : false;

        Property::create($data);

        return redirect()->route("propertyList");
    }

    public function propertyList(){

        $properties = Property::get();

        return view("admin.pages.property.list", ["data" => $properties]);
    }

    public function editProperty($id){
        $property = Property::where(["id"=>$id])->first();
        return view("admin.pages.property.edit", ["data" => $property]);
    }

    public function updateProperty(Request $request){
        $data["image"] = $request->image;
        $data["title"] = $request->title;
        $data["type"] = $request->type;
        $data["price"] = $request->price;
        $data["property_type"] = $request->property_type;
        $data["address"] = $request->address;
        $data["space"] = $request->space;
        $data["bed"] = $request->bed;
        $data["bath"] = $request->bath;
        $data["isActive"] = $request->isActive == "on" ? true : false;

        Property::where(['id'=>$request->propertyId])->update($data);

        return redirect()->route("propertyList");
    }

    public function deleteProperty($id){
        Property::where(['id'=>$id])->delete();

        return redirect()->route("propertyList");

    }

}
