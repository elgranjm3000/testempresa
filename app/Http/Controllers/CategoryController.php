<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount('books')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            Category::create($request->validated());
        });

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $category = Category::query()
            ->withCount('books')
            ->findOrFail($id);

        if ($category->books_count > 0) {
            return redirect()
                ->route('categories.index')
                ->withErrors([
                    'category' => "No se puede eliminar la categoría '{$category->name}' porque tiene {$category->books_count} libro(s) asociado(s).",
                ]);
        }

        DB::transaction(function () use ($category) {
            $category->delete();
        });

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}