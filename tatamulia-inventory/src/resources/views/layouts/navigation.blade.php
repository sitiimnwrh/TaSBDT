<div class="sidebar">

    <div>

        <div class="logo">

            <i class="bi bi-box-seam-fill"></i>

            <span>TIMS Inventory</span>

        </div>

        <ul>

            <li>

                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <i class="bi bi-speedometer2"></i>

                    <span>Dashboard</span>

                </a>

            </li>

            <li class="menu-title">

                MASTER DATA

            </li>

            <li>

                <a href="{{ route('kategori.index') }}">

                    <i class="bi bi-tags-fill"></i>

                    <span>Kategori</span>

                </a>

            </li>

            <li>

                <a href="{{ route('supplier.index') }}">

                    <i class="bi bi-truck"></i>

                    <span>Supplier</span>

                </a>

            </li>

            <li>

                <a href="{{ route('gudang.index') }}">

                    <i class="bi bi-building"></i>

                    <span>Gudang</span>

                </a>

            </li>

            <li>

                <a href="{{ route('barang.index') }}">

                    <i class="bi bi-box"></i>

                    <span>Barang</span>

                </a>

            </li>

            <li class="menu-title">

                TRANSAKSI

            </li>

            <li>

                <a href="{{ route('barang-masuk.index') }}">

                    <i class="bi bi-arrow-down-circle-fill"></i>

                    <span>Barang Masuk</span>

                </a>

            </li>

            <li>

                <a href="{{ route('barang-keluar.index') }}">

                    <i class="bi bi-arrow-up-circle-fill"></i>

                    <span>Barang Keluar</span>

                </a>

            </li>

            <li>

                <a href="{{ route('mutasi-barang.index') }}">

                    <i class="bi bi-arrow-left-right"></i>

                    <span>Mutasi Barang</span>

                </a>

            </li>

            <li class="menu-title">

                MONITORING

            </li>

            <li>

                <a href="{{ route('monitoring.index') }}">

                    <i class="bi bi-diagram-3-fill"></i>

                    <span>Monitoring Node</span>

                </a>

            </li>

            <li>

                <a href="{{ route('laporan.index') }}">

                    <i class="bi bi-file-earmark-text-fill"></i>

                    <span>Laporan</span>

                </a>

            </li>

            <li>

                <a href="{{ route('laporan.sinkronisasi') }}">

                    <i class="bi bi-arrow-repeat"></i>

                    <span>Sinkronisasi</span>

                </a>

            </li>

        </ul>

    </div>

    <div class="user-panel">

        <div class="d-flex align-items-center gap-2 mb-3">

            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=2563eb&color=fff"
                 width="45"
                 class="rounded-circle">

            <div>

                <strong>{{ Auth::user()->name }}</strong><br>

                <small>Administrator</small>

            </div>

        </div>

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button class="btn btn-danger w-100">

                <i class="bi bi-box-arrow-right"></i>

                Logout

            </button>

        </form>

    </div>

</div>