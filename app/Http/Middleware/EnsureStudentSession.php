<?php

namespace App\Http\Middleware;

use App\Models\StudentSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = session('student_session_token');

        if (!$token) {
            return redirect()->route('home')->with('error', 'Silakan masukkan kode kelas dan nama panggilan terlebih dahulu.');
        }

        $studentSession = StudentSession::with('classRoom.module')
            ->where('session_token', $token)
            ->first();

        if (!$studentSession || !$studentSession->classRoom || !$studentSession->classRoom->is_active) {
            session()->forget('student_session_token');
            return redirect()->route('home')->with('error', 'Sesi kelas tidak ditemukan atau kelas sudah ditutup.');
        }

        // Bagikan data sesi konseli ke seluruh controller & view
        $request->attributes->set('student_session', $studentSession);
        view()->share('currentStudent', $studentSession);

        return $next($request);
    }
}