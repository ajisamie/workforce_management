<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Requisition;
use App\Models\RequisitionItem;
use App\Models\RequisitionDocument;
use App\Models\Unit;
use App\Models\User;
use App\Models\UserUnit;
use Carbon\Carbon;
use Session;
use Illuminate\Support\Facades\File;
use App\Notifications\RequisitionStatusUpdate;


class RequisitionController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        //default for HODS
        $data['requisitions'] = Requisition::where('deleted', 0)->where('created_by', $data['logged_in_user']->id)->orderby('created_at', 'desc')->get();

        //requisitions for team leads - all requisitions created for depts where I am team lead
        $user_units = UserUnit::where('user_id', $data['logged_in_user']->id)->where('unit_role_id', 5)->get();
        $data['units'] = [];
        $units_id_array = [];
        foreach($user_units as $user_unit){
            array_push($data['units'], $user_unit->unit);
            array_push($units_id_array, $user_unit->unit->id);
        }
        if(count($user_units) > 0){
            $requisitions = Requisition::whereIn('created_for', $units_id_array)->where('submitted',1)->where('confirmed_by', NULL)->get();
            $data['requisitions'] = $data['requisitions']->merge($requisitions);
        }

        //requisitions for admin - all confirmed requisitions on the system
        if($data['logged_in_user']->hasUnitRole(['HOD', 'Team Lead']) && $data['logged_in_user']->isInUnitId([1])){
            $requisitions = Requisition::where('confirmed_by', '!=', NULL)->where('approved_by', NULL)->get();
            $data['requisitions'] = $data['requisitions']->merge($requisitions);
        }

        //requisitions for procurement - all approved requisitions on the system
        if($data['logged_in_user']->hasUnitRole(['HOD', 'Team Lead']) && $data['logged_in_user']->isInUnitId([25])){
            $requisitions = Requisition::where('approved_by', '!=', NULL)->where('verified_by', NULL)->get();
            $data['requisitions'] = $data['requisitions']->merge($requisitions);
        }

        //requisitions for finance - all verified requisitions on the system
        if($data['logged_in_user']->hasUnitRole(['HOD', 'Team Lead']) && $data['logged_in_user']->isInUnitId([7])){
            $requisitions = Requisition::where('verified_by', '!=', NULL)->where('disbursed_by', NULL)->get();
            $data['requisitions'] = $data['requisitions']->merge($requisitions);
        }

        // echo "<pre>";
        // print_r($data['requisitions']);die();

        $units = Auth::user()->units;
        $units_array = [];

        foreach($units as $unit){
            $units_array[] = $unit->id;
        }


        // $data['requisitions'] = Requisition::whereIn('created_for', $units_array)->orderby('created_at', 'desc')->get();

        // echo "<pre>";
        // print_r($units_array);die();

        //HOD
        //Team Lead
        //Admin
        //Procurement
        //Finance
        return view('requisition.index', $data);
    }

    public function create(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();

        $requisition = new Requisition();
        $requisition->disbursement_bank = "";
        $requisition->disbursement_account = "";
        $requisition->created_by = $data['logged_in_user']->id;
        $requisition->save();
        $requisition->refresh();

        return redirect()->route('requisition.edit', ['requisition_id' => $requisition->id]);
    }

    public function edit(Request $request, $requisition_id)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $data['modify'] = 1;
        $user_units = UserUnit::where('user_id', $data['logged_in_user']->id)->where('unit_role_id', 1)->get();
        $data['units'] = [];
        foreach($user_units as $user_unit){
            array_push($data['units'], $user_unit->unit);
        }
        $requisition_items = [];

        $data['disbursement_account'] = "";
        $data['disbursement_bank'] = "";
        $data['created_for'] = "";

        $current_requisition = Requisition::find($requisition_id);
        $data['disbursement_account'] = $current_requisition->disbursement_account;
        $data['disbursement_bank'] = $current_requisition->disbursement_bank;
        $data['created_for'] = $current_requisition->created_for;
        $data['current_requisition'] = $current_requisition;

        if($current_requisition->submitted == 1 || empty($data['units'])){
            // abort('403');
        }

        foreach($current_requisition->items as $item){
            $requisition_items[] = [
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'rate' => $item['rate'],
                'amount' => $item['amount'],
            ];
        }
        Session::forget('requisition_items');
        Session::put('requisition_items', $requisition_items);

        if( $request->isMethod('post') ){

            $descriptions = $request->input('description');
            $quantities = $request->input('quantity');
            $rates = $request->input('rate');
            $amounts = $request->input('amount');

            for($i=0; $i < count($descriptions); $i++){
                $requisition_items[$i] = [
                    'description' => $descriptions[$i],
                    'quantity' => $quantities[$i],
                    'rate' => $rates[$i],
                    'amount' => $amounts[$i],
                ];
            }

            Session::forget('requisition_items');
            Session::put('requisition_items', $requisition_items);

            $request->validate([
                'unit' => 'required|max:255',
                'disbursement_bank' => 'required|max:255',
                'disbursement_account' => 'required|max:255',
            ]);

            $current_requisition->disbursement_bank = $request->input('disbursement_bank');
            $current_requisition->disbursement_account = $request->input('disbursement_account');
            $current_requisition->created_by = $data['logged_in_user']->id;
            $current_requisition->created_for = $request->input('unit');
            if($request->has('submit')){
                $current_requisition->submitted = 1;

                //Notify team lead
                $user_units = UserUnit::where('unit_id', $current_requisition->created_for)->where('unit_role_id', 5)->get();
                foreach($user_units as $user_unit){
                    $user = User::where('id', $user_unit->user_id)->first();
                    $msg = "A new requisition has been created by ".Auth::user()->name." and requires your attention. Please login to the platform to access it.";
                    $user->notify(new RequisitionStatusUpdate($msg));
                }
            }

            if($current_requisition->save()){

                RequisitionItem::where('requisition_id', $requisition_id)->delete();

                $descriptions = $request->input('description')? $request->input('description') : [];
                $quantities = $request->input('quantity')? $request->input('quantity') : [];
                $rates = $request->input('rate')? $request->input('rate') : [];
                $amounts = $request->input('amount')? $request->input('amount') : [];

                for($i = 0; $i < count($descriptions); $i ++){
                    if($descriptions[$i]){
                        $requisition_item = new RequisitionItem();
                        $requisition_item->requisition_id = $current_requisition->id;
                        $requisition_item->description = $descriptions[$i];
                        $requisition_item->quantity = $quantities[$i];
                        $requisition_item->rate = $rates[$i];
                        $requisition_item->amount = $amounts[$i];
                        $requisition_item->save();
                    }
                }

                Session::forget('requisition_items');
            }

            return redirect()->route('requisition.index')->with('success','Requisition updated successfully.');
        }
        return view('requisition.form', $data);
    }

    public function delete(Request $request, $requisition_id)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $requisition = Requisition::find($requisition_id);
        if($requisition->created_by == $data['logged_in_user']->id){
            $requisition->deleted = 1;
            $requisition->save();
            return redirect()->route('requisition.index')->with('success','Requisition deleted successfully.');
        }
        return redirect()->route('requisition.index');
    }

    public function update_status(Request $request, $requisition_id, $status)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $requisition = Requisition::find($requisition_id);
        $data['requisitions'] = Requisition::orderby('created_at', 'desc')->get();
        $message = "";

        switch($status){

            case "confirm":
                if(Auth::user()->hasUnitRole(['Team Lead']) && Auth::user()->isInUnitId([$requisition->unit->id])){
                    $requisition->confirmed_by = $data['logged_in_user']->id;
                    $requisition->confirmed_at = Carbon::now('Africa/Lagos');
                    $requisition->save();
                    $message = "confirmed";
                    //notify admin
                    $user_units = UserUnit::where('unit_id', 1)->whereIn('unit_role_id', [1, 5])->get();
                    foreach($user_units as $user_unit){
                        $user = User::where('id', $user_unit->user_id)->first();
                        $msg = "A new requisition has been confirmed by ".Auth::user()->name." and requires your attention. Please login to the platform to access it.";
                        $user->notify(new RequisitionStatusUpdate($msg));
                    }
                }
            break;

            case "approve":
                if($data['logged_in_user']->hasUnitRole(['HOD', 'Team Lead']) && $data['logged_in_user']->isInUnitId([1])){
                    $requisition->approved_by = $data['logged_in_user']->id;
                    $requisition->approved_at = Carbon::now('Africa/Lagos');
                    $requisition->save();
                    $message = "approved";
                    //notify procurement
                    $user_units = UserUnit::where('unit_id', 25)->whereIn('unit_role_id', [1, 5])->get();
                    foreach($user_units as $user_unit){
                        $user = User::where('id', $user_unit->user_id)->first();
                        $msg = "A new requisition has been approved by ".Auth::user()->name." and requires your attention. Please login to the platform to access it.";
                        $user->notify(new RequisitionStatusUpdate($msg));
                    }
                }
            break;

            case "verify":
                if(Auth::user()->hasUnitRole(['HOD', 'Team Lead']) && $data['logged_in_user']->isInUnitId([25])){
                    $requisition->verified_by = $data['logged_in_user']->id;
                    $requisition->verified_at = Carbon::now('Africa/Lagos');
                    $requisition->save();
                    $message = "verified";
                    //notify finance
                    $user_units = UserUnit::where('unit_id', 7)->whereIn('unit_role_id', [1, 5])->get();
                    foreach($user_units as $user_unit){
                        $user = User::where('id', $user_unit->user_id)->first();
                        $msg = "A new requisition has been verified by ".Auth::user()->name." and requires your attention. Please login to the platform to access it.";
                        $user->notify(new RequisitionStatusUpdate($msg));
                    }
                }
            break;

            case "disburse":
                if(Auth::user()->hasUnitRole(['HOD', 'Team Lead']) && Auth::user()->isInUnitId([7])){
                    $requisition->disbursed_by = $data['logged_in_user']->id;
                    $requisition->disbursed_at = Carbon::now('Africa/Lagos');
                    $requisition->save();
                    $message = "disbursed";
                    //notify hod
                    $user_units = UserUnit::where('unit_id', $requisition->created_for)->whereIn('unit_role_id', [1])->get();
                    foreach($user_units as $user_unit){
                        $user = User::where('id', $user_unit->user_id)->first();
                        $msg = "A new requisition has been disbursed by ".Auth::user()->name." and requires your attention. Please login to the platform to access it.";
                        $user->notify(new RequisitionStatusUpdate($msg));
                    }
                }
            break;
        }

        return redirect()->route('requisition.index')->with('success','Requisition '.$message.' successfully.');

        return view('requisition.index', $data);
    }

    public function upload_file(Request $request){

        $this->validate($request, [
            'files' => 'required|mimes:jpeg,png,jpg,gif,pdf|max:4096',
        ]);

        if($request->hasFile('files')){
            $image = $request->file('files');
            $name = time().'.'.$image->getClientOriginalExtension();
            $destinationPath = 'uploads/requisition_files/';
            $requisition_document = new RequisitionDocument();
            if($image->move($destinationPath, $name)){
                $requisition_document->requisition_id = $request->input('requisition_id');
                $requisition_document->document_path = $destinationPath.$name;
                $requisition_document->name = $name;
                $requisition_document->save();
            }
            $requisition_document->refresh();

            return [$destinationPath.$name, $requisition_document->id, $requisition_document->requisition_id];
        }

        return;
    }

    public function delete_file(Request $request){

        $file_id = $request->input('file_id');
        $requisition_id = $request->input('requisition_id');

        if($file_id){
            $requisition_document = RequisitionDocument::find($file_id);
            if($requisition_document->delete()){
                File::delete($requisition_document->document_path);
            }
            echo true;
        }

        return;
    }
}
