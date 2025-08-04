@extends('layouts.master')
@section('title', 'profile dosen')
@section('content')
    @php
        $readonly = false;
        $disabled = false;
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
                        <h3 class="m-0 m-b-xs">Form tambah pegawai</h3>

                        <!-- <a href class="btn btn-sm warn btn-rounded m-b">Follow</a> -->
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="dker p-x">
        <div class="row">
            <div class="col-sm-6 push-sm-6">

            </div>
            <div class="col-sm-6 pull-sm-6">
                <div class="p-y-md clearfix nav-active-primary">
                    <ul class="nav nav-pills nav-sm">
                        <li class="nav-item active">
                            <a class="nav-link" href data-toggle="tab" data-target="#tab_1">Identitas Dosen</a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
    </div>


    <div class="padding">
        <div class="row">
            <div class="col-sm-6 col-lg-12">
                <div class="tab-content">
                    <form id="form-dosen" enctype="multipart/form-data">

                        @csrf
                        <div class="tab-pane p-v-sm active" id="tab_1">
                            <!-- content1 -->

                            <div class="streamline">
                                <!-- <form ui-jp="parsley"> -->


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
                                                <input type="text" name="nama_lengkap" class="form-control"
                                                    placeholder="">
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <label>Gelar Depan</label>
                                                    <input type="text" name="gelar_depan" class="form-control"
                                                        placeholder="">
                                                </div>
                                                <div class="col-sm-6">
                                                    <label>Gelar Belakang</label>
                                                    <input type="text" name="gelar_belakang" class="form-control"
                                                        placeholder="">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row m-b">
                                            <div class="col-sm-6">
                                                <label>No. Hp</label>
                                                <input type="text" name="no_hp" class="form-control" placeholder="">
                                            </div>
                                            <div class="col-sm-6">
                                                <label>NIK</label>
                                                <input minlength="16" maxlength="16" pattern="\d{16}"
                                                    title="NIK harus terdiri dari 16 digit angka" type="text"
                                                    name="nik" class="form-control" placeholder="">
                                            </div>
                                        </div>

                                        <div class="row m-b">
                                            <div class="col-sm-6">
                                                <label>Tempat, tanggal lahir</label>
                                                <input type="text" name="tempat_tanggal_lahir" class="form-control"
                                                    placeholder="">
                                            </div>
                                            <div class="col-sm-6">
                                                <label>Jenis Kelamin</label>
                                                <input type="text" name="jenis_kelamin" class="form-control"
                                                    placeholder="">
                                            </div>

                                        </div>
                                        <div class="row m-b">
                                            <div class="col-sm-6">
                                                <label>Status</label>
                                                <input type="text" name="status" class="form-control" placeholder="">
                                            </div>
                                            <div class="col-sm-6">
                                                <label>Agama</label>
                                                <input type="text" name="agama" class="form-control" placeholder="">
                                            </div>
                                        </div>

                                        <div class="row m-b">
                                            <div class="col-sm-6">
                                                <label>Foto</label>
                                                <!-- PR -->
                                                @if (!empty($dosen->gambar) && file_exists(public_path('storage/' . $dosen->gambar)))
                                                    <div style="margin-top:8px;">
                                                        <img src="{{ asset('storage/' . $dosen->gambar) }}" alt="Foto Dosen"
                                                            style="max-width: 150px; max-height: 150px; object-fit: contain; border: 1px solid #ccc; padding: 4px;">
                                                    </div>
                                                @endif
                                                <input type="file" name="foto" class="form-control">

                                            </div>
                                            <!-- jk -->
                                            <div class="col-sm-6">
                                                <label>KTP</label>
                                                <!-- PR -->
                                                <!-- @if (!empty($dosen->ktp) && file_exists(public_path('storage/' . $dosen->ktp)))
    <small>
                                                    <a style="color:blue;" href="" target="_blank">Lihat KTP</a>
                                                </small>
    @endif -->

                                                <input type="file" name="ktp" class="form-control">

                                            </div>
                                        </div>


                                    </div>


                                </div>
                            </div>

                        </div>
                        @error('jenjang_pendidikan')
                            <div class="text-danger"><small>{{ $message }}</small></div>
                        @enderror
                        <!-- content 2 -->
                        <div class="tab-pane p-v-sm" id="tab_2">

                            <div class="streamline" id="form-pendidikan-dosen">
                                @php
                                    $dosenId = isset($dosen) ? $dosen->id : null;
                                @endphp


                                <div id="pendidikan-wrapper">
                                    <!-- Template satu pendidikan (bisa S1, S2, dst.) -->
                                    <div class="box pendidikan-group">
                                        <div class="box-body">
                                            <div class="d-flex justify-content-between">
                                                <p class="text-muted">Pengisian Pendidikan Dosen</p>
                                                <button type="button"
                                                    class="btn btn-danger btn-sm remove-pendidikan">Hapus</button>
                                            </div>

                                            <div class="row m-b">
                                                <div class="col-sm-6">
                                                    <label>Jenjang Pendidikan</label>
                                                    <input type="text" name="pendidikan[0][jenjang_pendidikan]"
                                                        class="form-control" required>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label>Nama Perguruan</label>
                                                    <input type="text" name="pendidikan[0][nama_perguruan]"
                                                        class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="row m-b">
                                                <div class="col-sm-6">
                                                    <label>Program Studi</label>
                                                    <input type="text" name="pendidikan[0][program_studi]"
                                                        class="form-control" required>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label>Tahun Masuk</label>
                                                    <input type="text" name="pendidikan[0][tahun_masuk]"
                                                        class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="row m-b">
                                                <div class="col-sm-6">
                                                    <label>Tahun Lulus</label>
                                                    <input type="text" name="pendidikan[0][tahun_lulus]"
                                                        class="form-control" required>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label>No. Ijazah</label>
                                                    <input type="text" name="pendidikan[0][no_ijazah]"
                                                        class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="row m-b">
                                                <div class="col-sm-6">
                                                    <label>Tanggal Ijazah</label>
                                                    <input type="date" name="pendidikan[0][tanggal_ijazah]"
                                                        class="form-control" required>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label>No. Transkip</label>
                                                    <input type="text" name="pendidikan[0][no_transkip]"
                                                        class="form-control" required>
                                                </div>
                                            </div>

                                            <div class="row m-b">
                                                <div class="col-sm-6">
                                                    <label>Tanggal Transkip</label>
                                                    <input type="date" name="pendidikan[0][tanggal_transkip]"
                                                        class="form-control" required>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label>IPK</label>
                                                    <input type="text" name="pendidikan[0][ipk]" class="form-control"
                                                        required>
                                                </div>
                                            </div>

                                            <div class="row m-b">
                                                <div class="col-sm-6">
                                                    <label>Ijazah</label>
                                                    <input type="file" name="pendidikan[0][ijazah]"
                                                        class="form-control">
                                                </div>
                                                <div class="col-sm-6">
                                                    <label>Transkip</label>
                                                    <input type="file" name="pendidikan[0][transkip]"
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Tombol Tambah Pendidikan -->
                                        <div class="text-right">
                                            <button type="button" id="add-pendidikan" class="btn btn-info">+ Tambah
                                                Pendidikan</button>
                                        </div>
                                    </div>

                                </div>



                            </div>

                        </div>

                        <!-- content 3 -->
                        <div class="tab-pane p-v-sm" id="tab_3">
                            <div class="streamline">
                                @php
                                    $isBaru = empty($dosen) || empty($dosen->id);
                                @endphp

                                <div class="box">
                                    <div class="box-body">
                                        <p class="text-muted">Pengisian Informasi Kontak.</p>

                                        <div class="row m-b">
                                            <div class="col-sm-6">
                                                <label>Alamat</label>
                                                <input type="text" name="alamat" class="form-control" placeholder=""
                                                    {{ $readonly }}>
                                            </div>
                                            <div class="col-sm-6">
                                                <label>Provinsi</label>
                                                <input type="text" name="provinsi" class="form-control"
                                                    placeholder="" {{ $readonly }}>
                                            </div>
                                        </div>

                                        <div class="row m-b">
                                            <div class="col-sm-6">
                                                <label>Kecamatan</label>
                                                <input type="text" name="kecamatan" class="form-control"
                                                    placeholder="" {{ $readonly }}>
                                            </div>
                                            <div class="col-sm-6">
                                                <label>Kabupaten/Kota</label>
                                                <input type="text" name="kabupaten_kota" class="form-control"
                                                    placeholder="" {{ $readonly }}>
                                            </div>
                                        </div>

                                        <div class="row m-b">
                                            <!-- <div class="col-sm-6">
                                                <label>Kecamatan (Cadangan/Duplikat?)</label>
                                                <input type="text" name="kecamatan_duplikat" class="form-control" placeholder="" >
                                            </div> -->
                                            <div class="col-sm-6">
                                                <label>Kelurahan/Desa</label>
                                                <input type="text" name="kelurahan_desa" class="form-control"
                                                    placeholder="" {{ $readonly }}>
                                            </div>
                                        </div>

                                        <div class="row m-b">
                                            <div class="col-sm-6">
                                                <label>RT/RW</label>
                                                <input type="text" name="rt_rw" class="form-control" placeholder=""
                                                    {{ $readonly }}>
                                            </div>
                                            <div class="col-sm-6">
                                                <label>Kode Pos</label>
                                                <input type="text" name="kode_pos" class="form-control"
                                                    placeholder="" {{ $readonly }}>
                                            </div>
                                        </div>


                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="dker p-a text-right">
                            <button type="submit" class="btn info">Simpan </button>
                        </div>


                    </form>

                </div>
            </div>
        </div>
    </div>



    <!-- ############ PAGE END -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        let pendidikanIndex = 1;

        $('#add-pendidikan').on('click', function() {
            const group = $('.pendidikan-group').first().clone();
            group.find('input').each(function() {
                const name = $(this).attr('name');
                const newName = name.replace(/\[\d+\]/, `[${pendidikanIndex}]`);
                $(this).attr('name', newName).val('');
            });
            $('#pendidikan-wrapper').append(group);
            pendidikanIndex++;
        });

        $(document).on('click', '.remove-pendidikan', function() {
            if ($('.pendidikan-group').length > 1) {
                $(this).closest('.pendidikan-group').remove();
            }
        });
    </script>



    <script>
        $('#form-dosen').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            Swal.fire({
                title: 'Menyimpan...',
                text: 'Silakan tunggu sebentar.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            $.ajax({
                url: '{{ route('dosen.store') }}',
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Data dosen berhasil disimpan!',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    setTimeout(function() {
                        window.history.back(); // Goes back to the previous page
                    }, 2000);
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat menyimpan data.'
                    });
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // ========================
            // INIT: Sembunyikan semua form dan table (kecuali tab pelatihan jika aktif)
            // ========================

            if ($('#tab_4').hasClass('active')) {} else {}

            // ========================
            // PELATIHAN
            // ========================
            $(document).on('click', '#show-form-pelatihan', function() {});

            $(document).on('click', '#close-history-pelatihan', function() {});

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
                $('#form-pelatihan, #form-serkom, #form-organisasi, #form-rekognisi, #form-pendidikan-dosen')
                    .hide();
                $('#history-pelatihan-table, #history-serkom-table, #history-organisasi-table, #history-rekognisi-table, #history-pendidikan-table')
                    .hide();

                // Tampilkan hanya table dari tab yang aktif
                if (target === '#tab_2') $('#history-pendidikan-table').show();
                if (target === '#tab_4') $('#history-pelatihan-table').show();
                if (target === '#tab_5') $('#history-serkom-table').show();
                if (target === '#tab_6') $('#history-organisasi-table').show();
                if (target === '#tab_7') $('#history-rekognisi-table').show();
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
