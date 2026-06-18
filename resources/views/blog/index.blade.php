<x-app-layout>
    <div class="max-w-6xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">Our Blog</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($posts as $post)
                <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-100">
                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-gray-900 mb-2">
                            <a href="{{ route('blog.show', $post->slug) }}" class="hover:underline">
                                {{ $post->title }}
                            </a>
                        </h2>
                        <p class="text-gray-600 mb-4">{{ $post->excerpt }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="text-indigo-600 font-medium hover:text-indigo-500">
                            Read more &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>