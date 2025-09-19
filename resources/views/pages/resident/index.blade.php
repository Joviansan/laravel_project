@extends('layouts.app')

@section('page-title', 'Data Anak')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Anak</h1>
    <a href="{{ route('residents.create') }}" class="btn btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah
    </a>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>No</th>
                                <th>NIS</th>
                                <th>Nama</th>
                                <th>Panggilan</th>
                                <th>L/P</th>
                                <th>Tempat, Tanggal Lahir</th>
                                <th>Anak Ke-</th>
                                <th>Agama</th>
                                <th>Nama Ayah</th>
                                <th>Nama Ibu</th>
                                <th>Pekerjaan Orang Tua</th>
                                <th>Alamat</th>
                                <th>NIK Anak</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($residents as $item)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $item->nis }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->panggilan ?? '-' }}</td>
                                    <td class="text-center">{{ $item->jenis_kelamin }}</td>
                                    <td>
                                        {{ $item->tempat_lahir ?? '' }}
                                        @if($item->tempat_lahir && $item->tanggal_lahir)
                                            ,
                                        @endif
                                        {{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') : '' }}
                                    </td>
                                    <td class="text-center">{{ $item->anak_ke ?? '-' }}</td>
                                    <td>{{ $item->agama ?? '-' }}</td>
                                    <td>{{ $item->nama_ayah ?? '-' }}</td>
                                    <td>{{ $item->nama_ibu ?? '-' }}</td>
                                    <td>{{ $item->pekerjaan_ortu ?? '-' }}</td>
                                    <td>{{ $item->alamat ?? '-' }}</td>
                                    <td>{{ $item->nik_anak ?? '-' }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('residents.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-pen"></i>
                                            </a>

                                            {{-- Tombol Hapus (trigger modal) --}}
                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#confirmationDelete-{{ $item->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Modal Konfirmasi Hapus --}}
                                <div class="modal fade" id="confirmationDelete-{{ $item->id }}" tabindex="-1" aria-labelledby="confirmationDeleteLabel-{{ $item->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('residents.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="confirmationDeleteLabel-{{ $item->id }}">Konfirmasi Hapus</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Apakah Anda yakin ingin menghapus data <b>{{ $item->nama }}</b>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center text-muted">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div> 
        </div>
    </div>
</div>
@endsection
