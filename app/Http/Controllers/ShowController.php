<?php

namespace App\Http\Controllers;

use App\Models\Book;

class ShowController extends Controller
{
    public function show(string $id)
    {
        $book = Book::with('category')->findOrFail($id);

        return view('books.show', ['book' => $book]);
    }
}
