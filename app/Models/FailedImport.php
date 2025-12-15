<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FailedImport extends Model
{
    use HasFactory;

    protected $fillable = [
        'import_log_id',
        'row_number',
        'field',
        'error_message',
        'row_data'
    ];

    protected $casts = [
        'row_data' => 'array',
    ];

    public function importLog()
    {
        return $this->belongsTo(ImportLog::class);
    }
}