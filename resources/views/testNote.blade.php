@extends('layouts.dash')

@section('content')
<div class="card p-4">

    <!-- Show Error if Wrong Matricule -->
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Form for Filtering Notes -->
    <form method="GET" action="{{ route('students.notes') }}" class="mb-4">
        <div class="row g-3">
            <div class="col-md-4">
                <label for="matricule" class="form-label">Matricule</label>
                <input type="number" name="matricule" id="matricule" 
                    class="form-control" value="{{ request('matricule') }}">
            </div>

            <div class="col-md-4">
                <label for="semestre" class="form-label">Semestre</label>
                <select name="semestre" id="semestre" class="form-select">
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" {{ $i == $semestre ? 'selected' : '' }}>
                            Semestre {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    Voir Notes
                </button>
            </div>
        </div>
    </form>

    <!-- PDF Download Button -->
    <button id="download-pdf" class="btn mb-4" style="background-color: #00d25b; color: white;">
        Télécharger en PDF
    </button>

    <!-- Student Notes Section -->
    <div id="student-notes">
        <h2 class="text-center mb-2 fw-bold">RELEVÉ DE NOTES</h2>
        <p class="text-center">Année Académique 2022-2023</p>

        <!-- Student Info -->
        <div class="row border-bottom pb-3 mb-3">
            <div class="col-md-6">
                <p><strong>Nom de Famille:</strong> {{ $student->nom ?? '' }}</p>
                <p><strong>Prénom:</strong> {{ $student->prenom ?? '' }}</p>
                <p><strong>Matricule:</strong> {{ $student->matricule ?? '' }}</p>
                <p><strong>Date de Naissance:</strong> 20/06/2001</p>
                <p><strong>Lieu de Naissance:</strong> Arafat</p>
                <p><strong>Pays:</strong> Mauritanie</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p><strong>Date d'Inscription:</strong> {{ $student->date_inscription ?? '02/11/2021' }}</p>
                <p><strong>Spécialité:</strong> {{ $student->filiere ?? '' }}</p>
                <p><strong>Niveau:</strong> {{ $student->niveaux ?? '' }}</p>
            </div>
        </div>

        <!-- Grades Table -->
        @if(empty($grouped_by_module))
            <div class="alert alert-warning text-center">
                Aucune note disponible pour ce semestre.
            </div>
        @else
            @foreach ($grouped_by_module as $module)
                <h5 class="text-primary mt-4">
                    {{ $module['module_name'] }} — Moyenne Module: {{ number_format($module['moyenne_module'], 2) }} — 
                    Validation: 
                    <span class="
                        {{ 
                            $module['module_validation_case'] === 'C' ? 'text-success' : 
                            ($module['module_validation_case'] === 'CI' ? 'text-warning' : 'text-danger') 
                        }}
                    ">
                        {{ $module['module_validation_case'] }}
                    </span>
                </h5>

                <div class="table-responsive"
                    style="
                        background-color: 
                        @if($module['module_validation_case'] === 'C') #d4edda
                        @elseif($module['module_validation_case'] === 'CI') #fff3cd
                        @else #f8d7da
                        @endif
                        ;
                        border-radius: 5px;
                        padding: 10px;
                    "
                >
                    <table class="table table-bordered table-sm align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Matière</th>
                                <th>Crédit</th>
                                <th>Moyenne</th>
                                <th>Validation</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($module['subjects'] as $subject)
                                <tr class="
                                    @if($subject['matiere_validation_case'] === 'V' || $subject['matiere_validation_case'] === 'VC')
                                        table-success
                                    @else
                                        table-danger
                                    @endif
                                ">
                                    <td class="text-start">{{ $subject['matiere_nom'] }}</td>
                                    <td>{{ $subject['matiere_credit'] }}</td>
                                    <td>{{ number_format($subject['moyenne_matiere'], 2) }}</td>
                                    <td class="
                                        {{
                                            $subject['matiere_validation_case'] === 'V' || $subject['matiere_validation_case'] === 'VC' ? 'text-success' : 'text-danger'
                                        }}
                                    ">
                                        {{ $subject['matiere_validation_case'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        @endif

        <!-- Summary -->
        <div class="text-end mt-3">
            <p><strong>Total Crédits:</strong> {{ $total_credits }}</p>
            <p><strong>Crédits Validés:</strong> {{ $validated_credits }}</p>
            <p><strong>Moyenne Semestrielle:</strong> {{ number_format($student_moyenne, 2) }}</p>
        </div>
    </div>
</div>

<!-- PDF Export Script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
<script>
document.getElementById("download-pdf").addEventListener("click", function () {
    const element = document.getElementById("student-notes");
    const matricule = document.getElementById("matricule").value.trim();

    const opt = {
        margin: 10,
        filename: matricule ? `${matricule}.pdf` : 'student_notes.pdf',
        image: { type: 'jpeg', quality: 1 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save();
});
</script>
@endsection
 