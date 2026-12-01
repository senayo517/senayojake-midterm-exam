<?php

namespace App\Services;

use App\Models\pawn_loans;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Collection;

class PawnLoanService
{
    public function all(): Collection
    {
        return pawn_loans::query()
            ->with(['customer', 'category', 'pawnedItem'])
            ->orderByDesc('loan_date')
            ->orderByDesc('id')
            ->get();
    }

    public function create(array $data): pawn_loans
    {
        return pawn_loans::create($this->prepareLoanPayload($data));
    }

    public function find(pawn_loans $pawnLoan): pawn_loans
    {
        return $pawnLoan->load(['customer', 'category', 'pawnedItem']);
    }

    public function update(pawn_loans $pawnLoan, array $data): pawn_loans
    {
        $payload = $this->prepareLoanPayload(array_merge($pawnLoan->toArray(), $data));
        $pawnLoan->update(array_merge($data, ['interest_due' => $payload['interest_due']]));

        return $pawnLoan->fresh()->load(['customer', 'category', 'pawnedItem']);
    }

    public function delete(pawn_loans $pawnLoan): void
    {
        $pawnLoan->delete();
    }

    public function formatCustomerId(string $customerId): string
    {
        $clean = preg_replace('/[^A-Za-z0-9]/', '', trim($customerId));

        if ($clean === null || $clean === '') {
            throw ValidationException::withMessages([
                'customer_id_no' => ['Customer ID number is required.'],
            ]);
        }

        return strtoupper($clean);
    }

    public function sanitizeItemDescription(?string $description): string
    {
        $sanitized = strip_tags((string) $description);
        $sanitized = preg_replace('/\s+/', ' ', $sanitized) ?? '';
        $sanitized = trim($sanitized);

        if ($sanitized === '') {
            throw ValidationException::withMessages([
                'item_description' => ['Item description is required.'],
            ]);
        }

        return $sanitized;
    }

    public function validateLoanAmount(float $loanAmount, float $appraisedValue): void
    {
        $maxAllowed = $appraisedValue * 0.70;

        if ($loanAmount > $maxAllowed) {
            throw ValidationException::withMessages([
                'loan_amount' => [
                    'Loan amount cannot exceed 70% of the appraised value. Maximum allowed: '.number_format($maxAllowed, 2),
                ],
            ]);
        }
    }

    public function computeInterestDue(float $loanAmount, float $monthlyInterestRate): float
    {
        return round($loanAmount * ($monthlyInterestRate / 100), 2);
    }

    public function prepareLoanPayload(array $data): array
    {
        if (isset($data['customer_id_no'])) {
            $data['customer_id_no'] = $this->formatCustomerId($data['customer_id_no']);
        }

        if (isset($data['item_description'])) {
            $data['item_description'] = $this->sanitizeItemDescription($data['item_description']);
        }

        if (isset($data['loan_amount'], $data['appraised_value'])) {
            $this->validateLoanAmount((float) $data['loan_amount'], (float) $data['appraised_value']);
        }

        if (isset($data['loan_date'], $data['maturity_date'])
            && strtotime((string) $data['maturity_date']) < strtotime((string) $data['loan_date'])) {
            throw ValidationException::withMessages([
                'maturity_date' => ['Maturity date must be on or after the loan date.'],
            ]);
        }

        if (isset($data['loan_amount'], $data['monthly_interest_rate'])) {
            $data['interest_due'] = $this->computeInterestDue(
                (float) $data['loan_amount'],
                (float) $data['monthly_interest_rate']
            );
        }

        return $data;
    }
}
