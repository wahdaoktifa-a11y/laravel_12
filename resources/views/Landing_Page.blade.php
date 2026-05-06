<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Himpunan Mahasiswa Informatika - Laravel 12</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .placeholder-box {
            border: 2px dashed #cbd5e1;
            background-color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body class="bg-white text-gray-900 font-sans">

    <header class="relative bg-slate-900 text-white py-24 px-8">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-extrabold mb-6 leading-tight">
                    Himpunan Mahasiswa <span class="text-blue-500">Informatika</span> <br>
                    <span class="text-2xl md:text-3xl font-bold block mt-2 uppercase text-yellow-600">
                    Kabinet (Pilar Juang)
                    </span>
                </h1>
                <p class="text-lg text-gray-300">
                    Wadah kolaborasi, inovasi, dan pengembangan potensi mahasiswa Informatika untuk mewujudkan generasi teknologi yang unggul.
                </p>
            </div>
           <div class="placeholder-box h-[500px] overflow-hidden">
    <img src="{{ asset('images/media_satu.jpg') }}" alt="Foto Himpunan" class="w-full h-full object-cover">
</div>
    </header>
    <section id="visi-misi" class="py-20 px-8 bg-gray-50">
        <div class="max-w-6xl mx-auto text-center mb-16">
            <h2 class="text-3xl font-bold mb-4">Visi & Misi</h2>
            <div class="w-20 h-1 bg-blue-600 mx-auto"></div>
        </div>
        
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="bg-white p-8 rounded-xl shadow-md border-t-4 border-blue-600">
                <h3 class="text-2xl font-bold mb-4 text-blue-600">Visi</h3>
                <p class="text-gray-700 leading-relaxed italic">
                    "Menjadi Program Studi Informatika yang bereputasi dan bermartabat di bidang Informatika."
                </p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-md border-t-4 border-blue-600">
                <h3 class="text-2xl font-bold mb-4 text-blue-600">Misi</h3>
                <ul class="list-disc list-inside text-gray-700 space-y-2">
                    <li>Melaksanakan regenerasi yang bereputasi dan bermartabat untuk menghasilkan estafet kepengurusan.</li>
                    <li>Menyelenggarakan penelitian di bidang informatika yang bermanfaat bagi industri dan berkonstribusi nyata dalam pengembangan ilmu pengetahuan.</li>
                    <li>Melakukan pengabdian kepada masyarakat di bidang informatika yang berkonstribusi nyata untuk kemajuan masyarakat.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="py-20 px-8">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="placeholder-box h-96">
                <img src="{{ asset('images/media_dua.jpg') }}" alt="Foto Kegiatan departemen media" class="w-full h-full object-cover">
</div>
            <div>
                <h2 class="text-3xl font-bold mb-6 italic text-gray-800 underline decoration-blue-500">Departemen Media</h2>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Departemen Media adalah wadah dari himpunan. Kami bertanggung jawab atas seluruh publikasi digital, branding visual, dan manajemen konten media sosial. Di sini, kreativitas bertemu dengan teknologi untuk menyampaikan informasi yang menarik dan edukatif bagi seluruh warga Informatika.
                </p>
                
    </section>

    <footer class="py-12 text-center text-gray-500 text-sm border-t border-gray-100 bg-gray-50">
        &copy; {{ date('Y') }} Himpunan Mahasiswa Informatika.
    </footer>

</body>
</html>