<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ReasonForAbsence;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();

        $data['attendances'] = Attendance::selectRaw('Distinct date_taken, COUNT(is_present) AS no_of_records, SUM(is_present) AS total_present')
        ->where('created_by', '=', $data['logged_in_user']->id)
        ->orderby('date_taken', 'desc')
        ->groupBy('date_taken')->get();

        return view('attendance.index', $data);
    }

    public function create(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $data['reasons_for_absence'] = ReasonForAbsence::all();
        $data['users'] = $data['logged_in_user']->unit->users;
        $data['modify'] = 0;

        if(!$data['logged_in_user']->can_take_attendance){
            abort('403');
        }

        if( $request->isMethod('post') ){

            $users = $request->input('users');
            $is_present = $request->input('is_present')? $request->input('is_present') : [];
            $reason_for_absence = $request->input('reason_for_absence')? $request->input('reason_for_absence') : [];
            $comments = $request->input('comments')? $request->input('comments') : [];

            $attendance_array = [];

            for($i = 0; $i < count($users); $i ++){
                $attendance = new Attendance();
                $attendance->user_id = $users[$i];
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

    public function edit(Request $request, $date_taken)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $data['reasons_for_absence'] = ReasonForAbsence::all();
        $data['users'] = $data['logged_in_user']->unit->users;
        $data['modify'] = 1;
        $data['date_taken'] = $date_taken;

        if(!$data['logged_in_user']->can_take_attendance){
            abort('403');
        }

        if( $request->isMethod('post') ){

            Attendance::where('date_taken', $date_taken)->where('created_by', $data['logged_in_user']->id)->delete();

            $users = $request->input('users');
            $is_present = $request->input('is_present')? $request->input('is_present') : [];
            $reason_for_absence = $request->input('reason_for_absence')? $request->input('reason_for_absence') : [];
            $comments = $request->input('comments')? $request->input('comments') : [];

            $attendance_array = [];

            for($i = 0; $i < count($users); $i ++){
                $attendance = new Attendance();
                $attendance->user_id = $users[$i];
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
