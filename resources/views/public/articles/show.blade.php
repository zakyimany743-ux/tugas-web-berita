@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent px-0 mb-4">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $article->title }}</li>
                    </ol>
                </nav>

                <div class="mb-4">
                    <span class="badge bg-primary rounded-pill px-3 py-2 me-2">{{ $article->category->name }}</span>
                    @forelse($article->tags as $tag)
                        <span class="badge bg-light text-dark border rounded-pill px-3 py-2 me-2">#{{ $tag->name }}</span>
                    @empty
                        <span class="badge bg-secondary rounded-pill px-3 py-2">Tanpa tag</span>
                    @endforelse
                </div>

                <h1 class="display-5 fw-bold text-dark mb-3">{{ $article->title }}</h1>
                <p class="text-muted mb-4">
                    Ditulis oleh <strong>{{ $article->user->name }}</strong>
                    • {{ $article->created_at->translatedFormat('d F Y, H:i') }} WIB
                </p>

                @if($article->image)
                    <div class="mb-4">
                        <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid rounded shadow-sm w-100"
                            alt="{{ $article->title }}">
                    </div>
                @endif

                <article class="fs-5 lh-lg text-dark">
                    {!! $article->content !!}
                </article>

                <div class="card border-0 shadow-sm mt-5">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h4 fw-bold text-dark mb-3">Profil Penulis</h2>
                        <p class="mb-1"><strong>Nama Penulis:</strong> {{ $article->user->name }}</p>
                        <p class="mb-1"><strong>Nomor Telepon:</strong>
                            {{ $article->user->profile->phone ?? 'Belum diisi' }}</p>
                        <p class="mb-0"><strong>Biografi
                                Penulis:</strong><br>{{ $article->user->profile->bio ?? 'Biografi penulis belum tersedia.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection