@extends('layouts.dash')



@section('content')
<div class="bg-white p-6 rounded-lg shadow-md"> <!-- Wrapper for the white background -->

    <!-- Form for Filtering Notes -->
    <form method="GET" action="{{ route('students.notes') }}" class="mb-4">
        <div class="flex space-x-4">
            <!-- Matricule Dropdown -->
            <div>
                <label for="matricule" class="block text-sm font-medium">Matricule</label>
                <select name="matricule" id="matricule" class="border p-2 rounded w-full">
                    @foreach ($matricules as $mat)
                        <option value="{{ $mat }}" {{ $mat == $matricule ? 'selected' : '' }}>
                            {{ $mat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Semestre Dropdown -->
            <div>
                <label for="semestre" class="block text-sm font-medium">Semestre</label>
                <select name="semestre" id="semestre" class="border p-2 rounded w-full">
                    @for ($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" {{ $i == $semestre ? 'selected' : '' }}>
                            Semestre {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

            <!-- Submit Button -->
            <div class="flex items-end">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                    Voir Notes
                </button>
            </div>
        </div>
    </form>

    <!-- PDF Download Button -->
    <button id="download-pdf" class="bg-green-500 text-white px-4 py-2 rounded mt-4">
        Télécharger en PDF
    </button>

    <!-- Student Notes Section (To be exported to PDF) -->
    <div id="student-notes" class="mt-4">
        <h2 class="text-xl font-bold text-center mb-4">RELEVÉ DE NOTES</h2>
        <p class="text-sm text-center">Année Académique 2022-2023</p>

        {{-- Student Information --}}
        <div class="grid grid-cols-2 gap-4 border-b pb-4 mt-4">
            <div>
                <p><span class="font-semibold">Nom de Famille:</span> {{ $student->nom ?? '' }}</p>
                <p><span class="font-semibold">Prénom:</span> {{ $student->prenom ?? '' }}</p>
                <p><span class="font-semibold">Matricule:</span> {{ $student->matricule ?? '' }}</p>
                <p><span class="font-semibold">Date de Naissance:</span> 20/06/2001</p>
                <p><span class="font-semibold">Lieu de Naissance:</span> Arafat</p>
                <p><span class="font-semibold">Pays:</span> Mauritanie</p>
            </div>
            <div class="text-right">
                <p><span class="font-semibold">Date d'Inscription:</span> {{ $student->date_inscription ?? '02/11/2021' }}</p>
                <p><span class="font-semibold">Spécialité:</span> {{ $student->filiere ?? 'Développement de Systèmes d\'Information' }}</p>
                <p><span class="font-semibold">Niveau:</span> {{ $student->niveaux ?? 'L1' }}</p>
            </div>
        </div>

        {{-- Grades Table --}}
        @if($notes->isEmpty())
            <div class="mt-4 text-center text-red-500">
                <p>Aucune note disponible pour ce semestre.</p>
            </div>
        @else
            <table class="w-full mt-4 border-collapse border text-sm">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="border p-2">Code</th>
                        <th class="border p-2">Module</th>
                        <th class="border p-2">Crédit</th>
                        <th class="border p-2">Moyenne</th>
                        <th class="border p-2">Validation</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($notes as $note)
                        <tr class="border">
                            <td class="border p-2 text-center">{{ $note->code }}</td>
                            <td class="border p-2">{{ $note->module }}</td>
                            <td class="border p-2 text-center">{{ $note->credit }}</td>
                            <td class="border p-2 text-center">{{ $note->moyenne }}</td>
                            <td class="border p-2 text-center {{ $note->moyenne >= 10 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $note->moyenne >= 10 ? 'Validé' : 'Non validé' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        {{-- Summary --}}
        <div class="mt-4 text-right">
            <p><span class="font-semibold">Total Crédits:</span> {{ $total_credits }}</p>
            <p><span class="font-semibold">Moyenne Semestrielle:</span> {{ number_format($moyenne_semestrielle, 2) }}</p>
        </div>
    </div> <!-- End of #student-notes -->
</div> <!-- End of the white background section -->

<!-- Include html2pdf Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
<script>
   document.getElementById("download-pdf").addEventListener("click", function () {
    const element = document.getElementById("student-notes");
    const matricule = document.getElementById("matricule").value.trim(); // Get the value

    var opt = {
        margin: 10,
        filename: matricule ? `${matricule}.pdf` : 'student_notes.pdf', // Use matricule in filename
        image: { type: 'jpeg', quality: 1 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    html2pdf().set(opt).from(element).save();
});

</script>
@endsection
