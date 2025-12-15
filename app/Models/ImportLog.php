<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'total_rows',
        'success_rows',
        'failed_rows',
        'errors',
        'imported_by'
    ];

    protected $casts = [
        'errors' => 'array',
        'created_at' => 'datetime',
    ];

    // Relasi ke failed imports (jika menggunakan tabel terpisah)
    public function failedImports()
    {
        return $this->hasMany(FailedImport::class);
    }

    // Helper methods
    public function getSuccessPercentageAttribute()
    {
        if ($this->total_rows == 0) return 0;
        return round(($this->success_rows / $this->total_rows) * 100, 2);
    }

    public function getFailedPercentageAttribute()
    {
        if ($this->total_rows == 0) return 0;
        return round(($this->failed_rows / $this->total_rows) * 100, 2);
    }
}