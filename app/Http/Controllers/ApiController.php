<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Validator;
use App\Models\TicketLog;

class ApiController extends Controller
{
    public function generateToken(Request $request)
    {   
    	date_default_timezone_set('Asia/Dhaka');
    	DB::beginTransaction();
    	try
    	{   
  
    		$validator = Validator::make($request->all(), [
                'company' => 'required|string',
                'user_id' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false, 
                    'message' => 'Please fill all requirement fields', 
                    'data' => $validator->errors()
                ], 422);  
            }

    		$utility = env('UTILITY');
    		$utility_auth_key = env('UTILITY_AUTH_KEY');
    		$secret_key = env('UTILITY_SECRET_KEY');
    		$stk_code = env('STK_CODE');
    		$auth_key = env('AUTH_KEY');

    		$order_id = countLog($request);

    		$url = url('/');

    		$curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://microsite-demo.sslwireless.com/generate-token',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
			    "order_id": "'.$order_id.'",
			    "purpose": "biller",
			    "utility": "Bdticket",
			    "utility_auth_key": "'.$utility_auth_key.'",
			    "utility_secret_key": "'.$secret_key.'",
			    
			    "return_url": "'.$url.'"
			}',
			  CURLOPT_HTTPHEADER => array(
			    "STK-CODE: $stk_code",
			    "AUTH-KEY: $auth_key",
			    'Content-Type: application/json',
			  ),
			));

			$response = curl_exec($curl);

			$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

			$result = json_decode($response,true);

			curl_close($curl);


			DB::commit();

			if($httpCode != 200){
				return response()->json(['status'=>false, 'order_id'=>"", 'message'=>'Something Went Wrong', 'data'=>new \stdClass()],400);
			}


			$log = new TicketLog();
    		$log->company = $request->company;
    		$log->user_id = $request->user_id;
    		$log->order_id = $order_id;
    		$log->access_token = $result['token'];
    		$log->status = 'pending';
    		$log->return_url = url('/');
    		$log->save();

			return response()->json(['status'=>true, 'order_id'=>$log->order_id, 'message'=>'Successfully a token has been generated', 'data'=>$result]);

    	}catch(Exception $e){
    		DB::rollback();
    		return response()->json(['status'=>false, 'code'=>$e->getCode(), 'message'=>$e->getMessage()],500);
    	}
    }

    public function transactions(Request $request)
    {
    	try
    	{
    		$query = TicketLog::query();
    		if(isset($request->user_id))
    		{
    			$query->where('user_id',$request->user_id);
    		}
    		if(isset($request->date)){
    			$query->where('date',$request->date);
    		}
    		if(isset($request->order_id)){
    			$query->where('order_id', 'LIKE', "%{$request->order_id}%");
    		}
    		if(isset($request->company)){
    			$query->where('company',$request->company);
    		}
    		$per_page = isset($request->per_page)?$request->per_page:10;
    		$data = $query->latest()->paginate($per_page);
    		return response()->json($data);
    	}catch(Exception $e){
    		return response()->json(['status'=>false, 'code'=>$e->getCode(), 'message'=>$e->getMessage()],500);
    	}
    }

    public function transactionDetails(Request $request)
    {
    	try
    	{
    		$validator = Validator::make($request->all(), [
                //'order_id' => 'required|string|exists:ticket_logs,order_id',
                'order_id' => 'required|string',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false, 
                    'message' => 'Please fill all requirement fields', 
                    'data' => $validator->errors()
                ], 422);  
            }

            $stk_code = env('STK_CODE');
    		$auth_key = env('AUTH_KEY');

            $curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => 'https://microsite-demo.sslwireless.com/transaction-status',
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'POST',
			  CURLOPT_POSTFIELDS =>'{
			    "order_id": "'.$request->order_id.'"
			  }',

			  CURLOPT_HTTPHEADER => array(
			    "STK-CODE: $stk_code",
			    "AUTH-KEY: $auth_key",
			    'Content-Type: application/json',
			    // 'Cookie: XSRF-TOKEN=eyJpdiI6IlFsbHN5NitUSnE3N0Rzd3ZrMGIyZWc9PSIsInZhbHVlIjoiTjgweHlTeDJzeFNVNzMvT1JCOVBZRndMMzdUQ2pHYUJTT0pKQklIQ3RsNmVHSlhiQTZRRFNmNHhuQ3ExeHJFdmVrTVBvUElaS0dGWWtNbk5vYkVRMGtpK3o2VXY0NWk3R1gzQ3pzK3V0S29IZWQxdGlhNWxaUi9yOEpaZUJ0VzciLCJtYWMiOiJjMTAzNDJkZTlmYzBkOTliMWEzNmVjYjA1NDQ2YjNiYjBlMzMzYWI0NzVlNzEyOTUwZTlhMTEzMGUxMzBkMTcwIiwidGFnIjoiIn0%3D; microsite_session=eyJpdiI6InZ2NGFIOFp6N2JONm9WUEdzWFRRTmc9PSIsInZhbHVlIjoiRDJBSjdpWURGaEo4SnFPbFhmaTVyZS84R25Od2RtcE1sMndJMERLd0ppb2ppMTAyaGhFQVJrQWR4d00rcjRKeDZjelBhMkFId0o3Wk9iVUo4UjFTM3pid1JDSjloOEJuUmNHNThKblZZdU82K3dKTTBHeVNSanplWjM3bnRLR1ciLCJtYWMiOiJmMmMxNzg0NmYzNzM0Y2Y3ZWRjOGFkM2UxYWUyZTBhZjQ1NTM0MWM3ZTY3OGJjNDM0NjQ3MjBmOWZkYmMyZWEzIiwidGFnIjoiIn0%3D'
			  ),
			  
			));

			$response = curl_exec($curl);

			curl_close($curl);

			$result = json_decode($response,true);

			$log = TicketLog::where('order_id',$request->order_id)->first();

			if($result['status'] == 'INVALID_TRANSACTION'){
				return response()->json(['status'=>false, 'user_id'=>0, 'message'=>'Invalid Order ID', 'data'=>new \stdClass()],404);
			}

			return response()->json(['status'=>true, 'user_id'=>intval($log->user_id), 'message'=>'Record Found', 'data'=>$result]);

    	}catch(Exception $e){
    		return response()->json(['status'=>false, 'code'=>$e->getCode(), 'message'=>$e->getMessage()],500);
    	}
    }
}
