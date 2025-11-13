@extends('layout.master')
@section('title', $writer->name)
@section('menuWriters','active')

@section('konten')

{{-- WRITER HEADER --}}
<div class="text-center mb-5">

    {{-- Avatar --}}
    <img src="{{ $writer->avatar }}"
         class="rounded-circle mb-3"
         width="90" height="90"
         style="object-fit:cover">

    {{-- Nama --}}
    <h4 class="fw-bold">{{ $writer->name }}</h4>

    {{-- Specialist (optional) --}}
    <p class="text-muted">{{ $writer->specialist ?? 'Spesialis Data Science' }}</p>

</div>


{{-- ARTICLE LIST --}}
@forelse($courses as $post)

<div class="card mb-4 border-0">
    <div class="row g-0 align-items-center">

        {{-- Thumbnail --}}
        <div class="col-md-4">
            <img src="{{ $post->image }}"
                 class="img-fluid rounded-4"
                 alt="{{ $post->title }}">
        </div>

        {{-- Article Detail --}}
        <div class="col-md-6 px-4">
            <h5 class="fw-bold mb-1">{{ $post->title }}</h5>

            <p class="text-muted small mb-2">
                {{ $post->created_at->format('d M Y') }} | by {{ $writer->name }}
            </p>

            <p class="mb-0">
                {{ \Illuminate\Support\Str::limit($post->excerpt, 150) }}
            </p>
        </div>

        {{-- Button --}}
        <div class="col-md-2 text-end pe-4">
            <a href="{{ route('course.show', $post->id) }}"
               class="btn btn-dark rounded-pill px-4 py-2">
                read more...
            </a>
        </div>

    </div>
</div>

@empty

<p class="text-muted text-center">Writer ini belum memiliki artikel.</p>

@endforelse


{{-- Pagination --}}
<div class="mt-3">
    {{ $courses->links() }}
</div>

@endsection
