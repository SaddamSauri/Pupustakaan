<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with(['categories', 'loans'])->get();

        return view('book.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('book.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $book = Book::create($request->only(['judul','penulis','tahun_terbit']));

        // many to many
        $book->categories()->attach($request->categories);

        return redirect('/books');
    }

    public function show($id)
    {
        $book = Book::with(['categories', 'loans.user'])->findOrFail($id);

        return view('book.show', compact('book'));
    }
}

