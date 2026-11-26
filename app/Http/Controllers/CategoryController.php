<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->merge([
            'nom' => trim((string) $request->input('nom')),
        ]);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100', 'unique:categories,nom'],
        ]);

        $category = Category::create($validated);

        return response()->json([
            'id' => $category->id,
            'nom' => $category->nom,
        ], 201);
    }
}
