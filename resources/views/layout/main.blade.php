<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A-FUSION Company Profile</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="body-fade-in">

    <header>
    <nav>
        <div class="nav-left">
            <a href="/" class="brand-logo">
                <img src="img/logo.png" alt="A-FUSION Logo" style="height: 90px;">
            </a>
        </div>

        <div class="nav-center">
            <a href="/">Home</a>
            <a href="/tentang">Tentang Kami</a>
            <a href="/layanan">Layanan</a>
            <a href="/portfolio">Portfolio</a>
            <a href="/kontak">Kontak</a>
        </div>

        <div class="nav-right">
            
            <div class="search-box">
                <input type="text" placeholder="Search...">
                <button type="button"><i class="fas fa-search"></i></button>
            </div>

            <div class="header-icons">
                <a href="#" class="icon-link"><i class="far fa-bell"></i></a>
                <a href="#" class="icon-link"><i class="far fa-user"></i></a>
            </div>
            
        </div>
    </nav>
</header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2025 A-FUSION. All rights reserved.</p>
    </footer>


    <script>
        // Fungsi untuk memicu animasi fade-out
        function fadeOutAndNavigate(event) {
            // 1. Menghentikan link agar tidak langsung pindah
            event.preventDefault();

            // 2. Ambil URL tujuan dari link yang diklik
            const linkUrl = event.currentTarget.href;

            // 3. Tambahkan class 'fade-out' ke body
            document.body.classList.add('body-fade-out');
            // Hapus class 'fade-in' agar tidak konflik
            document.body.classList.remove('body-fade-in');

            // 4. Tunggu 500ms (sesuai durasi animasi fadeOutPage)
            setTimeout(function() {
                // 5. Setelah animasi selesai, pindah ke halaman baru
                window.location.href = linkUrl;
            }, 500); // 500ms = 0.5 detik
        }

        // Cari semua link <a> di dalam website
        document.addEventListener("DOMContentLoaded", function() {
            const links = document.querySelectorAll('a');

            links.forEach(function(link) {
                // Kita hanya ingin memproses link internal (di dalam web kita)
                // Bukan link ke web luar (http), link #, atau mailto:
                if (link.href.startsWith(window.location.origin) && !link.href.includes('#') && !link.href.startsWith('mailto:')) {
                    
                    // Jangan animasikan jika user buka tab baru (Ctrl+Klik)
                    link.addEventListener('click', function(event) {
                        if (event.metaKey || event.ctrlKey) {
                            return; // Biarkan browser buka tab baru
                        }
                        fadeOutAndNavigate(event);
                    });
                }
            });
        });
    </script>

</body>
</html>