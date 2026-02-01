<?php
 use App\Models\TicketLog;

 function countLog($request)
 {
 	$count = TicketLog::where('company',$request->company)->count();
 	$count+=1;
 	return $request->company.time()."-00".$count;
 }