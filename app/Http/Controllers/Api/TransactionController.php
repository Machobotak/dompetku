<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class TransactionController extends Controller
{
    /**
     * Daftar transaksi milik user yang login, lengkap dengan pencarian, filter,
     * dan paginasi.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'min:1'],
            'type' => ['nullable', 'in:income,expense'],
            'month' => ['nullable', 'date_format:Y-m'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ], [
            'search.string' => 'Pencarian harus berupa teks',
            'search.max' => 'Pencarian maksimal 255 karakter',
            'category_id.integer' => 'Kategori tidak valid',
            'category_id.min' => 'Kategori tidak valid',
            'type.in' => 'Tipe harus income atau expense',
            'month.date_format' => 'Bulan harus berformat YYYY-MM, misalnya 2026-12',
            'per_page.integer' => 'Jumlah per halaman harus berupa angka',
            'per_page.min' => 'Jumlah per halaman minimal 1',
            'per_page.max' => 'Jumlah per halaman maksimal 100',
            'page.integer' => 'Halaman harus berupa angka',
            'page.min' => 'Halaman minimal 1',
        ]);

        $perPage = (int) ($filters['per_page'] ?? 15);

        $transactions = $request->user()->transactions()
            ->with('category')
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('note', 'like', "%{$search}%")
                        ->orWhereHas('category', function (Builder $query) use ($search): void {
                            $query->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['category_id'] ?? null, function (Builder $query, int $categoryId): void {
                $query->where('category_id', $categoryId);
            })
            ->when($filters['type'] ?? null, function (Builder $query, string $type): void {
                $query->whereHas('category', function (Builder $query) use ($type): void {
                    $query->where('type', $type);
                });
            })
            ->when($filters['month'] ?? null, function (Builder $query, string $month): void {
                $start = Carbon::createFromFormat('!Y-m', $month);

                $query->where('date', '>=', $start->toDateString())
                    ->where('date', '<', $start->copy()->addMonth()->toDateString());
            })
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return response()->json([
            'message' => 'Daftar transaksi',
            'data' => TransactionResource::collection($transactions->items()),
            'meta' => [
                'current_page' => $transactions->currentPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
                'last_page' => $transactions->lastPage(),
            ],
        ]);
    }

    /**
     * Tambah transaksi untuk user yang login.
     */
    public function store(TransactionRequest $request): JsonResponse
    {
        $transaction = $request->user()->transactions()->create($request->validated());

        return response()->json([
            'message' => 'Transaksi berhasil ditambahkan',
            'data' => new TransactionResource($transaction->load('category')),
        ], 201);
    }

    /**
     * Detail satu transaksi.
     */
    public function show(Transaction $transaction): JsonResponse
    {
        Gate::authorize('view', $transaction);

        return response()->json([
            'message' => 'Detail transaksi',
            'data' => new TransactionResource($transaction->load('category')),
        ]);
    }

    /**
     * Ubah transaksi. Kepemilikan dicek di TransactionRequest.
     */
    public function update(TransactionRequest $request, Transaction $transaction): JsonResponse
    {
        $transaction->update($request->validated());
        $transaction->load('category');

        return response()->json([
            'message' => 'Transaksi berhasil diubah',
            'data' => new TransactionResource($transaction),
        ]);
    }

    /**
     * Hapus transaksi.
     */
    public function destroy(Transaction $transaction): Response
    {
        Gate::authorize('delete', $transaction);

        $transaction->delete();

        return response()->noContent();
    }
}
