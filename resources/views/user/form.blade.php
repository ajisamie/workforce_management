<link href=
"https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <script src=
"https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js">
    </script>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        @if($modify) Edit @else New @endif {{ __('User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form autocomplete="off" action="{{ $modify? route('user.edit',  ['user_id' => $current_user->id]) : route('user.create') }}" method="post">
                    @csrf
                    @if(!$modify)

                    @endif
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div style="overflow-x:scroll;">

                        <!-- Name -->
                        <div class="mt-4">
                            <x-label for="name" :value="__('Name')" />

                            <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')? old('name') : $name" required autofocus />
                        </div>

                        <!-- Name -->
                        <div class="mt-4">
                            <x-label for="phone_number" :value="__('Phone Number')" />

                            <x-input id="phone_number" class="block mt-1 w-full" type="text" name="phone_number" :value="old('phone_number')? old('phone_number') : $phone_number" />
                        </div>

                        <!-- Email Address -->
                        <div class="mt-4">
                            <x-label for="email" :value="__('Email')" />

                            <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')? old('email') : $email" />
                        </div>

                        <!-- Name -->
                        <!-- <div class="mt-4">
                            <input type="checkbox" name="can_take_attendance[]" @if($can_take_attendance) checked @endif /> Can take attendance
                        </div> -->

                        <!-- Name -->
                        <!-- <div class="mt-4">
                            <x-label for="name" :value="__('Select System Roles')" />
                            @foreach($roles as $role)
                            <input type="checkbox" name="role[{{$role->id}}]" @if($modify) {{$current_user->roles()->wherePivot('role_id', $role->id)->first()['id'] == $role->id? 'checked' : ''}} @endif /> {{$role->name}} <br />
                            @endforeach
                        </div> -->

                        <!-- Name -->
                        <div class="mt-4">
                            <x-label for="name" :value="__('Select Units')" />
                            <table style="width:40%">
                                <tr>
                                    @foreach($units as $unit)
                                    <tr>
                                        <td><input type="checkbox" name="unit[{{$unit->id}}]" @if($modify) {{$current_user->units()->wherePivot('unit_id', $unit->id)->first()['id'] == $unit->id? 'checked' : ''}} @endif /> {{$unit->name}}</td>
                                        @foreach($unit_roles as $unit_role)
                                        <td><input type="radio" name="unit_role[{{$unit->id}}]" value="{{$unit_role->id}}" @if($modify) {{$current_user->unit_roles()->wherePivot('unit_role_id', $unit_role->id)->wherePivot('unit_id', $unit->id)->first()['id'] == $unit_role->id? 'checked' : ''}} @endif /> {{$unit_role->name}} </td>
                                        @endforeach
                                </tr>
                                    @endforeach
                                </tr>
                            </table>
                        </div>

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
