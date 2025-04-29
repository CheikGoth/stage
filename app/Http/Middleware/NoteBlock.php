<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enum\UserRole;

class NoteBlock
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // If user is not authenticated or not a Student, skip
        if (!$user || $user->role !== UserRole::Student) {
            return $next($request);
        }

        // Only apply the block if user is a "Student"
        $email = $user->email;
        $userMatricule = strstr($email, '@', true); // part before '@'

        $requestedMatricule = $request->query('matricule');

        if (!empty($requestedMatricule) && $userMatricule != $requestedMatricule) {
            return redirect()->back()
                ->withErrors(['matricule' => 'Matricule incorrect.']);
        }

        return $next($request);
    }
}
