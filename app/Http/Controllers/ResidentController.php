<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resident;

class ResidentController extends Controller
{
    /**
     * Tampilkan semua data anak.
     */
    public function index()
    {
        $residents = Resident::all();
        return view('pages.resident.index', compact('residents'));
    }

    /**
     * Tampilkan form tambah data anak.
     */
    public function create()
    {
        return view('pages.resident.create');
    }

    /**
     * Simpan data anak baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'            => 'required|unique:residents,nis',
            'nama'           => 'required|string|max:255',
            'panggilan'      => 'nullable|string|max:100',
            'jenis_kelamin'  => 'required|in:L,P',
            'tempat_lahir'   => 'nullable|string|max:100',
            'tanggal_lahir'  => 'required|date',
            'anak_ke'        => 'nullable|integer',
            'agama'          => 'nullable|string|max:50',
            'nama_ayah'      => 'nullable|string|max:100',
            'nama_ibu'       => 'nullable|string|max:100',
            'pekerjaan_ortu' => 'nullable|string|max:100',
            'alamat'         => 'nullable|string',
            'nik_anak'       => 'nullable|string|max:20',
        ]);

        Resident::create($validated);

        return redirect()->route('residents.index')
                         ->with('success', 'Data anak berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit data anak.
     */
    public function edit($id)
    {
        $resident = Resident::findOrFail($id);
        return view('pages.resident.edit', compact('resident'));
    }

    /**
     * Update data anak.
     */
    public function update(Request $request, $id)
    {
        $resident = Resident::findOrFail($id);

        $validated = $request->validate([
            'nis'            => 'required|unique:residents,nis,' . $resident->id,
            'nama'           => 'required|string|max:255',
            'panggilan'      => 'nullable|string|max:100',
            'jenis_kelamin'  => 'required|in:L,P',
            'tempat_lahir'   => 'nullable|string|max:100',
            'tanggal_lahir'  => 'required|date',
            'anak_ke'        => 'nullable|integer',
            'agama'          => 'nullable|string|max:50',
            'nama_ayah'      => 'nullable|string|max:100',
            'nama_ibu'       => 'nullable|string|max:100',
            'pekerjaan_ortu' => 'nullable|string|max:100',
            'alamat'         => 'nullable|string',
            'nik_anak'       => 'nullable|string|max:20',
        ]);

        $resident->update($validated);

        return redirect()->route('residents.index')
                         ->with('success', 'Data anak berhasil diperbarui.');
    }

    /**
     * Hapus data anak.
     */
    public function destroy($id)
    {
        $resident = Resident::findOrFail($id);
        $resident->delete();

        return redirect()->route('residents.index')
                         ->with('success', 'Data anak berhasil dihapus.');
    }
}
