<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>@yield('title')</title>
    <meta name="description" content="Admin, Dashboard, Bootstrap, Bootstrap 4, Angular, AngularJS" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- for ios 7 style, multi-resolution icon of 152x152 -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-barstyle" content="black-translucent">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/logo.png') }}">
    <meta name="apple-mobile-web-app-title" content="Flatkit">
    <!-- for Chrome on Android, multi-resolution icon of 196x196 -->
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="shortcut icon" sizes="196x196" href="{{ asset('assets/images/logo.png') }}">

    <!-- style -->
    <link rel="stylesheet" href="{{ asset('assets/animate.css/animate.min.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/glyphicons/glyphicons.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/font-awesome/css/font-awesome.min.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('assets/material-design-icons/material-design-icons.css') }}"
        type="text/css" />

    <link rel="stylesheet" href="{{ asset('assets/bootstrap/dist/css/bootstrap.min.css') }}" type="text/css" />
    <!-- build:css ../assets/styles/app.min.css -->
    <link rel="stylesheet" href="{{ asset('assets/styles/app.css') }}" type="text/css" />
    <!-- endbuild -->
    <link rel="stylesheet" href="{{ asset('assets/styles/font.css') }}" type="text/css" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>


</head>

<body>
    <div class="app" id="app">

        <!-- ############ LAYOUT START-->

        {{-- SIdebar --}}
        @include('layouts.sidebar')

        <!-- content -->
        <div id="content" class="app-content box-shadow-z0" role="main">
            <div class="app-header white box-shadow">
                <div class="navbar navbar-toggleable-sm flex-row align-items-center">
                    <!-- Open side - Naviation on mobile -->
                    <a data-toggle="modal" data-target="#aside" class="hidden-lg-up mr-3">
                        <i class="material-icons">&#xe5d2;</i>
                    </a>
                    <!-- / -->

                    <!-- Page title - Bind to $state's title -->
                    <div class="mb-0 h5 no-wrap" ng-bind="$state.current.data.title" id="pageTitle"></div>

                    <!-- navbar collapse -->
                    <div class="collapse navbar-collapse" id="collapse">
                        <!-- link and dropdown -->
                        <ul class="nav navbar-nav mr-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link" href data-toggle="dropdown">
                                    <i class="fa fa-fw fa-plus text-muted"></i>
                                    @if (Auth::check())
                                        @php
                                            $role = Auth::user()->role;
                                        @endphp

                                        @if ($role === 'dosen')
                                            <span style="font-weight: 500;font-size:20px">Sumber Daya Manusia -
                                                Dosen</span>
                                        @elseif ($role === 'dekan')
                                            <span style="font-weight: 500;font-size:20px">Sumber Daya Manusia -
                                                {{ Auth::user()->name }}</span>
                                        @elseif ($role === 'kaprodi')
                                            <span style="font-weight: 500;font-size:20px">Sumber Daya Manusia -
                                                {{ Auth::user()->name }}</span>
                                        @elseif ($role === 'rektor')
                                            <span style="font-weight: 500;font-size:20px">Sumber Daya Manusia -
                                                Rektor</span>
                                        @else
                                            <span style="font-weight: 500;font-size:20px">Sumber Daya Manusia -
                                                User</span>
                                        @endif
                                    @endif
                                </a>
                                <span class="ml-4">Universitas Catur Insan Cendekia</span>
                                <!-- <div ui-include="'../views/blocks/dropdown.new.html'"></div> -->
                            </li>
                        </ul>

                        <!-- <div ui-include="'../views/blocks/navbar.form.html'"></div> -->
                        <!-- / -->
                    </div>
                    <!-- / navbar collapse -->

                    <!-- navbar right -->
                    <ul class="nav navbar-nav ml-auto flex-row">

                        @php
                            use Illuminate\Support\Facades\Storage;

                            $d = \App\Models\Dosen::where('user_id', Auth::user()->id)->first();
                            $gambar =
                                $d && $d->gambar && Storage::disk('public')->exists($d->gambar)
                                    ? asset('storage/' . $d->gambar)
                                    : null;
                        @endphp

                        <li class="nav-item dropdown">
                            <a class="nav-link p-0 clear" href="#" data-toggle="modal" data-target="#m-a-f">
                                @if ($gambar)
                                    <span class="avatar w-40">
                                        <img src="{{ $gambar }}" alt="Avatar">
                                        <i class="on b-white bottom"></i>
                                    </span>
                                @else
                                    Logout
                                @endif
                            </a>
                        </li>
                        <li class="nav-item hidden-md-up">
                            <a class="nav-link pl-2" data-toggle="collapse" data-target="#collapse">
                                <i class="material-icons">&#xe5d4;</i>
                            </a>
                        </li>
                    </ul>
                    <!-- / navbar right -->
                </div>
            </div>



            <div class="app-footer">
                <div class="p-2 text-xs">
                    <div class="pull-right text-muted py-1">
                        &copy; Copyright <strong>Flatkit</strong> <span class="hidden-xs-down">- Built with Love
                            v1.1.3</span>
                        <a ui-scroll-to="content"><i class="fa fa-long-arrow-up p-x-sm"></i></a>
                    </div>
                    <div class="nav">
                        <a class="nav-link" href="../">About</a>
                        <a class="nav-link" href="http://themeforest.net/user/flatfull/portfolio?ref=flatfull">Get
                            it</a>
                    </div>
                </div>
            </div>
            <div ui-view class="app-body" id="view">

                <!-- ############ PAGE START-->

                <!-- .modal -->
                <div id="m-a-f" class="modal fade" data-backdrop="true">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Logout?</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    Apakah Anda yakin ingin keluar?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                                    <button type="submit" class="btn btn-danger">Yes</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- / .modal -->
                <!-- / .modal -->
                {{-- content --}}

                <!-- ############ PAGE END-->
                @if (Auth::user()->role == 'dekan' || Auth::user()->role == 'rektor')
                    <script>
                        let lastPengajuanId = null;

                        function checkPengajuanBaru() {
                            $.ajax({
                                url: '/pengajuan/terbaru',
                                method: 'GET',
                                success: function(response) {
                                    if (!response) return;

                                    // Jika pertama kali, simpan ID saja tanpa alert
                                    if (lastPengajuanId === null) {
                                        lastPengajuanId = response.id;
                                        return;
                                    }

                                    if (response.id !== lastPengajuanId) {
                                        lastPengajuanId = response.id;

                                        Swal.fire({
                                            title: 'Pengajuan Baru!',
                                            text: `Dosen ${response.nama} - ket: ${response.jenis_kegiatan}`,
                                            icon: 'info',
                                            confirmButtonText: 'OK'
                                        });
                                    }
                                }
                            });
                        }

                        // Jalankan setiap 10 detik
                        setInterval(checkPengajuanBaru, 10000);

                        // Panggil pertama kali saat load
                        checkPengajuanBaru();
                    </script>
                @endif
                <div class="padding">
                    @yield('content')
                </div>
            </div>
        </div>
        <!-- / -->


        <!-- / -->

        <!-- ############ LAYOUT END-->

    </div>
    <!-- build:js scripts/app.html.js -->
    <!-- jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('assets/libs/jquery/jquery/dist/jquery.js') }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('assets/libs/jquery/tether/dist/js/tether.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jquery/bootstrap/dist/js/bootstrap.js') }}"></script>
    <!-- core -->
    <script src="{{ asset('assets/libs/jquery/underscore/underscore-min.js') }}"></script>
    <script src="{{ asset('assets/libs/jquery/jQuery-Storage-API/jquery.storageapi.min.js') }}"></script>
    <script src="{{ asset('assets/libs/jquery/PACE/pace.min.js') }}"></script>

    <script src="{{ asset('assets/scripts/config.lazyload.js') }}"></script>

    <script src="{{ asset('assets/scripts/palette.js') }}"></script>
    <script src="{{ asset('assets/scripts/ui-load.js') }}"></script>
    <script src="{{ asset('assets/scripts/ui-jp.js') }}"></script>
    <script src="{{ asset('assets/scripts/ui-include.js') }}"></script>
    <script src="{{ asset('assets/scripts/ui-device.js') }}"></script>
    <script src="{{ asset('assets/scripts/ui-form.js') }}"></script>
    <script src="{{ asset('assets/scripts/ui-nav.js') }}"></script>
    <!-- <script src="{{ asset('assets/scripts/ui-screenfull.js') }}"></script> -->
    <script src="{{ asset('assets/scripts/ui-scroll-to.js') }}"></script>
    <script src="{{ asset('assets/scripts/ui-toggle-class.js') }}"></script>

    <script src="{{ asset('assets/scripts/app.js') }}"></script>

    <!-- ajax -->
    <script src="{{ asset('assets/libs/jquery/jquery-pjax/jquery.pjax.js') }}"></script>
    <script src="{{ asset('assets/scripts/ajax.js') }}"></script>
    <!-- endbuild -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {

            function showHistory(kategori) {
                $('#history-table').fadeIn();
                $('#form-pelatihan').hide(); // untuk pelatihan dan serkom, pakai form yang sama
                $('#form-serkom').hide(); // untuk pelatihan dan serkom, pakai form yang sama
                $('#history-table tbody tr').hide();
                $('#history-table tbody tr.' + kategori).show();
            }

            // Tombol Show History Pelatihan
            $('#show-history-pelatihan').on('click', function() {
                showHistory('pelatihan');
            });

            // Tombol Show History Serkom (pastikan elemen ini ada)
            $('#show-history-serkom').on('click', function() {
                showHistory('serkom');
            });

            // Tombol Close History
            $('#close-history').on('click', function() {
                $('#history-table').fadeOut();
                $('#form-pelatihan').fadeIn();
                $('#form-serkom').fadeIn();
            });

            // Saat ganti tab
            $('a[data-toggle="tab"]').on('shown.bs.tab', function() {
                $('#history-table').hide();
                $('#form-pelatihan').show();
                $('#form-serkom').show();
            });

            // Jika tab aktif saat load adalah pelatihan atau serkom, dan user reload halaman
            const activeTab = $('.nav-link.active').text().trim();
            if (activeTab === 'Pelatihan/Seminar') {
                showHistory('pelatihan');
            } else if (activeTab === 'Sertifikasi Kompetensi') {
                showHistory('serkom');
            }
        });
    </script>


    <!-- pool -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>
