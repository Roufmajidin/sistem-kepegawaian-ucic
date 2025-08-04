@extends('layouts.master')
@section('title', 'Form Pengajuan')
@section('content')

    <div class="box">
        <div id="alert-container" style="display: none;">
            <div class="alert" id="alert-message"></div>
        </div>
        <div class="box-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2>Form Pengajuan Pengembangan Karir Dosen</h2>
                </div>
                <div class="col-md-4 text-right">
                    <a href="#" id="show-list" class="btn btn-info">
                        List Pengajuan
                    </a>
                </div>
            </div>
        </div>
        <form action="" id="form-pengajuan">
            <div class="padding">
                <div class="row m-b">
                    <div class="col-sm-6">
                        <label>Cari Pegawai (nama / NIP) lalu enter</label>
                        <input type="text" id="search_pegawai" class="form-control" placeholder="Ketik nama/NIP">
                        <input type="hidden" id="id_pegawai" name="id_pegawai">
                    </div>
                    <div class="col-sm-6">
                        <label>Unit kerja</label>
                        <input type="text" id="unit" name="unit" class="form-control" placeholder="" readonly>
                    </div>
                </div>

                <div class="row m-b">
                    <div class="col-sm-6">
                        <label>Nama</label>
                        <input type="text" readonly id="nama" name="nama" class="form-control" placeholder="">
                    </div>
                    <div class="col-sm-6">
                        <label>Jabatan Akademik</label>
                        <input type="text" readonly id="jabatan" name="jabatan" class="form-control" placeholder="">
                    </div>
                </div>

                <div class="row m-b">
                    <div class="col-sm-6">
                        <label>Program Studi</label>
                        <input type="text" readonly id="jurusan" name="jurusan" class="form-control" placeholder="">
                    </div>
                    <div class="col-sm-6">
                        <label>Jenis pengajuan</label>
                        <select name="jenis_kegiatan" class="form-control" required>
                            <option value="" disabled selected>Pilih jenis pengajuan</option>
                            <option value="Studi lanjut">Studi lanjut</option>
                            <option value="Sertifikasi Kompetensi">Sertifikasi Kompetensi</option>
                            <option value="Workshop">Workshop</option>
                        </select>
                    </div>
                </div>

                <div class="row m-b">
                    <div class="col-sm-6">
                        <label>Tanggal Penyelenggaraan</label>
                        <input type="date" name="tanggal_diselenggarakan" class="form-control" required>
                    </div>
                    <div class="col-sm-6">
                        <label>Keterangan tambahan</label>
                        <textarea name="keterangan" class="form-control" rows="2"></textarea>
                    </div>
                </div>

                <div class="dker p-a text-right">
                    <button type="submit" class="btn info">Ajukan</button>
                </div>
            </div>
        </form>
        <!-- table b -->
        <div class="box" id="list-container" style="display: none;">
            <div class="box-header d-flex justify-content-between align-items-center">
                <h3>Riwayat Pengajuan</h3>
                <a href="#" id="close" class="btn btn-sm btn-danger" title="Tutup Riwayat">x</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" id="table-pengajuan">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jenis Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Status Dekan</th>
                        <th>Status Rektor</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data akan diisi via AJAX -->
                </tbody>
            </table>
        </div>
    </div>
    </div>

    {{-- jQuery dan jQuery UI --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>

    <script>
        $(document).ready(function() {
            $('#search_pegawai').on('keypress', function(e) {
                if (e.which === 13) { // kode 13 = tombol Enter
                    e.preventDefault(); // cegah form submit kalau ada form

                    const term = $(this).val().trim();
                    if (term.length < 2) {
                        showAlert('Masukkan minimal 2 karakter untuk pencarian.', 'error');
                        return;
                    }

                    $.ajax({
                        url: '/search-pegawai',
                        data: {
                            term: term
                        },
                        success: function(data) {
                            if (data.length === 0) {
                                showAlert('Data pegawai tidak ditemukan.', 'error');
                            } else {
                                // Ambil data pertama (atau kamu bisa bikin UI daftar hasil sendiri)
                                const pegawai = data[0];
                                $('#search_pegawai').val(pegawai.label);
                                $('#id_pegawai').val(pegawai.value);
                                $('#nama').val(pegawai.nama);
                                $('#unit').val(pegawai.unit);
                                $('#jabatan').val(pegawai.jabatan);
                                $('#jurusan').val(pegawai.jurusan);
                            }
                        },
                        error: function(xhr) {
                            if (xhr.status === 403) {
                                // SweetAlert untuk forbidden (akses ditolak)
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Akses Ditolak',
                                    text: xhr.responseJSON?.message ||
                                        'Anda tidak diizinkan mengakses data ini.'
                                });
                            } else {
                                // SweetAlert untuk error umum lainnya
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Terjadi Kesalahan',
                                    text: xhr.responseJSON?.message ||
                                        'Gagal mengambil data pegawai.'
                                });
                            }

                        }
                    });
                }
            });
        });

        function showAlert(message, type = 'success') {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
            $('#alert-message')
                .removeClass('alert-success alert-error')
                .addClass('alert ' + alertClass)
                .text(message);
            $('#alert-container').fadeIn();

            setTimeout(() => {
                $('#alert-container').fadeOut();
            }, 4000);
        }

        // Autocomplete pencarian pegawai


        // Submit form pengajuan
        $('#form-pengajuan').on('submit', function(e) {
            e.preventDefault();

            let data = {
                id_pegawai: $('#id_pegawai').val(),
                jenis_kegiatan: $('select[name="jenis_kegiatan"]').val(),
                tanggal_diselenggarakan: $('input[name="tanggal_diselenggarakan"]').val(),
                keterangan: $('textarea[name="keterangan"]').val(),
                _token: '{{ csrf_token() }}'
            };

            $.ajax({
                url: '/pengajuan/store',
                method: 'POST',
                data: data,
                success: function(response) {
                    alert(response.message);
                    $('#form-pengajuan')[0].reset();
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Gagal menyimpan pengajuan.';
                    showAlert(msg, 'error');
                }
            });
        });
        $('#show-list').on('click', function(e) {
            e.preventDefault();
            $('.table-responsive').show();


            $.ajax({
                url: '/pengajuan/list',
                method: 'GET',
                success: function(data) {
                    let rows = '';
                    if (data.length === 0) {
                        rows = '<tr><td colspan="6" class="text-center">Belum ada pengajuan.</td></tr>';
                    } else {
                        data.forEach(function(item) {
                            rows += `
                        <tr>
                            <td>${item.nama}</td>
                            <td>${item.jenis_kegiatan}</td>
                            <td>${item.tanggal_diselenggarakan}</td>
                            <td>${item.dekan_status ?? '-'}</td>
                            <td>${item.rektor_status ?? '-'}</td>
                            <td>${item.keterangan ?? '-'}</td>
                        </tr>
                    `;
                        });
                    }

                    $('#table-pengajuan tbody').html(rows);
                    $('#list-container').slideDown();
                    $('html, body').animate({
                        scrollTop: $('#list-container').offset().top
                    }, 400);
                },
                error: function() {
                    showAlert('Gagal memuat daftar pengajuan.', 'error');
                }
            });
            // Tutup daftar pengajuan
            $('#close').on('click', function(e) {
                e.preventDefault();
                $('#list-container').slideUp();
                $('.table-responsive').hide();

            });
        });
    </script>

@endsection
