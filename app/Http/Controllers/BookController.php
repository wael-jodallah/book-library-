<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
public function index(Request $request)

{
    $books = Book::with('category')

      ->where('is_available', true)

      ->when($request->category, fn ($q, $c) =>

          $q->where('category_id', $c))

      ->when($request->q, fn ($q, $t) =>

          $q->where(fn ($w) => $w

            ->where('title', 'like', "%$t%")

            ->orWhere('author', 'like', "%$t%")))

      ->latest()

      ->paginate(5)

      ->withQueryString();

}}
    
    
    

    