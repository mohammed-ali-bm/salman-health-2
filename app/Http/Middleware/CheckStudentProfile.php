<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStudentProfile
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only check authenticated students
        if ($request->user('student')) {
            $student = $request->user('student');
            
            // Allow access to profile completion routes
            $allowedRoutes = [
                'student.details.edit',
                'student.details.update',
                'student.logout'
            ];
            
            if (!in_array($request->route()->getName(), $allowedRoutes)) {
                // Check if profile is incomplete
                if (!$student->hasCompletedProfile()) {
                    return redirect()
                        ->route('student.details.edit')
                        ->with('info', 'يرجى إكمال بياناتك الشخصية أولاً للمتابعة');
                }
            }
        }

        return $next($request);
    }
}