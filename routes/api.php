<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('appointment_save','API\AppointmentController@saveAppointment');
Route::post('forpayment_save','API\AppointmentController@saveForPayment');
Route::post('forverification_save','API\AppointmentController@saveForVerification');
Route::post('verified_save','API\AppointmentController@saveVerified');
Route::post('cancel_save','API\AppointmentController@saveCancel');
Route::get('appointment_get','API\AppointmentController@getEntry');
Route::get('appointmentInstructorPending_get','API\AppointmentController@getAppointmentsPending');
Route::get('appointmentInstructorSalesReport_get','API\AppointmentController@getAppointmentsSalesCommission');
Route::get('appointmentInstructorGrandReport_get','API\AppointmentController@getAppointmentsGrandSalesCommission');
Route::get('checkPending_get/{date}','API\AppointmentController@getAppointmentsDatePending');
Route::get('forpayment_get','API\AppointmentController@getAppointmentsForPayment');
Route::get('forverification_get','API\AppointmentController@getAppointmentsForVerification');
Route::get('verified_get','API\AppointmentController@getAppointmentsVerified');
Route::get('cancel_get','API\AppointmentController@getAppointmentsCancel');
Route::get('appointmentInstructor_get','API\AppointmentController@getAppointments');
Route::delete('appointment_delete/{id}','API\AppointmentController@deleteAppointment');
Route::get('get_slot/{date}/{time}','API\AppointmentController@getSlots');
Route::get('time_get','API\AppointmentController@getAppointmentsGrandSalesCommissionTime');
Route::get('get_appointment_verify','API\AdminuserlistController@getPending');
Route::get('get_instructors','API\AdminuserlistController@getinstructors');
Route::get('get_users','API\AdminuserlistController@getusers');
Route::get('get_users_status','API\AdminuserlistController@getstatus_member');
Route::post('save_users','API\AdminuserlistController@saveuser');
Route::post('verify_appointment','API\AdminuserlistController@verify_appointment');
Route::post('not_found_appointment','API\AdminuserlistController@not_found_appointment');
Route::delete('delete_users/{id}','API\AdminuserlistController@deleteuser');

Route::post('save_member','API\MembershipController@saveuser');
Route::post('pay_at_gym','API\MembershipController@pay');
Route::get('getUser', 'API\MembershipController@getUserMe');
Route::get('getId', 'API\MembershipController@getid');
Route::get('get_fee', 'API\MembershipController@getFee');
Route::post('save_fee','API\MembershipController@savefee');
Route::get('get_status','API\MembershipController@getstatus');
Route::get('get_verification','API\MembershipController@getverification');
Route::post('verify','API\MembershipController@verify');
Route::post('not_found_ref','API\MembershipController@notfound');

Route::post('save_package','API\PackageController@savepackage');
Route::get('get_package/{role}/{type}', 'API\PackageController@getpackage');
Route::get('get_packages', 'API\PackageController@getpackages');
Route::get('get_desc', 'API\PackageController@getpackagedesc');
Route::get('get_non_member', 'API\PackageController@getpackagesnon');
Route::delete('delete_package/{id}','API\PackageController@deletepackage');


Route::post('read','API\HomeController@saveRead');
Route::get('get_role','API\HomeController@getRoles');
Route::get('get_notify','API\HomeController@getNotification');
Route::get('get_client_notify','API\HomeController@getClientNotification');
Route::get('number_member','API\HomeController@getTotalMember');
Route::get('number_appointment','API\HomeController@getTotalAppointments');
Route::get('number_collection','API\HomeController@getTotalCollection');
Route::get('monthly_collection','API\HomeController@getMonthlyTotalCollection');


