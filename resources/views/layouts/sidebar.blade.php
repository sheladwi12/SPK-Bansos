<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <div class="brand-link d-flex align-items-center">

        <img src="{{ asset('images/Tanah laut.png') }}"
            style="width:80px; height:80px; object-fit:contain;"
            class="elevation-2">

        <div class="ms-2" style="line-height:1.2;">
            <div style="font-size:14px; padding-left: 10px; font-weight:600; color:white;">
                SPK BANSOS
            </div>
            <div style="font-size:12px; padding-left: 10px; color:#c2c7d0;">
                Kabupaten Tanah Laut
            </div>
        </div>

    </div>

    <div class="sidebar">

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false">

                @auth

                {{-- ================= PETUGAS ================= --}}
                @if(auth()->user()->role == 'petugas')

                    {{-- Dashboard --}}
                    <li class="nav-item">
                        <a href="{{ route('dashboard.petugas') }}"
                           class="nav-link {{ request()->routeIs('dashboard.petugas') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    {{-- DATA MASTER --}}
                    <li class="nav-item has-treeview {{ request()->routeIs('warga.*') || request()->routeIs('kriteria.*') ? 'menu-open' : '' }}">

                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-database"></i>
                            <p>
                                Data Master
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="{{ route('warga.index') }}"
                                   class="nav-link {{ request()->routeIs('warga.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Data Warga</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('kriteria.index') }}"
                                   class="nav-link {{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Data Kriteria</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    {{-- Penilaian --}}
                    <li class="nav-item">
                        <a href="{{ route('penilaian.index') }}"
                           class="nav-link {{ request()->routeIs('penilaian.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-star"></i>
                            <p>Penilaian</p>
                        </a>
                    </li>

                    {{-- Perhitungan --}}
                    <li class="nav-item">
                        <a href="{{ route('perhitungan.index') }}"
                           class="nav-link {{ request()->routeIs('perhitungan.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calculator"></i>
                            <p>Perhitungan SAW</p>
                        </a>
                    </li>

                    {{-- Hasil --}}
                    <li class="nav-item">
                        <a href="{{ route('hasil.index') }}"
                           class="nav-link {{ request()->routeIs('hasil.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>Hasil Ranking</p>
                        </a>
                    </li>

                    {{-- Laporan --}}
                    <li class="nav-item has-treeview {{ request()->routeIs('laporan.*') ? 'menu-open' : '' }}">

                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>
                                Laporan
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="{{ route('laporan.penilaian') }}"
                                   class="nav-link {{ request()->routeIs('laporan.penilaian') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Penilaian Warga</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('laporan.perhitungan') }}"
                                   class="nav-link {{ request()->routeIs('laporan.perhitungan') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Hasil Perhitungan</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('laporan.ranking') }}"
                                   class="nav-link {{ request()->routeIs('laporan.ranking') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Ranking Penerima</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('laporan.status') }}"
                                   class="nav-link {{ request()->routeIs('laporan.status') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Status Persetujuan</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('laporan.rekap') }}"
                                   class="nav-link {{ request()->routeIs('laporan.rekap') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Rekap</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                @endif


                {{-- ================= KEPALA DESA ================= --}}
                @if(auth()->user()->role == 'kepala_desa')

                    <li class="nav-item">
                        <a href="{{ route('dashboard.kades') }}"
                           class="nav-link {{ request()->routeIs('dashboard.kades') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('persetujuan.index') }}"
                           class="nav-link {{ request()->routeIs('persetujuan.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-check-circle"></i>
                            <p>Persetujuan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('hasil.index') }}"
                           class="nav-link {{ request()->routeIs('hasil.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>Hasil Ranking</p>
                        </a>
                    </li>

                    {{-- Laporan --}}
                    <li class="nav-item has-treeview {{ request()->routeIs('laporan.*') ? 'menu-open' : '' }}">

                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <p>
                                Laporan
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="{{ route('laporan.penilaian') }}"
                                   class="nav-link {{ request()->routeIs('laporan.penilaian') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Penilaian Warga</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('laporan.perhitungan') }}"
                                   class="nav-link {{ request()->routeIs('laporan.perhitungan') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Hasil Perhitungan</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('laporan.ranking') }}"
                                   class="nav-link {{ request()->routeIs('laporan.ranking') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Ranking Penerima</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('laporan.status') }}"
                                   class="nav-link {{ request()->routeIs('laporan.status') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Status Persetujuan</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('laporan.rekap') }}"
                                   class="nav-link {{ request()->routeIs('laporan.rekap') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Rekap</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                @endif


                {{-- ================= LOGOUT ================= --}}
                <li class="nav-item mt-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <a href="{{ route('logout') }}"
                        class="nav-link"
                        onclick="event.preventDefault(); this.closest('form').submit();">

                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>

                        </a>
                    </form>
                </li>

                @endauth

            </ul>
        </nav>

    </div>
</aside>