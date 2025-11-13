@extends('layout.master')

@section('title', $category->name)
@section('menuCategory','active')

@section('konten')
  <h1 class="mb-4">{{ $category->name }}</h1>

  @forelse($courses as $post)
    <div class="row align-items-center mb-4">
      <div class="col-md-3">
        <img src="{{ $post->image }}" class="img-fluid rounded-3 card-img-left" alt="{{ $post->title }}">
      </div>
      <div class="col-md-7">
        <h5>{{ $post->title }}</h5>
        <p class="small text-muted">{{ $post->created_at->format('d M Y') }} | by {{ $post->writer->name }}</p>
        <p>{{ \Illuminate\Support\Str::limit($post->excerpt,150) }}</p>
      </div>
      <div class="col-md-2 text-end">
        <a href="{{ route('course.show', $post->id) }}" class="btn btn-dark rounded-pill">read more...</a>
      </div>
    </div>
  @empty
    <p>No articles found for this category.</p>
  @endforelse

  <div class="mt-3">
    {{ $courses->links() }}
  </div>
@endsection
