<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-emerald-600 min-h-screen flex flex-col items-center justify-center font-sans">

    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Edit Data Siswa</h1>

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" name="name"
                       value="{{ old('name', $siswa->name) }}" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 mt-1
                              focus:outline-none focus:ring-2 focus:ring-sky-400">
            </div>

            <!-- Input Kelas -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Kelas</label>
                <input type="text" name="kelas"
                       value="{{ old('kelas', $siswa->kelas) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 mt-1
                              focus:outline-none focus:ring-2 focus:ring-sky-400">
            </div>

            <!-- Input Jurusan -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Jurusan</label>
                <input type="text" name="jurusan"
                       value="{{ old('jurusan', $siswa->jurusan) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 mt-1
                              focus:outline-none focus:ring-2 focus:ring-sky-400">
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('siswa.index') }}"
                   class="bg-gray-400 text-white px-4 py-2 rounded-lg
                          hover:bg-gray-500 transition-all duration-300">
                     Kembali
                </a>

                <button type="submit"
                        class="bg-green-500 text-white px-4 py-2 rounded-lg
                               hover:bg-green-600 transition-all duration-300">
                     Update
                </button>
            </div>
        </form>
    </div>

</body>
</html>
