@extends('layout.master')

@section('title', 'EduFun - Home')
@section('menuHome', 'active')

@section('konten')

    {{-- Carousel Banner Full Width - TANPA margin --}}
    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            {{-- Slide 1 --}}
            <div class="carousel-item active">
                <img src="{{ asset('img/banner.png') }}" class="d-block w-100" alt="Banner 1" style="height: 400px; object-fit: cover;">
            </div>

            {{-- Slide 2 --}}
            <div class="carousel-item">
                <img src="{{ asset('img/banner.png') }}" class="d-block w-100" alt="Banner 2" style="height: 400px; object-fit: cover;">
            </div>

            {{-- Slide 3 --}}
            <div class="carousel-item">
                <img src="{{ asset('img/banner.png') }}" class="d-block w-100" alt="Banner 3" style="height: 400px; object-fit: cover;">
            </div>
        </div>

        {{-- Controls --}}
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    {{-- Content --}}
    <div class="container my-4">

        {{-- Category List --}}
        @foreach ($categories as $category)
            <h3 class="mb-3">{{ $category->name }}</h3>

            @forelse ($category->courses as $post)
                <div class="card mb-3">
                    <div class="row g-0">
                        <div class="col-md-3">
                            <img src="{{ $post->image }}" alt="{{ $post->title }}"
                                 class="img-fluid rounded-start" style="height: 140px; width: 100%; object-fit: cover;">
                        </div>

                        <div class="col-md-7">
                            <div class="card-body">
                                <h5 class="card-title">{{ $post->title }}</h5>
                                <p class="card-text">
                                    <small class="text-muted">
                                        {{ $post->created_at->format('d M Y') }} |
                                        by {{ $post->writer->name ?? 'Unknown' }}
                                    </small>
                                </p>
                                <p class="card-text">
                                    {{ Str::limit($post->excerpt, 120) }}
                                </p>
                            </div>
                        </div>

                        <div class="col-md-2 d-flex align-items-center justify-content-end p-3">
                            <a href="{{ route('course.show', $post->id) }}"
                               class="btn btn-secondary">
                               Read more
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p>No posts available</p>
            @endforelse
        @endforeach

    </div>

@endsection
