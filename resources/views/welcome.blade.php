<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMIT - Pendaftaran & Aspirasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #FFEBCD; font-family: 'sans-serif'; }
        .accent-color { background-color: #E9967A; }
        .accent-text { color: #E9967A; }
    </style>
</head>
<body class="py-10 px-5">
    <div class="max-w-4xl mx-auto text-center mb-10">
        <h1 class="text-4xl font-bold text-gray-800">Halo, Mahasiswa Informatika!</h1>
        <p class="text-gray-600 mt-2">Silakan isi form di bawah untuk bergabung atau sampaikan aspirasimu.</p>
    </div>

    @if(session('success'))
        <div class="max-w-4xl mx-auto mb-5 p-4 bg-green-100 text-green-700 rounded-lg shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Form Pendaftaran -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-orange-100">
            <h2 class="text-2xl font-semibold mb-6 accent-text">Pendaftaran Anggota</h2>
            <form action="{{ route('daftar.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" name="nama" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 p-3 outline-none focus:ring-2 focus:ring-orange-200" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">NIM</label>
                    <input type="text" name="nim" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 p-3 outline-none focus:ring-2 focus:ring-orange-200" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Divisi Pilihan</label>
                    <select name="divisi" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 p-3 outline-none focus:ring-2 focus:ring-orange-200">
                        <option value="Web Development">Web Development</option>
                        <option value="Desain Grafis">Desain Grafis</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Motivasi</label>
                    <textarea name="motivasi" rows="3" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 p-3 outline-none focus:ring-2 focus:ring-orange-200" required></textarea>
                </div>
                <button type="submit" class="w-full accent-color text-white font-bold py-3 rounded-xl hover:opacity-90 transition shadow-lg">Kirim Pendaftaran</button>
            </form>
        </div>

        <!-- Form Aspirasi -->
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-orange-100 h-fit">
            <h2 class="text-2xl font-semibold mb-6 accent-text">Kotak Aspirasi</h2>
            <form action="{{ route('aspirasi.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Kategori</label>
                    <input type="text" name="kategori" placeholder="Contoh: Fasilitas Kampus" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 p-3 outline-none focus:ring-2 focus:ring-orange-200" required>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Pesan / Aspirasi</label>
                    <textarea name="pesan" rows="6" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 p-3 outline-none focus:ring-2 focus:ring-orange-200" required></textarea>
                </div>
                <button type="submit" class="w-full bg-gray-800 text-white font-bold py-3 rounded-xl hover:bg-gray-700 transition shadow-lg">Kirim Aspirasi</button>
            </form>
        </div>
    </div>
</body>
</html>