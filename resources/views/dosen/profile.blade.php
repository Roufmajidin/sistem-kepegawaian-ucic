@extends('layouts.master')
@section('title', 'profile dosen')
@section('content')
@php
$isBaru = empty($dosen->id); // true kalau sedang tambah pegawai
@endphp
@php
$role = Auth::user()->role;
$isRestricted = in_array($role, ['dosen', 'tendik']); // role yang tidak boleh edit
$readonly = $isRestricted ? 'readonly' : '';
$disabled = $isRestricted ? 'disabled' : '';
@endphp
<div class="item">
    <div class="item-bg">
        <img src="../assets/images/a1.jpg" class="blur opacity-3">
    </div>
    <div class="p-a-md">
        <div class="row m-t">
            <div class="col-sm-7">
                <a href class="pull-left m-r-md">
                    <!-- <span class="avatar w-96">
                                                                                                          <img src="../assets/images/a1.jpg">
                                                                                                          <i class="on b-white"></i>
                                                                                                        </span> -->
                </a>
                <div class="clear m-b">
                    <h3 class="m-0 m-b-xs">{{ $dosen->nama }}</h3>
                    <p class="text-muted"><span class="m-r">{{ $dosen->email }}</span> <small>
                            <i class="fa fa-user m-r-xs"></i>{{ $dosen->nidn }}</small></p>

                    <!-- <a href class="btn btn-sm warn btn-rounded m-b">Follow</a> -->
                </div>
            </div>

        </div>
    </div>
</div>
<div class="dker p-x">
    <div class="row">
        <div class="col-sm-6 push-sm-6">
            <!-- <div class="p-y text-center text-sm-right">
                                                                                                      <a href class="inline p-x text-center">
                                                                                                        <span class="h4 block m-0">2k</span>
                                                                                                        <small class="text-xs text-muted">Followers</small>
                                                                                                      </a>
                                                                                                      <a href class="inline p-x b-l b-r text-center">
                                                                                                        <span class="h4 block m-0">250</span>
                                                                                                        <small class="text-xs text-muted">Following</small>
                                                                                                      </a>
                                                                                                      <a href class="inline p-x text-center">
                                                                                                        <span class="h4 block m-0">89</span>
                                                                                                        <small class="text-xs text-muted">Activities</small>
                                                                                                      </a>
                                                                                                    </div> -->
        </div>
        <div class="col-sm-6 pull-sm-6">
            <div class="p-y-md clearfix nav-active-primary">
                <ul class="nav nav-pills nav-sm">
                    <li class="nav-item active">
                        <a class="nav-link" href data-toggle="tab" data-target="#tab_1">Identitas Dosen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href data-toggle="tab" data-target="#tab_2">Pendidikan Dosen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href data-toggle="tab" data-target="#tab_3">Informasi Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href data-toggle="tab" data-target="#tab_4">Pelatihan/Seminar</a>
                    </li>
                    @if($role != 'tendik')
                    <li class="nav-item">
                        <a class="nav-link" href data-toggle="tab" data-target="#tab_5">Sertifikasi Kompetensi</a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" href data-toggle="tab" data-target="#tab_6">Pengalaman Organisasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href data-toggle="tab" data-target="#tab_7">Rekognisi Dosen</a>
                    </li>
                     @if($role != 'tendik')
                      <li class="nav-item">
                        <a class="nav-link" href data-toggle="tab" data-target="#tab_8">JAD</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>


<div class="padding">
    <div class="row">
        <div class="col-sm-6 col-lg-12">
            <div class="tab-content">
                <div class="tab-pane p-v-sm active" id="tab_1">
                    <!-- content1 -->

                    <div class="streamline">
                        <!-- <form ui-jp="parsley"> -->
                        <form action="{{ route('dosen.update', $id) }}" method="POST"
                            enctype="multipart/form-data" ui-jp="parsley">
                            @csrf

                            <div class="box">
                                <div class="box-body">
                                    @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                    @endif

                                    <p class="text-muted">Pengisian data diri.</p>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Nama Lengkap</label>
                                            <input type="text" value="{{ $dosen->nama }}" name="nama_lengkap"
                                                class="form-control" placeholder="" {{ $readonly }}>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <label>Gelar Depan</label>
                                                <input type="text" name="gelar_depan"
                                                    value="{{ $dosen->gelar_depan }}" class="form-control"
                                                    placeholder="" {{ $readonly }}>
                                            </div>
                                            <div class="col-sm-6">
                                                <label>Gelar Belakang</label>
                                                <input type="text" name="gelar_belakang"
                                                    value="{{ $dosen->gelar_belakang }}" class="form-control"
                                                    placeholder="" {{ $readonly }}>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>No. Hp</label>
                                            <input type="text" name="no_hp" value="{{ $dosen->no_hp }}"
                                                class="form-control" placeholder="" {{ $readonly }}>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>NIK</label>
                                            <input minlength="16" maxlength="16" pattern="\d{16}"
                                                title="NIK harus terdiri dari 16 digit angka" type="text"
                                                name="nik" value="{{ $dosen->NIK }}" class="form-control"
                                                placeholder="" {{ $readonly }}>
                                        </div>
                                    </div>
                                    <!-- new code -->


                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Tempat, tanggal lahir</label>
                                            <input type="text"
                                                value="{{ $dosen->tempat_lahir }}, {{ $dosen->tanggal_lahir }}"
                                                name="tempat_tanggal_lahir" class="form-control" placeholder=""
                                                {{ $readonly }}>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Jenis Kelamin</label>
                                            <input type="text" value="{{ $dosen->jenis_kelamin }}"
                                                name="jenis_kelamin" class="form-control" placeholder=""
                                                {{ $readonly }}>
                                        </div>

                                    </div>
                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Status</label>
                                            <input type="text" value="{{ $dosen->status }}" name="status"
                                                class="form-control" placeholder="" {{ $readonly }}>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Agama</label>
                                            <input type="text" value="{{ $dosen->agama }}" name="agama"
                                                class="form-control" placeholder="" {{ $readonly }}>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Foto</label>
                                            <!-- PR -->
                                            @if (!empty($dosen->gambar) && file_exists(public_path('storage/' . $dosen->gambar)))
                                            <div style="margin-top:8px;">
                                                <img src="{{ asset('storage/' . $dosen->gambar) }}"
                                                    alt="Foto Dosen"
                                                    style="max-width: 150px; max-height: 150px; object-fit: contain; border: 1px solid #ccc; padding: 4px;">
                                            </div>
                                            @endif
                                            <input type="file" name="foto" class="form-control"
                                                {{ $readonly }} {{ $disabled }}>

                                        </div>
                                        <!-- jk -->
                                        <div class="col-sm-6">
                                            <label>KTP</label>
                                            <!-- PR -->
                                            @if (!empty($dosen->ktp) && file_exists(public_path('storage/' . $dosen->ktp)))
                                            <small>
                                                <a style="color:blue;"
                                                    href="{{ asset('storage/' . $dosen->ktp) }}"
                                                    target="_blank">Lihat KTP</a>
                                            </small>
                                            @endif

                                            <input type="file" name="ktp" class="form-control"
                                                {{ $readonly }} {{ $disabled }}>

                                        </div>
                                    </div>


                                </div>

                            </div>
                            <div class="dker p-a text-right">
                                <button type="submit" class="btn info">Simpan</button>
                            </div>
                        </form>
                    </div>

                </div>
                @error('jenjang_pendidikan')
                <div class="text-danger"><small>{{ $message }}</small></div>
                @enderror
                <!-- content 2 -->
                <div class="tab-pane p-v-sm" id="tab_2">
                    <div class="d-flex justify-content-end gap-2">
   <p class="btn btn-sm btn-info m-1" id="show-form-pendidikan" style="cursor:pointer; width: auto;">
                    Tambah Pendidikan
                </p>
                        <p class="btn btn-sm btn-info m-1" style="cursor:pointer; width: auto;">
                            <a href="/dosen/cv/{{ $id }}" class="text-white"
                                style="text-decoration: none;">Lihat CV</a>
                        </p>
                    </div>
                    <div class="streamline" id="form-pendidikan-dosen">
                        @if (in_array($role, ['HRD', 'kaprodi']))
                        <p class="btn btn-sm btn-info m-1" id="show-form-pendidikan" style="cursor:pointer; width: auto;">
                            Tambah Pendidikan
                        </p>
                        @endif
                        <form action="{{ route('dosen.addPendidikan', $dosen->id) }}" method="POST"
                            enctype="multipart/form-data" ui-jp="parsley">
                            @csrf

                            <div class="box">
                                <div class="box-body">
                                    <div class="row">
                                        <div class="col sm-8">
                                            <p class="text-muted">Pengisian pendidikan dosen.</p>
                                        </div>
                                        <p id="close-history-pendidikan" class="btn-sm btn-info"
                                            style="cursor:pointer;">
                                            x</p>
                                    </div>


                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Jenjang Pendidikan</label>
                                            <input type="text" required name="jenjang_pendidikan"
                                                class="form-control @error('jenjang_pendidikan') is-invalid @enderror"
                                                value="{{ old('jenjang_pendidikan') }}" {{ $readonly }}>
                                            @error('jenjang_pendidikan')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Nama Perguruan</label>
                                            <input type="text" required name="nama_perguruan"
                                                class="form-control @error('nama_perguruan') is-invalid @enderror"
                                                value="{{ old('nama_perguruan') }}" {{ $readonly }}>
                                            @error('nama_perguruan')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Program Studi</label>
                                            <input type="text" required name="program_studi"
                                                class="form-control @error('program_studi') is-invalid @enderror"
                                                value="{{ old('program_studi') }}" {{ $readonly }}>
                                            @error('program_studi')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Tahun Masuk</label>
                                            <input type="text" required name="tahun_masuk"
                                                class="form-control @error('tahun_masuk') is-invalid @enderror"
                                                value="{{ old('tahun_masuk') }}" {{ $readonly }}>
                                            @error('tahun_masuk')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Tahun Lulus</label>
                                            <input type="text" required name="tahun_lulus"
                                                class="form-control @error('tahun_lulus') is-invalid @enderror"
                                                value="{{ old('tahun_lulus') }}" {{ $readonly }}>
                                            @error('tahun_lulus')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6">
                                            <label>No. Ijazah</label>
                                            <input type="text" required name="no_ijazah"
                                                class="form-control @error('no_ijazah') is-invalid @enderror"
                                                value="{{ old('no_ijazah') }}" {{ $readonly }}>
                                            @error('no_ijazah')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Tanggal Ijazah</label>
                                            <input type="date" required name="tanggal_ijazah"
                                                class="form-control @error('tanggal_ijazah') is-invalid @enderror"
                                                value="{{ old('tanggal_ijazah') }}" {{ $readonly }}>
                                            @error('tanggal_ijazah')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6">
                                            <label>No. Transkip</label>
                                            <input type="text" required name="no_transkip"
                                                class="form-control @error('no_transkip') is-invalid @enderror"
                                                value="{{ old('no_transkip') }}" {{ $readonly }}>
                                            @error('no_transkip')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Tanggal Transkip</label>
                                            <input type="date" required name="tanggal_transkip"
                                                class="form-control @error('tanggal_transkip') is-invalid @enderror"
                                                value="{{ old('tanggal_transkip') }}" {{ $readonly }}>
                                            @error('tanggal_transkip')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6">
                                            <label>IPK</label>
                                            <input type="text" required name="ipk"
                                                class="form-control @error('ipk') is-invalid @enderror"
                                                value="{{ old('ipk') }}" {{ $readonly }}>
                                            @error('ipk')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Ijazah</label>
                                            <input required type="file" name="file_ijazah"
                                                class="form-control @error('file_ijazah') is-invalid @enderror"
                                                {{ $disabled }}>
                                            @error('file_ijazah')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Transkip</label>
                                            <input required type="file" name="transkip"
                                                class="form-control @error('transkip') is-invalid @enderror"
                                                {{ $disabled }}>
                                            @error('transkip')
                                            <div class="text-danger"><small>{{ $message }}</small></div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="dker p-a text-right">
                                    <button type="submit" class="btn info">Next</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>

                <!-- content 3 -->
                <div class="tab-pane p-v-sm" id="tab_3">
                    <div class="streamline">
                        <form action="{{ route('dosen.update', $dosen->id) }}" method="POST"
                            enctype="multipart/form-data" ui-jp="parsley">
                            @csrf
                            <div class="box">
                                <div class="box-body">
                                    <p class="text-muted">Pengisian Informasi Kontak.</p>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Alamat</label>
                                            <input type="text" value="{{ $dosen->alamat }}" name="alamat"
                                                class="form-control" placeholder="" {{ $readonly }}>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Provinsi</label>
                                            <input type="text" value="{{ $dosen->provinsi }}" name="provinsi"
                                                class="form-control" placeholder="" {{ $readonly }}>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Kecamatan</label>
                                            <input type="text" value="{{ $dosen->kecamatan }}" name="kecamatan"
                                                class="form-control" placeholder="" {{ $readonly }}>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Kabupaten/Kota</label>
                                            <input type="text" value="{{ $dosen->kabupaten }}"
                                                name="kabupaten_kota" class="form-control" placeholder=""
                                                {{ $readonly }}>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <!-- <div class="col-sm-6">
                                                                                                                                        <label>Kecamatan (Cadangan/Duplikat?)</label>
                                                                                                                                        <input type="text" name="kecamatan_duplikat" class="form-control" placeholder="" >
                                                                                                                                    </div> -->
                                        <div class="col-sm-6">
                                            <label>Kelurahan/Desa</label>
                                            <input type="text" name="kelurahan_desa"
                                                value="{{ $dosen->kelurahan_desa }}" class="form-control"
                                                placeholder="" {{ $readonly }}>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>RT/RW</label>
                                            <input type="text" value="{{ $dosen->rt_rw }}" name="rt_rw"
                                                class="form-control" placeholder="" {{ $readonly }}>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Kode Pos</label>
                                            <input type="text" value="{{ $dosen->kode_pos }}" name="kode_pos"
                                                class="form-control" placeholder="" {{ $readonly }}>
                                        </div>
                                    </div>

                                    <div class="dker p-a text-right">
                                        <button type="submit" class="btn info">Update</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
                <!-- content 4 y-->
                <div class="tab-pane p-v-sm" id="tab_4">
                    <p class="btn-sm btn-info" id="show-form-pelatihan" style="cursor:pointer;">Tambah Pelatihan</p>

                    <div class="streamline" id="form-pelatihan" style="display: none;">

                        <form ui-jp="parsley" action="{{ route('pelatihan.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="box">
                                <div class="box-body">
                                    <div class="row lg-12">
                                        <div class="col sm-4">
                                            <p class="text-muted">Pengisian Informasi Pelatihan/Seminar.</p>
                                        </div>
                                        <p id="close-history-pelatihan" class="btn-sm btn-info"
                                            style="cursor:pointer;">x
                                        </p>

                                    </div>




                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Nama Kegiatan</label>
                                            <input type="text" name="nama_kegiatan" class="form-control"
                                                placeholder="">
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Instansi Penyelenggara</label>
                                            <input type="text" name="instansi_penyelenggara" class="form-control"
                                                placeholder="">
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Jenis</label>
                                            <select name="jenis_kegiatan" class="form-control" required>
                                                <option value="" disabled selected>Pilih jenis</option>
                                                <option value="pelatihan">Pelatihan</option>
                                                <option value="seminar">Seminar</option>
                                            </select>
                                        </div>
                                        @php
                                        $skala = \App\Models\Skala::where('jenis', 'seminar/pelatihan')->get();
                                        @endphp
                                        <div class="col-sm-6">
                                            <label>Skala</label>
                                            <select name="skala_id" class="form-control" required>
                                                <option value="" disabled selected>Pilih Skala</option>
                                                @foreach ($skala as $item)
                                                <option value="{{ $item->id }}">{{ $item->nama_skala }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Masa Berlaku</label>
                                            <input type="text" name="masa_berlaku" class="form-control"
                                                placeholder="" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Tanggal Diselenggarakan</label>
                                            <input type="date" name="tanggal_diselenggarakan" class="form-control"
                                                required>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>No. Sertifikat</label>
                                            <input type="text" name="no_sertifikat" class="form-control"
                                                placeholder="" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Upload Sertifikat/Serkom</label>
                                            <input type="file" name="file_sertifikat" class="form-control"
                                                required {{ $disabled }}>
                                        </div>
                                    </div>
                                </div>

                                <div class="dker p-a text-right">
                                    <button type="submit" class="btn info">Next</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- content 5 -->
                <div class="tab-pane p-v-sm" id="tab_5">
                    <p class="btn-sm btn-info" id="show-form-serkom" style="cursor:pointer;">Tambah Pelatihan</p>

                    <div class="streamline" id="form-serkom">
                        <form ui-jp="parsley" action="{{ route('pelatihan.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="box">
                                <div class="box-body">
                                    <div class="row lg-12">
                                        <div class="col sm-4">
                                            <p class="text-muted">Pengisian Sertifikasi Kompetensi.</p>
                                        </div>
                                        <p id="close-history-serkom" class="btn-sm btn-info" style="cursor:pointer;">
                                            x</p>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Nama Kegiatan</label>
                                            <input type="text" name="nama_kegiatan" class="form-control"
                                                placeholder="" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Instansi Penyelenggara</label>
                                            <input type="text" name="instansi_penyelenggara" class="form-control"
                                                placeholder="" required>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Jenis</label>
                                            <select name="jenis_kegiatan" class="form-control" required>
                                                <option value="" disabled selected>Pilih jenis</option>
                                                <option value="serkom">Sertifikasi kompetensi</option>
                                                <!-- <option value="seminar">Seminar</option> -->
                                            </select>
                                        </div>

                                        <!-- skala -->
                                        @php
                                        $skala = \App\Models\Skala::where('jenis', 'seminar/pelatihan')->get();
                                        @endphp
                                        <div class="col-sm-6">
                                            <label>Skala</label>
                                            <select name="skala_id" class="form-control" required>
                                                <option value="" disabled selected>Pilih Skala</option>
                                                @foreach ($skala as $item)
                                                <option value="{{ $item->id }}">{{ $item->nama_skala }}
                                                </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Masa Berlaku</label>
                                            <input type="text" name="masa_berlaku" class="form-control"
                                                placeholder="" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Tanggal Diselenggarakan</label>
                                            <input type="date" name="tanggal_diselenggarakan" class="form-control"
                                                required>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>No. Sertifikat</label>
                                            <input type="text" name="no_sertifikat" class="form-control"
                                                placeholder="" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Upload Sertifikat Serkom</label>
                                            <input type="file" name="file_sertifikat" class="form-control"
                                                required {{ $disabled }}>
                                        </div>
                                    </div>
                                </div>

                                <div class="dker p-a text-right">
                                    <button type="submit" class="btn info">simpan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- content 6 -->

                <div class="tab-pane p-v-sm" id="tab_6">
                    <p class="btn-sm btn-info" id="show-form-organisasi" style="cursor:pointer;">Tambah Data
                        Organiasi</p>

                    <div class="streamline" id="form-organisasi">

                        <form ui-jp="parsley" action="{{ route('organisasi.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="box">
                                <div class="box-body">
                                    <div class="row lg-12">
                                        <div class="col-sm-8">
                                            <p class="text-muted">Pengisian Data Pengalaman Organisasi</p>
                                        </div>
                                        <div class="col-sm-4 text-right">
                                            <p id="close-history-organisasi" class="btn-sm btn-info"
                                                style="cursor:pointer; display: inline-block;">x</p>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Nama Organisasi</label>
                                            <input type="text" name="nama_organisasi" class="form-control"
                                                placeholder="" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Jabatan Organisasi</label>
                                            <input type="text" name="jabatan" class="form-control" placeholder=""
                                                required>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Skala</label>
                                            @php
                                            $skalaList = \App\Models\Skala::where(
                                            'kategori',
                                            'seminar/pelatihan',
                                            )->get();
                                            @endphp

                                            <select name="skala_id" class="form-control" required>
                                                <option value="" disabled selected>Pilih skala</option>
                                                @foreach ($skalaList as $skala)
                                                <option value="{{ $skala->id }}">{{ $skala->nama_skala }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Tanggal Masuk</label>
                                            <input type="date" name="tanggal_masuk" class="form-control" required>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Tanggal Selesai</label>
                                            <input type="date" name="tanggal_selesai" class="form-control"
                                                required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Upload Sertifikat</label>
                                            <input type="file" name="sertifikat_organisasi" class="form-control"
                                                required {{ $disabled }}>
                                        </div>
                                    </div>
                                </div>

                                <div class="dker p-a text-right">
                                    <button type="submit" class="btn info">Next</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
                <!-- content 7 -->
                <div class="tab-pane p-v-sm" id="tab_7">
                    <p class="btn-sm btn-info" id="show-form-rekognisi" style="cursor:pointer;">Tambah Pelatihan</p>

                    <div class="streamline" id="form-rekognisi">
                        <form ui-jp="parsley" action="{{ route('pelatihan.rekognisi') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="box">
                                <div class="box-body">
                                    <div class="row lg-12">
                                        <div class="col-sm-8">
                                            <p class="text-muted">Pengisian Data Rekognisi.</p>
                                        </div>
                                        <div class="col-sm-4 text-right">
                                            <p id="close-history-rekognisi" class="btn-sm btn-info"
                                                style="cursor:pointer; display: inline-block;">x</p>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            @php
                                            $bp = \App\Models\Skala::where('jenis', 'rekognisi')->get();
                                            @endphp
                                            <label>bidang Rekognisi</label>
                                            <select name="bidang_rekognisi" class="form-control" required>
                                                <option value="" disabled selected>Pilih</option>
                                                @foreach ($bp as $item)
                                                <option value="{{ $item->nama_skala }}">{{ $item->nama_skala }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Instansi Penyelenggara</label>
                                            <input type="text" name="instansi_rekognisi" class="form-control"
                                                placeholder="" required>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Kegiatan Rekognisi</label>
                                            <select name="kegiatan_rekognisi" class="form-control" required>
                                                <option value="" disabled selected>Pilih</option>
                                                <option value="Narasumber">Narasumber</option>
                                                <option value="Review Jurnal">Review Jurnal</option>
                                                <option value="Juri Lomba">Juri Lomba</option>
                                                <option value="Menulis Buku Ajar">Menulis Buku Ajar</option>
                                                <option value="Editor Buku">Editor Buku</option>
                                                <option value="Tim Pengembang">Tim Pengembang</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Masa Berlaku</label>
                                            <input type="text" name="masa_berlaku" class="form-control"
                                                placeholder="" required>
                                        </div>

                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Upload Bukti</label>
                                            <input type="file" name="bukti_rekognisi" class="form-control"
                                                required {{ $disabled }}>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>Skala</label>
                                            <select name="skala_rekognisi" class="form-control" required>
                                                <option value="" disabled selected>Pilih</option>
                                                <option value="Lokal">Lokal</option>
                                                <option value="Nasional">Nasional</option>
                                                <option value="Internasional">Internasional</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="dker p-a text-right">
                                        <button type="submit" class="btn info">Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                     <!-- content 8 -->
                <div class="tab-pane p-v-sm" id="tab_8">
                    <p class="btn-sm btn-info" id="show-form-jad" style="cursor:pointer;">Tambah JAD</p>

                    <div class="streamline" id="form-jad">
                        <form ui-jp="parsley" action="{{ route('jad.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="box">
                                <div class="box-body">
                                    <div class="row lg-12">
                                        <div class="col-sm-8">
                                            <p class="text-muted">Pengisian Data JAD.</p>
                                        </div>
                                        <div class="col-sm-4 text-right">
                                            <p id="close-history-jad" class="btn-sm btn-info"
                                                style="cursor:pointer; display: inline-block;">x</p>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            @php
                                            $bp = \App\Models\JabatanFungsional::get();
                                            @endphp
                                            <label>bidang Jabatan Fungsional</label>
                                            <select name="jabatan_fungsional" class="form-control" required>
                                                <option value="" disabled selected>Pilih</option>
                                                @foreach ($bp as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>TMT Jabatan</label>
                                            <input type="date" name="tmt_jabatan" class="form-control"
                                                placeholder="" required>
                                        </div>
                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>Golongan</label>
                                         @php
                                            $bp = \App\Models\Golongan::get();
                                            @endphp
                                            <label>bidang Jabatan Fungsional</label>
                                            <select name="golongan" class="form-control" required>
                                                <option value="" disabled selected>Pilih</option>
                                                @foreach ($bp as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label>TMT Golongan</label>
                                            <input type="date" name="tmt_golongan" class="form-control"
                                                placeholder="" required>
                                        </div>

                                    </div>

                                    <div class="row m-b">
                                        <div class="col-sm-6">
                                            <label>URL File Pendukung (G. Drive)</label>
                                            <input type="text" name="url_pendudukung" class="form-control"
                                                required {{ $disabled }}>
                                        </div>

                                    </div>

                                    <div class="dker p-a text-right">
                                        <button type="submit" class="btn info">Simpan</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                </form>
                <div class="box">

                    <!-- History rekognisi -->
                    <div id="history-rekognisi-table" style="display:none;" class="m-t box">
                        <div class="row lg-12">
                            <div class="col sm-4">
                                <p class="text-muted  text-center mt-3">History Informasi Rekognisi.</p>
                            </div>
                        </div>

                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kegiatan</th>
                                    <th>Bidang rekognisi</th>
                                    <th>Instansi penyelenggara</th>
                                    <th>masa berlaku</th>
                                    <th>skala</th>
                                    <th>Bukti (file)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rekognisi as $pelatihan)
                                @php
                                @endphp
                                <tr>
                                    <td>{{ $pelatihan->kegiatan_rekognisi }}</td>
                                    <td>{{ $pelatihan->bidang_rekognisi }}</td>
                                    <td>{{ $pelatihan->instansi_rekognisi }}</td>
                                    <td>{{ $pelatihan->masa_berlaku }}</td>

                                    <td>{{ $pelatihan->skala_rekognisi }}</td>
                                    <td><a href="{{ asset('storage/' . $pelatihan->bukti_rekognisi) }}"
                                            target="_blank">Lihat</a></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada data rekognisi.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>


                <!-- History pelatihan -->
                <div id="history-pelatihan-table" style="display: none;" class="m-t box">
                    <div class="row lg-12">
                        <div class="col sm-4">
                            <p class="text-muted text-center mt-3">History Informasi Pelatihan/seminar.</p>
                        </div>
                    </div>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Nama Kegiatan</th>
                                <th>Instansi</th>
                                <th>Jenis</th>
                                <th>skala</th>
                                <th>No. Sertifikat</th>
                                <th>Tanggal</th>
                                <th>Masa Berlaku</th>
                                <th>File</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pelatihans->whereIn('kategori', ['pelatihan', 'seminar']) as $pelatihan)
                            @php
                            $a = \App\Models\Skala::find($pelatihan->skala_id);
                            @endphp
                            <tr>
                                <td>{{ $pelatihan->judul_paper }}</td>
                                <td>{{ $pelatihan->penyelenggara }}</td>
                                <td>{{ $pelatihan->kategori }}</td>
                                <td>{{ $a->nama_skala }}</td>

                                <td>{{ $pelatihan->no_sertifikat }}</td>
                                <td>{{ $pelatihan->tanggal_penyelenggara }}</td>
                                <td>{{ $pelatihan->masa_berlaku }}</td>
                                <td><a href="{{ asset('storage/' . $pelatihan->file) }}"
                                        target="_blank">Lihat</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data pelatihan atau
                                    seminar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>


            <!-- History Serkom -->
            <div id="history-serkom-table" style="display:none;" class="box">
                <div class="row lg-12">
                    <div class="col sm-4">
                        <p class="text-muted  text-center mt-3">History Informasi Sertifikasi Kompetensi.</p>
                    </div>
                    <p id="close-history-serkom" class="btn-sm btn-info" style="cursor:pointer;">x</p>
                </div>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama Kegiatan</th>
                            <th>Instansi</th>
                            <th>Jenis</th>
                            <th>Skala</th>
                            <th>No. Sertifikat</th>
                            <th>Tanggal</th>
                            <th>Masa Berlaku</th>
                            <th>File</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pelatihans->where('kategori', 'serkom') as $serkom)
                        @php
                        $a = \App\Models\Skala::find($serkom->skala_id);
                        @endphp
                        <tr>
                            <td>{{ $serkom->judul_paper }}</td>
                            <td>{{ $serkom->penyelenggara }}</td>
                            <td>{{ $serkom->kategori }}</td>
                            <td>{{ $a->nama_skala }}</td>
                            <td>{{ $serkom->no_sertifikat }}</td>
                            <td>{{ $serkom->tanggal_penyelenggara }}</td>
                            <td>{{ $serkom->masa_berlaku }}</td>
                            <td><a href="{{ asset('storage/' . $serkom->file) }}" target="_blank">Lihat</a></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada data sertifikasi.</td>
                        </tr>
                        @endforelse
                </table>
            </div>
            <!--History organiasi -->
            <!-- History Organisasi -->
            <div id="history-organisasi-table" style="display:none;" class="m-t box">
                <div class="row lg-12">
                    <div class="col sm-4">
                        <p class="text-muted  text-center mt-3">History Pengalaman Organisasi.</p>
                    </div>
                </div>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama Organisasi</th>
                            <th>Jabatan</th>
                            <th>Skala</th>
                            <th>Tanggal Masuk</th>
                            <th>Tanggal Selesai</th>
                            <th>File</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($organisasis as $org)
                        @php
                        $skala = \App\Models\Skala::find($org->skala_id);
                        @endphp
                        <tr>
                            <td>{{ $org->nama_organisasi }}</td>
                            <td>{{ $org->jabatan }}</td>
                            <td>{{ $skala->nama_skala }}</td>
                            <td>{{ $org->tanggal_masuk }}</td>
                            <td>{{ $org->tanggal_selesai }}</td>
                            <td><a href="{{ asset('storage/' . $org->file) }}" target="_blank">Lihat</a></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data organisasi.</td>
                        </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
            <!-- pendidikan -->

            <div id="history-pendidikan-table">

                <table class="table table-responsive">
                    <thead>
                        <tr>
                            <th>Jenjang</th>
                            <th>Institusi</th>
                            <th>Tahun Masuk</th>
                            <th>Tahun Lulus</th>
                            <th>Program Studi</th>
                            <th>No. Ijazah</th>
                            <th>Tanggal Ijazah</th>
                            <th>No. Transkip</th>
                            <th>Tanggal Transkip</th>
                            <th>IPK</th>
                            <th>Ijazah</th>
                            <th>Transkip</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dosen_pendidikan as $pendidikan)
                        <tr>
                            <td>{{ $pendidikan->jenjang_pendidikan }}</td>
                            <td>{{ $pendidikan->nama_perguruan }}</td>
                            <td>{{ $pendidikan->tahun_masuk }}</td>
                            <td>{{ $pendidikan->tahun_lulus }}</td>
                            <td>{{ $pendidikan->program_studi }}</td>
                            <td>{{ $pendidikan->no_ijazah }}</td>
                            <td>{{ $pendidikan->tanggal_ijazah ? \Carbon\Carbon::parse($pendidikan->tanggal_ijazah)->format('d-m-Y') : '-' }}
                            </td>
                            <td>{{ $pendidikan->no_transkip }}</td>
                            <td>{{ $pendidikan->tanggal_transkip ? \Carbon\Carbon::parse($pendidikan->tanggal_transkip)->format('d-m-Y') : '-' }}
                            </td>
                            <td>{{ $pendidikan->ipk }}</td>
                            <td>
                                @if ($pendidikan->ijazah)
                                <a href="{{ asset('storage/' . $pendidikan->ijazah) }}"
                                    target="_blank">Lihat</a>
                                @else
                                -
                                @endif
                            </td>
                            <td>
                                @if ($pendidikan->transkip)
                                <a href="{{ asset('storage/' . $pendidikan->transkip) }}"
                                    target="_blank">Lihat</a>
                                @else
                                -
                                @endif
                            </td>
                            <td>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="13" class="text-center text-muted">Belum ada data pendidikan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- JAD -->
             <div id="history-jad-table">

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Jabatan Fungsional</th>
                            <th>TMT Jabatan</th>
                            <th>Golongan</th>
                            <th>TMT Golongan</th>
                            <th>Url Pendukung (drive)</th>

                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jad as $jads)
                        <tr>
                            <td>{{ $jads->jabatanFungsional->name }}</td>
                            <td>{{ $jads->tmt_jabatan }}</td>
                            <td>{{ $jads->golongan->name }}</td>
                            <td>{{ $jads->tmt_golongan }}</td>
                            <td><a href="{{ $jads->url_file_pendukung }}"><i class="fa fa-eye"></i> Lihat</a></td>

                            <td>

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="13" class="text-center text-muted">Belum ada data JAD.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>


    </div>
    <!-- table -->

    <!-- ############ PAGE END -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
           @if(in_array(Auth::user()->role, ['dosen', 'tendik']))
        $('#show-form-pendidikan').addClass('disabled').prop('disabled', true).hide();
    @endif
    </script>
    <script>
        $(document).ready(function() {
            // ========================
            // INIT: Sembunyikan semua form dan table (kecuali tab pelatihan jika aktif)
            // ========================
            $('#form-pelatihan, #form-serkom, #form-organisasi, #form-rekognisi, #form-pendidikan-dosen, #form-jad').hide();
            $('#history-serkom-table, #history-organisasi-table, #history-rekognisi-table, #history-pendidikan-table, #form-jad')
                .hide();

            if ($('#tab_4').hasClass('active')) {
                $('#history-pelatihan-table').show();
            } else {
                $('#history-pelatihan-table').hide();
                  $('#history-jad-table').hide();
            }

            // ========================
            // PELATIHAN
            // ========================
            $(document).on('click', '#show-form-pelatihan', function() {
                $('#form-pelatihan').show();
                $('#history-pelatihan-table').hide();
            });
            // new code
              $(document).on('click', '#show-form-jad', function() {
                $('#form-jad').show();
            });

            $(document).on('click', '#close-history-pelatihan', function() {
                $('#form-pelatihan').hide();
                $('#history-pelatihan-table').show();
            });

            // ========================
            // SERKOM
            // ========================
            $(document).on('click', '#show-form-serkom', function() {
                $('#form-serkom').show();
                $('#history-serkom-table').hide();
            });

            $(document).on('click', '#close-history-serkom', function() {
                $('#form-serkom').hide();
                $('#history-serkom-table').show();
            });
             $(document).on('click', '#close-history-jad', function() {
                $('#form-jad').hide();
                $('#history-jad-table').show();
            });

            // ========================
            // ORGANISASI
            // ========================
            $(document).on('click', '#show-form-organisasi', function() {
                $('#form-organisasi').show();
                $('#history-organisasi-table').hide();
            });

            $(document).on('click', '#close-history-organisasi', function() {
                $('#form-organisasi').hide();
                $('#history-organisasi-table').show();
            });

            // ========================
            // REKOGNISI
            // ========================
            $(document).on('click', '#show-form-rekognisi', function() {
                $('#form-rekognisi').show();
                $('#history-rekognisi-table').hide();
            });

            $(document).on('click', '#close-history-rekognisi', function() {
                $('#form-rekognisi').hide();
                $('#history-rekognisi-table').show();
            });

            // ========================
            // PENDIDIKAN DOSEN
            // ========================
            $(document).on('click', '#show-form-pendidikan', function() {
                $('#form-pendidikan-dosen').show();
                $('#history-pendidikan-table').hide();
            });

            $(document).on('click', '#close-history-pendidikan', function() {
                $('#form-pendidikan-dosen').hide();
                $('#history-pendidikan-table').show();
            });

            // ========================
            // RESET SAAT PINDAH TAB
            // ========================
            $('.nav-link').on('click', function() {
                const target = $(this).data('target');

                // Sembunyikan semua form dan table history
                $('#form-pelatihan, #form-serkom, #form-organisasi, #form-rekognisi, #form-pendidikan-dosen, #form-jad' )
                    .hide();
                $('#history-pelatihan-table, #history-serkom-table, #history-organisasi-table, #history-rekognisi-table, #history-pendidikan-table, #history-jad-table')
                    .hide();

                // Tampilkan hanya table dari tab yang aktif
                if (target === '#tab_2') $('#history-pendidikan-table').show();
                if (target === '#tab_4') $('#history-pelatihan-table').show();
                if (target === '#tab_5') $('#history-serkom-table').show();
                if (target === '#tab_6') $('#history-organisasi-table').show();
                if (target === '#tab_7') $('#history-rekognisi-table').show();
                if (target === '#tab_8') $('#history-jad-table').show();
            });
        });
    </script>

    <script>
        // Simpan tab aktif saat diklik
        $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
            let tabId = $(e.target).attr('data-target');
            sessionStorage.setItem('activeTab', tabId);
        });

        // Ambil dan aktifkan tab saat reload
        $(document).ready(function() {
            let activeTab = sessionStorage.getItem('activeTab');
            if (activeTab) {
                $('.nav-pills a[href="' + activeTab + '"]').tab('show');
                $('.tab-pane').removeClass('active');
                $(activeTab).addClass('active');
            }
        });
    </script>
    @endsection
