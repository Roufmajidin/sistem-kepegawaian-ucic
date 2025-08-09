    @extends('layouts.master')
    @section('title', 'dosen Draft')
    @section('content')
        <div class="box">
            <div class="box-header">
                <h2>Pangkalan Dosen</h2>
                <small>Darft Kandidat Dosen</small>
            </div>
            <div class="modal fade" id="modalEditDosen" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <form id="form-edit-dosen">
                        @csrf
                        <input type="hidden" name="id" id="edit-id">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Dosen</h5>
                                <button type="button" class="close" data-dismiss="modal">×</button>
                            </div>

                            <div class="modal-body">

                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" id="edit-nama" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>No HP</label>
                                    <input type="text" name="no_hp" id="edit-no-hp" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Unit Kerja</label>
                                    <input type="text" name="unit_kerja" id="edit-unit-kerja" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Pegawai</label>
                                    <select name="jabatan" id="jabatan" class="form-control" required>
                                        <option value="">Pilih posisi</option>
                                        <option value="dosen">Dosen</option>
                                        <option value="tendik">Tendik</option>
                                        <!-- <option value="kaprodi">Kaprodi</option> -->
                                    </select>
                                </div>
                                <div class="form-group">
                                    <select name="fakultas_id" id="fakultas" class="form-control">
                                        <option value="">Pilih Fakultas</option>
                                        @foreach ($fakultas as $f)
                                            <option value="{{ $f->id }}">{{ $f->name }}</option>
                                        @endforeach
                                    </select>

                                    <select name="jurusan_id" id="jurusan" class="form-control">
                                        <option value="">Pilih Jurusan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row p-a">
                <div class="col-sm-5">
                    <!-- <select class="input-sm form-control w-sm inline v-middle">
                                    <option value="0">FTI</option>
                                    <option value="1">FEB</option>

                                    </select> -->

                </div>
                <div class="col-sm-4">
                </div>
                <div class="col-sm-3">
                    <div class="input-group input-group-sm">
                        <input type="text" class="form-control" placeholder="Search">
                        <span class="input-group-btn">
                            <button class="btn b-a white" type="button">Cari!</button>
                        </span>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered m-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <!-- <th>Alamat</th> -->
                            <th>Jabatan</th>
                            <th>Fakultas</th>
                            <th>Detail</th>

                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @php
                                $no = 1;

                            @endphp
                            @foreach ($dosen as $d)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $d->nama }}</td>
                            <td>{{ $d->nidn }}</td>
                            <td>{{ $d->email }}</td>
                            <td>{{ $d->no_hp }}</td>
                            <!-- <td>{{ $d->alamat }}</td> -->
                            <td>{{ $d->jabatan }}</td>
                            <td>
                                @if (str_contains($d->fakultas->name ?? '', 'Teknologi Informasi'))
                                    <p class="text-info">FTI</p>
                                @elseif(str_contains($d->fakultas->name ?? '', 'Ekonomi dan Bisnis'))
                                    <p class="text-info">FEB</p>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                </a>
                                <button class="btn info  btn-edit-dosen" data-toggle="modal" data-target="#modalEditDosen"
                                    data-id="{{ $d->id }}">Edit</button>
                                </a>
                                <a href="/dosen/{{ $d->id }}">
                                    <p class="btn btn-sm white text-u-c m-y-sm">View</p>

                                    {{-- <button onclick="Swal.fire('Uji berhasil')">Uji SweetAlert</button> --}}

                            </td>

                        </tr>
                        @endforeach


                    </tbody>
                </table>

            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#fakultas').on('change', function() {
                    let id = $(this).val();
                    $('#jurusan').html('<option value="">Memuat...</option>');

                    $.get('/jurusan/by-fakultas/' + id, function(data) {
                        let options = '<option value="">Pilih Jurusan</option>';
                        data.forEach(j => {
                            options +=
                                `<option value="${j.id}">${j.name}</option>`; // gunakan j.id di value
                        });
                        $('#jurusan').html(options);
                    });
                });
                // Tampilkan modal dan ambil data
                $(document).on('click', '[data-id][data-toggle="modal"]', function() {
                    const id = $(this).data('id');
                    $.get('/dosens/' + id, function(data) {
                        console.log(data); // pastikan ini muncul dulu
                        $('#edit-id').val(data.id);
                        $('#edit-nama').val(data.nama);
                        $('#edit-no-hp').val(data.no_hp);
                        $('#edit-unit-kerja').val(data.unit_kerja);
                        $('#modalEditDosen').modal('show');
                    });
                });

                // Submit form update
                $('#form-edit-dosen').on('submit', function(e) {
                    e.preventDefault();
                    const formData = $(this).serialize();

                    $.ajax({
                        url: '/dosen/updateHRD',
                        method: 'POST',
                        data: formData,
                        success: function(res) {
                            console.log('SWAL SUCCESS');
                            console.log(res.message);
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => location.reload());
                        },
                        error: function(err) {
                            Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan data.', 'error');
                        }
                    });
                });
            });
        </script>

        <script>
            $(document).ready(function() {
                function filterTable() {
                    var fakultasFilter = $('.input-sm.form-control').val(); // 0=FTI,1=FEB
                    var searchTerm = $('.input-group input[type="text"]').val().toLowerCase();

                    $('table tbody tr').each(function() {
                        var row = $(this);
                        var fakultas = row.find('td').eq(6).text().trim(); // kolom Fakultas (FTI/FEB)
                        var rowText = row.text().toLowerCase();

                        // Filter fakultas
                        var fakultasMatch = false;
                        if (fakultasFilter == '0' && fakultas == 'FTI') fakultasMatch = true;
                        else if (fakultasFilter == '1' && fakultas == 'FEB') fakultasMatch = true;
                        else if (fakultasFilter != '0' && fakultasFilter != '1') fakultasMatch =
                            true; // jika value lain/semua

                        // Filter search term
                        var searchMatch = rowText.indexOf(searchTerm) !== -1;

                        if (fakultasMatch && searchMatch) {
                            row.show();
                        } else {
                            row.hide();
                        }
                    });
                }

                // Jalankan filter saat dropdown berubah
                $('.input-sm.form-control').on('change', filterTable);

                // Jalankan filter saat mengetik di input search
                $('.input-group input[type="text"]').on('keyup', filterTable);
            });
        </script>
    @endsection
