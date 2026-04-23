<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::all();
        return response()->json($categories);
    }

    public function seedDefaults(): JsonResponse
    {
        $defaults = [
            ['name' => 'Alimentation', 'type' => 'expense', 'color' => '#EF4444', 'icon' => 'utensils'],
            ['name' => 'Transport', 'type' => 'expense', 'color' => '#F59E0B', 'icon' => 'bus'],
            ['name' => 'Logement', 'type' => 'expense', 'color' => '#3B82F6', 'icon' => 'home'],
            ['name' => 'Santé', 'type' => 'expense', 'color' => '#10B981', 'icon' => 'heart'],
            ['name' => 'Loisirs', 'type' => 'expense', 'color' => '#8B5CF6', 'icon' => 'gamepad'],
            ['name' => 'Shopping', 'type' => 'expense', 'color' => '#EC4899', 'icon' => 'shopping-bag'],
            ['name' => 'Salaire', 'type' => 'income', 'color' => '#059669', 'icon' => 'briefcase'],
            ['name' => 'Freelance', 'type' => 'income', 'color' => '#2563EB', 'icon' => 'laptop'],
        ];

        foreach ($defaults as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], $cat);
        }

        return response()->json(['message' => 'Categories seeded']);
    }
}
