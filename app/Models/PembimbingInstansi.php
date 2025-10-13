<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembimbingInstansi extends Model
{
    use HasFactory;

    protected $table = 'pembimbing_instansi';

    protected $fillable = ['user_id', 'peserta_id', 'bidang', 'telepon', 'foto'];

    // Relasi: Satu Pembimbing Instansi milik satu User (untuk login)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: Satu Pembimbing Instansi membimbing banyak Peserta
    public function peserta()
    {
        return $this->hasMany(Peserta::class, 'pembimbing_instansi_id');
    }
    // Relasi polymorphic untuk pesan yang dikirim oleh Pembimbing Instansi
    public function messagesSent()
    {
        return $this->morphMany(Message::class, 'sender');
    }

    // Relasi polymorphic untuk pesan yang diterima oleh Pembimbing Instansi
    public function messagesReceived()
    {
        return $this->morphMany(Message::class, 'receiver');
    }
}