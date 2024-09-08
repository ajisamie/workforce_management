<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;
use Session;
use DateTime;
use DB;
use App\Models\Attendance;

class ReportController extends Controller
{
    public function attendance(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        if(!$data['logged_in_user']->isInUnit(['IT Team', 'Response Team'])){
            abort('403');
        }
        $data['date_taken'] = date("Y-m-d");
        if( $request->isMethod('post') ){
            $data['date_taken'] = $request->input('date_taken');
        }
        $taken_attendance_array = DB::select(DB::raw("SELECT DISTINCT(unit_id) FROM `attendances` where date_taken = '".$data['date_taken']."';"));

        $data['taken_attendance_array'] = [];
        foreach($taken_attendance_array as $taken_attendance){
            $data['taken_attendance_array'][] = $taken_attendance->unit_id;
        }

        $data['attendances'] = Attendance::selectRaw('Distinct unit_id, COUNT(user_id) AS no_of_records, SUM(is_present) AS total_present')
        ->where('date_taken', '=', $data['date_taken'])
        ->groupBy('unit_id')->get();

        $data['total'] = Attendance::selectRaw('Distinct user_id, is_present')
        ->where('date_taken', '=', $data['date_taken'])->get();

        $data['units'] = Unit::orderby('name', 'asc')->get();
        return view('report.attendance', $data);
    }
}
