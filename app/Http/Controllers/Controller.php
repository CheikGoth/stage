<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

abstract class Controller
{
 public function insert_Validate_Elements() {


//     $results = DB::select("
//    SELECT 
//     m.id AS matiere_id, 
//     m.nom AS module, 
//     m.code AS code, 
//     m.module_id AS module_id,
//     m.credit, 
//     s.filiere AS filiere, 
//     s.niveaux AS niveaux, 
//     s.id AS student_id,

//     ROUND(
//         CASE 
//             WHEN 
//                 (COALESCE(MAX(CASE WHEN n.type_evaluation = 1 THEN n.note END), 0) * 0.4 + 
//                  COALESCE(MAX(CASE WHEN n.type_evaluation = 2 THEN n.note END), 0) * 0.6) < 10
//                 AND 
//                 COALESCE(MAX(CASE WHEN n.type_evaluation = 23 THEN n.note END), 0) > 
//                 COALESCE(MAX(CASE WHEN n.type_evaluation = 2 THEN n.note END), 0)
//             THEN 
//                 LEAST(
//                     COALESCE(MAX(CASE WHEN n.type_evaluation = 1 THEN n.note END), 0) * 0.4 + 
//                     COALESCE(MAX(CASE WHEN n.type_evaluation = 23 THEN n.note END), 0) * 0.6, 
//                     10
//                 )
//             ELSE 
//                 COALESCE(MAX(CASE WHEN n.type_evaluation = 1 THEN n.note END), 0) * 0.4 + 
//                 COALESCE(MAX(CASE WHEN n.type_evaluation = 2 THEN n.note END), 0) * 0.6
//         END, 
//         2
//     ) AS moyenne

// FROM notes n
// JOIN matieres m ON n.matiere_id = m.id 
// JOIN students s ON n.etudiant_id = s.id 
// JOIN modules ON m.module_id = modules.id  -- Ensure the modules table is joined

// GROUP BY m.id, m.nom, m.code, m.module_id, m.credit, s.filiere, s.niveaux, s.id;

// ");

// foreach ($results as $note) {
//     \App\Models\ValidationElement::create([
//         'module_id' => $note->module_id,
//         'student_id' => $note->student_id,  // Assuming you get student_id from $note
//         'matiere_id' => $note->matiere_id,
//         'moyenne_matiere' => $note->moyenne
//     ]);
// }
 return dd(DB::select("select * from validation_elements"));
 }
 
 
 
 
 
 
 
 
//  public function insert_Validate_Semestres()
// {
//     // Step 1: Fetch student validation data from the database
//     $result = DB::select("
//         SELECT 
//             students.id AS student_id,
//             matieres.nom AS matiere_nom,
//             matieres.credit AS matiere_credit,
//             validation_elements.moyenne_matiere,
//             modules.nom AS module_name
//         FROM validation_elements
//         INNER JOIN modules ON modules.id = validation_elements.module_id
//         INNER JOIN students ON students.id = validation_elements.student_id
//         INNER JOIN matieres ON matieres.id = validation_elements.matiere_id
//         WHERE students.id = 24
//         ORDER BY modules.nom, matieres.nom
//     ");

//     $grouped_by_module = [];
//     $total_credits = 0;
//     $validated_credits = 0;
//     $total_moyenne = 0;

//     // Step 2: Process each validation data row and group them by module
//     foreach ($result as $row) {
//         $moduleName = $row->module_name;

//         if (!isset($grouped_by_module[$moduleName])) {
//             $grouped_by_module[$moduleName] = [
//                 'module_name' => $moduleName,
//                 'subjects' => [],
//                 'total_credits' => 0,
//                 'total_weighted_moyenne' => 0,
//                 'has_subject_below_6' => false,
//             ];
//         }

//         // Add subject data to the respective module
//         $grouped_by_module[$moduleName]['subjects'][] = [
//             'matiere_nom' => $row->matiere_nom,
//             'matiere_credit' => $row->matiere_credit,
//             'moyenne_matiere' => $row->moyenne_matiere,
//         ];

//         // Update module total credits and weighted average
//         $grouped_by_module[$moduleName]['total_credits'] += $row->matiere_credit;
//         $grouped_by_module[$moduleName]['total_weighted_moyenne'] += $row->moyenne_matiere * $row->matiere_credit;

//         // Check if there is any subject below the threshold of 6
//         if ($row->moyenne_matiere < 6) {
//             $grouped_by_module[$moduleName]['has_subject_below_6'] = true;
//         }

//         // Update total credits and total weighted average across all modules
//         $total_credits += $row->matiere_credit;
//         $total_moyenne += $row->moyenne_matiere * $row->matiere_credit;
//     }

//     // Step 3: Validate each module based on the subjects within it
//     foreach ($grouped_by_module as &$module) {
//         // Calculate the module's average score
//         $module_moyenne = $module['total_credits'] > 0
//             ? $module['total_weighted_moyenne'] / $module['total_credits']
//             : 0;

//         $module['moyenne_module'] = $module_moyenne;

//         // Determine the validation case for the module
//         if ($module['has_subject_below_6']) {
//             $module['module_validation_case'] = 'NC'; // Not validated
//         } elseif ($module_moyenne >= 10) {
//             $module['module_validation_case'] = 'C'; // Validated
//             $validated_credits += $module['total_credits'];
//         } elseif ($module_moyenne >= 8) {
//             $module['module_validation_case'] = 'CI'; // Compensated
//             $validated_credits += $module['total_credits'];
//         } else {
//             $module['module_validation_case'] = 'NC'; // Not validated
//         }

//         // Step 4: Validate each subject and update credits based on subject validation
//         foreach ($module['subjects'] as &$subject) {
//             $subject['matiere_validation_case'] = $this->getMatiereValidationCase(
//                 $subject['moyenne_matiere'],
//                 $module['module_validation_case']
//             );

//             // If subject is valid (V or VC), add its credits to the validated credits
//             if (in_array($subject['matiere_validation_case'], ['V', 'VC']) && $module['module_validation_case'] === 'NC') {
//                 $validated_credits += $subject['matiere_credit'];
//             }
//         }

//         // Log module validation details for debugging
//         Log::info("Module validation details", [
//             'module_name' => $module['module_name'],
//             'module_moyenne' => number_format($module_moyenne, 2),
//             'module_validation_case' => $module['module_validation_case'],
//             'module_total_credits' => $module['total_credits'],
//             'current_total_validated_credits' => $validated_credits,
//         ]);
//     }

//     // Step 5: Calculate student average score
//     $student_moyenne = $total_credits > 0 ? $total_moyenne / $total_credits : 0;

//     // Log final validated credits count
//     Log::info("Final validated credits", ['validated_credits' => $validated_credits]);

//     // Step 6: Return the view with validation results
//     return view('testView', compact('grouped_by_module', 'total_credits', 'validated_credits', 'student_moyenne'));
// }

// Function to get the validation case for a subject based on its score and module validation
function getMatiereValidationCase($moyenne_matiere, $module_validation_case)
{
    if ($moyenne_matiere >= 10) {
        return 'V'; // Valid without compensation
    } elseif ($moyenne_matiere >= 6) {
        return in_array($module_validation_case, ['C', 'CI']) ? 'VC' : 'NV'; // Compensated if module is validated
    } else {
        return 'NV'; // Not valid
    }
}





}