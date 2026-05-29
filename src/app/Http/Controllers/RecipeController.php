<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function show($token)
    {
        $recipe = Recipe::where('share_token', $token)->firstOrFail();

        return view('recipes.show', ['recipe' => $recipe]);
    }
}
