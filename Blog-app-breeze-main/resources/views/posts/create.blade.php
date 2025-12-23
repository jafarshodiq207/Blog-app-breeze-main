<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Buat Post Baru</h1>

        <form action="{{ route('posts.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Input Judul -->
            <div>
                <label class="block font-semibold mb-1">Judul</label>
                <input 
                    type="text" 
                    name="title" 
                    value="{{ old('title') }}" 
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring focus:ring-blue-300"
                    required
                >
                @error('title')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Input Konten -->
            <div>
                <label class="block font-semibold mb-1">Isi Konten</label>
                <textarea 
                    name="content" 
                    rows="5" 
                    class="w-full border border-gray-300 rounded-md p-2 focus:ring focus:ring-blue-300"
                    required>{{ old('content') }}</textarea>
                @error('content')
                    <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tombol Simpan & Batal -->
            <div class="flex justify-end space-x-2">
                <a href="{{ route('posts.index') }}" 
                   class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                    Batal
                </a>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
