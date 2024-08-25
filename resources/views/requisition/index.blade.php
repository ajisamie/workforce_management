<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css"> -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
.blink_text {
  animation: blinker 1s linear infinite;
}

@keyframes blinker {
  50% {
    opacity: 0;
  }
}
</style>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Requisition') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                @if ($message = Session::get('success'))
                <div class="alert alert-success" role="alert">

                    <p>{{ Session::get('success') }}</p>

                </div>
                @endif

                @if ($message = Session::get('warning'))
                    <div class="alert alert-warning" role="alert">
                        {{ Session::get('warning') }}
                    </div>
                @endif

                    <p style="margin-bottom:10px"><span class="float-right"><a class="btn btn-primary" href="{{ route('requisition.create') }}">New +</a></span></p>
                    <div style="overflow-x:scroll;">
                        <!-- <table id="requisitions" class="table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <td></td>
                                    <th>Created for</th>
                                    <th>Created by</th>
                                    <th>Disbursement Account</th>
                                    <th>Disbursement Bank</th>
                                    <th>Created at</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody> -->
                            <div class="accordion" id="accordionExample">
                                @foreach($requisitions as $key=> $requisition)
                                <!-- <tr>
                                    <td>{{++$key}}</td>
                                    <td>{{$requisition->creator->name}}</td>
                                    <td>{{$requisition->disbursement_account}}</td>
                                    <td>{{$requisition->disbursement_bank}}</td>
                                    <td>{{$requisition->created_at}}</td>
                                    <td><a href="{{route('requisition.edit', ['requisition_id' => $requisition->id])}}" style="font-size:14px" >Edit</a></td>
                                </tr>
                                <tr>
                                    <td colspan="7"> -->

                                            <div class="accordion-item">
                                                <div class="row" style="padding:10px; background:grey; color:white">
                                                    <div class="col col-sm-1">{{++$key}}</div>
                                                    <div class="col col-sm-7"><a style="cursor:pointer;text-decoration:underline" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $key; ?>" aria-expanded="true" aria-controls="collapse<?php echo $key; ?>" style="text-decoration:underline" >@if($requisition->unit){{$requisition->unit->name}}@else No Unit @endif</a></div>
                                                    <div class="col col-sm-3">Created on {{$requisition->created_at}}</div>
                                                    <div class="col col-sm-1">@if(!isset($requisition->confirmed_by))<a href="{{route('requisition.edit', ['requisition_id' => $requisition->id])}}" style="font-size:14px" >Edit</a>@endif</div>
                                                </div>
                                                <div id="collapse<?php echo $key; ?>" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <div class="mt-4">

                                                        <table class="table table-striped mt-4" style="width:100%">
                                                            <tr>
                                                                <td><b>Date:</b> {{$requisition->created_at}}</td>
                                                                <td><b>Department:</b> @if($requisition->unit){{$requisition->unit->name}}@endif</td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>Requested (HOD):</b> {{$requisition->creator->name}}</td>
                                                                <td rowspan="5">
                                                                    <b>Account for Disbursement:</b><br />
                                                                    {{$requisition->disbursement_bank}}<br />
                                                                    {{$requisition->disbursement_account}}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>Confirmed (Team Lead):</b>
                                                                @if($requisition->unit)
                                                                @if(!isset($requisition->confirmed_by) && Auth::user()->hasUnitRole('Team Lead') && Auth::user()->isInUnit([$requisition->unit->name]))
                                                                <a href="{{route('requisition.update_status', ['requisition_id' => $requisition->id, 'status' => 'confirm'])}}" style="font-size:14px" class="blink_text" >Confirm</a>
                                                                @endif
                                                                @if(isset($requisition->confirmed_by))
                                                                {{$requisition->confirmer->name}}
                                                                @endif
                                                                @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>Approved (Admin):</b>
                                                                @if(isset($requisition->confirmed_by) && !isset($requisition->approved_by) && Auth::user()->hasUnitRole('Team Lead') && Auth::user()->isInUnit(['Admin']))
                                                                <a href="{{route('requisition.update_status', ['requisition_id' => $requisition->id, 'status' => 'approve'])}}" style="font-size:14px" class="blink_text" >Approve</a>
                                                                @endif
                                                                @if(isset($requisition->approved_by))
                                                                {{$requisition->approver->name}}
                                                                @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>Verified (Procurement):</b>
                                                                @if(isset($requisition->approved_by) && !isset($requisition->verified_by) && Auth::user()->hasUnitRole('Team Lead') && Auth::user()->isInUnit(['Procurement']))
                                                                <a href="{{route('requisition.update_status', ['requisition_id' => $requisition->id, 'status' => 'verify'])}}" style="font-size:14px" class="blink_text" >Verify</a>
                                                                @endif
                                                                @if(isset($requisition->verified_by))
                                                                {{$requisition->verifier->name}}
                                                                @endif
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td><b>Disbursed (Finance):</b>
                                                                @if(isset($requisition->verified_by) && !isset($requisition->disbursed_by) && Auth::user()->hasUnitRole('Team Lead') && Auth::user()->isInUnit(['Finance']))
                                                                <a href="{{route('requisition.update_status', ['requisition_id' => $requisition->id, 'status' => 'disburse'])}}" style="font-size:14px" class="blink_text" >Disburse</a>
                                                                @endif
                                                                @if(isset($requisition->disbursed_by))
                                                                {{$requisition->disburser->name}}
                                                                @endif
                                                                </td>
                                                            </tr>
                                                        </table>

                                                        <table class="table table-striped mt-4" style="width:100%">
                                                            <thead>
                                                                <tr>
                                                                    <th>S/N</th>
                                                                    <th>Description</th>
                                                                    <th>Quantity</th>
                                                                    <th>Rate</th>
                                                                    <th>Amount</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($requisition->items as $key=> $requisition_item)
                                                                <tr>
                                                                    <td>{{++$key}}</td>
                                                                    <td>{{$requisition_item->description}}</td>
                                                                    <td>{{$requisition_item->quantity}}</td>
                                                                    <td>{{$requisition_item->rate}}</td>
                                                                    <td>{{$requisition_item->amount}}</td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>

                                                        <table id="documents" class="table mt-4" style="width:100%">
                                                            <tbody>
                                                                @foreach($requisition->documents as $key => $document)
                                                                    <tr>
                                                                        <td><a target='_blank' href="{{URL::to('/')}}/{{$document->document_path}}"><img style="width:100px; height:auto" src="{{URL::to('/')}}/{{$document->document_path}}" /></a></td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                </div>
                                            </div>
                                    <!-- </td>
                                </tr> -->
                                @endforeach
                                </div>
                            <!-- </tbody>
                        </table> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    // $('#requisitions').dataTable( {
    //     "pageLength": 25
    // });
</script>
