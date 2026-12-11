<nav class="navbar navbar-expand-lg navbar-dark pmi-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ url('/') }}">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2"
                  style="width:32px;height:32px;background:rgba(10,132,255,0.18);border:1px solid rgba(10,132,255,0.45);color:#60a5fa;font-family:'JetBrains Mono',monospace;font-size:0.78rem;">
                PMI
            </span>
            <span>Forensic Clock AR</span>
            <span class="badge text-bg-primary fw-semibold d-none d-sm-inline" style="font-size:0.68rem;">Kel. 32</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1 flex-nowrap">
                <li class="nav-item">
                    <a class="nav-link text-nowrap px-2 {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-nowrap px-2 {{ request()->is('cases*') ? 'active' : '' }}" href="{{ url('/cases') }}">Kasus AR</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-nowrap px-2 {{ request()->is('autopsy-logs*') ? 'active' : '' }}" href="{{ url('/autopsy-logs') }}">Log AR</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-nowrap px-2 {{ request()->is('api-docs*') ? 'active' : '' }}" href="{{ url('/api-docs') }}">Base64 &amp; API</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-nowrap px-2 {{ request()->is('product*') ? 'active' : '' }}" href="{{ url('/product') }}">Produk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-nowrap px-2 {{ request()->is('category*') ? 'active' : '' }}" href="{{ url('/category') }}">Kategori</a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-primary btn-sm px-3 text-nowrap" href="{{ url('/pmi/dashboard.html') }}">
                        Workstation AR
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
