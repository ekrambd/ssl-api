<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketLog;

class IndexController extends Controller
{
    public function indexPage(Request $request)
    {   
        date_default_timezone_set('Asia/Dhaka');
        //return $request->token;
    	if($request->has('order_id') && $request->has('status') && $request->has('token')){
    		
    		$log = TicketLog::where('order_id',$request->order_id)->first();
    		$order_id = $request->order_id;
    		$company = $log->company;
    		$date = date('Y-m-d');
    		$newDate = strtotime($date);
    		$newDate = date("d F Y", $newDate);
    		$time = date('h:i:s a');
    		$month = date('F');
    		$timestamp = time();
    		$year = date('Y');
    		$log->status = $request->status;
    		$log->success_token = $request->token;
    		$log->date = $date;
    		$log->time = $time;
    		$log->timestamp = $timestamp;
    		$log->month = $month;
    		$log->year = $year;
    		$log->update();
    		if($request->status == 'DONE'){
    			return view('welcome', compact('newDate','time','month','year','timestamp','order_id','company'));
    		}else if($request->status == 'TRANSACTION_FAILED'){
    			return view('failed', compact('newDate','time','month','year','timestamp','order_id','company'));
    		}else if($request->status == 'TRANSACTION_CANCELED'){
    			//
    		}
    		
    	}
    	echo "Someting Went Wrong";
    }
}
