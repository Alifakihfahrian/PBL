@extends('layout.main')

@section('content')

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <style>
        /* CSS DARI SEBELUMNYA (TIDAK BERUBAH) */
        .swiper {
            width: 100%;
            padding-top: 20px;
            padding-bottom: 50px;
        }
        .swiper-slide {
            display: flex;
            justify-content: center;
            height: auto; 
            padding: 10px; 
        }
        .service-box {
            width: 100%;
            height: 100%; 
            margin: 0;
            flex-basis: auto !important; 
            display: flex;
            flex-direction: column;
        }
        .service-box img {
            width: 100%;
            height: 200px; 
            object-fit: cover;
            border-radius: 8px 8px 0 0;
            margin-bottom: 15px;
        }
        .swiper-pagination-bullet-active {
            background: #64b5f6 !important;
        }
    </style>

    <section class="page-header">
        <h1>Layanan Kami</h1>
    </section>

    <section>
        <div class="container">
            <p style="text-align: center; margin-bottom: 30px;">Kami menyediakan berbagai solusi digital untuk bisnis Anda.</p>
            
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <div class="service-box">
                            <img src="https://dicoding-assets.sgp1.cdn.digitaloceanspaces.com/blog/wp-content/uploads/2025/06/types-of-web-development-services.jpg" alt="Web Dev">
                            <h3>Web Development</h3>
                            <p>Wujudkan website impian Anda. Kami membangun company profile, toko online, dan aplikasi web kustom.</p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box">
                            <img src="https://img.freepik.com/foto-gratis/pemasaran-digital-dengan-ikon-dan-pebisnis_53876-94833.jpg" alt="Digital Marketing">
                            <h3>Digital Marketing</h3>
                            <p>Jangkau pelanggan di dunia digital melalui strategi media sosial, content marketing, dan iklan (Ads).</p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box">
                            <img src="https://bif.telkomuniversity.ac.id/wp-content/uploads/2024/09/Mengapa-UI-UX-Design-Sangat-Penting-dalam-Pengembangan-Aplikasi.png" alt="UI UX">
                            <h3>UI/UX Design</h3>
                            <p>Desain yang memanjakan pengguna. Kami menciptakan tampilan menarik dan alur yang mudah digunakan.</p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box">
                            <img src="https://satriadigital.com/images/asset/76c2346781fd887442503e50375c776a.jpg" alt="SEO">
                            <h3>SEO</h3>
                            <p>Optimasi website Anda agar mudah ditemukan di Google dan mendatangkan traffic berkualitas.</p>
                        </div>
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="service-box">
                            <img src="https://pasla.jambiprov.go.id/wp-content/uploads/2023/06/Data-Analytics-vs-Data-Analysis.png" alt="Data Analyst">
                            <h3>Data Analyst</h3>
                            <p>Ubah data menjadi keputusan cerdas. Temukan insight tersembunyi untuk strategi bisnis.</p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box">
                            <img src="https://miro.medium.com/1*DFVSSAAyDs_IPWvWg40ytw.jpeg" alt="Cyber Security">
                            <h3>Cyber Security</h3>
                            <p>Lindungi sistem dan data Anda dari ancaman siber dan kebocoran data melalui strategi pertahanan.</p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="service-box">
                            <img src="https://dashboard.primakara.ac.id/uploads/small_Visual_Branding_62335b1bf3.jpeg" alt="Branding">
                            <h3>Branding</h3>
                            <p>Ciptakan identitas tak terlupakan. Kami merancang logo dan brand voice yang kuat.</p>
                        </div>
                    </div>

                </div> 
                <div class="swiper-pagination"></div>
            </div> 
        </div> 
    </section>
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        const swiper = new Swiper('.mySwiper', {
            
            spaceBetween: 30, 
            loop: true,

            // === TAMBAHKAN BLOK INI UNTUK AUTOPLAY ===
            autoplay: {
              delay: 1000, // Waktu tunggu 2.5 detik per slide
              disableOnInteraction: false, // Lanjut autoplay walau di-klik/geser manual
            },
            // ==========================================

            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },

            breakpoints: {
                320: { slidesPerView: 1, spaceBetween: 20 },
                640: { slidesPerView: 2, spaceBetween: 20 },
                1024: { slidesPerView: 3, spaceBetween: 30 }
            }
        });
    </script>
    @endsection