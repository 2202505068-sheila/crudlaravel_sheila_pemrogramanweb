<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alat Medis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Alat Medis</h1>
            <a href="/alat/create" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow">
                + Tambah Alat Baru
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse bg-white">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="p-3 border">No</th>
                        <th class="p-3 border">Nama Alat</th>
                        <th class="p-3 border">Tahun</th>
                        <th class="p-3 border">Merek</th>
                        <th class="p-3 border">Lokasi</th>
                        <th class="p-3 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-700">
                    @forelse($alats as $index => $alat)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 border">{{ $index + 1 }}</td>
                            <td class="p-3 border font-semibold">{{ $alat->nama_alat }}</td>
                            <td class="p-3 border">{{ $alat->tahun }}</td>
                            <td class="p-3 border">{{ $alat->merek }}</td>
                            <td class="p-3 border"><span class="bg-gray-200 px-2 py-1 rounded text-sm">{{ $alat->lokasi }}</span></td>
                            <td class="p-3 border text-center flex justify-center gap-2">
                                <a href="/alat/{{ $alat->id }}/edit" class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs py-1 px-3 rounded shadow">
                                    Edit
                                </a>
                                <form action="/alat/{{ $alat->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs py-1 px-3 rounded shadow">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-4 text-center text-gray-500 italic">Belum ada data alat medis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>