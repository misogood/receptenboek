<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(): View
    {
        $recipes = Recipe::with(['category', 'user'])->latest()->get();

        return view('recipes.index', compact('recipes'));
    }

    public function show(Recipe $recipe): View
    {
        return view('recipes.show', compact('recipe'));
    }
}
