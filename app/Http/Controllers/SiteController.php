<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class SiteController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();

        $data['last_date'] = Attendance::orderby('date_taken', 'desc')->first()? Attendance::orderby('date_taken', 'desc')->first()->date_taken : '';
        $data['absentees'] = Attendance::where('is_present', 0)->where('date_taken', $data['last_date'])->get();

        return view('site.index', $data);
    }
}
