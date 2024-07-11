<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Management') }}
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

                    <p style="margin-bottom:10px"><span class="float-right"><a class="btn btn-primary" href="{{ route('user.create') }}">New +</a></span></p>
                    <div style="overflow-x:scroll;">
                        <table id="users" class="table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <td></td>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Units</th>
                                    <!-- <th>Unique Id</th> -->
                                    <th></th>
                                    <!-- <th></th> -->
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $key=> $user)
                                <tr>
                                    <td>{{++$key}}</td>
                                    <td><a style="text-decoration:underline" href="{{ route('user.edit', ['user_id' => $user->id]) }}">{{$user->name}}</a></td>
                                    <td>{{$user->phone_number}}</td>
                                    <td>
                                        @foreach($user->units as $unit)
                                        <b>{{$unit->name}}</b> ({{App\Models\UnitRole::find($unit->pivot->unit_role_id)->name}}),
                                        @endforeach
                                    </td>
                                    <!-- <td>{{$user->id}}</td> -->
                                    <td>
                                        <a href="{{route('user.edit', ['user_id' => $user->id])}}" style="font-size:12px" >Edit</a>
                                    </td>
                                    <!-- <td>
                                        <a href="{{route('user.delete', ['user_id' => $user->id])}}" style="font-size:12px" >Delete</a>
                                    </td> -->
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>





<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
    // new DataTable('#example');
    $('#users').dataTable( {
        "pageLength": 25
    } );
</script>
