<link href=
"https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <script src=
"https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js">
    </script>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Attendance') }}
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

                @if($logged_in_user->can_take_attendance)<p style="margin-bottom:10px"><span class="float-right"><a class="btn btn-primary" href="{{ route('attendance.create') }}">New +</a></span></p>@endif
                    <div style="overflow-x:scroll;">
                        <table class="table table-striped" style="width:100%;"  class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <tr>
                                <th style="text-align:left; width:5%"></th>
                                <th style="text-align:left; width:30%">Date taken</th>
                                <th style="text-align:left; width:20%">Total members</th>
                                <th style="text-align:left; width:20%">Number present</th>
                                <th style="text-align:left; width:25%">Number absent</th>
                            </tr>
                            @foreach($attendances as $key=> $attendance)
                            <tr>
                                <td style="padding:5px">{{++$key}}</td>
                                <td><a style="text-decoration:underline" href="{{ route('attendance.edit', ['date_taken' => $attendance->date_taken]) }}">{{$attendance->date_taken}}</a></td>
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
