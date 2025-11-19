@extends('layout.main')

@section('content')
    <section class="page-header">
        <h1>Hubungi Kami</h1>
    </section>

    <section class="kontak-container">
        <div class="kontak-info">
            <h2>Informasi Kontak</h2>
            <p><strong>Alamat:</strong> Jl. Surabaya Jaya No. 123, Surabaya</p>
            <p><strong>Email:</strong> aditolongindit@gmail.com</p>
            <p><strong>Telepon:</strong> (021) 12345678</p>
        </div>
        
        <div class="kontak-map">
            <iframe 
                src="https://www.google.com/maps/embed?pb=..." 
                width="600" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </section>
@endsection