<?php

namespace App\Imports;

use App\Models\VisitRecord;
use App\Models\ImportLog;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class VisitRecordsImport implements ToCollection, WithHeadingRow
{
    private $importLogId;
    private $errors = [];
    private $successCount = 0;
    private $failedCount = 0;

    public function __construct($importLogId)
    {
        $this->importLogId = $importLogId;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            try {
                // Convert row to array
                $rowData = $row->toArray();
                
                // Normalize column names
                $normalizedData = $this->normalizeData($rowData);
                
                // Validate data
                $validationResult = $this->validateData($normalizedData, $index);
                
                if (!$validationResult['valid']) {
                    $this->logError($index, $validationResult['field'], $validationResult['message'], $rowData);
                    $this->failedCount++;
                    continue;
                }

                // Parse dates with null checking
                $tanggalKunjungan = $this->parseDate($normalizedData['tanggal_kunjungan']);
                $waktuKunjungan = $this->parseTime($normalizedData['waktu_kunjungan']);

                // Berikan nilai default jika parsing gagal
                if (!$tanggalKunjungan) {
                    $tanggalKunjungan = now()->format('Y-m-d');
                }
                
                if (!$waktuKunjungan) {
                    $waktuKunjungan = '09:00:00';
                }

                // Check for duplicates (optional)
                $isDuplicate = VisitRecord::where('email', $normalizedData['email'])
                    ->where('tanggal_kunjungan', $tanggalKunjungan)
                    ->where('waktu_kunjungan', $waktuKunjungan)
                    ->exists();

                if ($isDuplicate) {
                    $this->logError($index, 'duplicate', 'Data sudah ada dalam sistem', $rowData);
                    $this->failedCount++;
                    continue;
                }

                // Create record dengan null checking
                VisitRecord::create([
                    'nama' => $normalizedData['nama'] ?? 'Tidak Diketahui',
                    'email' => $normalizedData['email'] ?? 'noemail@example.com',
                    'nomor_hp' => $normalizedData['nomor_hp'] ?? '-',
                    'kategori_instansi' => $normalizedData['kategori_instansi'] ?? 'Lainnya',
                    'nama_instansi' => $normalizedData['nama_instansi'] ?? 'Tidak Diketahui',
                    'jumlah_peserta' => (int) ($normalizedData['jumlah_peserta'] ?? 1),
                    'tanggal_kunjungan' => $tanggalKunjungan,
                    'waktu_kunjungan' => $waktuKunjungan,
                    'bertemu_dengan' => $normalizedData['bertemu_dengan'] ?? '-',
                    'status' => 'terjadwal',
                    'keterangan' => $normalizedData['keterangan'] ?? null,
                ]);

                $this->successCount++;

            } catch (\Exception $e) {
                $this->logError($index, 'system', $e->getMessage(), $row->toArray() ?? []);
                $this->failedCount++;
            }
        }

        // Update import log
        $this->updateImportLog();
    }

    private function normalizeData($row)
    {
        $normalized = [];
        
        // Mapping kolom Excel ke kolom database
        $columnMapping = [
            'nama' => ['nama', 'name', 'nama lengkap', 'nama_peserta', 'peserta'],
            'email' => ['email', 'e-mail', 'email address', 'mail'],
            'nomor_hp' => ['nomor_hp', 'nomor hp', 'telepon', 'phone', 'no hp', 'no. hp', 'telephone', 'handphone'],
            'kategori_instansi' => ['kategori_instansi', 'kategori', 'jenis instansi', 'jenis_instansi', 'tipe instansi'],
            'nama_instansi' => ['nama_instansi', 'instansi', 'perusahaan', 'organisasi', 'institusi', 'sekolah'],
            'jumlah_peserta' => ['jumlah_peserta', 'peserta', 'jumlah', 'total peserta', 'total_peserta', 'jml_peserta'],
            'tanggal_kunjungan' => ['tanggal_kunjungan', 'tanggal', 'date', 'kunjungan tanggal', 'tgl_kunjungan'],
            'waktu_kunjungan' => ['waktu_kunjungan', 'waktu', 'jam', 'time', 'waktu kunjungan'],
            'bertemu_dengan' => ['bertemu_dengan', 'bertemu', 'kontak person', 'ditemui oleh', 'penanggung_jawab', 'pj'],
            'keterangan' => ['keterangan', 'catatan', 'note', 'notes']
        ];

        foreach ($columnMapping as $dbColumn => $excelColumns) {
            $normalized[$dbColumn] = null;
            
            foreach ($excelColumns as $excelColumn) {
                // Cek berbagai kemungkinan case
                $excelColumnLower = strtolower(str_replace([' ', '_', '-'], '', $excelColumn));
                $rowKeysLower = array_map(function($key) {
                    return strtolower(str_replace([' ', '_', '-'], '', $key));
                }, array_keys($row));
                
                $keyIndex = array_search($excelColumnLower, $rowKeysLower);
                
                if ($keyIndex !== false) {
                    $originalKey = array_keys($row)[$keyIndex];
                    $normalized[$dbColumn] = $row[$originalKey];
                    break;
                }
            }
        }

        return $normalized;
    }

    private function validateData($data, $rowIndex)
    {
        // Cek required fields
        $requiredFields = ['nama', 'email', 'nomor_hp', 'jumlah_peserta', 'tanggal_kunjungan', 'waktu_kunjungan'];
        
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                return [
                    'valid' => false,
                    'field' => $field,
                    'message' => 'Kolom ' . str_replace('_', ' ', $field) . ' harus diisi'
                ];
            }
        }

        // Validasi email
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return [
                'valid' => false,
                'field' => 'email',
                'message' => 'Format email tidak valid: ' . $data['email']
            ];
        }

        // Validasi jumlah peserta
        if (!is_numeric($data['jumlah_peserta']) || $data['jumlah_peserta'] < 1) {
            return [
                'valid' => false,
                'field' => 'jumlah_peserta',
                'message' => 'Jumlah peserta harus angka dan minimal 1'
            ];
        }

        // Validasi nomor HP (minimal 10 digit)
        $cleanPhone = preg_replace('/[^0-9]/', '', $data['nomor_hp']);
        if (strlen($cleanPhone) < 10) {
            return [
                'valid' => false,
                'field' => 'nomor_hp',
                'message' => 'Nomor HP harus minimal 10 digit'
            ];
        }

        return ['valid' => true];
    }

    private function parseDate($dateString)
    {
        if (empty($dateString)) return null;

        try {
            // Coba berbagai format
            $formats = [
                'Y-m-d',
                'd/m/Y',
                'd-m-Y',
                'm/d/Y',
                'Y/m/d',
                'd M Y',
                'd F Y',
                'Ymd',
                'dmY'
            ];

            foreach ($formats as $format) {
                $date = \DateTime::createFromFormat($format, $dateString);
                if ($date !== false) {
                    return $date->format('Y-m-d');
                }
            }

            // Coba parsing dengan Carbon sebagai fallback
            return Carbon::parse($dateString)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function parseTime($timeString)
    {
        if (empty($timeString)) return null;

        try {
            // Bersihkan string waktu
            $timeString = trim($timeString);
            
            // Coba berbagai format
            $formats = [
                'H:i',
                'H:i:s',
                'h:i A',
                'h:i a',
                'h.i A',
                'h.i'
            ];

            foreach ($formats as $format) {
                $time = \DateTime::createFromFormat($format, $timeString);
                if ($time !== false) {
                    return $time->format('H:i:s');
                }
            }

            // Coba parsing dengan Carbon
            return Carbon::parse($timeString)->format('H:i:s');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function logError($rowNumber, $field, $message, $rowData)
    {
        $error = [
            'row' => $rowNumber + 2, // +2 karena header + 1-based index
            'field' => $field,
            'message' => $message,
            'data' => $rowData
        ];

        $this->errors[] = $error;
    }

    private function updateImportLog()
    {
        $importLog = ImportLog::find($this->importLogId);
        if ($importLog) {
            $importLog->update([
                'success_rows' => $this->successCount,
                'failed_rows' => $this->failedCount,
                'errors' => json_encode($this->errors, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
            ]);
        }
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }

    public function getFailedCount()
    {
        return $this->failedCount;
    }
}