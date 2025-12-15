{{-- Untuk create.blade.php dan edit.blade.php --}}

@extends('layouts.app')

@section('title', isset($visitRecord) ? 'Edit Data Kunjungan' : 'Tambah Data Kunjungan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header {{ isset($visitRecord) ? 'bg-warning' : 'bg-primary' }} text-white">
                <h5 class="card-title mb-0">
                    <i class="fas {{ isset($visitRecord) ? 'fa-edit' : 'fa-plus' }} me-2"></i>
                    {{ isset($visitRecord) ? 'Edit Data Kunjungan' : 'Tambah Data Kunjungan Baru' }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ isset($visitRecord) ? route('visit-records.update', $visitRecord) : route('visit-records.store') }}" 
                      method="POST">
                    @csrf
                    @if(isset($visitRecord))
                        @method('PUT')
                    @endif

                    <div class="row">
                        <!-- Kolom 1 -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" name="nama" value="{{ old('nama', $visitRecord->nama ?? '') }}" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $visitRecord->email ?? '') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nomor_hp" class="form-label">Nomor HP/Telepon <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('nomor_hp') is-invalid @enderror" 
                                       id="nomor_hp" name="nomor_hp" value="{{ old('nomor_hp', $visitRecord->nomor_hp ?? '') }}" required>
                                @error('nomor_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kategori_instansi" class="form-label">Kategori Instansi</label>
                                <select class="form-select @error('kategori_instansi') is-invalid @enderror" 
                                        id="kategori_instansi" name="kategori_instansi">
                                    <option value="">Pilih Kategori</option>
                                    <option value="Sekolah" {{ old('kategori_instansi', $visitRecord->kategori_instansi ?? '') == 'Sekolah' ? 'selected' : '' }}>Sekolah</option>
                                    <option value="Perguruan Tinggi" {{ old('kategori_instansi', $visitRecord->kategori_instansi ?? '') == 'Perguruan Tinggi' ? 'selected' : '' }}>Perguruan Tinggi</option>
                                    <option value="Perusahaan" {{ old('kategori_instansi', $visitRecord->kategori_instansi ?? '') == 'Perusahaan' ? 'selected' : '' }}>Perusahaan</option>
                                    <option value="Pemerintah" {{ old('kategori_instansi', $visitRecord->kategori_instansi ?? '') == 'Pemerintah' ? 'selected' : '' }}>Pemerintah</option>
                                    <option value="Organisasi" {{ old('kategori_instansi', $visitRecord->kategori_instansi ?? '') == 'Organisasi' ? 'selected' : '' }}>Organisasi</option>
                                    <option value="Lainnya" {{ old('kategori_instansi', $visitRecord->kategori_instansi ?? '') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('kategori_instansi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama_instansi" class="form-label">Nama Instansi</label>
                                <input type="text" class="form-control @error('nama_instansi') is-invalid @enderror" 
                                       id="nama_instansi" name="nama_instansi" value="{{ old('nama_instansi', $visitRecord->nama_instansi ?? '') }}">
                                @error('nama_instansi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Kolom 2 -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jumlah_peserta" class="form-label">Jumlah Peserta <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('jumlah_peserta') is-invalid @enderror" 
                                       id="jumlah_peserta" name="jumlah_peserta" min="1" max="100" 
                                       value="{{ old('jumlah_peserta', $visitRecord->jumlah_peserta ?? 1) }}" required>
                                @error('jumlah_peserta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" 
                                       id="tanggal_kunjungan" name="tanggal_kunjungan" 
                                       value="{{ old('tanggal_kunjungan', isset($visitRecord) ? $visitRecord->tanggal_kunjungan->format('Y-m-d') : date('Y-m-d')) }}" required>
                                @error('tanggal_kunjungan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="waktu_kunjungan" class="form-label">Waktu Kunjungan <span class="text-danger">*</span></label>
                                <input type="time" class="form-control @error('waktu_kunjungan') is-invalid @enderror" 
                                       id="waktu_kunjungan" name="waktu_kunjungan" 
                                       value="{{ old('waktu_kunjungan', isset($visitRecord) ? date('H:i', strtotime($visitRecord->waktu_kunjungan)) : '09:00') }}" required>
                                @error('waktu_kunjungan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="bertemu_dengan" class="form-label">Bertemu Dengan</label>
                                <input type="text" class="form-control @error('bertemu_dengan') is-invalid @enderror" 
                                       id="bertemu_dengan" name="bertemu_dengan" 
                                       value="{{ old('bertemu_dengan', $visitRecord->bertemu_dengan ?? '') }}">
                                @error('bertemu_dengan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if(isset($visitRecord))
                            <div class="mb-3">
                                <label for="status" class="form-label">Status Kunjungan</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                    <option value="terjadwal" {{ old('status', $visitRecord->status ?? '') == 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                                    <option value="selesai" {{ old('status', $visitRecord->status ?? '') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="dibatalkan" {{ old('status', $visitRecord->status ?? '') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @endif

                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan Tambahan</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                          id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $visitRecord->keterangan ?? '') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('visit-records.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn {{ isset($visitRecord) ? 'btn-warning' : 'btn-primary' }}">
                            <i class="fas {{ isset($visitRecord) ? 'fa-save' : 'fa-plus' }} me-2"></i>
                            {{ isset($visitRecord) ? 'Update Data' : 'Simpan Data' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Set minimum date to today for date input
    document.getElementById('tanggal_kunjungan').min = new Date().toISOString().split("T")[0];
</script>
@endsection