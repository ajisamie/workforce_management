<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\User;

class DaemonController extends Controller
{
    public function inactiveWorkers(Request $request)
    {
        $data = [];
        $attendance_dates = DB::select(DB::raw("SELECT DISTINCT(date_taken) FROM `attendances` where date_taken >= '2025-07-01' and date_taken <= '2025-09-28';"));
        $total_days = count($attendance_dates);
        $users = User::all();
        //No of days each user has attendance taken between attendance dates for all his/her departments
        $inactive_users = [];
        foreach($users as $user){
            $result = DB::select(DB::raw("SELECT Distinct(date_taken) FROM `attendances` where user_id = ".$user->id." and date_taken >= '2025-07-01' and date_taken <= '2025-09-28';"));
            $present_count = count($result);
            $percentage = $present_count/$total_days * 100;
            $user = User::find($user->id);
            $units = [];
            $unitsArray = [];

            foreach ($user->units as $unit) {
                $unitsArray[] = $unit->name;
            }
            sort($unitsArray);

            if($percentage < 50 && count($unitsArray) > 0){
                $data = [];
                $data['user_id'] = $user->id;
                $data['name'] = $user->name;
                $data['phone_number'] = $user->phone_number;
                $data['unit_name'] = $unitsArray;
                $data['days_present'] = $present_count;
                $data['total_days'] = $total_days;
                $data['start_date'] = '2025-07-01';
                $data['end_date'] = '2025-09-28';
                $data['attendance_percentage'] = round($percentage);
                $inactive_users[] = $data;
            }
        }
        // Sort by first unit name ASC
        usort($inactive_users, function ($a, $b) {
            return strcmp($a['unit_name'][0] ?? '', $b['unit_name'][0] ?? '');
        });

        return view('daemon/inactive_users', ['inactive_users' => $inactive_users]);
    }
}
