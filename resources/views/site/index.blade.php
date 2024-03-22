<link href=
"https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <script src=
"https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js">
    </script>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @if($logged_in_user->can_take_attendance)
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="row">
                    <div class="col col-sm-6">You're logged in!</div> <div class="col col-sm-6"><a href="{{route('attendance.create')}}" class="btn btn-primary">Take Attendance</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($logged_in_user->isInUnit(['IT & Social Media', 'Response Team']))
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    Recently absent from church on <b>{{$last_date}}</b>
                </div>

                <div class="p-6 bg-white border-b border-gray-200">

                    <table style="width:100%;"  class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <tr>
                            <th style="text-align:left; width:5%"></th>
                            <th style="text-align:left; width:20%">Name</th>
                            <th style="text-align:left; width:20%">Phone number</th>
                            <th style="text-align:left; width:15%">Unit</th>
                            <th style="text-align:left; width:15%">Reason for absence</th>
                            <th style="text-align:left; width:25%">Comment</th>
                        </tr>
                        @foreach($absentees as $key=> $absentee)
                        <tr>
                            <td style="padding:5px">{{++$key}}</td>
                            <td>{{$absentee->user->name}}</td>
                            <td>{{$absentee->user['phone_number']}}</td>
                            <td>
                                @foreach($absentee->user->units as $unit)
                                <b>{{$unit->name}}</b> ({{App\Models\UnitRole::find($unit->pivot->unit_role_id)->name}}),
                                @endforeach
                            </td>
                            <td>@if($absentee->reason_for_absence){{$absentee->reason_for_absence->name}}@endif</td>
                            <td>{{$absentee->comment}}</td>
                        </tr>
                        @endforeach
                    </table>

                </div>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
