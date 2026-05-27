@extends('admin.layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Detail Berita</h1>
            <p class="text-muted mb-0">Melihat isi berita yang telah dibuat</p>
        </div>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-8">
                    <p class="mb-2">
                        <span class="badge badge-primary px-3 py-2">{{ $article->category->name }}</span>
                        @forelse($article->tags as $tag)
                            <span class="badge badge-light border text-dark px-3 py-2 ml-1">#{{ $tag->name }}</span>
                        @empty
                            <span class="badge badge-secondary px-3 py-2">Tanpa tag</span>
                        @endforelse
                    </p>

                    <h2 class="h3 font-weight-bold text-dark mb-3">{{ $article->title }}</h2>
                    <p class="text-muted mb-4">
                        <i class="far fa-calendar-alt mr-1"></i> {{ $article->created_at->format('d M Y H:i') }} WIB
                        <span class="mx-2">•</span>
                        <i class="fas fa-user mr-1"></i> {{ $article->user->name }}
                    </p>

                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid rounded shadow-sm mb-4"
                            alt="{{ $article->title }}">
                    @endif

                    <div class="text-dark lh-lg">
                        {!! $article->content !!}
                    </div>
                </div>

                <div class="col-lg-4 mt-4 mt-lg-0">
                    <div class="card border-left-primary shadow-sm">
                        <div class="card-body">
                            <h5 class="font-weight-bold text-primary mb-3">Profil Penulis</h5>
                            <p class="mb-2"><strong>Nama Penulis:</strong><br>{{ $article->user->name }}</p>
                            <p class="mb-2"><strong>Nomor
                                    Telepon:</strong><br>{{ $article->user->profile->phone ?? 'Belum diisi' }}</p>
                            <p class="mb-0"><strong>Biografi
                                    Penulis:</strong><br>{{ $article->user->profile->bio ?? 'Biografi penulis belum tersedia.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection