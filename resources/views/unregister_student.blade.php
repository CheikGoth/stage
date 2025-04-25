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
        <div class="d-flex align-items-center">
            <label for="perPage" class="me-2">Show</label>
            <select name="perPage" id="perPage" class="form-select form-select-sm p-2">
                <option value="10" {{ request('perPage') == '10' ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('perPage') == '25' ? 'selected' : '' }}>25</option>
                <option value="50" {{ request('perPage') == '50' ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('perPage') == '100' ? 'selected' : '' }}>100</option>
                <option value="all" {{ request('perPage') == 'all' ? 'selected' : '' }}>All</option>
            </select>
            <button type="submit" class="btn btn-primary px-4 py-2 ms-2">Apply</button>
        </div>
    </form>

    <div class="table-responsive shadow-sm">
        <form action="{{ route('students.create') }}" method="POST">
        @csrf
    
            <table class="table table-striped table-bordered">
                <thead class="table-light">
                    <tr>
                        <th class="p-3">
                            <div class="form-check">
                                <input id="checkbox-all" type="checkbox" class="form-check-input">
                                <label for="checkbox-all" class="form-check-label">Select All</label>
                            </div>
                        </th>
                        <th class="px-6 py-3">Student Name</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($unregister_students as $student)
                    <tr>
                        <td class="p-3">
                            <div class="form-check">
                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="form-check-input checkbox-item">
                                <label for="checkbox-{{$student->email}}" class="form-check-label">checkbox</label>
                            </div>
                        </td>
                        <th class="px-6 py-4">{{ $student->nom }}</th>
                        <td class="px-6 py-4">{{ $student->email }}</td>
                        <td class="px-6 py-4">
                            <!-- No need for individual create buttons since we're doing it in bulk -->
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-3 d-flex justify-content-between">
                <button type="submit" class="btn btn-success">Create Users</button>
            </div>
        </form>
    </div>

    <!-- Pagination links -->
    <div class="mt-4 d-flex justify-content-between align-items-center">
        <div class="text-muted">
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
