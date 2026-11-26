<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['module_id', 'tipe', 'pertanyaan_atau_skenario', 'urutan'];

    public function module() { return $this->belongsTo(Module::class); }
    public function options() { return $this->hasMany(ActivityOption::class); }
    public function responses() { return $this->hasMany(ActivityResponse::class); }
}