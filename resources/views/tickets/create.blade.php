<x-app-layout>
<div class="max-w-2xl mx-auto mt-8">
    <h2 class="text-xl font-bold mb-4">Buat Laporan</h2>

    <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" placeholder="Judul" class="w-full mb-3 border p-2" required>

        <textarea name="description" placeholder="Deskripsi" class="w-full mb-3 border p-2" required></textarea>

        <input type="text" name="location" placeholder="Lokasi" class="w-full mb-3 border p-2" required>

        <select name="category_id" class="w-full mb-3 border p-2" required>
            <option value="">Pilih Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>

        <input type="file" name="image" class="w-full mb-3">

        <button type="submit" class="bg-blue-500 text-white px-4 py-2">
            Kirim Laporan
        </button>
    </form>
</div>
</x-app-layout>
