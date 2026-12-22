<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SummaryController extends Controller
{
    /**
     * Total pemasukan, pengeluaran, dan saldo. Tanpa parameter month, semua
     * transaksi dihitung.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate(
            ['month' => ['nullable', 'date_format:Y-m']],
            ['month.date_format' => 'Bulan harus berformat YYYY-MM, misalnya 2026-12'],
        );

        $month = $validated['month'] ?? null;

        $totals = $request->user()->transactions()
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->when($month, function (Builder $query, string $month): void {
                $start = Carbon::createFromFormat('!Y-m', $month);

                $query->where('transactions.date', '>=', $start->toDateString())
                    ->where('transactions.date', '<', $start->copy()->addMonth()->toDateString());
            })
            ->groupBy('categories.type')
            ->selectRaw('categories.type, SUM(transactions.amount) as total')
            ->pluck('total', 'type');

        $income = (float) ($totals['income'] ?? 0);
        $expense = (float) ($totals['expense'] ?? 0);

        return response()->json([
            'message' => 'Ringkasan keuangan',
            'data' => [
                'month' => $month,
                'income' => $income,
                'expense' => $expense,
                'balance' => round($income - $expense, 2),
            ],
        ]);
    }
}
