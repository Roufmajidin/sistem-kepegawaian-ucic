@extends('layouts.master')
@section('title', "List Dosen")
@section('content')

<div class="box-header">
    <h2>Daftar Pengajuan Dosen</h2>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-striped m-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Pegawai</th>
                <th>Jenis Pengajuan</th>
                <th>Tanggal Pengajuan</th>
                <th>Status Dekan</th>
                <th>Status Rektor</th>
                <th>Detail</th>
                <th>Aksi</th>
                <th>ket</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pengajuan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->dosen->nama }}</td>
                    <td>{{ $item->jenis_kegiatan }}</td>
                    <td>{{ $item->tanggal_diselenggarakan }}</td>

                    <td>
                        @if ($item->dekan_status == 'pending')
                            <span class="text-warning">Menunggu</span>
                        @elseif($item->dekan_status == 'disetujui')
                            <span class="text-success">Disetujui</span><br>
                            <span class="text-success">{{$item->updated_dekan}}</span>
                        @elseif($item->dekan_status == 'ditolak')
                            <span class="text-danger">Ditolak</span>
                        @else
                            <span class="text-muted">{{ $item->dekan_status }}</span>

                        @endif
                    </td>

                    <td>
                        @if (is_null($item->rektor_status))
                            <span class="text-warning">Menunggu</span>
                        @elseif($item->rektor_status == 'disetujui')
                            <span class="text-success">Disetujui</span>
                            <br>
                            <span class="text-success">{{$item->updated_rektor}}</span>
                        @elseif($item->rektor_status == 'ditolak')
                            <span class="text-danger">Ditolak</span>
                        @else
                            <span class="text-muted">{{ $item->rektor_status }}</span>
                        @endif
                    </td>

                    <td>
                        @php $m = \App\Models\Dosen::find($item->dosen_id); @endphp
                        <a href="/dosen/{{ $m->user_id }}" class="text-primary">
                            <i class="fa fa-eye"></i> Lihat
                        </a>
                    </td>

                    <td>
                        @php $userRole = Auth::user()->role; @endphp

                        {{-- DEKAN bisa setujui jika status dekan pending --}}
                        @if ($userRole === 'dekan' && $item->dekan_status == "pending")
                            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal-verifikasi-{{ $item->id }}">
                                Setujui
                            </button>

                            <!-- Modal DEKAN -->
                            <div class="modal fade" id="modal-verifikasi-{{ $item->id }}" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <form method="POST" action="{{ route('pengajuan.verifikasi.dekan', $item->id) }}">
                                        @csrf
                                        <input type="hidden" name="status" value="disetujui">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Konfirmasi Verifikasi Dekan</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                Apakah Anda yakin ingin menyetujui pengajuan ini?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Ya, Setujui</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        {{-- REKTOR bisa aksi jika dekan sudah menyetujui dan rektor belum --}}
                       @elseif($userRole === 'rektor' && $item->dekan_status == 'pending')
                       <td>menunggu persetujuan dekan</td>
                        @elseif($userRole === 'rektor' && $item->dekan_status == 'disetujui' && $item->rektor_status == 'pending')
                            <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal-verifikasi-rektor-{{ $item->id }}">
                                Setujui
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#modal-tolak-rektor-{{ $item->id }}">
                                Tolak
                            </button>

                            <!-- Modal SETUJUI Rektor -->
                            <div class="modal fade" id="modal-verifikasi-rektor-{{ $item->id }}" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <form method="POST" action="{{ route('pengajuan.verifikasi.rektor', $item->id) }}">
                                        @csrf
                                        <input type="hidden" name="status" value="disetujui">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Verifikasi Rektor</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                Apakah Anda ingin menyetujui pengajuan ini?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Ya, Setujui</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Modal TOLAK Rektor -->
                            <div class="modal fade" id="modal-tolak-rektor-{{ $item->id }}" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <form method="POST" action="{{ route('pengajuan.verifikasi.rektor', $item->id) }}">
                                        @csrf
                                        <input type="hidden" name="status" value="ditolak">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tolak Pengajuan</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                Apakah Anda yakin ingin menolak pengajuan ini?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Ya, Tolak</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @else
                            <!-- <span class="badge
                                @if($item->dekan_status == 'disetujui') bg-success
                                @elseif($item->dekan_status == 'ditolak') bg-danger
                                @else bg-warning @endif">
                                {{ $item->dekan_status ?? 'Menunggu' }}
                            </span> -->
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
