@extends('layouts.app')

@section('title', 'Data Kunjungan')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Kunjungan</h6>
                        <h3 class="card-title mb-0">{{ number_format($totalRecords) }}</h3>
                    </div>
                    <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Kunjungan Hari Ini</h6>
                        <h3 class="card-title mb-0">{{ number_format($todayVisits) }}</h3>
                    </div>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Akan Datang</h6>
                        <h3 class="card-title mb-0">{{ number_format($upcomingVisits) }}</h3>
                    </div>
                    <i class="fas fa-clock fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Import Excel</h6>
                        <a href="{{ url('/visit-records/import') }}" class="btn btn-light btn-sm mt-2">
                            <i class="fas fa-file-import me-1"></i> Import Data
                        </a>
                    </div>
                    <i class="fas fa-file-excel fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="fas fa-list me-2"></i>Daftar Kunjungan
            </h5>
            <div>
                <a href="{{ route('visit-records.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Baru
                </a>
                <a href="{{ route('visit-records.export') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-file-export me-1"></i> Export Excel
                </a>
            </div>
        </div>
    </div>
    
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('visit-records.index') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <label for="search" class="form-label">Pencarian</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Nama/Email/Instansi...">
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select select2" id="status" name="status">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $status)
                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="kategori_instansi" class="form-label">Kategori</label>
                <select class="form-select select2" id="kategori_instansi" name="kategori_instansi">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriInstansi as $kategori)
                    <option value="{{ $kategori }}" {{ request('kategori_instansi') == $kategori ? 'selected' : '' }}>
                        {{ $kategori }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" 
                       value="{{ request('tanggal_mulai') }}">
            </div>
            <div class="col-md-2">
                <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" 
                       value="{{ request('tanggal_selesai') }}">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
            </div>
        </form>

        <!-- Data Table -->
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Instansi</th>
                        <th>Jumlah</th>
                        <th>Tanggal & Waktu</th>
                        <th>Bertemu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visitRecords as $record)
                    <tr>
                        <td>{{ $loop->iteration + ($visitRecords->currentPage() - 1) * $visitRecords->perPage() }}</td>
                        <td>
                            <strong>{{ $record->nama ?? '-' }}</strong><br>
                            <small class="text-muted">{{ $record->nomor_hp ?? '-' }}</small>
                        </td>
                        <td>{{ $record->email ?? '-' }}</td>
                        <td>
                            @if($record->kategori_instansi)
                                <span class="badge bg-info">{{ $record->kategori_instansi }}</span><br>
                            @endif
                            <small>{{ $record->nama_instansi ?? '-' }}</small>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-secondary">{{ $record->jumlah_peserta ?? 0 }} orang</span>
                        </td>
                        <td>
                            @if($record->tanggal_kunjungan)
                                {{ $record->tanggal_kunjungan->translatedFormat('d F Y') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                            <br>
                            <small>
                                @if($record->waktu_kunjungan)
                                    {{ date('H:i', strtotime($record->waktu_kunjungan)) }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </small>
                        </td>
                        <td>{{ $record->bertemu_dengan ?? '-' }}</td>
                        <td>
                            @php
                                $statusColors = [
                                    'terjadwal' => 'primary',
                                    'selesai' => 'success',
                                    'dibatalkan' => 'danger'
                                ];
                                $color = $statusColors[$record->status ?? 'terjadwal'] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}">
                                {{ ucfirst($record->status ?? 'terjadwal') }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('visit-records.show', $record) }}" 
                                   class="btn btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('visit-records.edit', $record) }}" 
                                   class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('visit-records.destroy', $record) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Hapus data ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($visitRecords->hasPages())
        <div class="d-flex justify-content-center">
            {{ $visitRecords->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    .stat-card {
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .badge-primary { background-color: #0d6efd; }
    .badge-success { background-color: #198754; }
    .badge-danger { background-color: #dc3545; }
    .badge-secondary { background-color: #6c757d; }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2({
            placeholder: "Pilih...",
            allowClear: true,
            width: '100%'
        });

        // Date picker formatting
        $('.datepicker').attr('type', 'date');
    });
</script>
@endpush