<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ActivityResponse extends Model
{
    protected $fillable = ['student_session_id', 'activity_id', 'activity_option_id', 'merasa_sulit'];
    protected $casts = ['merasa_sulit' => 'boolean'];
    public function studentSession() { return $this->belongsTo(StudentSession::class); }
    public function activity() { return $this->belongsTo(Activity::class); }
    public function option() { return $this->belongsTo(ActivityOption::class, 'activity_option_id'); }
}