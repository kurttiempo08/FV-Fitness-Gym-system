<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use DB;

class AppointmentController extends Controller
{
    protected $user;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    public function __construct()
    {
        $this->middleware('auth:api')->except(['get_pdf_reacativate']);
        date_default_timezone_set('Asia/Manila');
    }

    public function getid(Request $request){

        return Auth::user()->id;
    }
   
    public function getEntry(Request $request){
        $id = Auth::user()->id;
        $query = DB::connection('mysql')->select("SELECT * from appointment_view where user_id = $id ORDER BY appointment_date desc");
        return $query;
    }

    public function getAppointments(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from appointment_view ORDER BY appointment_date desc");
        return $query;
    }

    public function getSlots($date,$time){
      
        $query = DB::connection('mysql')->select("SELECT count(appointment_date) AS slots from appointment_view where time = '".$time."' AND appointment_date = '".$date."' AND status != 'CANCEL'");
        return $query;
    }

    public function getAppointmentsPending(){
        $id = Auth::user()->id;
        $query = DB::connection('mysql')->select("SELECT * from appointment_view where status = 'PENDING' and instructor_id='$id'");
        return $query;
    }

    public function getAppointmentsGrandSalesCommission(){
        $id = Auth::user()->id;
        $query = DB::connection('mysql')->select("SELECT SUM(package_price) as grandtotal, SUM(commission) as total_commission from appointment_view where status = 'VERIFIED' OR status = 'DONE' and instructor_id='$id'");
        return $query;
    }

    public function getAppointmentsGrandSalesCommissionTime(){
        $id = Auth::user()->id;
        $query = DB::connection('mysql')->select("SELECT DISTINCT time from appointment_view where status = 'VERIFIED' OR status = 'DONE' and instructor_id='$id'");
        return $query;
    }
    
    public function getAppointmentsSalesCommission(){
        $id = Auth::user()->id;
        $query = DB::connection('mysql')->select("SELECT * from appointment_view where status = 'VERIFIED' OR status = 'DONE' and instructor_id='$id'");
        return $query;
    }

    public function getAppointmentsDatePending($date){
        $id = Auth::user()->id;
        $query = DB::connection('mysql')->select("SELECT * from appointment_view where appointment_date = '".$date."' AND status = 'VERIFIED' and instructor_id='$id'");
        return $query;
    }

    public function getAppointmentsForPayment(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from appointment_view where status = 'FOR PAYMENT' ORDER BY appointment_date desc");
        return $query;
    }

    public function getAppointmentsForVerification(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from appointment_view where status = 'FOR VERIFICATION' ORDER BY appointment_date desc");
        return $query;
    }

    public function getAppointmentsVerified(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from appointment_view where status = 'VERIFIED' ORDER BY appointment_date desc");
        return $query;
    }

    public function getAppointmentsCancel(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from appointment_view where status = 'CANCELLED' ORDER BY appointment_date desc");
        return $query;
    }

    public function saveVerified(Request $request){
        // return $post;
        $data = array(
            'appointment_id' => $request['appointment_id'] ? $request['appointment_id'] : "",
            'status' => "VERIFIED"
        );
        if($request['appointment_id']){
            $query = DB::connection('mysql')
                ->table('tblappointment')
                ->where('appointment_id', $request['appointment_id'])
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblappointment')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }

    public function saveCancel(Request $request){
        // return $post;
        $data = array(
            'appointment_id' => $request['appointment_id'] ? $request['appointment_id'] : "",
            'reason' => $request['reason'] ? $request['reason'] : "",
            'status' => "CANCELLED",
            'is_read' => "NO"
        );
        if($request['appointment_id']){
            $query = DB::connection('mysql')
                ->table('tblappointment')
                ->where('appointment_id', $request['appointment_id'])
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblappointment')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }

    public function saveForPayment(Request $request){
        // return $post;
        $data = array(
            'appointment_id' => $request['appointment_id'] ? $request['appointment_id'] : "",
            'reference_no' => $request['reference_no'] ? $request['reference_no'] : "",
            'status' => "FOR PAYMENT",
            'is_read' => "NO"
        );
        if($request['appointment_id']){
            $query = DB::connection('mysql')
                ->table('tblappointment')
                ->where('appointment_id', $request['appointment_id'])
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblappointment')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }

    public function saveForVerification(Request $request){
        // return $post;
        $data = array(
            'appointment_id' => $request['appointment_id'] ? $request['appointment_id'] : "",
            'status' => "FOR VERIFICATION",
            'reference_no' => $request['reference_no'] ? $request['reference_no'] : "",
            'is_read' => "NO"
        );
        if($request['appointment_id']){
            $query = DB::connection('mysql')
                ->table('tblappointment')
                ->where('appointment_id', $request['appointment_id'])
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblappointment')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }


    public function saveAppointment(Request $request){
        // return $post;
        $data = array(
            'appointment_id' => $request['appointment_id'] ? $request['appointment_id'] : "",
            'appointment_date' => $request['appointment_date'] ? $request['appointment_date'] : "",
            'user_id' => Auth::user()->id,
            'client_name' => Auth::user()->name,
            'status' => "PENDING",
            'reference_no' => $request['reference_no'] ? $request['reference_no'] : "",
            'time' => $request['time'] ? $request['time'] : "",
            'package_idlink' => $request['package_idlink'] ? $request['package_idlink'] : "",
            'instructor_id' => $request['instructor_id'] ? $request['instructor_id'] : ""
        );
        if($request['appointment_id']){
            $query = DB::connection('mysql')
                ->table('tblappointment')
                ->where('appointment_id', $request['appointment_id'])
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblappointment')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }


    public function deleteAppointment($id){
        $query = DB::connection('mysql')
            ->table('tblappointment')
            ->select('*')
            ->where('appointment_id', $id)
            ->get();
        if($query){
            $query = DB::connection('mysql')
                ->table('tblappointment')
                ->where('appointment_id', $id)
                ->delete();
            return $query ? response()->json(array('success'=>true,'message'=>'Successfully deleted.')) : response()->json(array('success'=>false,'message'=>'Delete failed.'));;
        }else{
            return response()->json(array('success'=>false,'message'=>'Id passed not found.'));
        }
    }
}