<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Beheer recepten
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 bg-green-100 text-green-800 sm:rounded-lg p-4">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-3">Titel</th>
                            <th class="px-6 py-3">Categorie</th>
                            <th class="px-6 py-3">Gemaakt door</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($recipes as $recipe)
                            <tr>
                                <td class="px-6 py-4">
                                    <a href="{{ route('recipes.show', $recipe) }}" class="underline">{{ $recipe->title }}</a>
                                </td>
                                <td class="px-6 py-4">{{ ucfirst($recipe->category->name) }}</td>
                                <td class="px-6 py-4">{{ $recipe->user->name }}</td>
                                <td class="px-6 py-4">
                                    @if ($recipe->is_active)
                                        <span class="text-green-700">Actief</span>
                                    @else
                                        <span class="text-red-700">Niet actief</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('admin.recipes.toggle', $recipe) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center px-3 py-1 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                            {{ $recipe->is_active ? 'Zet uit' : 'Zet aan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
