@extends('layout.master')
@section('title', 'Writers')
@section('menuWriters', 'active')

@section('konten')
    <h1 class="mb-4">Writers</h1>

    <div class="row text-center">

        @foreach ($writers as $w)
            <div class="col-md-4 mb-4">
                <div class="card border-0 bg-transparent">

                    @php
                        $avatar =
                            $w->avatar ?:
                            'https://api.dicebear.com/7.x/notionists/png?size=200&seed=' . urlencode($w->name);
                    @endphp

                    <img src="{{ $avatar }}" class="rounded-circle mx-auto d-block mb-3"
                        style="width: 160px; height:160px; object-fit: cover;">


                    <h5 class="fw-bold">{{ $w->name }}</h5>
                    <p class="text-muted">{{ $w->specialist ?? 'Spesialis Bidang Tertentu' }}</p>

                    <a href="{{ route('writers.show', $w->id) }}" class="btn btn-dark rounded-pill">
                        View Articles
                    </a>
                </div>
            </div>
        @endforeach

    </div>
@endsection
