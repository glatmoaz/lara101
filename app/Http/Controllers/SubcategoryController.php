<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;

class SubcategoryController extends Controller
{
    public function byCategory(
        Category $category
    ): JsonResponse {
        $subcategories = $category->subcategories()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json($subcategories);
    }
}
