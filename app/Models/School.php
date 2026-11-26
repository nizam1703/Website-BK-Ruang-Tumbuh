<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_sekolah',
        'kode_sekolah',
        'npsn',
        'alamat',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function konselor()
    {
        return $this->hasMany(User::class)->where('role', 'konselor');
    }

    public function classRooms()
    {
        return $this->hasMany(ClassRoom::class);
    }
}