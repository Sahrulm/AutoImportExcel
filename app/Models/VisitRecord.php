<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class VisitRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama',
        'email',
        'nomor_hp',
        'kategori_instansi',
        'nama_instansi',
        'jumlah_peserta',
        'tanggal_kunjungan',
        'waktu_kunjungan',
        'bertemu_dengan',
        'keterangan',
        'status'
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'waktu_kunjungan' => 'datetime:H:i:s',
        'jumlah_peserta' => 'integer',
    ];

    // Mutator untuk memastikan tidak null
    public function setTanggalKunjunganAttribute($value)
    {
        $this->attributes['tanggal_kunjungan'] = $value ?: now()->format('Y-m-d');
    }

    public function setWaktuKunjunganAttribute($value)
    {
        $this->attributes['waktu_kunjungan'] = $value ?: '09:00:00';
    }

    // Accessor untuk format tanggal yang aman
    public function getFormattedTanggalKunjunganAttribute()
    {
        try {
            return $this->tanggal_kunjungan 
                ? Carbon::parse($this->tanggal_kunjungan)->translatedFormat('d F Y')
                : '-';
        } catch (\Exception $e) {
            return '-';
        }
    }

    public function getFormattedWaktuKunjunganAttribute()
    {
        try {
            return $this->waktu_kunjungan 
                ? date('H:i', strtotime($this->waktu_kunjungan))
                : '-';
        } catch (\Exception $e) {
            return '-';
        }
    }
}