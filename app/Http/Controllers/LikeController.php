<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LikeController extends Controller
{
    public function toggle(Request $request, Recipe $recipe): RedirectResponse
    {
        Gate::authorize('like', $recipe);

        $like = $recipe->likes()->where('user_id', $request->user()->id)->first();

        if ($like) {
            $like->delete();
            $message = 'Je like is weggehaald.';
        } else {
            $recipe->likes()->create(['user_id' => $request->user()->id]);
            $message = 'Je hebt dit recept geliket.';
        }

        return redirect()->route('recipes.show', $recipe)->with('status', $message);
    }
}
