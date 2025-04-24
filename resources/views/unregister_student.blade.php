@extends('layouts.dash')


@section('content')

<section class="bg-white py-5">
  <div class="container">
    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Dropdown to select number of records per page -->
    <form action="{{ route('students.unregister') }}" method="GET" class="mb-4">
        <div class="flex items-center space-x-2">
            <label for="perPage" class="text-sm">Show</label>
            <select name="perPage" id="perPage" class="bg-gray-100 border-gray-300 rounded-sm p-2">
                <option value="10" {{ request('perPage') == '10' ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('perPage') == '25' ? 'selected' : '' }}>25</option>
                <option value="50" {{ request('perPage') == '50' ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('perPage') == '100' ? 'selected' : '' }}>100</option>
                <option value="all" {{ request('perPage') == 'all' ? 'selected' : '' }}>All</option>
            </select>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg">Apply</button>
        </div>
    </form>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <form action="{{ route('students.create') }}" method="POST">
        @csrf
    
            <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="p-4">
                            <div class="flex items-center">
                                <input id="checkbox-all" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                <label for="checkbox-all" class="sr-only">Select All</label>
                            </div>
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Student Name
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Email
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($unregister_students as $student)
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <td class="w-4 p-4">
                            <div class="flex items-center">
                                <!-- Individual Checkbox for Row -->
                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="checkbox-item w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                <label for="checkbox-{{$student->email}}" class="sr-only">checkbox</label>
                            </div>
                        </td>
                        <th scope="row" class="flex px-6 py-4">
                            {{$student->nom}}
                        </th>
                        <td class="px-6 py-4">
                            {{$student->email}}
                        </td>
                        <td class="flex items-center px-6 py-4">
                            <!-- No need for individual create buttons since we're doing it in bulk -->
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4 flex justify-between items-center">
                <div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg">Create Users</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Pagination links -->
    <div class="mt-4 flex justify-between items-center">
    <div class="text-sm text-gray-700 dark:text-gray-400">
        @if($unregister_students instanceof \Illuminate\Pagination\LengthAwarePaginator)
            Showing {{ $unregister_students->firstItem() }} to {{ $unregister_students->lastItem() }} of {{ $unregister_students->total() }} results
        @else
            Showing 1 to {{ $unregister_students->count() }} of {{ $unregister_students->count() }} results
        @endif
    </div>

    <div>
        @if($unregister_students instanceof \Illuminate\Pagination\LengthAwarePaginator)
            {{ $unregister_students->links() }}
        @endif
    </div>
</div>


  </div>
</section>

@endsection

@section('scripts')
<script>
    // Get "Select All" checkbox and individual checkboxes
    const selectAllCheckbox = document.getElementById('checkbox-all');
    const checkboxes = document.querySelectorAll('.checkbox-item');

    // Select/Deselect all checkboxes
    selectAllCheckbox.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
    });

    // Check if all checkboxes are selected and update "Select All" checkbox
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = [...checkboxes].every(checkbox => checkbox.checked);
            selectAllCheckbox.checked = allChecked;
            console.log()
            selectAllCheckbox.indeterminate = !allChecked && [...checkboxes].some(checkbox => checkbox.checked);
        });
    });
</script>
@endsection
