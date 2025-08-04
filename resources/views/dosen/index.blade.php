@extends('layouts.master')
@section('title', 'dosen')
@section('content')
    <div class="box">
        <div class="box-header">
            <h2>Pangkalan Dosen</h2>
            <div class="row align-items-center mt-2">
                <div class="col-auto">
                    <small class="text-muted">Bank Data Dosen</small>
                </div>
                <div class="col text-right">
                    <a href="{{ route('dosen.create') }}" class="btn btn-info btn-sm">Tambah Pegawai</a>
                </div>
            </div>


        </div>
        <div class="row p-a">
            <div class="col-sm-5">
                <select class="input-sm form-control w-sm inline v-middle">
                    <option value="0">FTI</option>
                    <option value="1">FEB</option>

                </select>
            </div>
            <div class="col-sm-4">
            </div>
            <div class="col-sm-3">
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" placeholder="Search name / NIDN">
                    <span class="input-group-btn">
                        <button class="btn b-a white" type="button">Cari!</button>
                    </span>
                </div>
            </div>
        </div>
        <div class="btn">sd</div>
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
                            <a href="/dosen/{{ $d->id }}">
                                <p class="btn btn-sm info text-u-c m-y-sm"><i class="fa fa-eye"></i></p>
                            </a>
                            {{-- <a href="/dosen-edit/{{$d->id}}">   <p class="btn btn-sm success text-u-c m-y-sm">Update</p></a> --}}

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
