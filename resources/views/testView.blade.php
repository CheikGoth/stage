@extends('layouts.dash')

@section('content')
    <div class="container">
        <h2>Validation Results</h2>

        <p><strong>Total Credits:</strong> {{ $total_credits }}</p>
        <p><strong>Student Average:</strong> {{ number_format($student_moyenne, 2) }}</p>
        <p><strong>Validated Credits:</strong> {{ $validated_credits }}</p>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Module Name (Unité)</th>
                    <th>Matiere (EM)</th>
                    <th>Credits</th>
                    <th>Average</th>
                    <th>Validation Status</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $status_colors = [
                        'C'  => '#b6d7a8',
                        'CI' => '#b6f7a8',
                        'CE' => '#ffff00',
                        'NC' => '#e06666',
                        'V'  => '#93c47d',
                        'VC' => '#ffe599',
                        'NV' => '#e06666',
                    ];

                    $status_labels = [
                        'C'  => 'Unité Capitalisée',
                        'CI' => 'Unité Capitalisée par compensation interne',
                        'CE' => 'Unité Capitalisée par compensation globale',
                        'NC' => 'Unité Non Capitalisée',
                        'V'  => 'EM validée sans compensation',
                        'VC' => 'EM validée par compensation',
                        'NV' => 'EM Non validée',
                    ];
                @endphp

                @foreach($grouped_by_module as $module)
                    <tr class="table-secondary">
                        <td rowspan="{{ count($module['subjects']) + 1 }}">
                            <strong>{{ $module['module_name'] }}</strong>
                        </td>
                    </tr>

                    @foreach($module['subjects'] as $subject)
                        @php
                            $matiere_status = $subject['matiere_validation_case'];
                        @endphp
                        <tr>
                            <td>{{ $subject['matiere_nom'] }}</td>
                            <td>{{ $subject['matiere_credit'] }}</td>
                            <td>{{ number_format($subject['moyenne_matiere'], 2) }}</td>
                            <td style="background-color: {{ $status_colors[$matiere_status] }}">
                                {{ $status_labels[$matiere_status] }}
                            </td>
                        </tr>
                    @endforeach

                    @php
                        $module_status = $module['module_validation_case'];
                    @endphp

                    <tr style="font-weight: bold;">
                        <td colspan="3">Module Average: {{ number_format($module['moyenne_module'], 2) }}</td>
                        <td style="background-color: {{ $status_colors[$module_status] }}">
                            {{ $status_labels[$module_status] }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
