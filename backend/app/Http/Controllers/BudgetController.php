<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $budgets = $request->user()
            ->budgets()
            ->with('category')
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        return response()->json($budgets);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer',
        ]);

        $validated['user_id'] = $request->user()->id;

        $budget = Budget::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'category_id' => $validated['category_id'],
                'month' => $validated['month'],
                'year' => $validated['year'],
            ],
            ['amount' => $validated['amount']]
        );

        $budget->load('category');

        return response()->json($budget, 201);
    }

    public function update(Request $request, Budget $budget): JsonResponse
    {
        if ($budget->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'amount' => 'sometimes|numeric|min:0.01',
        ]);

        $budget->update($validated);
        $budget->load('category');

        return response()->json($budget);
    }

    public function destroy(Request $request, Budget $budget): JsonResponse
    {
        if ($budget->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $budget->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function alerts(Request $request): JsonResponse
    {
        $month = now()->month;
        $year = now()->year;

        $budgets = $request->user()
            ->budgets()
            ->with('category')
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        $alerts = [];
        foreach ($budgets as $budget) {
            if ($budget->percentage >= 80 && ! $budget->alert_sent) {
                $alerts[] = [
                    'budget_id' => $budget->id,
                    'category' => $budget->category->name,
                    'percentage' => $budget->percentage,
                    'spent' => $budget->spent,
                    'amount' => $budget->amount,
                ];
            }
        }

        return response()->json($alerts);
    }
}
