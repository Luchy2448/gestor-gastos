<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Subcategory;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    /**
     * Show the form for creating a new expense
     */
    public function create(): View
    {
        // Get all active categories with their subcategories
        $categories = Category::active()
            ->with('subcategories')
            ->orderBy('name')
            ->get();

        return view('expenses.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created expense in storage
     */
    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        // Get authenticated user
        $user = auth()->user();

        // Create the expense with validated data
        $expense = $user->expenses()->create([
            'subcategory_id' => $request->validated('subcategory_id'),
            'amount' => (float) $request->validated('amount'),
            'description' => $request->validated('description'),
            'date' => Carbon::now(),
            'status' => 'completed',
        ]);

        // Redirect to expenses list with success message
        return redirect()->route('expenses.index')
            ->with('success', 'Gasto registrado exitosamente');
    }

    /**
     * Display all expenses for the authenticated user
     */
    public function index(): View
    {
        $user = auth()->user();

        // Get user expenses with subcategory and category relations
        $expenses = $user->expenses()
            ->with('subcategory.category')
            ->orderBy('date', 'desc')
            ->paginate(10);

        // Calculate total for display
        $totalExpenses = $user->expenses()->sum('amount');

        return view('expenses.index', [
            'expenses' => $expenses,
            'totalExpenses' => $totalExpenses,
        ]);
    }

    /**
     * Display a specific expense
     */
    public function show(Expense $expense): View
    {
        // Authorize user owns this expense
        $this->authorize('view', $expense);

        $expense->load('subcategory.category');

        return view('expenses.show', [
            'expense' => $expense,
        ]);
    }
}
