<?php
namespace App\Http\Controllers;

use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelatihanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $request->validate([
        //     'nama_organisasi' => 'required|string|max:255',
        //     'jabatan'         => 'required|string|max:255',
        //     // 'skala_id'        => 'required|exists:skala,id',
        //     'tanggal_masuk'   => 'required|date',
        //     'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_masuk',
        //     'file'            => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        // ]);
        // dd($request->all());


        $filePath = $request->file('sertifikat_organisasi')->store('organisasi', 'public');

        \App\Models\Organisasi::create([
            'dosen_id'        => Auth::id(),
            'nama_organisasi' => $request->nama_organisasi,
            'jabatan'         => $request->jabatan,
            'skala_id'        => $request->skala_id,
            'tanggal_masuk'   => $request->tanggal_masuk,
            'tanggal_selesai' => $request->tanggal_selesai,
            'file'            => $filePath,
        ]);

        return back()->with('success', 'Data organisasi berhasil disimpan.');
    }

    public function storeSeminar(Request $request)
    {
        $request->validate([
            'nama_kegiatan'           => 'required|string|max:255',
            'instansi_penyelenggara'  => 'required|string|max:255',
            'jenis_kegiatan'          => 'required|in:pelatihan,seminar,serkom',
            'no_sertifikat'           => 'required|string|max:255',
            'masa_berlaku'            => 'required|string|max:50',
            'tanggal_diselenggarakan' => 'required|string|max:50',
            'file_sertifikat'         => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
        // dd($request->all());

        // Simpan file
        $filePath = $request->file('file_sertifikat')->store('sertifikat', 'public');

        // Simpan ke database
        Pelatihan::create([
            'judul_paper'           => $request->nama_kegiatan,
            'judul_paper'           => $request->nama_kegiatan,
            'skala_id'              => $request->skala_id,
            'penyelenggara'         => $request->instansi_penyelenggara,
            'kategori'              => $request->jenis_kegiatan,
            'no_sertifikat'         => $request->no_sertifikat,
            'masa_berlaku'          => $request->masa_berlaku,
            'tanggal_penyelenggara' => $request->tanggal_diselenggarakan,
            'file'                  => $filePath,
            'dosen_id'              => Auth::user()->id,
        ]);

        return redirect()->back()->with('success', 'Data pelatihan/serkom berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
