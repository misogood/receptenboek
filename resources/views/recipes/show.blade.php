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

                <a href="{{ route('recipes.index') }}" class="inline-block text-sm text-indigo-600 hover:underline">Terug naar alle recepten</a>
            </div>
        </div>
    </div>
</x-app-layout>
