<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    protected $fillable = [
        'konselor_id',
        'school_id',
        'module_id',
        'nama_kelas',
        'kode_kelas',
        'pin_akses',
        'pertanyaan_pemantik',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function konselor()
    {
        return $this->belongsTo(User::class, 'konselor_id');
    }

    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    public function studentSessions()
    {
        return $this->hasMany(StudentSession::class);
    }

    public function polls()
    {
        return $this->hasMany(ClassPoll::class);
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}