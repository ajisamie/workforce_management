<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Attendance') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form autocomplete="off" action="{{ $modify? route('attendance.edit',  ['date_taken' => $date_taken, 'unit_id' => $unit_id]) : route('attendance.create', ['unit_id' => $unit_id]) }}" method="post">
                    @csrf
                    @if(!$modify)
                    <div class="p-6 bg-white border-b border-gray-200">
                        Select date: <input type="date" name="date_taken" max="3000-01-01" onfocus="this.max=new Date().toISOString().split('T')[0]"  required  />
                    </div>
                    @endif
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div style="overflow-x:scroll;">

                                    <table style="width:100%" class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                        <thead class="text-xs text-gray-700 uppercase dark:text-gray-400">
                                            <tr>
                                                <th style="text-align:left; width:5%"></th>
                                                <th style="text-align:left; width:20%">Name</th>
                                                <th style="text-align:left; width:20%">Phone</th>
                                                <th style="text-align:left; width:10%">Present</th>
                                                <th style="text-align:left; width:20%">Reason for absence</th>
                                                <th style="text-align:left; width:25%">Comment</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($user_units as $key => $user_unit)
                                        @if($user_unit && $user_unit->user)
                                        <tr class="bg-white ">
                                            <td>{{++$key}}</td>
                                            <td>{{$user_unit->user->name}} <input type="hidden" name="users[]" value="{{$user_unit->user->id}}" /></td>
                                            <td>{{$user_unit->user->phone_number}} </td>
                                            <td><input type="checkbox" name="is_present[]" value="{{$user_unit->user->id}}"
                                             @if($modify)
                                             @if($user_unit->user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit_id)->first() !== null)
                                             {{$user_unit->user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit_id)->first()['is_present']? 'Checked' : '' }}
                                             @endif
                                             @endif /></td>
                                            <td>
                                            <select name="reason_for_absence[]" id="reason_for_absence" class="form-control"  >
                                                <option value="">-- Select --</option>
                                                @foreach($reasons_for_absence as $reason_for_absence)
                                                    <option value="{{$reason_for_absence->id}}"
                                                    @if($modify)
                                                    @if($user_unit->user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit_id)->first() !== null)
                                                    {{$user_unit->user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit_id)->first()['reason_for_absence_id'] == $reason_for_absence->id? 'Selected' : '' }}
                                                    @endif
                                                    @endif >{{$reason_for_absence->name}}</option>
                                                @endforeach
                                            </select>
                                            </td>
                                            <td><input type="text" name="comments[]" value="@if($modify)@if($user_unit->user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit_id)->first() !== null) {{$user_unit->user->attendances->where('date_taken', $date_taken)->where('unit_id', $unit_id)->first()['comment'] }} @endif @endif" /></td>

                                        </tr>
                                        @endif
                                        @endforeach
                                        </tbody>
                                    </table>
                        </div>
                    </div>
                    <div class="p-6 bg-white border-b border-gray-200">
                        <button onclick="history.back()" type="button">Cancel</button> &nbsp;&nbsp;
                        <button type="submit">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
