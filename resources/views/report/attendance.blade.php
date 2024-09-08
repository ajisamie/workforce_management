<link href=
"https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <script src=
"https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js">
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Attendance') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('report.attendance')}}" method="post">
                @csrf
                <div class="p-6 bg-white border-b border-gray-200">
                    Select date: <input onchange="this.form.submit()" type="date" value="{{$date_taken}}" name="date_taken" max="3000-01-01" onfocus="this.max=new Date().toISOString().split('T')[0]"  required  />
                </div>
            </form>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                @if ($message = Session::get('success'))
                <div class="alert alert-success" role="alert">

                    <p>{{ Session::get('success') }}</p>

                </div>
                @endif

                    <div class="accordion" id="accordionExample">
                        @foreach($units as $key=> $unit)
                            <div class="accordion-item">
                                <div class="row" style="padding:10px;">
                                    <div class="col col-sm-1">{{++$key}}</div>
                                    <div class="col col-sm-7"><a style="cursor:pointer;text-decoration:underline" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $key; ?>" aria-expanded="true" aria-controls="collapse<?php echo $key; ?>" style="text-decoration:underline" >{{$unit->name}}</a></div>
                                    <div class="col col-sm-2">
                                        @if(in_array($unit->id, $taken_attendance_array))
                                        <span class="badge rounded-pill text-bg-success"><i class="fa fa-check"></i></span>
                                        @endif
                                    </div>
                                </div>
                                <div id="collapse<?php echo $key; ?>" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <div style="overflow-x:scroll;">
                                        <table class="table table-striped mt-4" style="width:100%">
                                            <tr>
                                                <th style="text-align:left; width:5%"></th>
                                                <th style="text-align:left; width:20%">Name</th>
                                                <th style="text-align:left; width:20%">Phone number</th>
                                                <th style="text-align:left; width:15%">Status</th>
                                                <th style="text-align:left; width:15%">Reason for absence</th>
                                                <th style="text-align:left; width:25%">Comment</th>
                                            </tr>
                                            @foreach($unit->users as $key=> $user)
                                            <tr>
                                                <td style="padding:5px">{{++$key}}</td>
                                                <td>{{$user->name}}</td>
                                                <td>{{$user['phone_number']}}</td>
                                                <td>
                                                    @if($user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit->id)->first())
                                                        @if($user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit->id)->first()['is_present'])
                                                        <span class="badge rounded-pill text-bg-success">present</span>
                                                        @else
                                                        <span class="badge rounded-pill text-bg-danger">absent</span>
                                                        @endif
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit->id)->first())
                                                    @if($user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit->id)->first()->reason_for_absence)
                                                        {{$user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit->id)->first()->reason_for_absence->name}}
                                                    @endif
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit->id)->first())
                                                        {{$user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit->id)->first()['comment']}}
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                        </table>
                                    </div>
                                </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3>Date taken <b>{{$date_taken}} </b> <br /><br />@if($total)<b>{{COUNT($total)}}</b> Workers, <b>{{$total->sum('is_present')}}</b> Present and <b>{{COUNT($total) - $total->sum('is_present')}}</b> Absent @endif</h3>
                    <br />
                    <div style="overflow-x:scroll;">
                        <table class="table table-striped" style="width:100%;"  class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <tr>
                                <th style="text-align:left; width:35%">Date taken</th>
                                <th style="text-align:left; width:20%">Total members</th>
                                <th style="text-align:left; width:20%">Number present</th>
                                <th style="text-align:left; width:25%">Number absent</th>
                            </tr>
                            @foreach($attendances as $key=> $attendance)
                            <tr>
                                <td>@if($attendance->unit){{$attendance->unit->name}}@endif</td>
                                <td>{{$attendance->no_of_records}}</td>
                                <td>{{$attendance->total_present}}</td>
                                <td>{{$attendance->no_of_records - $attendance->total_present}}</td>
                            </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
