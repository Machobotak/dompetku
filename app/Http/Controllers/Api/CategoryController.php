<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    /**
     * Daftar kategori milik user yang login.
     */
    public function index(Request $request): JsonResponse
    {
        $categories = $request->user()->categories()->orderBy('name')->get();

        return response()->json([
            'message' => 'Daftar kategori',
            'data' => CategoryResource::collection($categories),
        ]);
    }

    /**
     * Tambah kategori untuk user yang login.
     */
    public function store(CategoryRequest $request): JsonResponse
    {
        $category = $request->user()->categories()->create($request->validated());

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan',
            'data' => new CategoryResource($category),
        ], 201);
    }

    /**
     * Detail satu kategori.
     */
    public function show(Category $category): JsonResponse
    {
        Gate::authorize('view', $category);

        return response()->json([
            'message' => 'Detail kategori',
            'data' => new CategoryResource($category),
        ]);
    }

    /**
     * Ubah kategori. Kepemilikan dicek di CategoryRequest.
     */
    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        $category->update($request->validated());

        return response()->json([
            'message' => 'Kategori berhasil diubah',
            'data' => new CategoryResource($category),
        ]);
    }

    /**
     * Hapus kategori, kecuali yang masih dipakai transaksi.
     */
    public function destroy(Category $category): JsonResponse|Response
    {
        Gate::authorize('delete', $category);

        if ($category->transactions()->exists()) {
            $message = 'Kategori masih dipakai transaksi, jadi tidak bisa dihapus';

            return response()->json([
                'message' => $message,
                'errors' => ['category' => [$message]],
            ], 422);
        }

        $category->delete();

        return response()->noContent();
    }
}
