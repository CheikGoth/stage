@extends('layouts.dash')

@section('head')
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.0.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet">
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
            <button id="selectAll" class="btn btn-primary">Select All</button>
            <button id="insertSelected" class="btn btn-success">Insert Selected</button>
            <button id="getSelected" class="btn btn-secondary">Get Selected Rows</button>
        </div>

        <div class="table-responsive shadow-sm">
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead class="table-light">
                    <tr>
                        <th><input type="checkbox" id="select-all"> Select All (Across All Pages)</th>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th width="100px">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@section('scripts')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>

    <script>
    $(function () {
        var table = $('#example').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('students.unregister') }}",
            columns: [
                { data: 'checkbox', name: 'checkbox', orderable: false, searchable: false },
                { data: 'id', name: 'id' },
                { data: 'nom', name: 'nom' },
                { data: 'email', name: 'email' },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ],
            stateSave: true
        });

        // Sélectionner toutes les cases visibles
        $('#select-all').on('click', function () {
            var rows = table.rows({ search: 'applied' }).nodes();
            $('input[type="checkbox"]', rows).prop('checked', this.checked);
        });

        // Bouton Insert Selected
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
                url: "{{ route('students.create') }}",
                method: 'POST',
                data: {
                    student_ids: selectedIds,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: response.message || 'Étudiants créés avec succès'
                    });
                    table.ajax.reload();
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Erreur lors de la création des utilisateurs.'
                    });
                }
            });
        });

        // Optionnel : Voir les données sélectionnées (debug)
        $('#getSelected').on('click', function () {
            var selectedRows = [];
            table.$('input.select-row:checked').each(function () {
                var rowData = table.row($(this).closest('tr')).data();
                selectedRows.push(rowData);
            });
            console.log('Selected rows:', selectedRows);
        });

        // Mise à jour état case à cocher principale
        table.on('change', 'input[type="checkbox"]', function () {
            var totalRows = table.rows({ search: 'applied' }).nodes().length;
            var totalChecked = table.$('input.select-row:checked').length;
            $('#select-all').prop('checked', totalRows === totalChecked);
        });
    });
    </script>
@endsection
