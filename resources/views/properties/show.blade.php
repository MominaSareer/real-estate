<x-main-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-4">
            <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-800 font-medium tracking-tight">&larr; Back to Listings</a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <!-- Image -->
                <div class="h-96 lg:h-auto lg:min-h-[500px]">
                    <img src="{{ $property->image ?? 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1200&q=80' }}" alt="{{ $property->title }}" class="w-full h-full object-cover">
                </div>

                <!-- Content -->
                <div class="p-8 lg:p-12 flex flex-col justify-center">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <span class="inline-block bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase mb-3">{{ $property->type }}</span>
                            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ $property->title }}</h1>
                            <div class="mt-2 text-gray-500 flex items-center">
                                <svg class="w-5 h-5 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                {{ $property->location }}
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="block text-4xl font-extrabold text-indigo-600">${{ number_format($property->price, 2) }}</span>
                        </div>
                    </div>

                    <div class="prose prose-indigo prose-lg text-gray-600 max-w-none mb-8">
                        {!! nl2br(e($property->description)) !!}
                    </div>

                    <div class="mt-auto border-t border-gray-100 pt-8">
                        @auth
                            @php
                                $isFavorite = auth()->user()->favorites()->where('property_id', $property->id)->exists();
                            @endphp

                            @if($isFavorite)
                                <form action="{{ route('favorites.destroy', $property) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full flex items-center justify-center space-x-2 bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 py-4 rounded-xl font-bold transition duration-150">
                                        <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd" /></svg>
                                        <span>Remove from Favorites</span>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('favorites.store', $property) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center justify-center space-x-2 bg-indigo-600 text-white hover:bg-indigo-700 py-4 rounded-xl font-bold shadow-md hover:shadow-lg transition duration-150">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                        <span>Save to Favorites</span>
                                    </button>
                                </form>
                            @endif
                        @else
                            <div class="text-center p-4 bg-gray-50 rounded-xl border border-gray-200">
                                <p class="text-gray-600">Please <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">log in</a> to save this property to your favorites.</p>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>
