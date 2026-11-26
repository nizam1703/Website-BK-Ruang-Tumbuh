<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ConsultationMessage extends Model
{
    protected $fillable = ['consultation_id', 'sender_role', 'pesan'];
    public function consultation() { return $this->belongsTo(Consultation::class); }
}