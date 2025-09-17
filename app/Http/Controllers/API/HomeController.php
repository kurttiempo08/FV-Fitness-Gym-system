<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use DB;

class HomeController extends Controller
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
   
    public function getTotalMember(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from total_membership_view");
        return $query;
    }

    public function getRoles(Request $request){
        $id = Auth::user()->id;
        $query = DB::connection('mysql')->select("SELECT * from member_status_view where id = $id");
        return $query;
    }

    public function getTotalAppointments(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from total_appointments_today");
        return $query;
    }

    public function getNotification(Request $request){
        $query = DB::connection('mysql')->select("SELECT count(status) AS notifications from appointment_view where status = 'PENDING'");
        return $query;
    }

    public function getClientNotification(Request $request){
        $id = Auth::user()->id;
        $query = DB::connection('mysql')->select("SELECT count(status) AS client_notif from appointment_view where user_id = '$id' AND is_read = 'NO'");
        return $query;
    }

    public function getTotalCollection(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from total_collection_view");

        if($query){
            return response()->json(array('success'=>true,'message'=>'Successfully updated.','data'=>$query));
        }else{
            return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
        }
        // return $query;
    }

    public function saveRead(Request $request){
        $id = Auth::user()->id;
        // return $post;
        $data = array(
            'is_read' => "YES"
        );
        if($id){
            $query = DB::connection('mysql')
                ->table('tblappointment')
                ->where('user_id', $id)
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }
    }

    public function getMonthlyTotalCollection(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from total_monthly_collection_view");

        if($query){
            return response()->json(array('success'=>true,'message'=>'Successfully updated.','data'=>$query));
        }else{
            return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
        }
        // return $query;
    }
}