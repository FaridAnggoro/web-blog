@extends('layout.main')

@section('title', 'Blog')

@section('content')
<header class="bg-primary text-white text-center py-5">
    <div class="container">
        <h1>Selamat Datang! Santai, Baca, dan Temukan Inspirasi Baru</h1>
        <p class="lead mx-auto" style="width: 50rem;">Tulisan ringan tentang kehidupan sehari-hari, dirangkai oleh <b><a href="" class="text-white text-decoration-none">Farid Anggoro</a></b> agar bisa menemani harimu dengan inspirasi dan cerita sederhana.</p>
    </div>
</header>

@if (session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<section class="py-5">
    <div class="container">
        <div class="row">
            @foreach ( $postList as $data)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('storage/image/' . $data->image) }}" alt="Gambar Lama" class="img-thumbnail">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $data->title }}</h5>
                        <div class="mt-auto">
                            <a href="/detail-blog/{{ $data->id }}" class="btn btn-primary btn-sm me-1 mb-1">Detail Postingan</a>
                            <a href="/edit-blog/{{ $data->id }}" class="btn btn-warning btn-sm me-1 mb-1">Edit Postingan</a>
                            <a href="/delete-blog/{{ $data->id }}" class="btn btn-danger btn-sm me-1 mb-1">Hapus Postingan</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection