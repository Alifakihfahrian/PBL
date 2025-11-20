@extends('layout.main')

@section('content')

    <section class="page-header about-header">
        <h1>Tentang A-FUSION</h1>
    </section>

        <h2 class="section-title">Siapa Kami?</h2>
        <p style="text-align: center; max-width: 800px; margin: -20px auto 3rem auto; font-size: 1.1rem; color: #a0a0a0;">
            A-FUSION adalah perusahaan solusi teknologi yang berdedikasi untuk membantu bisnis bertransformasi secara digital. 
            Kami percaya bahwa teknologi yang tepat dapat membuka potensi tak terbatas.
        </p>

    <div class="container">
        <div class="visi-misi-container">
            <div class="visi-box">
                <h2>Visi</h2>
                <p>Menjadi mitra teknologi terdepan yang inovatif dan terpercaya di Indonesia.</p>
            </div>
            <div class="misi-box">
                <h2>Misi</h2>
                <ul>
                    <li>Memberikan solusi digital berkualitas tinggi.</li>
                    <li>Membangun tim profesional yang solid.</li>
                    <li>Mengedepankan kepuasan dan kesuksesan klien.</li>
                </ul>
            </div>
        </div>
    </div>

        <div class="container">
            <h2 class="section-title">Nilai-Nilai Kami</h2>
            <div class="services-container">
                <div class="service-box">
                    <h3>Inovasi</h3>
                    <p>Kami selalu mencari cara baru dan lebih baik untuk menyelesaikan masalah.</p>
                </div>
                <div class="service-box">
                    <h3>Integritas</h3>
                    <p>Kami bekerja dengan jujur, transparan, dan bertanggung jawab.</p>
                </div>
                <div class="service-box">
                    <h3>Kualitas</h3>
                    <p>Kami berkomitmen untuk memberikan hasil terbaik tanpa kompromi.</p>
                </div>
            </div>
        </div>

    <section class="tim-kami">
        <div class="container">
            <h2 class="section-title">Tim Profesional Kami</h2>
            <div class="tim-list">
                <div class="tim-anggota">
                    <img src="img/aku.png" alt="Foto Tim 1">
                    <h3>Muhammad Alif Fakih Fakhriansyah</h3>
                    <p>Chief Executive Officer</p>
                </div>
                <div class="tim-anggota">
                    <img src="img/adit.png" alt="Foto Tim 2">
                    <h3>Aditya Saputra Nursyamsi</h3>
                    <p>Project Manager</p>
                </div>
            </div>
        </div>
    </section>

@endsection