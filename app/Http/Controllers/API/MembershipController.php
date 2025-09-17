<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use DB;

class MembershipController extends Controller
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

    public function getstatus(){
        $id = Auth::user()->id;
        $query = DB::connection('mysql')->select("SELECT * from membership_status_view where user_id = $id");
        if($query){
            return response()->json(array('success'=>true,'message'=>'Successfully updated.','user'=> $query));
        }else{
            return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
        }
        // return $query;
    }

    public function getverification(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from membership_status_view where status = 'FOR VERIFICATION'");
        return $query;
    }
   
    public function getusers(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from users ORDER BY name desc");
        return $query;
    }

    public function getFee(Request $request){
        $query = DB::connection('mysql')->select("SELECT * from tblmembership_fee");
        return $query;
    }

    public function getUserMe(Request $request){
        return Auth::user()->name;
        
    }

    public function getid(Request $request){
        return Auth::user()->id;
        
    }
    public function verify(Request $request){
        $expiry = date('Y-m-d');
        $data = array(
            'member_id' => $request['member_id'] ? $request['member_id'] : "",
            'status' => 'VERIFIED',
            'registered_date' => date('Y-m-d'),
            'expiry_date' => date('Y-m-d', strtotime($expiry . ' + 1 years')),
            'receipt' => $request['receipt'] ? $request['receipt'] : ""
        );
        if($request['member_id']){
            $query = DB::connection('mysql')
                ->table('tblmembership')
                ->where('member_id', $request['member_id'])
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblmembership_fee')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }

    public function notfound(Request $request){

        $data = array(
            'member_id' => $request['member_id'] ? $request['member_id'] : "",
            'status' => 'REFERENCE NOT FOUND'
            // 'registered_date' => date('Y-m-d'),
            // 'expiry_date' => date('Y-m-d', strtotime($expiry . ' + 1 years'))
        );
        if($request['member_id']){
            $query = DB::connection('mysql')
                ->table('tblmembership')
                ->where('member_id', $request['member_id'])
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblmembership')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }

    public function savefee(Request $request){

        $data = array(
            'id' => 1,
            'price' => $request['price'] ? $request['price'] : ""
        );
        if($request['id']){
            $query = DB::connection('mysql')
                ->table('tblmembership_fee')
                ->where('id', $request['id'])
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblmembership_fee')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }

    public function saveuser(Request $request){

        $data = array(
            'member_id' => $request['member_id'] ? $request['member_id'] : "",
            'member_name' => Auth::user()->name,
            'user_id' => Auth::user()->id,
            'status' => "FOR VERIFICATION",
            'receipt' => $request['receipt'] ? $request['receipt'] : "",
            'price' => $request['price'] ? $request['price'] : "",
            'member_type' => $request['member_type'] ? $request['member_type'] : "",
            'payment_date' => $request['payment_date'] ? $request['payment_date'] : "",
            'id' => $request['id'] ? $request['id'] : ""
        );

        $data2 = array(
            'member_id' => $request['member_id'] ? $request['member_id'] : "",
            // 'member_name' => Auth::user()->name,
            // 'user_id' => Auth::user()->id,
            'status' => "FOR VERIFICATION",
            'receipt' => $request['receipt'] ? $request['receipt'] : "",
            'price' => $request['price'] ? $request['price'] : "",
            'member_type' => $request['member_type'] ? $request['member_type'] : ""
            // 'payment_date' => $request['payment_date'] ? $request['payment_date'] : "",
            // 'id' => $request['id'] ? $request['id'] : ""
        );
        if($request['member_id']){
            $query = DB::connection('mysql')
                ->table('tblmembership')
                ->where('member_id', $request['member_id'])
                ->update($data2);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblmembership')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }

    public function pay(Request $request){

        $data = array(
            'member_id' => $request['member_id'] ? $request['member_id'] : "",
            'member_name' => Auth::user()->name,
            'user_id' => Auth::user()->id,
            'status' => "FOR VERIFICATION",
            'receipt' => $request['receipt'] ? $request['receipt'] : "",
            'price' => $request['price'] ? $request['price'] : "",
            'member_type' => $request['member_type'] ? $request['member_type'] : "",
            'payment_date' => $request['payment_date'] ? $request['payment_date'] : "",
            'id' => $request['id'] ? $request['id'] : "",
            'remarks' => "PAY AT GYM"
        );

        $data2 = array(
            'member_id' => $request['member_id'] ? $request['member_id'] : "",
            // 'member_name' => Auth::user()->name,
            // 'user_id' => Auth::user()->id,
            'status' => "FOR VERIFICATION",
            'receipt' => $request['receipt'] ? $request['receipt'] : "",
            'price' => $request['price'] ? $request['price'] : "",
            'member_type' => $request['member_type'] ? $request['member_type'] : "",
            'remarks' => "PAY AT GYM"
            // 'payment_date' => $request['payment_date'] ? $request['payment_date'] : "",
            // 'id' => $request['id'] ? $request['id'] : ""
        );
        if($request['member_id']){
            $query = DB::connection('mysql')
                ->table('tblmembership')
                ->where('member_id', $request['member_id'])
                ->update($data2);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblmembership')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }

 

}