<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $daftar_mhs = Mahasiswa::latest()->paginate(5);
        return view('mahasiswa.index', compact('daftar_mhs'));

        $daftar_mhs = Mahasiswa::with('jurusan')->latest()->get();
        return view('mahasiswa.index', compact('daftar_mhs'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load(['profilMahasiswa', 'matakuliah']);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    public function updateProfile(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'tempat_lahir' => 'required|string|max:100',
            'tgl_lahir' => 'required|date',
            'no_telepon' => 'required|string|max:20',
            'nama_wali' => 'required|string|max:255',
        ]);

        $mahasiswa->profilMahasiswa()->updateOrCreate([], $validated);

        return redirect()->route('mahasiswa.show', $mahasiswa)
            ->with('success', 'Profil mahasiswa berhasil disimpan.');
    }

    public function krs(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('matakuliah');
        $daftar_mata_kuliah = MataKuliah::orderBy('semester')->orderBy('kode_mk')->get();
        $mata_kuliah_terpilih = $mahasiswa->matakuliah->modelKeys();

        return view('mahasiswa.krs', compact('mahasiswa', 'daftar_mata_kuliah', 'mata_kuliah_terpilih'));
    }

    public function simpanKrs(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'mata_kuliah_ids' => 'nullable|array',
            'mata_kuliah_ids.*' => 'required|integer|distinct|exists:mata_kuliah,id',
        ]);

        $mahasiswa->matakuliah()->sync($validated['mata_kuliah_ids'] ?? []);

        return redirect()->route('mahasiswa.krs', $mahasiswa)
            ->with('success', 'KRS berhasil disimpan.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswa,nim|numeric',
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:mahasiswa,email',
            'ipk' => 'required|numeric|between:0,4',
            'jurusan' => 'required|string',
            'alamat' => 'nullable|string',
        ]);

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan!.');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:mahasiswa,email,' . $mahasiswa->id,
            'jurusan' => 'required|string|max:100',
            'alamat' => 'required|string|max:255',
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diperbarui!.');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus!.');
    }
}
