@extends('layouts.dash')

@section('head')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet" />
@endsection

@section('content')
<section class="bg-white py-5">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
          
            <button id="insertSelected" class="btn btn-success">Insert Selected</button>
                <button id="showSelectedIds" class="btn btn-info">Show Selected IDs</button>
        </div>

        <div class="table-responsive shadow-sm">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th><input type="checkbox" id="select-all"></th>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>

<script>
$(function () {
    const table = $('#example').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('students.unregister') }}",
        columns: [
            { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false },
            { data: 'id', name: 'id' },
            { data: 'nom', name: 'nom' },
            { data: 'email', name: 'email' }
        ],
        stateSave: true
    });
$('#showSelectedIds').on('click', function () {
    let selectedIds = [];
    $('input.select-row:checked').each(function () {
        selectedIds.push($(this).data('id'));
    });

    if (selectedIds.length === 0) {
        Swal.fire({
            icon: 'info',
            title: 'No students selected',
            text: 'Please select at least one student.'
        });
        return;
    }

    // Show the IDs in an alert or console
    Swal.fire({
        icon: 'info',
        title: 'Selected Student IDs',
        html: selectedIds.join('<br>'),
        width: 400
    });

    // Or, if you prefer console:
    // console.log('Selected student IDs:', selectedIds);
});

    // Toggle all checkboxes on current page when header checkbox clicked
    $('#select-all').on('click', function () {
        let rows = table.rows({ page: 'current' }).nodes();
        $('input.select-row', rows).prop('checked', this.checked);
    });

    // Select All button: select all checkboxes on all pages
    $('#selectAll').on('click', function () {
        $('input.select-row').prop('checked', true);
        $('#select-all').prop('checked', true);
    });

    // Insert Selected button clicked
    $('#insertSelected').on('click', function () {
        let selectedIds = [];
        $('input.select-row:checked').each(function () {
            selectedIds.push($(this).data('id'));
        });

        if (selectedIds.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Aucun étudiant sélectionné',
                text: 'Veuillez cocher au moins une case.'
            });
            return;
        }

        $.ajax({
            url: "{{ route('students.store') }}",
            method: 'POST',
            data: {
                student_ids: selectedIds,
                _token: "{{ csrf_token() }}"
            },
            success: function (response) {
                Swal.fire('Succès', response.message, 'success');
                table.ajax.reload(null, false); // reload without resetting paging
            },
            error: function () {
                Swal.fire('Erreur', 'Erreur lors de la création.', 'error');
            }
        });
    });

    // Update header checkbox state when individual checkbox changed
    $('#example tbody').on('change', 'input.select-row', function () {
        let totalCheckboxes = $('input.select-row').length;
        let checkedCheckboxes = $('input.select-row:checked').length;
        $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes);
    });
});
</script>
@endsection
