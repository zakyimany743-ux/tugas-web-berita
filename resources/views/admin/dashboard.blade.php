@extends('admin.layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard Admin</h1>
</div>

<!-- Row Statistik Cards -->
<div class="row">

    <!-- Card 1: Total Pengguna -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Pengguna
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $userCount }} Orang
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-users fa-sm"></i> Kelola
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Total Kategori -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Kategori
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $categoryCount }} Kategori
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('categories.index') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-tags fa-sm"></i> Kelola
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Berita -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Berita
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $articleCount }} Artikel
                        </div>
                        <div class="mt-2">
                            <a href="{{ route('articles.index') }}" class="btn btn-info btn-sm text-white">
                                <i class="fas fa-newspaper fa-sm"></i> Kelola
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-newspaper fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection