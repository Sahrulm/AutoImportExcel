@extends('layouts.app')

@section('title', 'Detail Kunjungan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-info text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-eye me-2"></i>Detail Data Kunjungan
                    </h5>
                    <span class="badge bg-{{ $visitRecord->status }} fs-6">
                        {{ ucfirst($visitRecord->status) }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Nama Lengkap</th>
                                <td>: {{ $visitRecord->nama }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>: {{ $visitRecord->email }}</td>
                            </tr>
                            <tr>
                                <th>Nomor HP</th>
                                <td>: {{ $visitRecord->nomor_hp }}</td>
                            </tr>
                            <tr>
                                <th>Kategori Instansi</th>
                                <td>: 
                                    @if($visitRecord->kategori_instansi)
                                        <span class="badge bg-info">{{ $visitRecord->kategori_instansi }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Nama Instansi</th>
                                <td>: {{ $visitRecord->nama_instansi ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Jumlah Peserta</th>
                                <td>: {{ $visitRecord->jumlah_peserta }} orang</td>
                            </tr>
                            <tr>
                                <th>Tanggal Kunjungan</th>
                                <td>: 
                                    @if($visitRecord->tanggal_kunjungan)
                                        {{ \Carbon\Carbon::parse($visitRecord->tanggal_kunjungan)->translatedFormat('l, d F Y') }}
                                    @else
                                        <span class="text-danger">Tanggal tidak tersedia</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Waktu Kunjungan</th>
                                <td>: 
                                    @if($visitRecord->waktu_kunjungan)
                                        {{ date('H:i', strtotime($visitRecord->waktu_kunjungan)) }} WIB
                                    @else
                                        <span class="text-danger">Waktu tidak tersedia</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Bertemu Dengan</th>
                                <td>: {{ $visitRecord->bertemu_dengan ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Input</th>
                                <td>: {{ $visitRecord->created_at->translatedFormat('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($visitRecord->keterangan)
                <div class="mt-4">
                    <h6><i class="fas fa-sticky-note me-2"></i>Keterangan</h6>
                    <div class="card">
                        <div class="card-body">
                            {{ $visitRecord->keterangan }}
                        </div>
                    </div>
                </div>
                @endif

                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ route('visit-records.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
                    </a>
                    <div>
                        <a href="{{ route('visit-records.edit', $visitRecord) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Data
                        </a>
                        <a href="{{ route('visit-records.index') }}" class="btn btn-primary">
                            <i class="fas fa-list me-2"></i>Semua Data
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action History (Optional) -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Data</h6>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Dibuat pada</span>
                        <span>{{ $visitRecord->created_at->translatedFormat('d F Y H:i') }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Terakhir diupdate</span>
                        <span>{{ $visitRecord->updated_at->translatedFormat('d F Y H:i') }}</span>
                    </li>
                    @if($visitRecord->deleted_at)
                    <li class="list-group-item d-flex justify-content-between text-danger">
                        <span>Dihapus pada</span>
                        <span>{{ $visitRecord->deleted_at->translatedFormat('d F Y H:i') }}</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection