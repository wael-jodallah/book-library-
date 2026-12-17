@extends('layouts.app')

@section('title', 'Home')

 

@section('content')

  <h1>Welcome to Book Library</h1>

  <a class="button"

     href="{{ route('books.index') }}">Browse</a>

@endsection