<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ReasonForAbsence;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use App\Models\UserUnit;
use DB;
use Illuminate\Database\Eloquent\Builder;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();

        return view('attendance.index', $data);
    }

    public function create(Request $request, $unit_id)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $data['reasons_for_absence'] = ReasonForAbsence::all();
        $user_units = UserUnit::where('unit_id', $unit_id)->get();
        $data['user_units'] = $user_units;
        $data['modify'] = 0;
        $data['unit_id'] = $unit_id;

        if( $request->isMethod('post') ){

            $date_taken = $request->input('date_taken');
            Attendance::where('date_taken', $date_taken)->where('unit_id', $unit_id)->delete();

            $users = $request->input('users');
            $is_present = $request->input('is_present')? $request->input('is_present') : [];
            $reason_for_absence = $request->input('reason_for_absence')? $request->input('reason_for_absence') : [];
            $comments = $request->input('comments')? $request->input('comments') : [];

            $attendance_array = [];

            for($i = 0; $i < count($users); $i ++){
                $attendance = new Attendance();
                $attendance->user_id = $users[$i];
                $attendance->unit_id = $unit_id;
                $attendance->date_taken = $request->input('date_taken');
                $attendance->is_present = in_array($users[$i], $is_present)? 1 : 0;
                $attendance->reason_for_absence_id =  $reason_for_absence[$i];
                $attendance->comment = $comments[$i];
                $attendance->created_by = $data['logged_in_user']->id;
                $attendance->save();
            }
            return redirect()->route('attendance.index')->with('success','Attendance taken successfully.');
        }
        return view('attendance.form', $data);
    }

    public function edit(Request $request, $date_taken, $unit_id)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $data['reasons_for_absence'] = ReasonForAbsence::all();
        $data['modify'] = 1;
        $data['date_taken'] = $date_taken;
        $user_units = UserUnit::where('unit_id', $unit_id)->get();
        $data['user_units'] = $user_units;
        $data['unit_id'] = $unit_id;

        if( $request->isMethod('post') ){

            Attendance::where('date_taken', $date_taken)->where('unit_id', $unit_id)->delete();

            $users = $request->input('users');
            $is_present = $request->input('is_present')? $request->input('is_present') : [];
            $reason_for_absence = $request->input('reason_for_absence')? $request->input('reason_for_absence') : [];
            $comments = $request->input('comments')? $request->input('comments') : [];

            $attendance_array = [];

            for($i = 0; $i < count($users); $i ++){
                $attendance = new Attendance();
                $attendance->user_id = $users[$i];
                $attendance->unit_id = $unit_id;
                $attendance->date_taken = $date_taken;
                $attendance->is_present = in_array($users[$i], $is_present)? 1 : 0;
                $attendance->reason_for_absence_id =  $reason_for_absence[$i];
                $attendance->comment = $comments[$i];
                $attendance->created_by = $data['logged_in_user']->id;
                $attendance->save();
            }
            return redirect()->route('attendance.index')->with('success','Attendance updated successfully.');
        }
        return view('attendance.form', $data);
    }
}
