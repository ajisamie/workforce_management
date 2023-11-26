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
        $user_units = UserUnit::where('unit_role_id', 1)->where('user_id', $data['logged_in_user']->id)->get();
        $user_units_array = array();
        foreach($user_units as $user_unit){
            array_push($user_units_array, $user_unit->unit_id);
        }
        $in = '(' . implode(',', $user_units_array) .')';
        $data['users'] = DB::select(DB::raw('SELECT u.id as id, u.name as name, u.phone_number as phone_number, u.can_take_attendance as can_take_attendance,
        u.email as email, u.id as user_id, uu.unit_id FROM users u inner join user_units uu on u.id = uu.user_id WHERE uu.unit_id in '.$in.'   ;'));
        $data['users'] = User::hydrate($data['users']);
        // echo "<pre>";print_r($data['users']);die();
        $data['user_units'] = $user_units;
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
        $data['modify'] = 1;
        $data['date_taken'] = $date_taken;
        $user_units = UserUnit::where('unit_role_id', 1)->where('user_id', $data['logged_in_user']->id)->get();
        $user_units_array = array();
        foreach($user_units as $user_unit){
            array_push($user_units_array, $user_unit->unit_id);
        }
        $in = '(' . implode(',', $user_units_array) .')';
        $data['users'] = DB::select(DB::raw('SELECT u.id as id, u.name as name, u.phone_number as phone_number, u.can_take_attendance as can_take_attendance,
        u.email as email, u.id as user_id, uu.unit_id FROM users u inner join user_units uu on u.id = uu.user_id WHERE uu.unit_id in '.$in.'   ;'));
        $data['users'] = User::hydrate($data['users']);
        // echo "<pre>";print_r($data['users']);die();
        $data['user_units'] = $user_units;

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
