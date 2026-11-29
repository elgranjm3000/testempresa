<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    /**
     * GET /api/books
     * GET /api/books?category={category_id}
     */
    public function index(Request $request): JsonResponse
    {
        $query = Book::query()->with('category');

        if ($request->filled('category')) {
            $request->validate([
                'category' => ['integer', 'exists:categories,id'],
            ]);

            $query->where('category_id', $request->integer('category'));
        }

        $books = $query->orderByDesc('id')->get();

        return response()->json([
            'data' => $books,
        ], 200);
    }

    /**
     * POST /api/books
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = DB::transaction(function () use ($request) {
            return Book::create($request->validated());
        });

        $book->load('category');

        return response()->json([
            'message' => 'Libro creado correctamente.',
            'data' => $book,
        ], 201);
    }

    /**
     * PUT /api/books/{id}
     */
    public function update(UpdateBookRequest $request, int $id): JsonResponse
    {
        $book = Book::query()->findOrFail($id);

        DB::transaction(function () use ($book, $request) {
            $book->update($request->validated());
        });

        $book->load('category');

        return response()->json([
            'message' => 'Libro actualizado correctamente.',
            'data' => $book,
        ], 200);
    }

    /**
     * DELETE /api/books/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $book = Book::query()->findOrFail($id);

        DB::transaction(function () use ($book) {
            $book->delete();
        });

        return response()->json([
            'message' => 'Libro eliminado correctamente.',
        ], 200);
    }
}