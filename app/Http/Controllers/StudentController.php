<?php

namespace App\Http\Controllers;

use App\Enum\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Student;
use App\Models\Note;
class StudentController extends Controller
{
  
    public function unregister_student(Request $request)
    {

        // Get the perPage value from the request, defaulting to 10 if not provided
        $perPage = $request->get('perPage', 10);

        // Query to find students NOT in students_users
        $query = DB::table('students')
            ->leftJoin('students_users as su', 'students.id', '=', 'su.student_id')
            ->whereNull('su.student_id') // Filter students NOT in students_users
            ->select('students.nom', 'students.id', 'students.email');
        
        if ($perPage == 'all') {
            $unregister_students = $query->get();
        } else {
            $unregister_students = $query->paginate($perPage);
        }

        // Pass the paginated result to the view
        return view('unregister_student', compact('unregister_students', 'perPage'));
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
                        'role' => UserRole::User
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
        $matricule = $request->input('matricule', $matricules->first());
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
        return view('student_note', compact('notes', 'student', 'matricules', 'matricule', 'semestre', 'total_credits', 'moyenne_semestrielle', 'semestres'));
    }
    
    
    
    
    
    }
    
