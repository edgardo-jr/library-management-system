<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use App\Models\Category;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->input('category');   // category id, or "none"
        $exclude  = $request->input('exclude');    // category id to hide
        $status   = $request->input('availability'); // available | borrowed

        $books = Book::with(['category', 'activeBorrowing'])
            // 1. search (title or author)
            ->search($request->input('search'))

            // 2. show only one category
            ->when($category, function ($query) use ($category) {
                $category === 'none'
                    ? $query->whereNull('category_id')
                    : $query->where('category_id', $category);
            })

            // 3. hide one category (e.g. filter out Fiction)
            //    books with no category must stay visible, so check NULL too
            ->when($exclude, function ($query) use ($exclude) {
                $query->where(function ($q) use ($exclude) {
                    $q->whereNull('category_id')
                        ->orWhere('category_id', '!=', $exclude);
                });
            })

            // 4. availability
            ->when($status === 'available', fn ($q) => $q->whereDoesntHave('activeBorrowing'))
            ->when($status === 'borrowed', fn ($q) => $q->whereHas('activeBorrowing'))

            // 5. year range
            ->when($request->filled('year_from'), fn ($q) => $q->where('year', '>=', (int) $request->input('year_from')))
            ->when($request->filled('year_to'), fn ($q) => $q->where('year', '<=', (int) $request->input('year_to')));

        // 6. sorting
        match ($request->input('sort', 'title')) {
            'title_desc' => $books->orderByDesc('title'),
            'year_desc'  => $books->orderByDesc('year'),
            'year_asc'   => $books->orderBy('year'),
            'recent'     => $books->orderByDesc('id'),
            default      => $books->orderBy('title'),
        };

        $books = $books->paginate(12)->withQueryString();

        $categories = Category::withCount('books')->orderBy('name')->get();

        return view('books.index', compact('books', 'categories'));
    }


    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
    }


    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }
        Book::create($data);

        return redirect()->route('books.index')
            ->with('success', 'Book added.');
    }

    public function show(Book $book)
    {
        $book->load(['category', 'activeBorrowing.user']);
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }


    public function update(StoreBookRequest $request, Book $book)
    {
        $data = $request->validated();
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);    // no new photo: keep the old one
        }
        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated.');
    }


    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')
            ->with('success', 'Book deleted.');
    }
}
