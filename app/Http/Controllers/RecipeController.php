<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(): View
    {
        $recipes = Recipe::with(['category', 'user'])->latest()->get();

        return view('recipes.index', compact('recipes'));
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
        return view('recipes.show', compact('recipe'));
    }
}
