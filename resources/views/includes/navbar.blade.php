<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/dashboard"><h5>🪟 Dashboard</h5></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/barang">📦 Barang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/pelanggan">📋 Pelanggan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/penjualan">📝 Penjualan</a>
                </li>
            </ul>
            <form action="/logout" method="post" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">⚠️ Logout</button>
            </form>
        </div>
    </div>
</nav>
