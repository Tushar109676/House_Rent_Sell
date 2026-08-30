<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, "index"])->name(("home"));

Route::get('/about-us', function () {
    return view('about');
});

Route::get('/admin', function () {
    return view('admin.pages.index');
})->name("admin");

Route::get('/admin/add-property', [PropertyController::class, 'index'] );
Route::post('/add-property', [PropertyController::class, 'addProperty'] );
Route::post('/edit-property', [PropertyController::class, 'updateProperty'] )->name('property.update');
Route::get('/admin/edit-property/{id}', [PropertyController::class, 'editProperty'] )->name("edit.property");
Route::get('/admin/property-list', [PropertyController::class, 'propertyList'])->name("propertyList");
Route::get('/delete-property/{id}', [PropertyController::class, 'deleteProperty'])->name("deleteProperty");
Route::get('/register', [AuthenticationController::class, 'register'])->name("register");
Route::post('/register', [AuthenticationController::class, 'signup'])->name("signup");
Route::get('/login', [AuthenticationController::class, 'login'])->name("login");
Route::post('/login', [AuthenticationController::class, 'loginCheck'])->name("loginCheck");
Route::get('/logout', [AuthenticationController::class, 'logout'])->name("logout");
Route::get('/get-appointment', [AppointmentController::class, 'getAppointment'])->name("getAppointment");
Route::post('/get-appointment', [AppointmentController::class, 'appointmentCreate'])->name("appointmentCreate");
Route::get('/my-appointments', [AppointmentController::class, 'myAppointments'])->name("myAppointments");

Route::get('/admin/appointment-list', [AppointmentController::class, 'appointmentList'])->name("appointmentList");
Route::get('/admin/appointment-approve/{id}', [AppointmentController::class, 'appointmentApprove'])->name("appointmentApprove");
Route::get('/admin/appointment-decline/{id}', [AppointmentController::class, 'appointmentDecline'])->name("appointmentDecline");

// Route::get('/admin/add-property', function () {
//     return view('admin.pages.property.add');
// });