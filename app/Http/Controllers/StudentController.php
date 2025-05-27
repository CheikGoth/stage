<?php

namespace App\Http\Controllers;

use App\Enum\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Models\Note;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
class StudentController extends Controller
{
  
    public function unregister_student(Request $request)
    {

        if ($request->ajax()) {

            $unregister_students = DB::select("
                SELECT students.nom, students.id, students.email
                FROM students
                LEFT JOIN students_users AS su ON students.id = su.student_id
                WHERE su.student_id IS NULL
            ");
            
            return DataTables::of($unregister_students)
                ->addIndexColumn()
                ->addColumn('checkbox', function($row) {
                    return '<input type="checkbox" class="select-row" data-id="' . $row->id . '">';
                })
                ->addColumn('action', function($row) {
                    return '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';
                })
                ->rawColumns(['checkbox', 'action'])
                ->make(true);
        
            }
        // Pass the paginated result to the view
        return view('unregister_student');
    }
    



    public function create_students(Request $request)
    {
        // Validate if student IDs are passed
        $studentIds = $request->input('student_ids');
        if (!$studentIds || empty($studentIds)) {
            return redirect()->back()->with('error', 'No students selected.');
        }
    
        $createdUsers = 0; // Counter for successfully created users
    
        // Loop through selected students and create users for each
        foreach ($studentIds as $studentId) {
            // Retrieve student by ID
            $student = DB::table('students')->where('id', $studentId)->first();
    
            if ($student) {
                // Check if email already exists in the users table
                $existingUser = DB::table('users')->where('email', $student->email)->first();
                
                if (!$existingUser) {
                    // Create the password by concatenating matricule and name
                    $password = bcrypt($student->matricule . $student->nom);
            
                    // Insert into the users table and get the inserted ID
                    $userId = DB::table('users')->insertGetId([
                        'name' => $student->nom,
                        'email' => $student->email,
                        'password' => $password,
                        'role' => UserRole::Student
                    ]);
            
                    // Insert into students_users table
                    DB::table('students_users')->insert([
                        'student_id' => $studentId,
                        'user_id' => $userId
                    ]);
    
                    $createdUsers++; // Increment count only when a user is created
                }
            }
        }
    
        // Redirect back with success or warning message
        if ($createdUsers > 0) {
            return redirect()->route('students.unregister')->with('success', "$createdUsers users created successfully!");
        } else {
            return redirect()->route('students.unregister')->with('warning', 'No new users were created. All selected students are already registered.');
        }
    }
    public function getStudentNote(Request $request) {
        // Fetch all matricules
        $matricules = Student::pluck('matricule');
        
        // Get selected matricule & semestre (default to first student and semestre 4)
        $matricule = $request->input('matricule');

        $semestre = $request->input('semestre', 4);
        
        // Fetch student details
        $student = Student::where('matricule', $matricule)->first();
        $semestres = DB::select("SELECT DISTINCT semestre FROM matieres");
        
        // Fetch student grades for selected semestre and convert to collection
        $notes = collect(DB::select("
            SELECT 
                m.id AS module_id, 
                m.nom AS module, 
                m.code AS code, 
                m.credit, 
                s.filiere AS filiere, 
                s.niveaux AS niveaux, 
                m.id AS matiere_id,   -- Added matiere_id here
    
                -- Calculate Moyenne considering Rattrapage if needed
                ROUND(
                    CASE 
                        -- If the original moyenne < 10 and rattrapage > exam, use rattrapage
                        WHEN 
                            (COALESCE(MAX(CASE WHEN n.type_evaluation = 1 THEN n.note END), 0) * 0.4 + 
                             COALESCE(MAX(CASE WHEN n.type_evaluation = 2 THEN n.note END), 0) * 0.6) < 10
                            AND 
                            COALESCE(MAX(CASE WHEN n.type_evaluation = 23 THEN n.note END), 0) > 
                            COALESCE(MAX(CASE WHEN n.type_evaluation = 2 THEN n.note END), 0)
                        THEN 
                            LEAST(
                                COALESCE(MAX(CASE WHEN n.type_evaluation = 1 THEN n.note END), 0) * 0.4 + 
                                COALESCE(MAX(CASE WHEN n.type_evaluation = 23 THEN n.note END), 0) * 0.6, 
                                10 -- Ensure moyenne after rattrapage does not exceed 10
                            )
    
                        -- Otherwise, use the regular calculation
                        ELSE 
                            COALESCE(MAX(CASE WHEN n.type_evaluation = 1 THEN n.note END), 0) * 0.4 + 
                            COALESCE(MAX(CASE WHEN n.type_evaluation = 2 THEN n.note END), 0) * 0.6
                    END, 
                    2
                ) AS moyenne
    
            FROM notes n
            JOIN matieres m ON n.matiere_id = m.id 
            JOIN students s ON n.etudiant_id = s.id
            WHERE s.matricule = ? 
            AND m.semestre = ?
            GROUP BY m.id, m.nom, m.code, m.credit, s.filiere, s.niveaux;
        ", [$matricule, $semestre]));
        
        // Insert moyennes into validation_elements table, but prevent duplicates
        // foreach ($notes as $note) {
        //     \App\Models\ValidationElement::Create(
        //         [
        //             'module_id' => $note->module_id,  // Ensure unique combination
        //             'student_id' => $student->id,     // Ensure the combination is unique
        //             'matiere_id' => $note->matiere_id,
        //             'moyenne_matiere' => $note->moyenne
        //         ]
        //     );
        // }
        
        // Calculate total credits (only count credits if moyenne >= 10)
        $total_credits = $notes->sum(function ($note) {
            return $note->moyenne >= 10 ? $note->credit : 0;
        });
        
        // Calculate moyenne semestrielle
        $moyenne_semestrielle = $notes->avg('moyenne');
        
        // Return view with notes and other data
        // return view('student_note', compact('notes', 'student', 'matricules', 'matricule', 'semestre', 'total_credits', 'moyenne_semestrielle', 'semestres'));
   return 1;
    }
    
  

 public function insert_Validate_Elements() {


    $results = DB::select("
   SELECT 
    m.id AS matiere_id, 
    m.nom AS module, 
    m.code AS code, 
    m.module_id AS module_id,
    m.credit, 
    s.filiere AS filiere, 
    s.niveaux AS niveaux, 
    s.id AS student_id,

    ROUND(
        CASE 
            WHEN 
                (COALESCE(MAX(CASE WHEN n.type_evaluation = 1 THEN n.note END), 0) * 0.4 + 
                 COALESCE(MAX(CASE WHEN n.type_evaluation = 2 THEN n.note END), 0) * 0.6) < 10
                AND 
                COALESCE(MAX(CASE WHEN n.type_evaluation = 23 THEN n.note END), 0) > 
                COALESCE(MAX(CASE WHEN n.type_evaluation = 2 THEN n.note END), 0)
            THEN 
                LEAST(
                    COALESCE(MAX(CASE WHEN n.type_evaluation = 1 THEN n.note END), 0) * 0.4 + 
                    COALESCE(MAX(CASE WHEN n.type_evaluation = 23 THEN n.note END), 0) * 0.6, 
                    10
                )
            ELSE 
                COALESCE(MAX(CASE WHEN n.type_evaluation = 1 THEN n.note END), 0) * 0.4 + 
                COALESCE(MAX(CASE WHEN n.type_evaluation = 2 THEN n.note END), 0) * 0.6
        END, 
        2
    ) AS moyenne

FROM notes n
JOIN matieres m ON n.matiere_id = m.id 
JOIN students s ON n.etudiant_id = s.id 
JOIN modules ON m.module_id = modules.id  -- Ensure the modules table is joined

GROUP BY m.id, m.nom, m.code, m.module_id, m.credit, s.filiere, s.niveaux, s.id;

");

foreach ($results as $note) {
    \App\Models\ValidationElement::create([
        'module_id' => $note->module_id,
        'student_id' => $note->student_id,  // Assuming you get student_id from $note
        'matiere_id' => $note->matiere_id,
        'moyenne_matiere' => $note->moyenne
    ]);
}
 return dd(DB::select("select * from validation_elements"));
 }
public function insert_Validate_Semestres(Request $request)
{
    $matricule = $request->input('matricule');
    $semestre = $request->input('semestre', 1);

    if (!$matricule) {
        return view('testNote', [
            'grouped_by_module' => [],
            'student' => null,
            'total_credits' => 0,
            'validated_credits' => 0,
            'student_moyenne' => 0,
            'matricule' => null,
            'semestre' => $semestre,
        ]);
    }

    $student = Student::where('matricule', $matricule)->first();

    if (!$student) {
        return redirect()->route('students.notes')->with('error', 'Matricule introuvable.');
    }

    $result = DB::select("
        SELECT 
            students.id AS student_id,
            matieres.nom AS matiere_nom,
            matieres.credit AS matiere_credit,
            validation_elements.moyenne_matiere,
            modules.nom AS module_name
        FROM validation_elements
        INNER JOIN modules ON modules.id = validation_elements.module_id
        INNER JOIN students ON students.id = validation_elements.student_id
        INNER JOIN matieres ON matieres.id = validation_elements.matiere_id
        WHERE students.matricule = ?
        AND matieres.semestre = ?
        ORDER BY modules.nom, matieres.nom
    ", [$matricule, $semestre]);

    $grouped_by_module = [];
    $total_credits = 0;
    $validated_credits = 0;
    $total_moyenne = 0;

    foreach ($result as $row) {
        $moduleName = $row->module_name;

        if (!isset($grouped_by_module[$moduleName])) {
            $grouped_by_module[$moduleName] = [
                'module_name' => $moduleName,
                'subjects' => [],
                'total_credits' => 0,
                'total_weighted_moyenne' => 0,
                'has_subject_below_6' => false,
            ];
        }

        $grouped_by_module[$moduleName]['subjects'][] = [
            'matiere_nom' => $row->matiere_nom,
            'matiere_credit' => $row->matiere_credit,
            'moyenne_matiere' => $row->moyenne_matiere,
        ];

        $grouped_by_module[$moduleName]['total_credits'] += $row->matiere_credit;
        $grouped_by_module[$moduleName]['total_weighted_moyenne'] += $row->moyenne_matiere * $row->matiere_credit;

        if ($row->moyenne_matiere < 6) {
            $grouped_by_module[$moduleName]['has_subject_below_6'] = true;
        }

        $total_credits += $row->matiere_credit;
        $total_moyenne += $row->moyenne_matiere * $row->matiere_credit;
    }

    foreach ($grouped_by_module as &$module) {
        $module_moyenne = $module['total_credits'] > 0
            ? $module['total_weighted_moyenne'] / $module['total_credits']
            : 0;

        $module['moyenne_module'] = $module_moyenne;

        // Determine module validation
        if ($module['has_subject_below_6']) {
            $module['module_validation_case'] = 'NC';
        } elseif ($module_moyenne >= 10) {
            $module['module_validation_case'] = 'C';
            $validated_credits += $module['total_credits'];
        } elseif ($module_moyenne >= 8) {
            $module['module_validation_case'] = 'CI';
            $validated_credits += $module['total_credits'];
        } else {
            $module['module_validation_case'] = 'NC';
        }

        // Now handle per-subject validation with VC logic
        foreach ($module['subjects'] as &$subject) {
            $subject['matiere_validation_case'] = $this->getMatiereValidationCase(
                $subject['moyenne_matiere'],
                $module['module_validation_case']
            );

            // If module is not validated but subject is, add credit
            if (
                in_array($subject['matiere_validation_case'], ['V', 'VC']) &&
                $module['module_validation_case'] === 'NC'
            ) {
                $validated_credits += $subject['matiere_credit'];
            }
        }
    }

    $student_moyenne = $total_credits > 0 ? $total_moyenne / $total_credits : 0;

    return view('testNote', compact(
        'grouped_by_module',
        'total_credits',
        'validated_credits',
        'student_moyenne',
        'student',
        'matricule',
        'semestre'
    ));
}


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
    
