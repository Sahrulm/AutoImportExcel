<?php

namespace App\Http\Controllers;

use App\Models\VisitRecord;
use App\Models\ImportLog;
use App\Imports\VisitRecordsImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class VisitRecordController extends Controller
{
    // Menampilkan semua data
    public function index(Request $request)
    {
        $query = VisitRecord::query();
        
        // Filter pencarian
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_instansi', 'like', '%' . $request->search . '%')
                  ->orWhere('bertemu_dengan', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter kategori instansi
        if ($request->filled('kategori_instansi')) {
            $query->where('kategori_instansi', $request->kategori_instansi);
        }
        
        // Filter tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->where('tanggal_kunjungan', '>=', $request->tanggal_mulai);
        }
        
        if ($request->filled('tanggal_selesai')) {
            $query->where('tanggal_kunjungan', '<=', $request->tanggal_selesai);
        }
        
        // Sorting
        $sort = $request->get('sort', 'tanggal_kunjungan');
        $direction = $request->get('direction', 'desc');
        $query->orderBy($sort, $direction);
        
        $visitRecords = $query->paginate(20);
        
        // Statistics
        $today = Carbon::today();
        $totalRecords = VisitRecord::count();
        $todayVisits = VisitRecord::whereDate('tanggal_kunjungan', $today)->count();
        $upcomingVisits = VisitRecord::where('status', 'terjadwal')
            ->where('tanggal_kunjungan', '>=', $today)
            ->count();
        
        // Data untuk filter dropdown
        $kategoriInstansi = VisitRecord::select('kategori_instansi')
            ->whereNotNull('kategori_instansi')
            ->distinct()
            ->pluck('kategori_instansi');
        
        $statuses = ['terjadwal', 'selesai', 'dibatalkan'];
        
        return view('visit-records.index', compact(
            'visitRecords',
            'totalRecords',
            'todayVisits',
            'upcomingVisits',
            'kategoriInstansi',
            'statuses'
        ));
    }
    
    // Form tambah data manual
    public function create()
    {
        return view('visit-records.create');
    }
    
    // Simpan data manual
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nomor_hp' => 'required|string|max:20',
            'kategori_instansi' => 'nullable|string|max:100',
            'nama_instansi' => 'nullable|string|max:255',
            'jumlah_peserta' => 'required|integer|min:1|max:1000',
            'tanggal_kunjungan' => 'required|date',
            'waktu_kunjungan' => 'required|date_format:H:i',
            'bertemu_dengan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);
        
        VisitRecord::create($validated);
        
        return redirect()->route('visit-records.index')
            ->with('success', 'Data kunjungan berhasil ditambahkan.');
    }
    
    // Detail data - PERBAIKAN: Tambah null checking
    public function show($id)
    {
        $visitRecord = VisitRecord::findOrFail($id);
        
        // Tambahkan default jika null
        if (!$visitRecord->tanggal_kunjungan) {
            $visitRecord->tanggal_kunjungan = now();
        }
        
        return view('visit-records.show', compact('visitRecord'));
    }
    
    // Form edit - PERBAIKAN: Tambah null checking
    public function edit($id)
    {
        $visitRecord = VisitRecord::findOrFail($id);
        
        // Tambahkan default jika null
        if (!$visitRecord->tanggal_kunjungan) {
            $visitRecord->tanggal_kunjungan = now();
        }
        
        return view('visit-records.edit', compact('visitRecord'));
    }
    
    // Update data
    public function update(Request $request, $id)
    {
        $visitRecord = VisitRecord::findOrFail($id);
        
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nomor_hp' => 'required|string|max:20',
            'kategori_instansi' => 'nullable|string|max:100',
            'nama_instansi' => 'nullable|string|max:255',
            'jumlah_peserta' => 'required|integer|min:1|max:1000',
            'tanggal_kunjungan' => 'required|date',
            'waktu_kunjungan' => 'required|date_format:H:i',
            'bertemu_dengan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:terjadwal,selesai,dibatalkan',
        ]);
        
        $visitRecord->update($validated);
        
        return redirect()->route('visit-records.show', $visitRecord)
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }
    
    // Hapus data
    public function destroy($id)
    {
        $visitRecord = VisitRecord::findOrFail($id);
        $visitRecord->delete();
        
        return redirect()->route('visit-records.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }
    
    // Form import Excel
    public function importForm()
    {
        return view('visit-records.import');
    }
    
    // Proses import Excel - PERBAIKAN: Tambah error handling lebih detail
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);
        
        try {
            // Buat log import
            $importLog = ImportLog::create([
                'filename' => $request->file('file')->getClientOriginalName(),
                'total_rows' => 0,
                'success_rows' => 0,
                'failed_rows' => 0,
                'imported_by' => Auth::check() ? Auth::user()->name : 'Guest',
            ]);
            
            // Hitung total rows
            $data = Excel::toArray([], $request->file('file'));
            
            if (empty($data) || empty($data[0])) {
                $importLog->update(['errors' => 'File Excel kosong atau tidak valid']);
                return back()->with('error', 'File Excel kosong atau tidak valid');
            }
            
            $totalRows = count($data[0]) - 1; // Exclude header
            $importLog->update(['total_rows' => $totalRows]);
            
            // Proses import
            Excel::import(new VisitRecordsImport($importLog->id), $request->file('file'));
            
            // Refresh data log
            $importLog->refresh();
            
            $message = "Import selesai! {$importLog->success_rows} data berhasil, {$importLog->failed_rows} gagal.";
            $type = $importLog->failed_rows > 0 ? 'warning' : 'success';
            
            return redirect()->route('visit-records.index')
                ->with($type, $message)
                ->with('import_log', $importLog);
                
        } catch (\Exception $e) {
            \Log::error('Import error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    // Download template Excel
    public function downloadTemplate()
    {
        $templatePath = storage_path('app/templates/template_import.xlsx');
        
        if (!file_exists($templatePath)) {
            $this->generateTemplate();
        }
        
        return response()->download($templatePath, 'template_import_kunjungan.xlsx');
    }
    
    // Generate template Excel
    private function generateTemplate()
    {
        // Buat folder templates jika belum ada
        $templateDir = storage_path('app/templates');
        if (!is_dir($templateDir)) {
            mkdir($templateDir, 0777, true);
        }
        
        $templatePath = $templateDir . '/template_import.xlsx';
        
        // Data untuk template
        $data = [
            ['NAMA', 'EMAIL', 'NOMOR_HP', 'KATEGORI_INSTANSI', 'NAMA_INSTANSI', 'JUMLAH_PESERTA', 'TANGGAL_KUNJUNGAN', 'WAKTU_KUNJUNGAN', 'BERTEMU_DENGAN', 'KETERANGAN'],
            ['John Doe', 'john@example.com', '081234567890', 'Sekolah', 'SMA Negeri 1', '25', '2024-12-20', '09:00', 'Bapak Guru', 'Study tour kelas 12'],
            ['Jane Smith', 'jane@example.com', '081298765432', 'Perusahaan', 'PT. Contoh Indonesia', '5', '2024-12-21', '14:30', 'Ibu Manager', 'Meeting kerjasama'],
            ['Ahmad Fauzi', 'ahmad@company.com', '085712345678', 'Pemerintah', 'Dinas Pendidikan', '10', '2024-12-22', '10:00', 'Kepala Dinas', 'Koordinasi program'],
        ];
        
        // Buat spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Isi data
        $sheet->fromArray($data, null, 'A1');
        
        // Style header
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F81BD']
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ]
        ];
        
        $sheet->getStyle('A1:J1')->applyFromArray($headerStyle);
        
        // Auto size columns
        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        // Simpan file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($templatePath);
    }
    
    // Export data ke Excel - PERBAIKAN: Tambah null checking
    public function export(Request $request)
    {
        $query = VisitRecord::query();
        
        // Filter untuk export
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('kategori_instansi')) {
            $query->where('kategori_instansi', $request->kategori_instansi);
        }
        
        if ($request->filled('tanggal_mulai')) {
            $query->where('tanggal_kunjungan', '>=', $request->tanggal_mulai);
        }
        
        if ($request->filled('tanggal_selesai')) {
            $query->where('tanggal_kunjungan', '<=', $request->tanggal_selesai);
        }
        
        $records = $query->get();
        
        $exportData = [];
        
        // Header
        $exportData[] = [
            'Nama',
            'Email',
            'Nomor HP',
            'Kategori Instansi',
            'Nama Instansi',
            'Jumlah Peserta',
            'Tanggal Kunjungan',
            'Waktu Kunjungan',
            'Bertemu Dengan',
            'Status',
            'Keterangan',
            'Tanggal Input'
        ];
        
        // Data dengan null checking
        foreach ($records as $record) {
            $exportData[] = [
                $record->nama ?? '',
                $record->email ?? '',
                $record->nomor_hp ?? '',
                $record->kategori_instansi ?? '',
                $record->nama_instansi ?? '',
                $record->jumlah_peserta ?? 0,
                $record->tanggal_kunjungan ? $record->tanggal_kunjungan->format('d/m/Y') : '',
                $record->waktu_kunjungan ? date('H:i', strtotime($record->waktu_kunjungan)) : '',
                $record->bertemu_dengan ?? '',
                ucfirst($record->status ?? 'terjadwal'),
                $record->keterangan ?? '',
                $record->created_at->format('d/m/Y H:i')
            ];
        }
        
        $filename = 'data_kunjungan_' . date('Ymd_His') . '.xlsx';
        
        return Excel::download(new class($exportData) {
            private $data;
            
            public function __construct($data)
            {
                $this->data = $data;
            }
            
            public function array(): array
            {
                return $this->data;
            }
        }, $filename);
    }
}