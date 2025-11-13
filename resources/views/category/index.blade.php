@extends('layout.master')

@section('title','Categories')
@section('menuCategory','active')

@section('konten')
  <h1 class="mb-4">Categories</h1>
  <div class="row">
    @foreach($categories as $cat)
      <div class="col-md-6 mb-3">
        <div class="card p-3">
          <h5><a href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a></h5>
          <p class="mb-0">View articles in {{ $cat->name }}</p>
        </div>
      </div>
    @endforeach
  </div>
@endsection
