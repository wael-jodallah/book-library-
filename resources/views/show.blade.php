@extends('layouts.app')

@section('title', $book->title)

@section('content')

  <h1>{{ $book->title }}</h1>

  <small>{{ $book->author }} -

         {{ $book->category->name }}</small>

  <p>{{ $book->description }}</p>

  <a class="button"

     href="{{ route('books.index') }}">Back</a>

@endsection