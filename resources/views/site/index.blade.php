<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @if($logged_in_user->hasAnyRole(['HOD', 'Worker']))
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    You're logged in!
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($logged_in_user->hasAnyRole(['Admin', 'Super Admin']))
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
                            <td>{{$absentee->user->phone_number}}</td>
                            <td>{{$absentee->user->unit->name}}</td>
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
