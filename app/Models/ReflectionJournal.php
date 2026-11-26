<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ReflectionJournal extends Model
{
    protected $fillable = ['student_session_id', 'sudah_dipahami', 'masih_sulit', 'langkah_berikutnya', 'is_shared_to_counselor'];
    protected $casts = ['is_shared_to_counselor' => 'boolean'];
    public function studentSession() { return $this->belongsTo(StudentSession::class); }
}