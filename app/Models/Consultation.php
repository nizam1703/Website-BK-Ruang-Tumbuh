<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = ['student_session_id', 'class_room_id', 'topik_singkat', 'lampirkan_jurnal', 'jadwal_tatap_muka', 'status'];
    protected $casts = ['lampirkan_jurnal' => 'boolean'];
    public function studentSession() { return $this->belongsTo(StudentSession::class); }
    public function classRoom() { return $this->belongsTo(ClassRoom::class); }
    public function messages() { return $this->hasMany(ConsultationMessage::class)->orderBy('created_at'); }
}