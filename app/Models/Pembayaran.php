<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Pembayaran extends Model{
    use HasFactory;

    public const STATUS_BELUM_DIBAYAR = 'belum_dibayar';
    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    public const STATUS_LUNAS = 'lunas';
    public const STATUS_DITOLAK = 'ditolak' ;

    protected $table = 'pembayaran';
    protected $primaryKey = 'pembayaran_id';

    protected $fillable = [
        'booking_id',
        'psikolog_id',
        'jumlah',
        'bukti_pembayaran',
        'status_pembayaran',
        'alasan_penolakan',
        'diverifikasi_oleh',
        'diverifikasi_at',
    ];

    protected $casts = [
        'diverifikasi_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }

    public function psikolog()
    {
        return $this->belongsTo(Psikolog::class, 'psikolog_id', 'psikolog_id');
    }

    public function verifikator()
    {
        return $this->belongsTo(Psikolog::class, 'diverifikasi_oleh', 'psikolog_id');
    }
}
