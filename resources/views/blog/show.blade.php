<x-app-layout>
    <div class="max-w-3xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <a href="{{ route('blog.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Back to all posts</a>
        
        <h1 class="text-4xl font-extrabold text-gray-900 mt-4 mb-6">{{ $post->title }}</h1>
        
        <div class="prose max-w-none text-gray-700 leading-relaxed">
            {!! $post->body !!}
        </div>
    </div>
</x-app-layout>