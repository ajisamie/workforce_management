<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Requisition;
use App\Models\RequisitionItem;
use App\Models\RequisitionDocument;
use App\Models\Unit;
use Carbon\Carbon;
use Session;

class RequisitionController extends Controller
{
    public function index(Request $request)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $data['requisitions'] = Requisition::orderby('created_at', 'desc')->get();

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
        // $data['modify'] = 0;
        // $data['units'] = Unit::orderby('name', 'asc')->get();

        // $data['disbursement_account'] = "";
        // $data['disbursement_bank'] = "";
        // $data['created_for'] = "";

        $requisition = new Requisition();
        $requisition->disbursement_bank = "";
        $requisition->disbursement_account = "";
        $requisition->created_by = $data['logged_in_user']->id;
        $requisition->save();
        $requisition->refresh();

        // if( $request->isMethod('post') ){
        //     $request->validate([
        //         'unit' => 'required',
        //         'disbursement_bank' => 'required|max:255',
        //         'disbursement_account' => 'required|max:255',
        //         'description' => 'required|array|min:1',
        //         'description.*' => 'required',
        //         // 'files' => 'required',
        //         'files.*' => 'mimes:jpeg,jpg,png,pdf|max:20000'
        //     ],
        //     [
        //         'description.*.required' => 'You need to enter at least one requisition item.',
        //         'files.*.max' => 'Sorry! Maximum allowed size for a file is 20MB',
        //         'files.*.mimes' => 'Only jpeg, jpg, png and pdf files are allowed',
        //     ]);

        //     $descriptions = $request->input('description')? $request->input('description') : [];
        //     $quantities = $request->input('quantity')? $request->input('quantity') : [];
        //     $rates = $request->input('rate')? $request->input('rate') : [];
        //     $amounts = $request->input('amount')? $request->input('amount') : [];

        //     for($i = 0; $i < count($descriptions); $i ++){
        //         $requisition_item = new RequisitionItem();
        //         $requisition_item->requisition_id = $requisition->id;
        //         $requisition_item->description = $descriptions[$i];
        //         $requisition_item->quantity = $quantities[$i];
        //         $requisition_item->rate = $rates[$i];
        //         $requisition_item->amount = $amounts[$i];
        //         $requisition_item->save();
        //     }

        //     return redirect()->route('requisition.index')->with('success','Requisition created successfully.');
        // }
        // return view('requisition.form', $data);
        return redirect()->route('requisition.edit', ['requisition_id' => $requisition->id]);
    }

    public function edit(Request $request, $requisition_id)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $data['modify'] = 1;
        $data['units'] = Unit::orderby('name', 'asc')->get();
        $requisition_items = [];

        $data['disbursement_account'] = "";
        $data['disbursement_bank'] = "";
        $data['created_for'] = "";

        $current_requisition = Requisition::find($requisition_id);
        $data['disbursement_account'] = $current_requisition->disbursement_account;
        $data['disbursement_bank'] = $current_requisition->disbursement_bank;
        $data['created_for'] = $current_requisition->created_for;
        $data['current_requisition'] = $current_requisition;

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

    public function update_status(Request $request, $requisition_id, $status)
    {
        $data = [];
        $data['logged_in_user'] = Auth::user();
        $requisition = Requisition::find($requisition_id);
        $data['requisitions'] = Requisition::orderby('created_at', 'desc')->get();
        $message = "";

        switch($status){

            case "confirm":
                if(Auth::user()->hasUnitRole('Team Lead') && Auth::user()->isInUnit([$requisition->unit->name])){
                    $requisition->confirmed_by = $data['logged_in_user']->id;
                    $requisition->confirmed_at = Carbon::now('Africa/Lagos');
                    $requisition->save();
                    $message = "confirmed";
                }
            break;

            case "approve":
                if(Auth::user()->hasUnitRole('Team Lead') && Auth::user()->isInUnit(['Admin'])){
                    $requisition->approved_by = $data['logged_in_user']->id;
                    $requisition->approved_at = Carbon::now('Africa/Lagos');
                    $requisition->save();
                    $message = "approved";
                }
            break;

            case "verify":
                if(Auth::user()->hasUnitRole('Team Lead') && Auth::user()->isInUnit(['Procurement'])){
                    $requisition->verified_by = $data['logged_in_user']->id;
                    $requisition->verified_at = Carbon::now('Africa/Lagos');
                    $requisition->save();
                    $message = "verified";
                }
            break;

            case "disburse":
                if(Auth::user()->hasUnitRole('Team Lead') && Auth::user()->isInUnit(['Finance'])){
                    $requisition->disbursed_by = $data['logged_in_user']->id;
                    $requisition->disbursed_at = Carbon::now('Africa/Lagos');
                    $requisition->save();
                    $message = "disbursed";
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
            if($image->move($destinationPath, $name)){
                $requisition_document = new RequisitionDocument();
                $requisition_document->requisition_id = $request->input('requisition_id');
                $requisition_document->document_path = $destinationPath.$name;
                $requisition_document->save();
            }

            return $destinationPath.$name;
        }

        return;
    }
}
