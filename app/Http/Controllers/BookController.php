<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Author;
use App\Models\Category;

class BookController extends Controller
{
    // ADMIN - View All Books (with search)
    public function index(Request $request)
    {
        $query = Book::with(['author', 'category']);

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('author_id')) {
            $query->where('author_id', $request->author_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $books      = $query->latest()->paginate(10)->withQueryString();
        $authors    = Author::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.books.index', compact('books', 'authors', 'categories'));
    }

    // USER - View Available Books (with search)
    public function userBookList(Request $request)
    {
        $query = Book::with(['author', 'category'])->where('quantity', '>', 0);

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('author_id')) {
            $query->where('author_id', $request->author_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $books      = $query->latest()->paginate(10)->withQueryString();
        $authors    = Author::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('home-interface.booklist', compact('books', 'authors', 'categories'));
    }

    // ADMIN - Add Book Form
    public function create()
    {
        $authors    = Author::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.books.create', compact('authors', 'categories'));
    }

    // ADMIN - Save Book
    public function store(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'author_id'      => 'nullable|exists:authors,id',
            'category_id'    => 'nullable|exists:categories,id',
            'quantity'       => 'required|integer|min:1',
            'isbn'           => 'nullable|string|max:20',
            'publisher'      => 'nullable|string|max:255',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'description'    => 'nullable|string',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')
                ->store('covers/books', 'public');
        }

        Book::create([
            'title'          => $request->title,
            'author_id'      => $request->author_id,
            'category_id'    => $request->category_id,
            'quantity'       => $request->quantity,
            'isbn'           => $request->isbn,
            'publisher'      => $request->publisher,
            'published_year' => $request->published_year,
            'description'    => $request->description,
            'cover_image'    => $coverPath,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Book Added Successfully');
    }

    // ADMIN - Edit Book Form
    public function edit($id)
    {
        $book       = Book::findOrFail($id);
        $authors    = Author::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'authors', 'categories'));
    }

    // ADMIN - Update Book
    public function update(Request $request, $id)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'author_id'      => 'nullable|exists:authors,id',
            'category_id'    => 'nullable|exists:categories,id',
            'quantity'       => 'required|integer|min:0',
            'isbn'           => 'nullable|string|max:20',
            'publisher'      => 'nullable|string|max:255',
            'published_year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'description'    => 'nullable|string',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $book = Book::findOrFail($id);

        $coverPath = $book->cover_image;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')
                ->store('covers/books', 'public');
        }

        $book->update([
            'title'          => $request->title,
            'author_id'      => $request->author_id,
            'category_id'    => $request->category_id,
            'quantity'       => $request->quantity,
            'isbn'           => $request->isbn,
            'publisher'      => $request->publisher,
            'published_year' => $request->published_year,
            'description'    => $request->description,
            'cover_image'    => $coverPath,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Book Updated Successfully');
    }

    // ADMIN - Delete Book
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book Deleted Successfully');
    }
}
