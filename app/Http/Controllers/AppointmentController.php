<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function getAppointment(){
        $properties = Property::where(["isActive"=>1])->get();
        return view('get-appointment', ["properties"=> $properties ]);
    }

    public function appointmentCreate(Request $req){
        // dd($req->all());

        $data["name"] = $req->name;
        $data["email"] = $req->email;
        $data["phone"] = $req->phone;
        $data["date"] = $req->date;
        $data["property_id"] = $req->property;
        $data["message"] = $req->notes;
        $data["user_id"] = Auth::user()->id;

        Appointment::create($data);

        dd("Appointment Created Successfully");
    }

    public function appointmentList(){
        $appointments = Appointment::with("user")->with("property")->get();

        // dd($appointments);
        return view('admin.pages.appointment.list', ["data"=> $appointments]);
    }

    public function appointmentApprove($id){
        $data["status"] = "approved";
         
        Appointment::where(["id"=>$id])->update($data);

        return redirect()->back();
    }

    public function appointmentDecline($id){
        $data["status"] = "declined";
         
        Appointment::where(["id"=>$id])->update($data);

        return redirect()->back();
    }

    public function myAppointments(){
        $myAppointments = Appointment::with("property")->where(["user_id"=>Auth::user()->id])->get();
        return view("my-appointments", ["myAppointments"=>$myAppointments]);
    }
}
