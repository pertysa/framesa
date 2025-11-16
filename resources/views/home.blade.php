<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $homepage->title ?? 'SMKN 4 BOGOR| Website' }}</title>

  <!-- Tailwind & AOS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

  <script>
    function toggleMenu() {
      document.getElementById('mobile-menu').classList.toggle('hidden');
    }
    document.addEventListener("DOMContentLoaded", function() {
      AOS.init({ duration: 1200, once: true });
    });
  </script>

  <style>
    header { margin-bottom: 0 !important; }
    body { margin: 0; padding: 0; overflow-x: hidden; }
    #home { height: 100vh !important; background-position: center top; position: relative; overflow: hidden; }
    .carousel-inner img { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; transition: opacity 1s ease; }
    .modal-box { transform: scale(0.75) translateY(10px); opacity: 0; transition: all 0.3s ease; }
    .modal-box.show { transform: scale(1) translateY(0); opacity: 1; }
  </style>
</head>

<body class="bg-white text-blue-900 flex flex-col min-h-screen">

  <!-- Header -->
  <header class="bg-blue-700 text-white shadow-lg fixed top-0 left-0 w-full z-50">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
      <div class="flex items-center space-x-3">
        <img src="{{ asset('images/logoframesa.jpeg') }}" alt="Logo Framesa" class="w-10 h-10 rounded-full">
        <h1 class="text-xl md:text-2xl font-bold">Framesa</h1>
      </div>

      <nav class="hidden md:flex space-x-6 text-lg font-medium items-center">
        <a href="#home" class="hover:text-yellow-300 transition">Home</a>
        <a href="{{ route('profil-sekolah') }}" class="hover:text-yellow-300 transition">Profile Sekolah </a>
        <a href="#jurusan" class="hover:text-yellow-300 transition">Jurusan</a>
        <a href="#gallery" class="hover:text-yellow-300 transition">Galeri</a>
        <a href="#alamat" class="hover:text-yellow-300 transition">Alamat</a>
      </nav>

      <button class="md:hidden focus:outline-none" onclick="toggleMenu()">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-blue-600 text-center py-3">
      <a href="#home" class="block py-2 hover:bg-blue-500">Home</a>
      <a href="{{ route('profil-sekolah') }}" class="block py-2 hover:bg-blue-500">Profile Sekolah </a>
      <a href="#jurusan" class="block py-2 hover:bg-blue-500">Jurusan</a>
      <a href="#gallery" class="block py-2 hover:bg-blue-500">Galeri</a>
      <a href="#alamat" class="block py-2 hover:bg-blue-500">Alamat</a>
    </div>
  </header>

  <!-- Hero Section -->
  <section id="home" class="relative h-screen flex flex-col justify-center items-center text-center overflow-hidden">
    <div class="absolute inset-0">
      <div class="carousel w-full h-full relative">
        <div class="carousel-inner w-full h-full absolute top-0 left-0">
          <img src="{{ asset('images/lapangan3.jpeg') }}" id="slide1" class="opacity-100">
          <img src="{{ asset('images/lapangan.jpeg') }}" id="slide2" class="opacity-0">
        </div>
      </div>
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    </div>

    <div class="relative z-10 px-6 md:px-12 max-w-3xl" data-aos="fade-up">
      <h2 class="text-4xl md:text-5xl font-bold mb-4 text-white">{{ $homepage->title ?? 'Selamat Datang di SMKN 4 BOGOR' }}</h2>
      <p class="text-lg md:text-xl mb-6 leading-relaxed text-white">
        {{ $homepage->content ?? 'SMKN 4 Bogor juga aktif dalam kompetisi, pameran, dan kegiatan sosial, menjadikannya tempat belajar yang dinamis dan inovatif bagi para siswa yang ingin meraih prestasi di dunia pendidikan maupun industri.' }}
      </p>
      <a href="{{ route('profil-sekolah') }}" class="bg-yellow-400 text-blue-900 px-6 py-3 rounded-lg font-semibold hover:bg-yellow-300 transition transform hover:scale-105">
        Profil Sekolah
      </a>
    </div>
  </section>

  <script>
    let currentSlide = 1;
    const slide1 = document.getElementById('slide1');
    const slide2 = document.getElementById('slide2');
    function showSlide(n) {
      if (n === 1) {
        slide1.classList.remove('opacity-0'); slide1.classList.add('opacity-100');
        slide2.classList.remove('opacity-100'); slide2.classList.add('opacity-0');
        currentSlide = 1;
      } else {
        slide2.classList.remove('opacity-0'); slide2.classList.add('opacity-100');
        slide1.classList.remove('opacity-100'); slide1.classList.add('opacity-0');
        currentSlide = 2;
      }
    }
    function nextSlide() { showSlide(currentSlide === 1 ? 2 : 1); }
    function prevSlide() { showSlide(currentSlide === 1 ? 2 : 1); }
    setInterval(() => { nextSlide(); }, 5000);
  </script>

  <!-- Jurusan -->
<section id="jurusan" class="py-20 bg-white">
  <h2 class="text-4xl font-bold mb-12 text-center text-blue-700" data-aos="fade-right">Jurusan</h2>
  <div class="grid md:grid-cols-4 gap-8 max-w-7xl mx-auto px-6">
    @foreach($jurusans as $j)
    <div class="bg-white rounded-xl shadow-lg overflow-hidden text-center hover:scale-105 transition-transform" data-aos="zoom-in">
      @if($j->foto)
        <img src="{{ $j->foto }}" alt="{{ $j->nama }}" class="w-full h-48 object-cover">
      @else
        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">No Image</div>
      @endif
      <div class="p-5">
        <h3 class="text-xl font-semibold text-blue-700 mb-2">{{ $j->nama }}</h3>
        <button onclick="openModal('{{ $j->nama }}', `{{ $j->deskripsi }}`)" class="text-blue-500 font-semibold hover:underline">Baca Selengkapnya</button>
      </div>
    </div>
    @endforeach
  </div>
</section>

<!-- Modal Jurusan -->
<div id="modalJurusan" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
  <div class="bg-white rounded-xl max-w-lg w-full p-6 relative">
    <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-2xl font-bold">&times;</button>
    <h3 id="modalTitle" class="text-2xl font-bold mb-4 text-blue-700"></h3>
    <p id="modalContent" class="text-gray-700"></p>
  </div>
</div>

<script>
  function openModal(title, content) {
    document.getElementById('modalTitle').innerText = title;
    document.getElementById('modalContent').innerHTML = content;
    document.getElementById('modalJurusan').classList.remove('hidden');
    document.getElementById('modalJurusan').classList.add('flex');
  }

  function closeModal() {
    document.getElementById('modalJurusan').classList.add('hidden');
    document.getElementById('modalJurusan').classList.remove('flex');
  }
</script>


  <!-- Galeri -->
  <section id="gallery" class="py-20 bg-blue-50" data-aos="fade-left">
    <div class="max-w-7xl mx-auto px-6 text-center mb-12">
      <h2 class="text-4xl font-bold text-blue-700 mb-4">Galeri Foto</h2>
      <p class="text-gray-700 text-lg max-w-3xl mx-auto">Lihat berbagai dokumentasi dan aktivitas terbaru.</p>
    </div>

    <div class="max-w-7xl mx-auto px-6 grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach($kategoris as $kategori)
      <div class="group bg-white rounded-xl shadow-lg hover:shadow-2xl transition transform hover:scale-105 p-6 text-center border border-blue-200 flex flex-col justify-between" data-aos="fade-up">
        <div>
          <div class="text-5xl mb-4">
            @if(strtolower($kategori->nama)=='Kegiatan') 📸
            @elseif(strtolower($kategori->nama)=='Prestasi') 🏆
            @elseif(strtolower($kategori->nama)=='Ekstrakurikuler') 🎯
            @else 📁
            @endif
          </div>
          <h3 class="text-2xl font-semibold text-blue-700 mb-2">{{ $kategori->nama }}</h3>
          <p class="text-gray-500 text-xs italic">📷 {{ $kategori->galleries->count() }} foto</p>
        </div>
        <a href="{{ route('gallery.public', $kategori->id) }}" class="mt-4 inline-block bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold hover:bg-blue-800 transition">Lihat Galeri</a>
      </div>
      @endforeach
    </div>
  </section>

<!-- Alamat & Kontak -->
<section id="alamat" class="py-20 bg-white" data-aos="fade-up">
  <h2 class="text-4xl font-bold mb-12 text-center text-blue-700">
    Alamat & Kontak Kami
  </h2>

  <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">

    <!-- Kolom Kiri: Google Maps -->
    <div class="shadow-lg rounded-2xl overflow-hidden border border-gray-200">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.9040837364215!2d106.822119!3d-6.6407334!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c8b16ee07ef5%3A0x14ab253dd267de49!2sSMK%20Negeri%204%20Bogor%20(Nebrazka)!5e0!3m2!1sid!2sid!4v1731379242000!5m2!1sid!2sid"
        width="100%"
        height="400"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

    <!-- Kolom Kanan: Kotak Kontak -->
    <div class="bg-blue-50 shadow-xl rounded-2xl p-8 border border-blue-200 text-gray-700">
      <h3 class="text-2xl font-semibold text-blue-700 mb-6">Hubungi Kami</h3>

      <p class="mb-3">
        <strong>Alamat:</strong><br>
        SMK Negeri 4 Bogor (Nebrazka)<br>
        Jl. Raya Tajur No.45, Muarasari, Kec. Bogor Selatan,<br>
        Kota Bogor, Jawa Barat 16137
      </p>

      <p class="mb-3">
        <strong>Telepon / WhatsApp:</strong><br>
        <a href="https://wa.me/6281212345678"
           target="_blank"
           class="text-blue-600 font-medium hover:underline">
          +62 812-1234-5678
        </a>
      </p>

      <p class="mb-6">
        <strong>Email:</strong><br>
        <a href="mailto:info@smkn4bogor.sch.id"
           class="text-blue-600 font-medium hover:underline">
          info@smkn4bogor.sch.id
        </a>
      </p>

      <div class="flex space-x-5 text-3xl mt-4">
        <a href="https://www.instagram.com/smkn4bogor/"
           target="_blank"
           class="hover:text-pink-500 transition">
          <i class="fab fa-instagram"></i>
        </a>
        <a href="https://www.youtube.com/@smkn4bogor"
           target="_blank"
           class="hover:text-red-500 transition">
          <i class="fab fa-youtube"></i>
        </a>
      </div>
    </div>

  </div>
</section>

<!-- Footer -->
<footer class="bg-gradient-to-b from-blue-800 to-blue-900 text-white pt-12 pb-6 mt-auto" data-aos="zoom-in">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-10 text-center md:text-left">
    
    <!-- Kolom 1: Logo dan Deskripsi -->
    <div>
      <div class="flex justify-center md:justify-start items-center space-x-3 mb-4">
        <img src="{{ asset('images/logoframesa.jpeg') }}" class="w-12 h-12 rounded-full" alt="Logo Framesa">
        <h3 class="text-2xl font-bold">Framesa</h3>
      </div>
      <p class="text-gray-300 mb-4">
        Framesa adalah platform digital kreatif yang menyediakan layanan teknologi dan media untuk kebutuhan modern.
      </p>
    </div>

    <!-- Kolom 2: Menu -->
    <div>
      <h4 class="text-lg font-semibold mb-4 border-b border-gray-500 pb-2 inline-block">Menu</h4>
      <ul class="space-y-2">
        <li><a href="#home" class="hover:text-yellow-300 transition">Home</a></li>
        <li><a href="{{ route('profil-sekolah') }}" class="hover:text-yellow-300 transition">Profil Sekolah</a></li>
        <li><a href="#jurusan" class="hover:text-yellow-300 transition">Jurusan</a></li>
        <li><a href="#gallery" class="hover:text-yellow-300 transition">Galeri</a></li>
        <li><a href="#alamat" class="hover:text-yellow-300 transition">Alamat</a></li>
      </ul>
    </div> 

  </div>

  <!-- Bagian Bawah Footer -->
  <div class="border-t border-gray-600 mt-10 pt-4 text-center text-gray-300 text-sm">
    <p>© 2025 Framesa. All rights reserved.</p>
  </div>
</footer>


</body>
</html>
