<x-app-layout>
    <div class="container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4">Daftar Post</h1>

        @if(session('success'))
            <div class="text-green-600 mb-3">{{ session('success') }}</div>
        @endif

        @foreach ($posts as $post)
            <div class="border border-gray-300 rounded-lg p-4 mb-4">
                <h3 class="text-xl font-semibold">{{ $post->title }}</h3>
                <p class="text-gray-700 mb-2">{{ $post->content }}</p>
                <small class="text-gray-500">Oleh: {{ $post->user->name }}</small>

                <div class="mt-2 space-x-2">
                    @can('update', $post)
                        <a href="{{ route('posts.edit', $post) }}" class="text-blue-600 hover:underline">Edit</a>
                    @endcan

                    @can('delete', $post)
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    @endcan
                </div>
            </div>
        @endforeach

        @auth
            <a href="{{ route('posts.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Tambah Post Baru
            </a>
        @else
            <p class="mt-4">
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
                untuk membuat post.
            </p>
        @endauth
    </div>
</x-app-layout>
