<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(): View
    {
        $recipes = Recipe::with(['category', 'user'])->latest()->get();

        return view('admin.recipes.index', compact('recipes'));
    }

    public function toggle(Recipe $recipe): RedirectResponse
    {
        $recipe->is_active = ! $recipe->is_active;
        $recipe->save();

        return redirect()->route('admin.recipes.index')->with('status', 'De status van "' . $recipe->title . '" is aangepast.');
    }
}
