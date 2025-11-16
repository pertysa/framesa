<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil SMKN 4 Bogor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            AOS.init({ duration: 1000, once: true });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-white text-blue-900 flex flex-col min-h-screen" x-data="{ openVisi: false, openMisi: false, openSejarah: false }">

<!-- Header -->
<header class="bg-blue-700 text-white p-6 shadow-md sticky top-0 z-50">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <img src="{{ asset('images/logo.png') }}" alt="Logo SMKN 4" class="w-12 h-12 rounded-full">
            <div>
                <h1 class="text-2xl font-bold">SMKN 4 Bogor</h1>
                <p class="text-sm">Profil Sekolah</p>
            </div>
        </div>
    </div>
</header>

<!-- Sambutan Kepala Sekolah -->
<section class="py-20 bg-white" data-aos="fade-up">
    <div class="max-w-6xl mx-auto px-6 md:flex md:items-center md:gap-12">
        <div class="md:flex-1 flex justify-center mb-8 md:mb-0">
            <img src="{{ asset('images/kepsek.jpeg') }}" 
                 alt="Kepala Sekolah SMKN 4 Bogor" 
                 class="rounded-2xl shadow-lg w-full md:w-80 object-cover">
        </div>
        <div class="md:flex-1 text-center md:text-left">
            <h2 class="text-4xl font-bold mb-6 text-blue-700">Sambutan Kepala Sekolah</h2>
            <p class="text-gray-700 leading-relaxed text-lg mb-4">
                Assalamu’alaikum Warahmatullahi Wabarakatuh.
            </p>
            <p class="text-gray-700 leading-relaxed text-lg mb-4">
                Puji syukur kita panjatkan ke hadirat Allah SWT atas rahmat dan karunia-Nya. 
                SMK Negeri 4 Bogor senantiasa berkomitmen untuk memberikan pendidikan terbaik bagi generasi muda, 
                agar menjadi insan yang berilmu, berakhlak, dan siap menghadapi tantangan zaman.
            </p>
            <p class="text-gray-700 leading-relaxed text-lg mb-4">
                Kami terus berupaya meningkatkan kualitas pembelajaran, memperkuat kerja sama dengan dunia industri, 
                serta menciptakan lingkungan sekolah yang nyaman, kreatif, dan berkarakter.
            </p>
            <p class="text-gray-700 italic">
                Wassalamu’alaikum Warahmatullahi Wabarakatuh.<br>
                <strong class="block mt-2 text-blue-700">Drs. Mulya Murprihartono</strong>
                <span class="text-gray-500">Kepala Sekolah SMKN 4 Bogor</span>
            </p>
        </div>
    </div>
</section>

<!-- Tentang / Profil Sekolah -->
<section class="py-20 bg-gray-50" data-aos="fade-up">
    <div class="max-w-6xl mx-auto px-6 md:flex md:items-center md:gap-12">
        <div class="flex justify-center md:flex-1 mb-8 md:mb-0">
            <img src="{{ asset('images/depansmkn4.jpeg') }}" 
                 alt="Profil SMKN 4 Bogor" 
                 class="rounded-2xl shadow-lg w-full md:w-96 object-cover">
        </div>
        <div class="md:flex-1 text-center md:text-left">
            <h2 class="text-4xl font-bold mb-6 text-blue-700">Tentang SMKN 4 Bogor</h2>
            <p class="text-gray-700 leading-relaxed text-lg mb-4">
                SMK Negeri 4 Kota Bogor merupakan salah satu Sekolah Menengah Kejuruan unggulan yang berlokasi di Jalan Raya Tajur, Kota Bogor, Jawa Barat. Sekolah ini berdiri dengan tujuan mencetak lulusan yang terampil, berkarakter, dan siap kerja di dunia industri maupun wirausaha.
            </p>
            <p class="text-gray-600 italic mt-4"><strong>Kepala Sekolah:</strong> Bapak DRS. Mulya Murprihartono</p>
            <button @click="openSejarah = true" 
                    class="mt-4 px-6 py-2 rounded-lg bg-blue-700 text-white font-semibold hover:bg-blue-600 transition">
                Baca Sejarah Lengkap
            </button>
        </div>
    </div>

    <!-- Modal Sejarah -->
    <div x-show="openSejarah" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div @click.away="openSejarah = false" class="bg-white rounded-xl shadow-xl max-w-2xl w-11/12 p-6 relative">
            <button @click="openSejarah = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>
            <h3 class="text-2xl font-bold text-blue-700 mb-4">Sejarah SMKN 4 Bogor</h3>
            <p class="text-gray-700 leading-relaxed mb-2">
                SMK Negeri 4 Bogor berdiri pada tahun 1982 dengan visi mencetak lulusan terampil dan profesional di bidang kejuruan. Awalnya sekolah ini hanya memiliki beberapa program keahlian, namun seiring waktu berkembang menjadi sekolah unggulan dengan berbagai jurusan vokasi.
            </p>
            <p class="text-gray-700 leading-relaxed mb-2">
                Dalam perjalanannya, SMKN 4 Bogor telah menghasilkan banyak lulusan yang sukses bekerja di industri dan membuka usaha sendiri. Sekolah ini juga menjalin kerja sama dengan dunia usaha dan industri untuk meningkatkan kualitas pembelajaran serta pengalaman praktik siswa.
            </p>
            <p class="text-gray-700 leading-relaxed">
                Saat ini, SMKN 4 Bogor terus berkomitmen menjadi sekolah kejuruan yang inovatif, kreatif, dan berkarakter, serta selalu beradaptasi dengan perkembangan teknologi dan kebutuhan dunia kerja.
            </p>
        </div>
    </div>
</section>

<!-- Visi & Misi -->
<section class="py-20 bg-gray-50" data-aos="fade-up">
    <div class="max-w-5xl mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold mb-12 text-blue-700">Visi & Misi Sekolah</h2>

        <div class="flex justify-center gap-4 mb-8">
            <button @click="openVisi = true" class="px-6 py-2 rounded-lg bg-blue-700 text-white font-semibold hover:bg-blue-600 transition">Lihat Visi</button>
            <button @click="openMisi = true" class="px-6 py-2 rounded-lg bg-blue-700 text-white font-semibold hover:bg-blue-600 transition">Lihat Misi</button>
        </div>

        <!-- Modal Visi -->
        <div x-show="openVisi" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div @click.away="openVisi = false" class="bg-white rounded-xl shadow-xl max-w-lg w-11/12 p-6 relative">
                <button @click="openVisi = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>
                <h3 class="text-2xl font-bold text-blue-700 mb-4">Visi Sekolah</h3>
                <p class="text-gray-700">
                    Menjadi sekolah kejuruan unggul di bidang teknologi dan kreativitas, yang mampu mencetak lulusan berkompetensi tinggi, inovatif, dan berkarakter.
                </p>
            </div>
        </div>

        <!-- Modal Misi -->
        <div x-show="openMisi" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div @click.away="openMisi = false" class="bg-white rounded-xl shadow-xl max-w-lg w-11/12 p-6 relative">
                <button @click="openMisi = false" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-xl font-bold">&times;</button>
                <h3 class="text-2xl font-bold text-blue-700 mb-4">Misi Sekolah</h3>
                <ul class="list-disc list-inside space-y-2 text-gray-700 text-left">
                    <li>Menyelenggarakan pendidikan vokasi yang berkualitas dan relevan dengan dunia industri.</li>
                    <li>Mengembangkan kreativitas dan inovasi siswa melalui pembelajaran yang menarik.</li>
                    <li>Membentuk karakter siswa yang disiplin, bertanggung jawab, dan beretika.</li>
                    <li>Meningkatkan kompetensi guru melalui pelatihan dan pengembangan profesional.</li>
                    <li>Menjalin kerja sama yang baik dengan industri, masyarakat, dan institusi pendidikan lainnya.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-blue-800 text-white p-6 text-center mt-auto">
    <p>© 2025 SMKN 4 Bogor. All rights reserved.</p>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</body>
</html>
