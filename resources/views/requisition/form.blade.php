<link href=
"https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <script src=
"https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<x-app-layout>
<meta name="csrf-token" content="{{ csrf_token() }}">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        @if($modify) Edit @else New @endif {{ __('Requisition') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <form autocomplete="off" action="{{ $modify? route('requisition.edit',  ['requisition_id' => $current_requisition->id]) : route('requisition.create') }}" method="post">
                    @csrf
                    @if(!$modify)

                    @endif
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div style="overflow-x:scroll;">



                        @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            @foreach ($errors->all() as $error)
                                <div>{{$error}}</div>
                            @endforeach
                        </div>
                        @endif

                            <div class="mt-4">
                                <x-label for="unit" :value="__('Select Unit')" />
                                <select name="unit">
                                    <option value="">-Select-</option>
                                    @foreach($units as $unit)
                                        <option @if($modify && $current_requisition->created_for == $unit->id || old('unit') == $unit->id) selected @endif value="{{$unit->id}}">{{$unit->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col col-md-6 mt-4">
                                    <x-label for="disbursement_bank" :value="__('Disbursement Bank')" />

                                    <x-input class="block mt-1 w-full" type="text" name="disbursement_bank" :value="old('disbursement_bank')? old('disbursement_bank') : $disbursement_bank" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="col col-md-6 mt-4">
                                    <x-label for="disbursement_account" :value="__('Disbursement Acount')" />

                                    <x-input class="block mt-1 w-full" type="text" name="disbursement_account" :value="old('disbursement_account')? old('disbursement_account') : $disbursement_account" />
                                </div>
                            </div>

                            <table id="new-requisition" class="mt-4" class="table table-striped" style="width:100%">
                                <tr>
                                    <th>Description</th>
                                    <th>Quantity</th>
                                    <th>Rate</th>
                                    <th>Amount</th>
                                    <th></th>
                                </tr>
                                @if(!empty(Session::get('requisition_items')))
                                @foreach(Session::get('requisition_items') as $item)
                                <tr>
                                    <td><input type="text" name="description[]" value="{{$item['description']}}"></td>
                                    <td><input type="text" name="quantity[]" value="{{$item['quantity']}}"></td>
                                    <td><input type="text" name="rate[]" value="{{$item['rate']}}"></td>
                                    <td><input type="text" name="amount[]" value="{{$item['amount']}}"></td>
                                    <td><button onclick="deleteRow(this)" type="button">Delete row</button></td>
                                </tr>
                                @endforeach
                                @endif
                                <tr>
                                    <td><input type="text" name="description[]"></td>
                                    <td><input type="text" name="quantity[]"></td>
                                    <td><input type="text" name="rate[]"></td>
                                    <td><input type="text" name="amount[]"></td>
                                    <td><button onclick="deleteRow(this)" type="button">Delete row</button></td>
                                </tr>
                            </table>

                            <div style="padding-top:1.6rem">
                                <button onclick="insertRow()" type="button">Add row</button>
                            </div>

                            <div>
                                <table id="documents" style="width:30%">
                                    <tbody>
                                        @foreach($current_requisition->documents as $key => $document)
                                            <tr id="row{{$document->id}}">
                                                <td><a target='_blank' href="{{URL::to('/')}}/{{$document->document_path}}">File {{++$key}}</a>
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                <a href="{{ route('requisition.delete_file') }}"
                                                onclick="event.preventDefault();
                                                document.getElementById('file_id').value = '{{$document->id}}';
                                                document.getElementById('row_id').value = 'row{{$document->id}}';
                                                document.getElementById('requisition_id').value = '{{$document->requisition_id}}';
                                                document.getElementById('doc-delete-form-submit').click();">Delete</a></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <br />
                                <x-label for="files" :value="__('Select files:')" />
                                <input type="file" id="files" name="files">
                            </div>


                        </div>
                    </div>
                    <div class="p-6 bg-white border-b border-gray-200">
                        <button onclick="history.back()" type="button">Cancel</button> &nbsp;&nbsp;
                        <button name="save" type="submit">Save Changes</button> &nbsp;&nbsp;
                        <button name="submit" type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
<form id="doc-delete-form" action="{{ route('requisition.delete_file') }}" method="POST" style="display: none;">
    @csrf
    <input type="hidden" id="file_id" name="file_id" />
    <input type="hidden" id="requisition_id" name="requisition_id" />
    <input type="hidden" id="row_id" name="row_id" />
    <input type="submit" id="doc-delete-form-submit" />
</form>

<script>
    function insertRow(){
        // Find a <table> element with id="myTable":
        var table = document.getElementById("new-requisition");

        // Create an empty <tr> element and add it to the 1st position of the table:
        var row = table.insertRow(-1);
        row.id =  table.rows.length;

        // Insert new cells (<td> elements) at the 1st and 2nd position of the "new" <tr> element:
        var cell1 = row.insertCell(0);
        var cell2 = row.insertCell(1);
        var cell3 = row.insertCell(2);
        var cell4 = row.insertCell(3);
        var cell5 = row.insertCell(4);

        // Add some text to the new cells:
        let sn = table.rows.length -1;
        // cell1.innerHTML = sn ;
        cell1.innerHTML = "<input type='text' name='description[]'>";
        cell2.innerHTML = "<input type='text' name='quantity[]'>";
        cell3.innerHTML = "<input type='text' name='rate[]'>";
        cell4.innerHTML = "<input type='text' name='amount[]'>";
        cell5.innerHTML = "<button onclick='deleteRow(this)' type='button'>Delete row</button>";
    }

    function deleteRow(cell){
        var row = $(cell).closest("tr");
        console.log(row);
        row.remove();
    }

    $(document).ready(function (e) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $( '#doc-delete-form' ).on( 'submit', function(e) {
            e.preventDefault();
            const url = "{{ route('requisition.delete_file') }}";

            var file_id = $(this).find('input[name=file_id]').val();
            var requisition_id = $(this).find('input[name=requisition_id]').val();
            var row_id = $(this).find('input[name=row_id]').val();
            let cell = document.getElementById(row_id);
            var formData = new FormData();
            formData.append('file_id', file_id);
            formData.append('requisition_id', requisition_id);

            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
            }).done(function( response ) {
                if(response){
                    deleteRow(cell);
                }
            });

        });

        $('#files').on('change', (function(e) {
            e.preventDefault();
            var formData = new FormData();
            var requisition_id = "{{$current_requisition->id}}";
            var formUrl = "{{ route('requisition.upload_file') }}";
            formData.append('files', $(this).prop('files')[0]);
            formData.append('requisition_id', requisition_id);

            // console.log(formData);return;

            $.ajax({
                type: 'POST',
                url: formUrl,
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(data) {
                    console.log("success");
                    console.log(data);

                    if(data[0]){

                        var tableRef = document.getElementById('documents').getElementsByTagName('tbody')[0];

                        var newRow = tableRef.insertRow(tableRef.rows.length);

                        const fileId = data[1]; // Replace with your actual file ID
                        const requisitionId = data[2]; // Replace with your actual requisition ID
                        newRow.id = "row"+fileId;

                        const delete_endpoint = "{{ route('requisition.delete_file') }}";



                        var myHtmlContent = "<a target='_blank' href='{{URL::to('/')}}/"+data[0]+"'>File "+tableRef.rows.length+"</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="+delete_endpoint+">Delete</a>";
                        var myHtmlContent = `
                            <a target='_blank' href='{{ URL::to('/') }}/${data[0]}'>File ${tableRef.rows.length}</a>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <a href="${delete_endpoint}" onclick="
                                event.preventDefault();
                                document.getElementById('file_id').value = ${fileId};
                                document.getElementById('row_id').value = 'row${fileId}';
                                document.getElementById('requisition_id').value = ${requisitionId};
                                document.getElementById('doc-delete-form-submit').click();">
                                Delete
                            </a>
                        `;
                        newRow.innerHTML = myHtmlContent;
                    }
                },
                error: function(data) {
                    if(data && data.responseJSON && data.responseJSON['errors'] && data.responseJSON['errors']['files'] && data.responseJSON['errors']['files'][0]){
                        alert(data.responseJSON['errors']['files'][0]);
                    }
                }
            });
        }));
    });
</script>
