<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mpdf\Mpdf;
use DB;

class PackageController extends Controller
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
   
    public function getpackage($data,$type){
        $query = DB::connection('mysql')->select("SELECT * from tblpackage where type = '$data' and member_type = '$type'");
        return $query;
    }

    public function getpackages(){
        $query = DB::connection('mysql')->select("SELECT * from tblpackage");
        return $query;
    }

    public function getpackagedesc(){
        $query = DB::connection('mysql')->select("SELECT DISTINCT package_desc from tblpackage");
        return $query;
    }

    public function getpackagesnon(){
        $query = DB::connection('mysql')->select("SELECT * from tblpackage where type='NON-MEMBER' and member_type='REGULAR'");
        return $query;
    }

    public function savepackage(Request $request){

        $data = array(
            'package_id' => $request['package_id'] ? $request['package_id'] : "",
            'package_name' => $request['package_name'] ? $request['package_name'] : "",
            'package_desc' => $request['package_desc'] ? $request['package_desc'] : "",
            'type' => $request['type'] ? $request['type'] : "",
            'member_type' => $request['member_type'] ? $request['member_type'] : "",
            'package_price' => $request['package_price'] ? $request['package_price'] : "",
        );
        if($request['package_id']){
            $query = DB::connection('mysql')
                ->table('tblpackage')
                ->where('package_id', $request['package_id'])
                ->update($data);
            if($query){
                return response()->json(array('success'=>true,'message'=>'Successfully updated.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Nothing has changed.'));
            }
        }else{
            $id = DB::connection('mysql')->table('tblpackage')->insertGetId($data);
            if($id){
                return response()->json(array('id' => $id, 'success'=>true,'message'=>'Successfully inserted.'));
            }else{
                return response()->json(array('success'=>false,'message'=>'Failed inserting.'));
            }
        }
    }


    public function deletepackage($id){
        $query = DB::connection('mysql')
            ->table('tblpackage')
            ->select('*')
            ->where('package_id', $id)
            ->get();
        if($query){
            $query = DB::connection('mysql')
                ->table('tblpackage')
                ->where('package_id', $id)
                ->delete();
            return $query ? response()->json(array('success'=>true,'message'=>'Successfully deleted.')) : response()->json(array('success'=>false,'message'=>'Delete failed.'));
        }else{
            return response()->json(array('success'=>false,'message'=>'Id passed not found.'));
        }
    }
}