<?php

namespace App\Http\Controllers;

use App\Models\pawn_loans;
use App\Services\PawnLoanService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PawnLoansController extends Controller
{
    public function __construct(private readonly PawnLoanService $pawnLoanService)
    {
    }

    public function index()
    {
        return response()->json($this->pawnLoanService->all());
    }

    public function create()
    {
        return response()->json([
            'pawned_item_id' => null,
            'customer_id_no' => '',
            'customer_name' => '',
            'item_category' => '',
            'item_description' => '',
            'appraised_value' => null,
            'loan_amount' => null,
            'monthly_interest_rate' => 5,
            'loan_date' => now()->toDateString(),
            'maturity_date' => now()->addDays(30)->toDateString(),
            'loan_status' => 'active',
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pawned_item_id' => ['nullable', 'integer', 'exists:pawneditems,item_id'],
            'customer_id_no' => ['required', 'string', 'max:50'],
            'customer_name' => ['required', 'string', 'max:100'],
            'item_category' => ['required', 'string', Rule::in(['Jewelry', 'Electronics'])],
            'item_description' => ['required', 'string', 'max:10000'],
            'appraised_value' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'loan_amount' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'monthly_interest_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'loan_date' => ['required', 'date'],
            'maturity_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'loan_status' => ['required', 'string', Rule::in(['active', 'overdue', 'redeemed', 'closed'])],
        ]);

        $loan = $this->pawnLoanService->create($validated);

        if (! $request->expectsJson()) {
            return redirect()->route('dashboard');
        }

        return response()->json($loan, 201);
    }

    public function show(pawn_loans $pawn_loan)
    {
        return response()->json($this->pawnLoanService->find($pawn_loan));
    }

    public function edit(pawn_loans $pawn_loan)
    {
        return response()->json($this->pawnLoanService->find($pawn_loan));
    }

    public function update(Request $request, pawn_loans $pawn_loan)
    {
        $validated = $request->validate([
            'pawned_item_id' => ['sometimes', 'nullable', 'integer', 'exists:pawneditems,item_id'],
            'customer_id_no' => ['sometimes', 'string', 'max:50'],
            'customer_name' => ['sometimes', 'string', 'max:100'],
            'item_category' => ['sometimes', 'string', Rule::in(['Jewelry', 'Electronics'])],
            'item_description' => ['sometimes', 'string', 'max:10000'],
            'appraised_value' => ['sometimes', 'numeric', 'min:0.01', 'max:99999999.99'],
            'loan_amount' => ['sometimes', 'numeric', 'min:0.01', 'max:99999999.99'],
            'monthly_interest_rate' => ['sometimes', 'numeric', 'min:0', 'max:100'],
            'loan_date' => ['sometimes', 'date'],
            'maturity_date' => ['sometimes', 'date', 'after_or_equal:loan_date'],
            'loan_status' => ['sometimes', 'string', Rule::in(['active', 'overdue', 'redeemed', 'closed'])],
        ]);

        return response()->json($this->pawnLoanService->update($pawn_loan, $validated));
    }

    public function destroy(pawn_loans $pawn_loan)
    {
        $this->pawnLoanService->delete($pawn_loan);

        return response()->json(null, 204);
    }
}
