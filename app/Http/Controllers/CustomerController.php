<?php

namespace App\Http\Controllers;

use App\Models\customer;
use App\Services\PawnLoanService;
use App\Services\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function __construct(
        private readonly PawnLoanService $pawnLoanService,
        private readonly CustomerService $customerService,
    )
    {
    }

    public function index()
    {
        return response()->json($this->customerService->all());
    }

    public function create()
    {
        return response()->json([
            'customer_id_no' => '',
            'customer_name' => '',
        ]);
    }

    public function store(Request $request)
    { 

        $validated = $request->validate([
            'customer_id_no' => ['required', 'string', 'max:50'],
            'customer_name' => ['required', 'string', 'max:100'],
        ]);
        $validated['customer_id_no'] = $this->pawnLoanService->formatCustomerId($validated['customer_id_no']);
        $request->merge(['customer_id_no' => $validated['customer_id_no']]);
        $request->validate([
            'customer_id_no' => [Rule::unique('customers', 'customer_id_no')],
        ]);
        $customer = $this->customerService->create($validated);

        return response()->json($customer, 201);
    }

    public function show(customer $customer)
    {
        return response()->json($this->customerService->find($customer));
    }

    public function edit(customer $customer)
    {
        return response()->json($this->customerService->find($customer));
    }

    public function update(Request $request, customer $customer)
    {
        $validated = $request->validate([
            'customer_id_no' => ['sometimes', 'string', 'max:50'],
            'customer_name' => ['sometimes', 'string', 'max:100'],
        ]);

        if (isset($validated['customer_id_no'])) {
            $validated['customer_id_no'] = $this->pawnLoanService->formatCustomerId($validated['customer_id_no']);
            $request->merge(['customer_id_no' => $validated['customer_id_no']]);
            $request->validate([
                'customer_id_no' => [Rule::unique('customers', 'customer_id_no')->ignore($customer->getKey())],
            ]);
        }

        return response()->json($this->customerService->update($customer, $validated));
    }

    public function destroy(customer $customer)
    {
        $this->customerService->delete($customer);

        return response()->json(null, 204);
    }
}
