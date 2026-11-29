<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookController extends Controller
{
   
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $query = Book::query()->with('category');

        if ($request->filled('category')) {
            $request->validate([
                'category' => ['integer', 'exists:categories,id'],
            ]);

            $query->where('category_id', $request->integer('category'));
        }

        $books = $query->orderByDesc('id')->get();

        return view('books.index', compact('books', 'categories'));
    }

  
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }


    public function store(StoreBookRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            Book::create($request->validated());
        });

        return redirect()
            ->route('books.index')
            ->with('success', 'Libro creado correctamente.');
    }

 
    public function edit(int $id): View
    {
        $book = Book::findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }


    public function update(UpdateBookRequest $request, int $id): RedirectResponse
    {
        $book = Book::findOrFail($id);

        DB::transaction(function () use ($book, $request) {
            $book->update($request->validated());
        });

        return redirect()
            ->route('books.index')
            ->with('success', 'Libro actualizado correctamente.');
    }


    public function destroy(int $id): RedirectResponse
    {
        $book = Book::query()->findOrFail($id); 

        DB::transaction(function () use ($book) {
            $book->delete();
        });

        return redirect()
            ->route('books.index')
            ->with('success', 'Libro eliminado correctamente.');
    }
}