<?php

namespace App\Http\Controllers;

use App\Models\pawn_loans;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $today = Carbon::today();
        $activeLoans = fn (): Builder => pawn_loans::query()
            ->whereRaw('LOWER(loan_status) = ?', ['active']);

        return Inertia::render('dashboard', [
            'stats' => [
                'activeLoans' => $activeLoans()->count(),
                'portfolioValue' => (float) $activeLoans()->sum('loan_amount'),
                'interestDue' => (float) $activeLoans()->sum('interest_due'),
                'dueSoon' => $activeLoans()
                    ->whereDate('maturity_date', '>=', $today)
                    ->whereDate('maturity_date', '<=', $today->copy()->addDays(7))
                    ->count(),
                'customers' => pawn_loans::query()
                    ->distinct('customer_id_no')
                    ->count('customer_id_no'),
                'totalLoans' => pawn_loans::query()->count(),
            ],
            'recentLoans' => pawn_loans::query()
                ->orderByDesc('loan_date')
                ->orderByDesc('id')
                ->limit(8)
                ->get(),
        ]);
    }
}
