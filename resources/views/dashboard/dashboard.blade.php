@extends('layouts.master')
@section('title', "Dashboardn")
@section('content')
<!-- general -->
@php
$role = Auth::user()->role;
$usr = \App\Models\Dosen::find(Auth::user()->id);

@endphp
@if($role === "sdm")
<div class="row mt-4">
    <div class="col-xs-12 col-sm-4">
        <div class="box p-a">
            <div class="pull-left m-r">
                <span class="w-48 rounded  accent">
                    <i class="material-icons">&#xe151;</i>
                </span>
            </div>
            <div class="clear" style="padding-bottom: 50px;">
                <small class="text-muted">Total Dosen</small>
                <h4 class="m-0 text-lg _300"><a href>{{count($dosen)}} <span class="text-sm">Dosen</span></a></h4>
            </div>
        </div>
    </div>
    <div class="col-xs-6 col-sm-4">
        <div class="box p-a">
            <div class="pull-left m-r">
                <span class="w-48 rounded primary">
                    <i class="material-icons">&#xe54f;</i>
                </span>
            </div>
            <div class="clear" style="padding-bottom: 50px;">
                <small class="text-muted">Total Tendik.</small>
                <h4 class="m-0 text-lg _300"><a href>{{count($tendik)}} <span class="text-sm">Tendik</span></a></h4>
            </div>
        </div>
    </div>
    <div class="col-xs-6 col-sm-4">
        <div class="box p-a">
            <div class="pull-left m-r">
                <span class="w-48 rounded warn">
                    <i class="material-icons">&#xe8d3;</i>
                </span>
            </div>

            <div class="clear">
                <small class="text-muted">Dosen FTI.</small>
                <h4 class="m-0 text-lg _300"><a href>{{count($dfti)}} <span class="text-sm">Dosen</span></a></h4>
            </div>
            <div class="clear">
                <small class="text-muted">Dosen FEB.</small>
                <h4 class="m-0 text-lg _300"><a href>{{count($dfeb)}} <span class="text-sm">Dosen</span></a></h4>
            </div>
        </div>
    </div>
</div>
@endif
<!-- if dekan (dekan FTI || FEB) -->


@if ($role === 'dekan' &&  $usr->fakultas_id === 1)
<div class="row mt-4">
    @foreach ($jurusanFti as $key => $d1)
    <div class="col-xs-12 col-sm-4">
        <div class="box p-a">
            <div class="pull-left m-r">
                <span class="w-48 rounded  accent">
                    <i class="material-icons">&#xe8d3;</i>
                </span>
            </div>
            <div class="clear" style="padding-bottom: 50px;">
                <small class="text-muted">{{$d1}}</small>
                @php
                $dos = $dfti->where('jurusan_id', $key);
                @endphp
                <h4 class="m-0 text-lg _300"><a  href="fakultas/{{ $d1 }}"> {{count($dos)}} <span class="text-sm">Dosen</span></a></h4>
            </div>
        </div>



    </div>

    @endforeach


</div>
@elseif ($role === 'dekan' &&  $usr->fakultas_id === 2)
<div class="row mt-4">
    @foreach ($jurusanFeb as $key => $d1)
    <div class="col-xs-12 col-sm-4">
        <div class="box p-a">
            <div class="pull-left m-r">
                <span class="w-48 rounded  accent">
                    <i class="material-icons">&#xe8d3;</i>
                </span>
            </div>
            <div class="clear" style="padding-bottom: 50px;">
                <small class="text-muted">{{$d1}}</small>
                @php
                $dos = $dfti->where('jurusan_id', $key);
                @endphp
                <h4 class="m-0 text-lg _300"><a href> {{count($dos)}} <span class="text-sm">Dosen</span></a></h4>
            </div>
        </div>



    </div>

    @endforeach


</div>

@elseif ($role === 'rektor')
<div class="row mt-4">
    <div class="col-12">
        <h5 class="text-muted font-weight-bold">Fakultas Teknologi Informasi</h5>
    </div>
    @foreach ($jurusanFti as $key => $jurusan)
    <div class="col-xs-12 col-sm-4">
        <div class="box p-a">
            <div class="pull-left m-r">
                <span class="w-48 rounded primary">
                    <i class="material-icons">&#xe8d3;</i>
                </span>
            </div>
            <div class="clear" style="padding-bottom: 50px;">
                <small class="text-muted">{{ $jurusan }}</small>
                @php
                $dos = $dfti->where('jurusan_id', $key);
                @endphp
                <h4 class="m-0 text-lg _300"><a href="fakultas/{{ $jurusan }}">{{ count($dos) }} <span class="text-sm">Dosen</span></a></h4>
            </div>
        </div>
    </div>
    @endforeach

    <div class="col-12 mt-4">
        <h5 class="text-muted font-weight-bold">Fakultas Ekonomi dan Bisnis</h5>
    </div>
    @foreach ($jurusanFeb as $key => $jurusan)
    <div class="col-xs-12 col-sm-4">
        <div class="box p-a">
            <div class="pull-left m-r">
                <span class="w-48 rounded warn">
                    <i class="material-icons">&#xe8d3;</i>
                </span>
            </div>
            <div class="clear" style="padding-bottom: 50px;">
                <small class="text-muted">{{ $jurusan }}</small>
                @php
                $dos = $dfeb->where('jurusan_id', $key);
                @endphp
                <h4 class="m-0 text-lg _300"><a href="fakultas/{{ $jurusan }}">{{ count($dos) }} <span class="text-sm">Dosen</span></a></h4>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endif

@endsection
