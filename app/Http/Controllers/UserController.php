<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Unit;
use App\Models\Role;
use App\Models\UserUnit;
use App\Models\UserRole;
use App\Models\UnitRole;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        if(!$data['logged_in_user']->isInUnit(['IT & Social Media', 'Response Team'])){
            abort('403');
        }
        $data['users'] = User::orderby('name', 'asc')->get();
        return view('user.index', $data);
    }

    public function create(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $data['modify'] = 0;
        $data['units'] = Unit::orderby('name', 'asc')->get();
        $data['roles'] = Role::orderby('name', 'asc')->where('id', '!=', 1)->get();
        $data['unit_roles'] = UnitRole::orderby('name', 'asc')->get();

        $data['name'] = "";
        $data['phone_number'] = "";
        $data['email'] = "";
        $data['can_take_attendance'] = "";

        if(!$data['logged_in_user']->isInUnit(['IT & Social Media', 'Response Team'])){
            abort('403');
        }

        if( $request->isMethod('post') ){

            $user = new User();
            $user->name =  $request->input('name');
            $user->phone_number =  $request->input('phone_number');
            $user->email =  $request->input('email');
            $user->can_take_attendance =  $request->input('can_take_attendance') == "on"? 1 : 0;
            $roles = $request->input('role')? array_keys($request->input('role')) : [];
            $units = $request->input('unit')? array_keys($request->input('unit')) : [];
            $unit_roles = $request->input('unit_role')? $request->input('unit_role') : [];

            if($user->save()){
                $user->refresh();


                for($i = 0; $i < count($roles); $i ++){
                    $user_role = new UserRole();
                    $user_role->user_id = $user->id;
                    $user_role->role_id = $roles[$i];
                    $user_role->save();
                }

                for($i = 0; $i < count($units); $i ++){
                    $user_unit = new UserUnit();
                    $user_unit->user_id = $user->id;
                    $user_unit->unit_id = $units[$i];
                    if(isset($unit_roles[$user_unit->unit_id])){
                        $user_unit->unit_role_id = $unit_roles[$user_unit->unit_id];
                        $user_unit->save();
                    }
                }
            }
            return redirect()->route('user.index')->with('success','User created successfully.');
        }
        return view('user.form', $data);
    }

    public function edit(Request $request, $user_id)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $data['modify'] = 1;
        $data['units'] = Unit::orderby('name', 'asc')->get();
        $data['roles'] = Role::orderby('name', 'asc')->where('id', '!=', 1)->get();
        $data['unit_roles'] = UnitRole::orderby('name', 'asc')->get();
        $current_user = User::find($user_id);
        $data['name'] = $current_user->name;
        $data['phone_number'] = $current_user->phone_number;
        $data['email'] = $current_user->email;
        $data['can_take_attendance'] = $current_user->can_take_attendance;
        $data['current_user'] = $current_user;

        if(!$data['logged_in_user']->isInUnit(['IT & Social Media', 'Response Team'])){
            abort('403');
        }

        if( $request->isMethod('post') ){

            $current_user->name =  $request->input('name');
            $current_user->phone_number =  $request->input('phone_number');
            $current_user->email =  $request->input('email');
            $current_user->can_take_attendance =  $request->input('can_take_attendance') == "on"? 1 : 0;
            $roles = $request->input('role')? array_keys($request->input('role')) : [];
            $units = $request->input('unit')? array_keys($request->input('unit')) : [];
            $unit_roles = $request->input('unit_role')? $request->input('unit_role') : [];

            if($current_user->save()){

                $current_user_units = UserUnit::where('user_id', $user_id)->delete();
                // $current_user_roles = UserRole::where('user_id', $user_id)->delete();

                for($i = 0; $i < count($roles); $i ++){
                    $user_role = new UserRole();
                    $user_role->user_id = $user_id;
                    $user_role->role_id = $roles[$i];
                    $user_role->save();
                }

                for($i = 0; $i < count($units); $i ++){
                    $user_unit = new UserUnit();
                    $user_unit->user_id = $user_id;
                    $user_unit->unit_id = $units[$i];
                    if(isset($unit_roles[$user_unit->unit_id])){
                        $user_unit->unit_role_id = $unit_roles[$user_unit->unit_id];
                        $user_unit->save();
                    }
                }
            }
            return redirect()->route('user.index')->with('success','User updated successfully.');
        }
        return view('user.form', $data);
    }

    public function delete(Request $request, $user_id)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        if(!$data['logged_in_user']->isInUnit(['IT & Social Media', 'Response Team'])){
            abort('403');
        }
        $deleted_user = User::find($user_id)->delete();
        if($deleted_user){
            UserUnit::where('user_id', $user_id)->delete();
            UserRole::where('user_id', $user_id)->delete();
            return redirect()->route('user.index')->with('success','User deleted successfully.');
        }
        return view('user.index', $data);
    }
}
