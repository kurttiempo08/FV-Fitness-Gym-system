<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use DB;

class AdminuserlistController extends Controller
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
   
    public function getPending(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from appointment_view where status = 'FOR VERIFICATION' ORDER BY name desc");
        return $query;
    }

    public function getusers(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from users ORDER BY name desc");
        return $query;
    }

    public function getinstructors(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from users where role_id = 2 ORDER BY name desc");
        return $query;
    }

    public function getstatus_member(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from member_status_view ORDER BY name desc");
        return $query;
    }

    public function getUserMe(Request $request){
        return Auth::user()->id;
        
    }

    public function not_found_appointment(Request $request){
        $data = array(
            'appointment_id' => $request['appointment_id'] ? $request['appointment_id'] : "",
            'client_name' => $request['client_name'] ? $request['client_name'] : "",
            'appointment_date' => $request['appointment_date'] ? $request['appointment_date'] : "",
            'status' => "REF NOT FOUND",
            'user_id' => $request['user_id'] ? $request['user_id'] : "",
            'reference_no' => $request['reference_no'] ? $request['reference_no'] : "",
            'package_idlink' => $request['package_idlink'] ? $request['package_idlink'] : "",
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

    public function verify_appointment(Request $request){
        $data = array(
            'appointment_id' => $request['appointment_id'] ? $request['appointment_id'] : "",
            'client_name' => $request['client_name'] ? $request['client_name'] : "",
            'appointment_date' => $request['appointment_date'] ? $request['appointment_date'] : "",
            'status' => "VERIFIED",
            'user_id' => $request['user_id'] ? $request['user_id'] : "",
            'reference_no' => $request['reference_no'] ? $request['reference_no'] : "",
            'package_idlink' => $request['package_idlink'] ? $request['package_idlink'] : "",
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

    

    public function saveuser(Request $request){

        // var_dump(Auth::user()->id);
        $data = array(
            'id' => $request['id'] ? $request['id'] : "",
            'name' => $request['name'] ? $request['name'] : "",
            'email' => $request['email'] ? $request['email'] : "",
            'role_id' => $request['role_id'] ? $request['role_id'] : "",
            'type' => $request['type'] ? $request['type'] : ""
        );
        if($request['id']){
            $query = DB::connection('mysql')
                ->table('users')
                ->where('id', $request['id'])
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('users')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }


    public function deleteuser($id){
        $query = DB::connection('mysql')
            ->table('users')
            ->select('*')
            ->where('id', $id)
            ->get();
        if($query){
            $query = DB::connection('mysql')
                ->table('users')
                ->where('id', $id)
                ->delete();
            return $query ? response()->json(array('success'=>true,'message'=>'Successfully deleted.')) : response()->json(array('success'=>false,'message'=>'Delete failed.'));;
        }else{
            return response()->json(array('success'=>false,'message'=>'Id passed not found.'));
        }
    }
}