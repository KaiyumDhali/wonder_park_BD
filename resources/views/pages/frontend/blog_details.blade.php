@extends('pages.frontend.layouts.app')

@section('content')

    <!-- Page Title -->
    {{-- <section class="page-title" style="background-image: url(assets_2_2/images/main-slider/page-title.jpg);"> --}}
    <section class="page-title" style="background-image: url('{{ asset('storage/' . $banner_image->banner_image) }}');">
        <div class="auto-container">
            <div class="text-center">
                <h1>Blog Details</h1>
            </div>
        </div>
    </section>


    <article class="rs-article">
        <header>
            <p>{{ $blog->created_at->format('d M, Y') }}, by Admin in {{ $blog->type ?? 'General' }}</p>
            <h2>{{ $blog->title }}</h2>
        </header>
        <img src="{{ $blog->image ? asset(Storage::url($blog->image)) : asset('assets/images/resource/default.jpg') }}" alt="{{ $blog->title }}">
        <div class="rs-body">{!! $blog->description !!}</div>
        <a class="rs-btn" href="{{ route('frontend.blogs') }}">Back to all stories</a>
    </article>
@endsection
