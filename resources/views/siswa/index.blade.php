<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-emerald-400 flex flex-col items-center py-10 font-sans">

    <h1 class="text-3xl font-bold mb-6 text-gray-800">Data Siswa</h1>

    <a href="{{ route('siswa.create') }}"
       class="bg-green-500 px-4 py-2 mb-6 rounded-2xl text-white shadow-md
              hover:bg-green-600 transition-all duration-300 ease-in-out">
        Tambah Siswa
    </a>

    @if(session('success'))
        <p class="text-green-700 mb-4 font-medium bg-green-100 px-4 py-2 rounded-lg shadow-sm">
            {{ session('success') }}
        </p>
    @endif

    <div class="overflow-x-auto w-full max-w-5xl">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-md overflow-hidden">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Nama</th>
                    <th class="px-4 py-2 border">Kelas</th>
                    <th class="px-4 py-2 border">Jurusan</th>
                    <th class="px-4 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $s)
                <tr class="hover:bg-sky-50 transition-colors">
                    <td class="px-4 py-2 border">{{ $s->id }}</td>
                    <td class="px-4 py-2 border">{{ $s->name }}</td>
                    <td class="px-4 py-2 border">{{ $s->kelas }}</td>
                    <td class="px-4 py-2 border">{{ $s->jurusan }}</td>
                    <td class="px-4 py-2 border flex gap-2 justify-center">
                        <a href="{{ route('siswa.edit', $s->id) }}"
                           class="bg-blue-500 text-white px-3 py-1 rounded-lg shadow-sm
                                  hover:bg-blue-600 transition-all duration-300">
                             Edit
                        </a>
                        <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-500 text-white px-3 py-1 rounded-lg shadow-sm
                                           hover:bg-red-600 transition-all duration-300">
                             Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
