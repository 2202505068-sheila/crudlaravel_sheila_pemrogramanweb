<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Alat Medis Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Tambah Alat Medis Baru</h1>
            <a href="/alat" class="text-gray-600 hover:text-gray-800 font-semibold">&larr; Kembali</a>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/alat" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-gray-700 font-medium mb-1">Nama Alat Medis</label>
                <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Stetoskop">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">Tahun Pengadaan</label>
                <input type="number" name="tahun" value="{{ old('tahun') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: 2024">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">Merek</label>
                <input type="text" name="merek" value="{{ old('merek') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Littmann">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-1">Lokasi Ruangan</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: R-01 (Maks. 10 karakter)">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded shadow transition duration-200">
                Simpan Data Alat
            </button>
        </form>
    </div>
</body>
</html>