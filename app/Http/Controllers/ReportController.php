<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;
use Session;
use DateTime;

class ReportController extends Controller
{
    public function attendance(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        if(!$data['logged_in_user']->isInUnit(['IT & Social Media', 'Response Team'])){
            abort('403');
        }
        $data['date_taken'] = date("Y-m-d"); //'2024-07-07';
        if( $request->isMethod('post') ){
            $data['date_taken'] = $request->input('date_taken');
            $myDateTime = DateTime::createFromFormat('Y-m-d', $data['date_taken']);
            $newDateString = $myDateTime->format(DATE_COOKIE);
            Session::flash('success', 'Attendance updated for '.$newDateString.'!');
        }
        $data['units'] = Unit::orderby('name', 'asc')->get();
        return view('report.attendance', $data);
    }
}
