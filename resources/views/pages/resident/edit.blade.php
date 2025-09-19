@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Ubah Data Anak</h1>
</div>

<div class="row">
    <div class="col">
        <form action="{{ route('residents.update', $resident->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card">
                <div class="card-body">

                    {{-- NIS --}}
                    <div class="form-group mb-3">
                        <label for="nis">NIS</label>
                        <input type="text" name="nis" id="nis" 
                               class="form-control @error('nis') is-invalid @enderror"
                               value="{{ old('nis', $resident->nis) }}">
                        @error('nis')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nama Lengkap --}}
                    <div class="form-group mb-3">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" 
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $resident->nama) }}" required>
                        @error('nama')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nama Panggilan --}}
                    <div class="form-group mb-3">
                        <label for="panggilan">Nama Panggilan</label>
                        <input type="text" name="panggilan" id="panggilan" 
                               class="form-control @error('panggilan') is-invalid @enderror"
                               value="{{ old('panggilan', $resident->panggilan) }}">
                        @error('panggilan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="form-group mb-3">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="jenis_kelamin"
                                class="form-control @error('jenis_kelamin') is-invalid @enderror">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $resident->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $resident->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tempat Lahir --}}
                    <div class="form-group mb-3">
                        <label for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir"
                               class="form-control @error('tempat_lahir') is-invalid @enderror"
                               value="{{ old('tempat_lahir', $resident->tempat_lahir) }}">
                        @error('tempat_lahir')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div class="form-group mb-3">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                               class="form-control @error('tanggal_lahir') is-invalid @enderror"
                               value="{{ old('tanggal_lahir', $resident->tanggal_lahir) }}">
                        @error('tanggal_lahir')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Anak Ke --}}
                    <div class="form-group mb-3">
                        <label for="anak_ke">Anak Ke-</label>
                        <input type="number" name="anak_ke" id="anak_ke"
                               class="form-control @error('anak_ke') is-invalid @enderror"
                               value="{{ old('anak_ke', $resident->anak_ke) }}">
                        @error('anak_ke')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Agama --}}
                    <div class="form-group mb-3">
                        <label for="agama">Agama</label>
                        <input type="text" name="agama" id="agama"
                               class="form-control @error('agama') is-invalid @enderror"
                               value="{{ old('agama', $resident->agama) }}">
                        @error('agama')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nama Ayah --}}
                    <div class="form-group mb-3">
                        <label for="nama_ayah">Nama Ayah</label>
                        <input type="text" name="nama_ayah" id="nama_ayah"
                               class="form-control @error('nama_ayah') is-invalid @enderror"
                               value="{{ old('nama_ayah', $resident->nama_ayah) }}">
                        @error('nama_ayah')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nama Ibu --}}
                    <div class="form-group mb-3">
                        <label for="nama_ibu">Nama Ibu</label>
                        <input type="text" name="nama_ibu" id="nama_ibu"
                               class="form-control @error('nama_ibu') is-invalid @enderror"
                               value="{{ old('nama_ibu', $resident->nama_ibu) }}">
                        @error('nama_ibu')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Pekerjaan Orang Tua --}}
                    <div class="form-group mb-3">
                        <label for="pekerjaan_ortu">Pekerjaan Orang Tua</label>
                        <input type="text" name="pekerjaan_ortu" id="pekerjaan_ortu"
       class="form-control @error('pekerjaan_ortu') is-invalid @enderror"
       value="{{ old('pekerjaan_ortu', $resident->pekerjaan_ortu) }}">

                        @error('pekerjaan_ortu')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="form-group mb-3">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="3"
                                  class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $resident->alamat) }}</textarea>
                        @error('alamat')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- NIK Anak --}}
                    <div class="form-group mb-3">
                        <label for="nik_anak">NIK Anak</label>
                        <input type="text" name="nik_anak" id="nik_anak"
                               class="form-control @error('nik_anak') is-invalid @enderror"
                               value="{{ old('nik_anak', $resident->nik_anak) }}">
                        @error('nik_anak')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="card-footer">
                    <div class="d-flex justify-content-end" style="gap:10px;">
                        <a href="{{ route('residents.index') }}" class="btn btn-outline-secondary">Kembali</a>
                        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection
