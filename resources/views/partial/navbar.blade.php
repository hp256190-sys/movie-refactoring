<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #0f172a;">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="/" style="color: #fbbf24;">KallMovie</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('movies/create') ? 'active' : '' }}" href="/movies/create">Input Movie</a>
                </li>
            </ul>
            <form action="/" class="d-flex" role="search" method="GET">
                <input class="form-control me-2 border-0" type="search" name="search" placeholder="Cari film..." aria-label="Search" style="background-color: #1e293b; color: white;">
                <button class="btn btn-warning fw-semibold" type="submit" style="background-color: #fbbf24; border: none;">Search</button>
            </form>
        </div>
    </div>
</nav>