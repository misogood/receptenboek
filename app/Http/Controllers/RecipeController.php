<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);

        $search = $request->input('search');
        $category = $request->input('category');

        $query = Recipe::with(['category', 'user'])->where('is_active', true)->latest();

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('ingredients', 'like', '%' . $search . '%');
            });
        }

        if ($category) {
            $query->where('category_id', $category);
        }

        $recipes = $query->get();
        $categories = Category::orderBy('id')->get();

        return view('recipes.index', compact('recipes', 'search', 'category', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('id')->get();

        return view('recipes.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'cooking_time' => ['required', 'integer', 'min:1', 'max:1440'],
            'ingredients' => ['required', 'string'],
            'instructions' => ['required', 'string'],
        ]);

        $recipe = $request->user()->recipes()->create($validated);

        return redirect()->route('recipes.show', $recipe)->with('status', 'Je recept is geplaatst.');
    }

    public function show(Recipe $recipe): View
    {
        Gate::authorize('view', $recipe);

        $recipe->loadCount('likes');
        $liked = auth()->check() && $recipe->likes()->where('user_id', auth()->id())->exists();

        return view('recipes.show', compact('recipe', 'liked'));
    }

    public function edit(Recipe $recipe): View
    {
        Gate::authorize('update', $recipe);

        $categories = Category::orderBy('id')->get();

        return view('recipes.edit', compact('recipe', 'categories'));
    }

    public function update(Request $request, Recipe $recipe): RedirectResponse
    {
        Gate::authorize('update', $recipe);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'cooking_time' => ['required', 'integer', 'min:1', 'max:1440'],
            'ingredients' => ['required', 'string'],
            'instructions' => ['required', 'string'],
        ]);

        $recipe->update($validated);

        return redirect()->route('recipes.show', $recipe)->with('status', 'Je recept is aangepast.');
    }

    public function destroy(Recipe $recipe): RedirectResponse
    {
        Gate::authorize('delete', $recipe);

        $recipe->delete();

        return redirect()->route('recipes.index')->with('status', 'Je recept is verwijderd.');
    }
}
