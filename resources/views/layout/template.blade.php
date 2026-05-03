<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>tiMovie - @yield('title', 'Website')</title>
    
    <!-- Bootstrap CSS -->
    <link href="/bootstrap/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts: Syne & Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Syne:wght@700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-body: #0b0f19;      /* Gelap pekat */
            --bg-card: #161b2b;      /* Navy gelap untuk card */
            --accent: #22d3ee;       /* Cyan Glow */
            --text-dim: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar Aesthetic */
        .navbar {
            background-color: rgba(11, 15, 25, 0.9) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 1.2rem 0;
        }

        .navbar-brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--accent) !important;
        }

        .nav-link {
            font-weight: 500;
            color: var(--text-dim) !important;
            transition: 0.3s;
        }

        .nav-link.active, .nav-link:hover {
            color: #ffffff !important;
        }

        /* Wrapper Konten */
        .content-wrapper {
            flex: 1;
            padding-top: 50px;
            padding-bottom: 50px;
        }

        h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        /* Card Film Aesthetic */
        .card {
            background-color: var(--bg-card);
            border: 1px solid rgba(255, 255, 255, 0.03);
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.5s ease;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.01);
            border-color: rgba(34, 211, 238, 0.3);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .card-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.25rem;
            color: #fff;
        }

        .card-text {
            color: var(--text-dim);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        /* Tombol Button Glow */
        .btn-success {
            background-color: var(--accent);
            border: none;
            color: #0b0f19;
            font-weight: 600;
            border-radius: 14px;
            padding: 10px 25px;
            transition: 0.3s;
        }

        .btn-success:hover {
            background-color: #ffffff;
            box-shadow: 0 0 20px rgba(34, 211, 238, 0.4);
            color: #0b0f19;
        }

        /* Footer minimalis */
        footer {
            background-color: #0b0f19;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 30px 0;
            color: var(--text-dim);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <!-- Struktur tetap memanggil partial navbar -->
    @include('partial.navbar')

    <main class="content-wrapper">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Struktur tetap memanggil partial footer -->
    @include('partial.footer')

    <script src="/bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>