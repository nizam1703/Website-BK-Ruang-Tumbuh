<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSession extends Model
{
    protected $fillable = [
        'class_room_id',
        'session_token',
        'nama_panggilan',
        'consent_given_at',
    ];

    protected $casts = [
        'consent_given_at' => 'datetime',
    ];

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class);
    }

    public function sectionLogs()
    {
        return $this->hasMany(SectionLog::class);
    }

    public function activityResponses()
    {
        return $this->hasMany(ActivityResponse::class);
    }

    public function journal()
    {
        return $this->hasOne(ReflectionJournal::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}