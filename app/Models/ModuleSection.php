<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ModuleSection extends Model
{
    protected $fillable = ['module_id', 'urutan', 'judul_bagian', 'konten_teks', 'gambar_path', 'gambar_alt', 'contoh_kasus'];

    public function module() { return $this->belongsTo(Module::class); }
    public function sectionLogs() { return $this->hasMany(SectionLog::class); }
}