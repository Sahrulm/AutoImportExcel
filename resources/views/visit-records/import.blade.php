@extends('layouts.app')

@section('title', 'Import Data dari Excel')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-import me-2"></i>Import Data Kunjungan dari Excel
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle me-2"></i>Petunjuk Import</h6>
                    <ol class="mb-0">
                        <li>Download template Excel terlebih dahulu</li>
                        <li>Isi data sesuai format template</li>
                        <li>Upload file Excel yang sudah diisi</li>
                        <li>Sistem akan memvalidasi data sebelum disimpan</li>
                    </ol>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <i class="fas fa-file-excel fa-4x text-success mb-3"></i>
                                <h5>Download Template</h5>
                                <p>Template sudah disesuaikan dengan format yang diperlukan</p>
                                <a href="{{ route('visit-records.template') }}" class="btn btn-success">
                                    <i class="fas fa-download me-2"></i>Download Template
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Format Kolom yang Diperlukan:</h6>
                                <ul class="mb-0">
                                    <li><strong>nama</strong> (wajib)</li>
                                    <li><strong>email</strong> (wajib)</li>
                                    <li><strong>nomor_hp</strong> (wajib)</li>
                                    <li><strong>kategori_instansi</strong></li>
                                    <li><strong>nama_instansi</strong></li>
                                    <li><strong>jumlah_peserta</strong> (wajib)</li>
                                    <li><strong>tanggal_kunjungan</strong> (wajib)</li>
                                    <li><strong>waktu_kunjungan</strong> (wajib)</li>
                                    <li><strong>bertemu_dengan</strong></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('visit-records.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="file" class="form-label">
                            <strong>Pilih File Excel</strong>
                        </label>
                        <div class="input-group">
                            <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                   id="file" name="file" accept=".xlsx,.xls,.csv" required>
                            <button class="btn btn-outline-secondary" type="button" 
                                    onclick="document.getElementById('file').value=''">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            Format yang didukung: .xlsx, .xls, .csv (Max: 10MB)
                        </small>
                    </div>

                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Perhatian</h6>
                        <ul class="mb-0">
                            <li>Pastikan format tanggal sesuai (YYYY-MM-DD atau DD/MM/YYYY)</li>
                            <li>Format waktu menggunakan 24 jam (HH:MM)</li>
                            <li>Email harus unik dan valid</li>
                            <li>Jumlah peserta harus angka</li>
                            <li>Data duplikat akan diabaikan</li>
                        </ul>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('visit-records.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-2"></i>Upload & Import Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection