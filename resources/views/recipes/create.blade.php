<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nieuw recept
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-gray-900">
                <form method="POST" action="{{ route('recipes.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="title" value="Titel" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    <div>
                        <x-input-label for="category_id" value="Categorie" />
                        <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="">Kies een categorie</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ ucfirst($category->name) }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('category_id')" />
                    </div>

                    <div>
                        <x-input-label for="cooking_time" value="Bereidingstijd (minuten)" />
                        <x-text-input id="cooking_time" name="cooking_time" type="number" min="1" max="1440" class="mt-1 block w-full" :value="old('cooking_time')" required />
                        <x-input-error class="mt-2" :messages="$errors->get('cooking_time')" />
                    </div>

                    <div>
                        <x-input-label for="ingredients" value="Ingredienten" />
                        <textarea id="ingredients" name="ingredients" rows="5" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('ingredients') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('ingredients')" />
                    </div>

                    <div>
                        <x-input-label for="instructions" value="Bereiding" />
                        <textarea id="instructions" name="instructions" rows="8" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('instructions') }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('instructions')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Opslaan</x-primary-button>
                        <a href="{{ route('recipes.index') }}" class="text-sm text-gray-600 hover:underline">Annuleren</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
