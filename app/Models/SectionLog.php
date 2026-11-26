<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SectionLog extends Model
{
    protected $fillable = ['student_session_id', 'module_section_id', 'view_count'];
    public function studentSession() { return $this->belongsTo(StudentSession::class); }
    public function moduleSection() { return $this->belongsTo(ModuleSection::class); }
}