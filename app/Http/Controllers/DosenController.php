<?php
namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Fakultas;
use App\Models\Jad;
use App\Models\Organisasi;
use App\Models\Pelatihan;
use App\Models\PendidikanDosen;
use App\Models\Pengajuan;
use App\Models\Rekognisi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        //
        $dosen = Dosen::with('fakultas')->get();

        // Kirim data ke view 'dosen.index'
        return view('dosen.index', compact('dosen'));
    }
    public function dosenJurusan($fak)
    {
        //

        $targetJurusan                 = $fak;
        $fakultasYangMengandungJurusan = null;
        $indexDalamJurusan             = null;

        $fakultas = Fakultas::all();

        foreach ($fakultas as $item) {
            $jurusanArray = $item->jurusan;
            foreach ($jurusanArray as $i => $jurusan) {
                if (trim(strtolower($jurusan)) === strtolower($targetJurusan)) {
                    $fakultasYangMengandungJurusan = $item;
                    $indexDalamJurusan             = $i + 1;
                    break 2;
                }
            }
        }

        if ($fakultasYangMengandungJurusan) {
            echo "Jurusan '{$targetJurusan}' ditemukan di Fakultas: {$fakultasYangMengandungJurusan->id}, pada index ke-{$indexDalamJurusan}";
        } else {
            echo "Jurusan '{$targetJurusan}' tidak ditemukan.";
        }

        $dosen = Dosen::where('fakultas_id', $fakultasYangMengandungJurusan->id)
            ->where('jurusan_id', $indexDalamJurusan)
            ->get();
        // dd($dosen);

        return view('dosen.dosen_jurusan', compact('dosen'));
    }
    public function profile()
    {
        //

        return view('dosen.profile');
    }
    public function pegawai()
    {
        //
        $dosen = Dosen::with('fakultas')->get();

        // Kirim data ke view 'dosen.index'
        return view('dosen.index', compact('dosen'));
    }

    public function showByKaprodi($id)
    {
        // Ambil dosen berdasarkan id lengkap dengan fakultasnya
        $dosen = Dosen::with('fakultas')->findOrFail($id);

        if (strtolower($dosen->jabatan) === 'Kaprodi' || strtolower($dosen->jabatan) === 'kaprodi') {
            $dosenSeFakultas = Dosen::where('fakultas_id', $dosen->fakultas_id)->get();
            dd($dosenSeFakultas);
            // return view('dosen.sefakultas', [
            //     'kaprodi' => $dosen,
            //     'dosen' => $dosenSeFakultas,
            // ]);
        }

        // Kalau bukan Kaprodi, bisa tampilkan halaman error atau redirect
        return abort(403, 'Dosen bukan Kaprodi');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        dd('s');
        // return view('dosen.profile');
    }
    public function creates()
    {
        //
        // dd('s');
        // $dosen
        return view('dosen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $request->validate([
        //     'nama_lengkap' => 'required|string|max:255',
        //     'no_hp' => 'nullable',
        //     'nik' => 'nullable',
        // ]);

        $email = Str::slug($request->nama_lengkap, '_') . '@cic.ac.id';

        $user = User::create([
            'name'     => $request->nama_lengkap,
            'email'    => $email,
            'password' => Hash::make($request->nama_lengkap),
            'role'     => 'dosen',
        ]);

        $dosen                 = new Dosen();
        $dosen->nama           = $request->nama_lengkap;
        $dosen->gelar_depan    = $request->gelar_depan;
        $dosen->gelar_belakang = $request->gelar_belakang;
        $dosen->no_hp          = $request->no_hp;
        $dosen->NIK            = $request->nik;
        $tempatTanggal         = explode(',', $request->tempat_tanggal_lahir);

        // Ambil tempat lahir
        $dosen->tempat_lahir = trim($tempatTanggal[0] ?? '');

        // Ambil tanggal lahir jika ada dan valid
        $tanggalLahirString = trim($tempatTanggal[1] ?? '');
        $formatTanggal      = '0000'; // default

        if (! empty($tanggalLahirString) && strtotime($tanggalLahirString)) {
            $tanggalLahir         = Carbon::parse($tanggalLahirString);
            $formatTanggal        = $tanggalLahir->format('md'); // e.g. "0315"
            $dosen->tanggal_lahir = $tanggalLahir->format('Y-m-d');
        } else {
            $dosen->tanggal_lahir = null;
        }

        $tahunNow = now()->format('y'); // Ambil 2 digit tahun sekarang, e.g. "25"

        $random      = str_pad(mt_rand(0, 99), 2, '0', STR_PAD_LEFT);
        $dosen->nidn = $tahunNow . $formatTanggal . $random;

        $dosen->jenis_kelamin = $request->jenis_kelamin;
        $dosen->status        = $request->status;
        $dosen->agama         = $request->agama;

        $dosen->jenjang_pendidikan = $request->jenjang_pendidikan;
        $dosen->perguruan          = $request->nama_perguruan;
        $dosen->program_studi      = $request->program_studi;
        $dosen->tahun_masuk        = $request->tahun_masuk;
        $dosen->tahun_lulus        = $request->tahun_lulus;
        $dosen->nomor_ijazah       = $request->no_ijazah;
        $dosen->tanggal_ijazah     = $request->tanggal_ijazah;
        $dosen->nomor_transkip     = $request->no_transkip;
        $dosen->tanggal_transkip   = $request->tanggal_transkip;
        $dosen->ipk                = $request->ipk;

        $dosen->alamat         = $request->alamat;
        $dosen->provinsi       = $request->provinsi;
        $dosen->kecamatan      = $request->kecamatan;
        $dosen->kabupaten      = $request->kabupaten_kota;
        $dosen->kelurahan_desa = $request->kelurahan_desa;
        $dosen->rt_rw          = $request->rt_rw;
        $dosen->kode_pos       = $request->kode_pos;
        // $dosen->status       = 'menunggu';

        // File uploads
        if ($request->hasFile('foto')) {
            $dosen->gambar = $request->file('foto')->store('foto');
        }
        if ($request->hasFile('ktp')) {
            $dosen->ktp = $request->file('ktp')->store('ktp');
        }
        if ($request->hasFile('file_ijazah')) {
            $dosen->ijazah = $request->file('file_ijazah')->store('ijazah');
        }
        if ($request->hasFile('transkip')) {
            $dosen->transkip = $request->file('transkip')->store('transkip');
        }
        // dd($request->all());

        $dosen->email   = $email;
        $dosen->user_id = $user->id;
        $dosen->save();
        // Simpan ke tabel pendidikan_dosens
        foreach ($request->pendidikan as $data) {
            PendidikanDosen::create([
                'dosen_id'           => $dosen->id,
                'jenjang_pendidikan' => $data['jenjang_pendidikan'],
                'nama_perguruan'     => $data['nama_perguruan'],
                'program_studi'      => $data['program_studi'],
                'tahun_masuk'        => $data['tahun_masuk'],
                'tahun_lulus'        => $data['tahun_lulus'],
                'no_ijazah'          => $data['no_ijazah'],
                'tanggal_ijazah'     => $data['tanggal_ijazah'],
                'no_transkip'        => $data['no_transkip'],
                'tanggal_transkip'   => $data['tanggal_transkip'],
                'ipk'                => $data['ipk'],
                'ijazah'             => null, // bisa ditambahkan jika upload banyak file
                'transkip'           => null,
            ]);
        }
        return response()->json(['message' => 'Data dosen berhasil disimpan']);
    }
    public function draft()
    {
        $fakultas = Fakultas::get();
        $dosen    = Dosen::where('jurusan_id', null)->get();
        return view('dosen.draft', compact('dosen', 'fakultas'));
    }
    public function getJurusan($id)
    {
        $fakultas = \App\Models\Fakultas::findOrFail($id);

        // Karena sudah array, langsung pakai
        $jurusanArray = $fakultas->jurusan;

        $data = [];
        foreach ($jurusanArray as $i => $j) {
            $data[] = [
                'id'   => $i,
                'name' => $j,
            ];
        }

        return response()->json($data);
    }
    public function shows($id)
    {
        $dosen = Dosen::findOrFail($id);
        return response()->json($dosen);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // if ($id === 'new' && Auth::user()->role == 'HRD') {
        //     return redirect()->route('dosen.create'); // misalnya ke halaman form tambah dosen
        // }

        if (Auth::user()->role === "HRD") {
            $dosen = Dosen::findOrFail($id);
        } else {
            $dosen = Dosen::where('user_id', $id)->firstOrFail();
        }

        $auth             = Auth::user()->id;
        $pelatihans       = Pelatihan::where('dosen_id', $dosen->user_id)->get();
        $organisasis      = Organisasi::where('dosen_id', $dosen->user_id)->get();
        $rekognisi        = Rekognisi::where('user_id', $dosen->user_id)->get();
        $dosen_pendidikan = PendidikanDosen::where('dosen_id', $dosen->id)->get();
        $jad              = Jad::with(['dosen', 'jabatanFungsional', 'golongan'])->where('dosen_id', $dosen->id)->get();
        // dd($jad);
        return view('dosen.profile', compact(
            'dosen',
            'pelatihans',
            'id',
            'auth',
            'organisasis',
            'rekognisi',
            'dosen_pendidikan',
            'jad'
        ));
    }
    public function jadstore(Request $request)
    {
        $validated = $request->validate([
            'jabatan_fungsional' => 'required|exists:jabatan_fungsional,id',
            'tmt_jabatan'        => 'required|date',
            'golongan'           => 'required|exists:golongan,id',
            'tmt_golongan'       => 'required|date',
            'url_pendudukung'    => 'nullable|string',
        ]);
        $dosen_id = Dosen::find(Auth::id());
        Jad::create([
            'dosen_id'              => $dosen_id->id, // atau $request->dosen_id
            'jabatan_fungsional_id' => $validated['jabatan_fungsional'],
            'tmt_jabatan'           => $validated['tmt_jabatan'],
            'golongan_id'           => $validated['golongan'],
            'tmt_golongan'          => $validated['tmt_golongan'],
            'url_file_pendukung'    => $validated['url_pendudukung'],
        ]);

        return back()->with('success', 'Data JAD berhasil disimpan.');
    }

    public function getcv($id)
    {
        $dosen = Dosen::where('user_id', $id)->first();
        $auth  = Auth::user()->id;
        // $pelatihans       = Pelatihan::where('dosen_id', $dosen->user_id)->get();
        // $organisasis      = Organisasi::where('dosen_id', $dosen->user_id)->get();
        // $rekognisi        = Rekognisi::where('user_id', $dosen->user_id)->get();
        $dosen_pendidikan = PendidikanDosen::where('dosen_id', $dosen->id)->get();
        return view('dosen.cv', compact('dosen_pendidikan', 'dosen'));
    }
    public function formPengajuan()
    {
        // dd('as');

        return view('prodi.fom');
    }
    public function latest()
    {
        $pengajuan = \App\Models\Pengajuan::latest('id')->first();

        if (! $pengajuan) {
            return response()->json(null);
        }

        return response()->json([
            'id'             => $pengajuan->id,
            'nama'           => $pengajuan->dosen->nama ?? '-',
            'jenis_kegiatan' => $pengajuan->jenis_kegiatan,
            'tanggal'        => $pengajuan->tanggal_diselenggarakan,
            'status_dekan'   => $pengajuan->dekan_status,
            'status_rektor'  => $pengajuan->rektor_status,
        ]);
    }
    public function getPegawai($id)
    {
        $pegawai  = Dosen::where('nidn', $id)->first();
        $faklutas = Fakultas::find($pegawai->fakultas_id);
        $jurusan  = $faklutas->jurusan[$pegawai->jurusan_id - 1];
        if ($pegawai) {
            return response()->json([
                'nama'    => $pegawai->nama,
                'unit'    => $pegawai->unit_kerja,
                'jabatan' => $pegawai->jabatan,
                'jurusan' => $jurusan,
            ]);
            // dd($pegawai);
        } else {
            return response()->json(['error' => 'Pegawai tidak ditemukan'], 404);
        }
    }

    public function storePengajuan(Request $request)
    {
        $auth       = Auth::user()->id;
        $dosen_auth = Dosen::where('user_id', $auth)->first();
        $faklutas   = Fakultas::find($dosen_auth->fakultas_id);
        $jurusan    = $faklutas->jurusan[$dosen_auth->jurusan_id - 1];
        // $kaprodi    =
        $request->validate([
            'id_pegawai'              => 'required|exists:dosens,id',
            'jenis_kegiatan'          => 'required|string',
            'tanggal_diselenggarakan' => 'required|date',
            'keterangan'              => 'nullable|string',
        ]);
        // ✅ Ambil data dosen berdasarkan nidn
        $dosen           = Dosen::find($request->id_pegawai);
        $faklutas_dicari = Fakultas::find($dosen->fakultas_id);
        $jurusan_dicari  = $faklutas->jurusan[$dosen->jurusan_id - 1];
        if ($dosen->fakultas_id !== $dosen_auth->fakultas_id) {
            return response()->json([
                'message' => 'Pengajuan hanya diizinkan untuk dosen dalam fakultas yang sama.',
            ], 403);
        }
        if (! $dosen) {
            return response()->json([
                'message' => 'Dosen tidak ditemukan.',
            ], 404);
        }

        // ✅ Cek apakah ada pengajuan aktif yang belum disetujui dekan/rektor
        $cekPengajuan = Pengajuan::where('dosen_id', $request->id_pegawai)
            ->where(function ($query) {
                $query->where('dekan_status', 'pending')
                    ->orWhere('rektor_status', 'pending');
            })
            ->first();

        if ($cekPengajuan) {
            return response()->json([
                'message' => 'Pengajuan sebelumnya masih menunggu persetujuan dekan atau rektor.',
            ], 422);
        }

        $pengajuan = Pengajuan::create([
            'dosen_id'                => $request->id_pegawai,
            'jenis_kegiatan'          => $request->jenis_kegiatan,
            'tanggal_diselenggarakan' => $request->tanggal_diselenggarakan,
            'pengajuan_date'          => now(), // ✅ otomatis hari ini
            'keterangan'              => $request->keterangan,
        ]);

        return response()->json([
            'message' => 'Pengajuan berhasil disimpan',
            'data'    => $pengajuan,
        ]);
    }
    public function searchPegawai(Request $request)
    {
        $term        = $request->term;
        $auth        = Auth::user()->id;
        $dos         = Dosen::where('user_id', $auth)->first();
        $fakultasKus = Fakultas::find($dos->fakultas_id);

        $dosen = Dosen::where('nidn', 'like', "%{$term}%")
            ->orWhere('nama', 'like', "%{$term}%")
            ->first();

        if (! $dosen) {
            return response()->json([]); // kosongkan response jika tidak ditemukan
        }

        $fakultas = Fakultas::find($dosen->fakultas_id);
        $jurusan  = $fakultas->jurusan[$dosen->jurusan_id - 1] ?? '-';
        if ($fakultasKus->id !== $fakultas->id) {
            return response()->json([
                'error'   => true,
                'message' => 'Dosen tidak berada dalam fakultas yang sama.',
            ], 403);
        }
        $result = [[
            'value'   => $dosen->id, // ID yang disimpan ke hidden input
            'label'   => $dosen->nama . ' - ' . $dosen->nidn,
            'nama'    => $dosen->nama,
            'unit'    => $dosen->unit_kerja,
            'jabatan' => $dosen->jabatan,
            'jurusan' => $jurusan,
        ]];

        return response()->json($result);
    }

    public function list()
    {
        $auth  = Auth::user()->id;
        $dosen = Dosen::where('user_id', $auth)->first();

        if (! $dosen) {
            return response()->json(['message' => 'Dosen tidak ditemukan.'], 404);
        }

        // Ambil semua dosen dengan jurusan yang sama
        $dosenIds = Dosen::where('jurusan_id', $dosen->jurusan_id)->pluck('id');

        // Ambil semua pengajuan dari dosen-dosen tersebut
        $pengajuan = Pengajuan::with('dosen')
            ->whereIn('dosen_id', $dosenIds)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'nama'                    => $item->dosen->nama,
                    'jenis_kegiatan'          => $item->jenis_kegiatan,
                    'tanggal_diselenggarakan' => $item->tanggal_diselenggarakan,
                    'dekan_status'            => $item->dekan_status ?? '-',
                    'rektor_status'           => $item->rektor_status ?? '-',
                    'keterangan'              => $item->keterangan ?? '-',
                ];
            });

        return response()->json($pengajuan);
    }
    public function listPengajuan($id)
    {
        $auth  = Auth::user()->id;
        $dosen = Dosen::where('user_id', $auth)->first();

        if (! $dosen) {
            return response()->json(['message' => 'Dosen tidak ditemukan.'], 404);
        }

        // Ambil semua dosen dengan jurusan yang sama
        $dosenIds = Dosen::where('fakultas_id', $dosen->fakultas_id)->pluck('id');

        // Ambil semua pengajuan dari dosen-dosen tersebut
        // Ambil pengajuan dari dosen jurusan tersebut
        $pengajuan = Pengajuan::with('dosen')
            ->whereIn('dosen_id', $dosenIds)
            ->orderBy('created_at', 'desc')
            ->get();
        // dd($pengajuan);
        return view('pengajuan.index', compact('pengajuan'));
    }
    public function listpng()
    {
        $pengajuan = Pengajuan::with('dosen')
            ->get();
        // dd($pengajuan);
        return view('pengajuan.rektor', compact('pengajuan'));
    }
    public function verifikasiRektor(Request $request, $id)
    {
        $pengajuan                 = Pengajuan::findOrFail($id);
        $pengajuan->rektor_status  = $request->status;
        $pengajuan->updated_rektor = now();

        $pengajuan->save();

        return back()->with('success', 'Status pengajuan berhasil diperbarui oleh Rektor.');
    }
    public function verifikasiDekann(Request $request, $id)
    {
        $pengajuan                = Pengajuan::findOrFail($id);
        $pengajuan->dekan_status  = $request->status;
        $pengajuan->updated_dekan = now();

        $pengajuan->save();

        return back()->with('success', 'Status pengajuan berhasil diperbarui oleh Dekan.');
    }
    public function verifikasiDekan(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);

        if ($pengajuan->dekan_status != 'pending') {
            return redirect()->back()->with('error', 'Status dekan sudah diverifikasi.');
        }

        $pengajuan->update([
            'dekan_status'  => $request->status,
            'updated_dekan' => now(),
        ]);

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }
    public function addPendidikan(Request $request, $id)
    {
        $request->validate([
            'jenjang_pendidikan' => 'required|string|max:255',
            'nama_perguruan'     => 'required|string|max:255',
            'program_studi'      => 'required|string|max:255',
            'tahun_masuk'        => 'nullable|digits:4',
            'tahun_lulus'        => 'nullable|digits:4',
            'no_ijazah'          => 'nullable|string|max:255',
            'tanggal_ijazah'     => 'nullable|date',
            'no_transkip'        => 'nullable|string|max:255',
            'tanggal_transkip'   => 'nullable|date',
            'ipk'                => 'nullable|numeric|between:0,4.00',
            'file_ijazah'        => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:2048',
            'transkip'           => 'nullable|file|mimes:pdf,jpg,png,jpeg|max:2048',
        ]);

        // Cek apakah sudah ada data jenjang yang sama
        $existing = PendidikanDosen::where('dosen_id', $id)
            ->where('jenjang_pendidikan', $request->jenjang_pendidikan)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->withErrors(['jenjang_pendidikan' => 'Data jenjang ' . $request->jenjang_pendidikan . ' sudah pernah diisi.'])
                ->withInput();
        }

        $pendidikan                     = new PendidikanDosen();
        $pendidikan->dosen_id           = $id;
        $pendidikan->jenjang_pendidikan = $request->jenjang_pendidikan;
        $pendidikan->nama_perguruan     = $request->nama_perguruan;
        $pendidikan->program_studi      = $request->program_studi;
        $pendidikan->tahun_masuk        = $request->tahun_masuk;
        $pendidikan->tahun_lulus        = $request->tahun_lulus;
        $pendidikan->no_ijazah          = $request->no_ijazah;
        $pendidikan->tanggal_ijazah     = $request->tanggal_ijazah;
        $pendidikan->no_transkip        = $request->no_transkip;
        $pendidikan->tanggal_transkip   = $request->tanggal_transkip;
        $pendidikan->ipk                = $request->ipk;

        // Upload Ijazah
        if ($request->hasFile('file_ijazah')) {
            $pendidikan->ijazah = $request->file('file_ijazah')->store('ijazah', 'public');
        }

        // Upload Transkip
        if ($request->hasFile('transkip')) {
            $pendidikan->transkip = $request->file('transkip')->store('transkip', 'public');
        }

        $pendidikan->save();

        return redirect()->back()->with('success', 'Data pendidikan berhasil disimpan.');
    }
    public function showbyProdi(string $id)
    {
        $dosen = Dosen::where('fakultas_id', $id)->get();

        // dd($dosen);
        return view('prodi.index', compact('dosen'));
    }

    public function storeRekognisi(Request $request)
    {
        // $request->validate([
        //     'bidang_rekognisi'   => 'required|string',
        //     'instansi_rekognisi' => 'required|string',
        //     'kegiatan_rekognisi' => 'required|string',
        //     'masa_berlaku'       => 'nullable|string',
        //     'bukti_rekognisi'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        //     'skala_rekognisi'    => 'required|string',
        // ]);

        $filePath = null;
        if ($request->hasFile('bukti_rekognisi')) {
            $file     = $request->file('bukti_rekognisi');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/rekognisi'), $filename);
            $filePath = 'uploads/rekognisi/' . $filename;
        }

        // $data['user_id'] = Auth::id();

        Rekognisi::create([
            'user_id'            => Auth::id(),
            'bidang_rekognisi'   => $request->bidang_rekognisi,
            'instansi_rekognisi' => $request->instansi_rekognisi,
            'kegiatan_rekognisi' => $request->kegiatan_rekognisi,
            'masa_berlaku'       => $request->masa_berlaku,
            'bukti_rekognisi'    => $filePath,
            'skala_rekognisi'    => $request->skala_rekognisi,
        ]);

        return redirect()->back()->with('success', 'Data rekognisi berhasil disimpan.');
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
    public function update(Request $request, $id)
    {
        $dosen = Dosen::findOrFail($id);
        $user  = User::find($dosen->user_id);

        // Validasi
        // $request->validate([
        //     'nama_lengkap'         => 'required|string',
        //     'gelar'                => 'required|string',
        //     'no_hp'                => 'required|string',
        //     'nik'                  => 'required|string',
        //     'tempat_tanggal_lahir' => 'required|string',
        //     'ktp'                  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        //     'foto'                 => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        //     'jenis_kelamin'        => 'required|string',
        //     'status'               => 'required|string',
        //     'agama'                => 'required|string',
        // ]);
        // dd( $dosen->id);
        // Update data
        $dosen->nama           = $request->filled('nama_lengkap') ? $request->nama_lengkap : $dosen->nama;
        $dosen->gelar_depan    = $request->filled('gelar_depan') ? $request->gelar_depan : $dosen->gelar_depan;
        $dosen->gelar_belakang = $request->filled('gelar_belakang') ? $request->gelar_belakang : $dosen->gelar_belakang;
        $dosen->no_hp          = $request->filled('no_hp') ? $request->no_hp : $dosen->no_hp;
        $dosen->NIK            = $request->filled('nik') ? $request->nik : $dosen->NIK;
        $dosen->unit_kerja     = $request->filled('unit_kerja') ? $request->unit_kerja : $dosen->unit_kerja;

        // Tempat dan tanggal lahir dipecah
        $inputTempatTanggal = $request->tempat_tanggal_lahir ?? ($dosen->tempat_lahir . ', ' . $dosen->tanggal_lahir);

        $tempatTanggal        = explode(',', $inputTempatTanggal);
        $dosen->tempat_lahir  = trim($tempatTanggal[0] ?? '');
        $dosen->tanggal_lahir = trim($tempatTanggal[1] ?? '');

        // Untuk field lain juga cek dengan filled(), kalau kosong tetap ambil dari $dosen
        $dosen->jenis_kelamin = $request->filled('jenis_kelamin') ? $request->jenis_kelamin : $dosen->jenis_kelamin;
        $dosen->status        = $request->filled('status') ? $request->status : $dosen->status;
        $dosen->agama         = $request->filled('agama') ? $request->agama : $dosen->agama;

        // Data pendidikan
        $dosen->jenjang_pendidikan = $request->filled('jenjang_pendidikan') ? $request->jenjang_pendidikan : $dosen->jenjang_pendidikan;
        $dosen->perguruan          = $request->filled('nama_perguruan') ? $request->nama_perguruan : $dosen->perguruan;
        $dosen->program_studi      = $request->filled('program_studi') ? $request->program_studi : $dosen->program_studi;
        $dosen->tahun_masuk        = $request->filled('tahun_masuk') ? $request->tahun_masuk : $dosen->tahun_masuk;
        $dosen->tahun_lulus        = $request->filled('tahun_lulus') ? $request->tahun_lulus : $dosen->tahun_lulus;
        $dosen->nomor_ijazah       = $request->filled('no_ijazah') ? $request->no_ijazah : $dosen->nomor_ijazah;
        $dosen->tanggal_ijazah     = $request->filled('tanggal_ijazah') ? $request->tanggal_ijazah : $dosen->tanggal_ijazah;
        $dosen->nomor_transkip     = $request->filled('no_transkip') ? $request->no_transkip : $dosen->nomor_transkip;
        $dosen->tanggal_transkip   = $request->filled('tanggal_transkip') ? $request->tanggal_transkip : $dosen->tanggal_transkip;
        $dosen->ipk                = $request->filled('ipk') ? $request->ipk : $dosen->ipk;

        $dosen->alamat         = $request->filled('alamat') ? $request->alamat : $dosen->alamat;
        $dosen->provinsi       = $request->filled('provinsi') ? $request->provinsi : $dosen->provinsi;
        $dosen->kecamatan      = $request->filled('kecamatan') ? $request->kecamatan : $dosen->kecamatan;
        $dosen->kabupaten      = $request->filled('kabupaten_kota') ? $request->kabupaten_kota : $dosen->kabupaten;
        $dosen->kelurahan_desa = $request->filled('kelurahan_desa') ? $request->kelurahan_desa : $dosen->kelurahan_desa;
        $dosen->rt_rw          = $request->filled('rt_rw') ? $request->rt_rw : $dosen->rt_rw;
        $dosen->kode_pos       = $request->filled('kode_pos') ? $request->kode_pos : $dosen->kode_pos;

        // Upload file ijazah
        if ($request->hasFile('file_ijazah')) {
            $ijazahPath    = $request->file('file_ijazah')->store('ijazah', 'public');
            $dosen->ijazah = $ijazahPath;
        }

        // Upload file transkip
        if ($request->hasFile('file_transkip')) {
            $transkipPath    = $request->file('file_transkip')->store('transkip', 'public');
            $dosen->transkip = $transkipPath;
        }
        // Handle upload file KTP
        if ($request->hasFile('ktp')) {
            $ktpPath    = $request->file('ktp')->store('ktp', 'public');
            $dosen->ktp = $ktpPath;
        }

        // Handle upload foto
        if ($request->hasFile('foto')) {
            $fotoPath      = $request->file('foto')->store('foto', 'public');
            $dosen->gambar = $fotoPath;
        }

        $dosen->save();

        return redirect()->back()->with('success', 'Data dosen berhasil diperbarui.');
    }
    public function updateHRD(Request $request)
    {
        $dosen = Dosen::findOrFail($request->id); // ambil dari input hidden
        $user  = User::find($dosen->user_id);

        $dosen->nama        = $request->nama ?? $dosen->nama;
        $dosen->no_hp       = $request->no_hp ?? $dosen->no_hp;
        $dosen->unit_kerja  = $request->unit_kerja ?? $dosen->unit_kerja;
        $dosen->jabatan     = $request->jabatan ?? $dosen->jabatan;
        $dosen->fakultas_id = $request->fakultas_id ?? $dosen->fakultas_id;
        $dosen->jurusan_id  = $request->jurusan_id + 1 ?? $dosen->jurusan_id;

        $dosen->save();

        return response()->json(['message' => 'Data dosen berhasil diperbarui.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
