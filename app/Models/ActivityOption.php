<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ActivityOption extends Model
{
    protected $fillable = ['activity_id', 'teks_pilihan', 'jenis_langkah', 'umpan_balik', 'is_expected'];
    protected $casts = ['is_expected' => 'boolean'];

    public function activity() { return $this->belongsTo(Activity::class); }
}