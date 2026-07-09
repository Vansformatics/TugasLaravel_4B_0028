@extends('master')

@section('title', 'Dashboard Berita')

@section('body') <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div>
            <h1 class="h2 fw-bold text-dark m-0">Dashboard Berita - Kabar Burung</h1>
            <p class="text-muted m-0">Kelola dan lihat berita internal yang tersedia</p>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold">
                <i class="bi bi-box-arrow-right"></i> Keluar Sistem
            </button>
        </form>
    </div>

    <div class="row g-4">
        @php $posts = \App\Models\Post::latest()->get(); @endphp
        
        @forelse($posts as $post)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0 overflow-hidden">
                    @if($post->image)
                        <img src="{{ $post->image }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary text-uppercase font-monospace" style="font-size: 0.75rem;">
                                    {{ $post->category }}
                                </span>
                            </div>
                            <h5 class="card-title fw-bold text-dark mb-2">{{ $post->title }}</h5>
                            <p class="card-text text-muted small flex-grow-1">
                                {{ Str::limit($post->content, 120, '...') }}
                            </p>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 pt-0 pb-3 px-3 d-flex justify-content-between align-items-center text-muted card-text small">
                        <span>Penerbit: <strong>{{ $post->publisher }}</strong></span>
                        <small>{{ $post->created_at->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-4" role="alert">
                    Belum ada data postingan berita di database.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection