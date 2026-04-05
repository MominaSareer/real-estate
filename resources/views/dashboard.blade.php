<x-main-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Favorites') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-8">
                @if($favorites->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($favorites as $favorite)
                            @php $property = $favorite->property; @endphp
                            <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden hover:shadow-md transition group">
                                <a href="{{ route('properties.show', $property) }}" class="block">
                                    <div class="h-48 w-full overflow-hidden relative">
                                        <img src="{{ $property->image ?? 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-2 py-1 rounded-full text-xs font-bold text-indigo-700">
                                            ${{ number_format($property->price, 2) }}
                                        </div>
                                    </div>
                                    <div class="p-5">
                                        <h3 class="text-lg font-bold text-gray-900 mb-1 truncate">{{ $property->title }}</h3>
                                        <div class="text-xs text-gray-500 mb-4">{{ $property->location }}</div>
                                    </div>
                                </a>
                                <div class="px-5 pb-5 pt-0 mt-auto">
                                    <form action="{{ route('favorites.destroy', $property) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full text-center text-sm font-semibold text-red-600 border border-red-200 rounded-lg py-2 hover:bg-red-50 transition">
                                            Remove Favorite
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6">
                        {{ $favorites->links() }}
                    </div>
                @else
                    <div class="text-center py-16">
                        <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        <h3 class="mt-4 text-lg font-medium text-gray-900">No favorite properties yet</h3>
                        <p class="mt-2 text-gray-500 max-w-md mx-auto">Browse our listings and save properties you love to easily find them later.</p>
                        <div class="mt-6">
                            <a href="{{ route('home') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                                Browse Properties
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-main-layout>
