@extends('layout.main')

@section('title', 'Detail Blog')

@section('content')
<div class="container my-5">
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a class="text-decoration-none text-secondary" href="/blog">Blog</a></li>
            <li class="breadcrumb-item text-dark fw-bold active" aria-current="page">{{ $postDetail->title }}</li>
        </ol>
    </nav>
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <article>
                <img src="{{ asset('storage/image/' . $postDetail->image) }}" alt="" width="800" class="img-thumbnail">
                <h1 class="mb-3">{{ $postDetail->title }}</h1>
                <div class="mb-3">
                    @php
                    $text = strip_tags($postDetail->content);
                    $text = str_replace('&nbsp;', ' ', $text);
                    @endphp
                    {!! nl2br(e($text)) !!}
                </div>
            </article>
        </div>
    </div>
</div>
@endsection