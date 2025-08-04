<!-- aside -->
<div id="aside" class="app-aside modal nav-dropdown">
    <!-- fluid app aside -->
    <div class="left navside dark dk" data-layout="column">
        <div class="navbar no-radius">
            <!-- brand -->
            <a class="navbar-brand">
                <div ui-include="'../assets/images/logo.svg'"></div>
                <img src="../assets/images/logo.png" alt="." class="hide">
                <span class="hidden-folded inline">UCIC</span>
            </a>
            <!-- / brand -->
        </div>

        <div class="hide-scroll" data-flex>
            <nav class="scroll nav-light">

                <ul class="nav" ui-nav>
                    <li class="nav-header hidden-folded">
                        <small class="text-muted">Main</small>
                    </li>

                    <li>
                        <a href="/dashboard">
                            <span class="nav-icon">
                                <i class="material-icons">&#xe3fc;
                                    <span ui-include="'../assets/images/i_0.svg'"></span>
                                </i>
                            </span>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>

                    @php
                        $m = \App\Models\Fakultas::where('name', 'Fakultas Teknologi Informasi')->first();
                        $b = \App\Models\Fakultas::where('name', 'Fakultas Ekonomi dan Bisnis')->first();
                        $role = Auth::user()->role;
                        $usr = \App\Models\Dosen::where('user_id', Auth::user()->id)->first();

                    @endphp
                    @if ($role == 'HRD')
                    @else
                        <li>
                            <a href="/dosen/{{ Auth::user()->id }}">
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe3fc;
                                        <span ui-include="'../assets/images/i_0.svg'"></span>
                                    </i>
                                </span>
                                <span class="nav-text">Profile</span>
                            </a>
                        </li>
                    @endif


                    @if ($role === 'rektor')
                        <li>
                            <a>
                                <span class="nav-caret">
                                    <i class="fa fa-caret-down"></i>
                                </span>
                                <span class="nav-label">
                                    <b class="label rounded label-sm primary">{{ count($m->jurusan) }}</b>
                                </span>
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe5c3;
                                        <span ui-include="'../assets/images/i_1.svg'"></span>
                                    </i>
                                </span>

                                <span class="nav-text">FTI</span>

                            </a>
                            <ul class="nav-sub">

                                @foreach ($m->jurusan as $jurusan)
                                    <li>
                                        <a href="/fakultas/{{ $jurusan }}/">

                                            <span class="nav-text">{{ $jurusan }}</span>
                                        </a>
                                    </li>
                                @endforeach

                            </ul>
                        </li>

                        <li>
                            <a>
                                <span class="nav-caret">
                                    <i class="fa fa-caret-down"></i>
                                </span>
                                <span class="nav-label">
                                    <b class="label rounded label-sm primary">{{ count($m->jurusan) }}</b>
                                </span>
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe5c3;
                                        <span ui-include="'../assets/images/i_1.svg'"></span>
                                    </i>
                                </span>

                                <span class="nav-text">FEB</span>

                            </a>
                            <ul class="nav-sub">

                                @foreach ($b->jurusan as $jurusan)
                                    <li>
                                        <a href="/fakultas/{{ $jurusan }}/">

                                            <span class="nav-text">{{ $jurusan }}</span>
                                        </a>
                                    </li>
                                @endforeach

                            </ul>
                        </li>



                    @endif
                    @if ($role == 'dekan')
                        <li>
                            <a href="/dekan/list_pengajuan/{{ Auth::user()->id }}">
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe3fc;
                                        <span ui-include="'../assets/images/i_0.svg'"></span>
                                    </i>
                                </span>
                                <span class="nav-text">Permohonan Peng. Karir</span>
                            </a>
                        </li>
                    @endif

                    @if ($role === 'dekan')
                        <li>
                            <a>
                                <span class="nav-caret">
                                    <i class="fa fa-caret-down"></i>
                                </span>
                                <span class="nav-label">
                                    <b class="label rounded label-sm primary">{{ count($m->jurusan) }}</b>
                                </span>
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe5c3;
                                        <span ui-include="'../assets/images/i_1.svg'"></span>
                                    </i>
                                </span>
                                @if ($usr->fakultas_id === 1)
                                    <span class="nav-text">FTI</span>
                                @elseif($usr->fakultas_id === 2)
                                    <span class="nav-text">FEB</span>
                                @endif
                            </a>
                            <ul class="nav-sub">
                                @if ($usr->fakultas_id === 1 || $role === 'rektor')

                                    @foreach ($m->jurusan as $jurusan)
                                        <li>
                                            <a href="/fakultas/{{ $jurusan }}/">

                                                <span class="nav-text">{{ $jurusan }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                @elseif ($usr->fakultas_id === 2)
                                    @foreach ($b->jurusan as $jurusan)
                                        <li>
                                            <a href="/fakultas/{{ $jurusan }}/">

                                                <span class="nav-text">{{ $jurusan }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </li>
                        {{-- <li>
                            <a href="/dekan/list_pengajuan/{{ Auth::user()->id }}">
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe3fc;
                                        <span ui-include="'../assets/images/i_0.svg'"></span>
                                    </i>
                                </span>
                                <span class="nav-text">Permohonan Peng. Karir</span>
                            </a>
                        </li> --}}

                    @endif
                    @if (Auth::user()->role === 'kaprodi')
                        <!-- fakultas_id -->
                        <li>
                            <a href="/prodi/{{ $usr->fakultas_id }}">
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe3fc;
                                        <span ui-include="'../assets/images/i_0.svg'"></span>
                                    </i>
                                </span>
                                <span class="nav-text">Data Dosen</span>
                            </a>
                        </li>
                    @endif
                    <!-- karir -->
                    <!--
                    <li>
                        <a>
                            <span class="nav-caret">
                                <i class="fa fa-caret-down"></i>
                            </span>

                            <span class="nav-icon">
                                <i class="material-icons">&#xe5c3;
                                    <span ui-include="'../assets/images/i_1.svg'"></span>
                                </i>
                            </span>
                            <span class="nav-text">Pengajuan karir</span>
                        </a>
                        <ul class="nav-sub">


                            <li>
                                <a href="#">
                                    <span class="nav-text">Dosen</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="nav-text">Tendik</span>
                                </a>
                            </li>

                        </ul>
                    </li> -->
                    @if ($role == 'rektor')
                        <li>
                            <a href="/rektor/list_pengajuan">
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe3fc;
                                        <span ui-include="'../assets/images/i_0.svg'"></span>
                                    </i>
                                </span>
                                <span class="nav-text">List Pengajuan</span>
                            </a>
                        </li>
                    @endif
                    @if (Auth::user()->role === 'kaprodi')
                        <!-- serkom -->
                        <li>
                            <a href="/prod/form_pengajuan">
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe3fc;
                                        <span ui-include="'../assets/images/i_0.svg'"></span>
                                    </i>
                                </span>
                                <span class="nav-text">Pendaftaran peng. karir</span>
                            </a>
                        </li>
                    @endif
                    <!-- peng kualitas -->
                    <!-- <li>
                        <a>
                            <span class="nav-caret">
                                <i class="fa fa-caret-down"></i>
                            </span>

                            <span class="nav-icon">
                                <i class="material-icons">&#xe5c3;
                                    <span ui-include="'../assets/images/i_1.svg'"></span>
                                </i>
                            </span>
                            <span class="nav-text">Pengajuan Kualitas</span>
                        </a>
                        <ul class="nav-sub">


                            <li>
                                <a href="#">
                                    <span class="nav-text">Dosen</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="nav-text">Tendik</span>
                                </a>
                            </li>

                        </ul>
                    </li> -->
                    @if (Auth::user()->role == 'HRD')
                        <li>
                            <a href="/hrd/pegawai">
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe3fc;
                                        <span ui-include="'../assets/images/i_0.svg'"></span>
                                    </i>
                                </span>
                                <span class="nav-text">Data Pegawai</span>
                            </a>
                        </li>
                        <li>
                            <a href="/hrd/pegawai/draft">
                                <span class="nav-icon">
                                    <i class="material-icons">&#xe3fc;
                                        <span ui-include="'../assets/images/i_0.svg'"></span>
                                    </i>
                                </span>
                                <span class="nav-text">List Draft Pegawai</span>
                            </a>
                        </li>
                    @endif

                </ul>
            </nav>
        </div>
        {{-- <div class="b-t">
            <div class="nav-fold">
                <a href="profile.html">
                    <span class="pull-left">
                        @php
                            $d = \App\Models\Dosen::where('user_id', Auth::user()->id)->first();
                        @endphp

                        <img src="{{ asset('storage/' . $d->gambar) }}" alt="..." class="w-40 img-circle">
                    </span>
                    <span class="clear hidden-folded p-x">
                        <span class="block _500">{{ Auth::user()->name }}</span>
                        <small class="block text-muted"><i class="fa fa-circle text-success m-r-sm"></i>online</small>
                    </span>
                </a>
            </div>
        </div> --}}
    </div>
</div>
<!-- / -->
