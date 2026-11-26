<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ClassPoll extends Model
{
    protected $fillable = ['class_room_id', 'student_session_id', 'pilihan_polling', 'pendapat_teks'];
    public function classRoom() { return $this->belongsTo(ClassRoom::class); }
    public function studentSession() { return $this->belongsTo(StudentSession::class); }
}