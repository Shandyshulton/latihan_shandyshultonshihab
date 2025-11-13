@extends('layout.master')

@section('title', $course->title)
@section('menuCategory','active')

@section('konten')
  <article>
    <h1>{{ $course->title }}</h1>
    <p class="small text-muted">
      {{ $course->created_at->format('d M Y') }} | by {{ $course->writer->name }} | {{ $course->category->name }}
    </p>

    @if($course->image)
      <img src="{{ $course->image }}" class="img-fluid mb-3" alt="{{ $course->title }}">
    @endif

    <div>{!! $course->content !!}</div>
  </article>
@endsection
