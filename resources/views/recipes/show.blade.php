<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $recipe->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 bg-green-100 text-green-800 sm:rounded-lg p-4">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-900 space-y-6">
                <p class="text-sm text-gray-500">
                    {{ ucfirst($recipe->category->name) }} - {{ $recipe->cooking_time }} minuten - door {{ $recipe->user->name }}
                </p>

                <div>
                    <h3 class="font-semibold text-lg">Ingredienten</h3>
                    <p class="mt-2 whitespace-pre-line">{{ $recipe->ingredients }}</p>
                </div>

                <div>
                    <h3 class="font-semibold text-lg">Bereiding</h3>
                    <p class="mt-2 whitespace-pre-line">{{ $recipe->instructions }}</p>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-700">{{ $recipe->likes_count }} {{ $recipe->likes_count === 1 ? 'like' : 'likes' }}</span>

                    @can('like', $recipe)
                        <form method="POST" action="{{ route('recipes.like', $recipe) }}">
                            @csrf
                            <x-primary-button>{{ $liked ? 'Like weghalen' : 'Like' }}</x-primary-button>
                        </form>
                    @endcan
                </div>

                @can('update', $recipe)
                    <div class="flex items-center gap-4">
                        <a href="{{ route('recipes.edit', $recipe) }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Bewerken
                        </a>
                        <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" onsubmit="return confirm('Weet je zeker dat je dit recept wilt verwijderen?')">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>Verwijderen</x-danger-button>
                        </form>
                    </div>
                @endcan

                <a href="{{ route('recipes.index') }}" class="inline-block text-sm text-indigo-600 hover:underline">Terug naar alle recepten</a>
            </div>
        </div>
    </div>
</x-app-layout>
