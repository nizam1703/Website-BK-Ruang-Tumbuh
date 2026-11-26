<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['judul', 'deskripsi_tujuan', 'peta_belajar', 'panduan_fasilitasi', 'is_published'];
    protected $casts = ['is_published' => 'boolean'];

    public function sections() { return $this->hasMany(ModuleSection::class)->orderBy('urutan'); }
    public function activities() { return $this->hasMany(Activity::class)->orderBy('urutan'); }
    public function classRooms() { return $this->hasMany(ClassRoom::class); }
}