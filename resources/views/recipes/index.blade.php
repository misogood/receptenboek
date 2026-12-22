<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Recepten
            </h2>
            @auth
                <a href="{{ route('recipes.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Nieuw recept
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 bg-green-100 text-green-800 sm:rounded-lg p-4">
                    {{ session('status') }}
                </div>
            @endif

            <form method="GET" action="{{ route('recipes.index') }}" class="mb-6 flex gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Zoek op titel of ingrediënt" class="w-full rounded-md border-gray-300 shadow-sm">
                <select name="category" class="rounded-md border-gray-300 shadow-sm">
                    <option value="">Alle categorieën</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item->id }}" @selected($category == $item->id)>{{ ucfirst($item->name) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Zoeken
                </button>
                @if ($search || $category)
                    <a href="{{ route('recipes.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                        Wissen
                    </a>
                @endif
            </form>

            @if ($recipes->isEmpty())
                <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-900">
                    @if ($search || $category)
                        Geen recepten gevonden.
                    @else
                        Er zijn nog geen recepten.
                    @endif
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($recipes as $recipe)
                        <a href="{{ route('recipes.show', $recipe) }}" class="block bg-white shadow-sm sm:rounded-lg p-6 hover:shadow-md">
                            <h3 class="font-semibold text-lg text-gray-900">{{ $recipe->title }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ ucfirst($recipe->category->name) }} - {{ $recipe->cooking_time }} minuten</p>
                            <p class="text-sm text-gray-500 mt-1">Door {{ $recipe->user->name }}</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
