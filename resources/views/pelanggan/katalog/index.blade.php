@extends('layouts.pelanggan')

@section('title', 'Katalog Produk')

@section('content')
  <div class="card mb-4">
    <div class="card-body">
      <form action="{{ route('katalog.index') }}" method="GET" class="row align-items-end">
        <div class="col-md-5 mb-2 mb-md-0">
          <label for="filter_q" class="small font-weight-bold">Cari Produk</label>
          <input type="text" id="filter_q" name="q" value="{{ $keyword }}" class="form-control" placeholder="Ketik nama produk...">
        </div>
        <div class="col-md-4 mb-2 mb-md-0">
          <label for="filter_kategori" class="small font-weight-bold">Kategori</label>
          <select id="filter_kategori" name="kategori" class="form-control">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
              <option value="{{ $category->slug }}" {{ $kategoriSlug === $category->slug ? 'selected' : '' }}>
                {{ $category->nama_kategori }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3 d-flex" style="gap: 8px;">
          <button type="submit" class="btn btn-primary flex-fill">
            <i class="fas fa-search mr-1"></i> Filter
          </button>
          @if ($keyword || $kategoriSlug)
            <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">Reset</a>
          @endif
        </div>
      </form>
    </div>
  </div>

  <div class="row">
    @forelse ($products as $product)
      <div class="col-sm-6 col-md-4 col-lg-3 mb-4 d-flex">
        <div class="card w-100 d-flex flex-column">
          <div class="bg-light d-flex align-items-center justify-content-center" style="height: 180px; overflow: hidden;">
            @if ($product->gambar)
              <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="w-100 h-100" style="object-fit: cover;">
            @else
              <i class="fas fa-box-open fa-3x text-muted"></i>
            @endif
          </div>

          <div class="card-body d-flex flex-column">
            <small class="text-muted mb-1">{{ $product->category->nama_kategori ?? 'Umum' }}</small>
            <h5 class="card-title font-weight-bold mb-2">{{ $product->nama_produk }}</h5>
            <p class="card-text text-muted small flex-grow-1">
              {{ \Illuminate\Support\Str::limit($product->deskripsi ?: 'Tidak ada deskripsi.', 70) }}
            </p>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="font-weight-bold text-primary">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
              <small class="{{ $product->stok > 0 ? 'text-success' : 'text-danger' }}">
                {{ $product->stok > 0 ? 'Stok: ' . $product->stok : 'Habis' }}
              </small>
            </div>

            @if ($product->stok > 0)
              <form action="{{ route('pelanggan.keranjang.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="qty" value="1">
                <button type="submit" class="btn btn-primary btn-block btn-sm">
                  <i class="fas fa-cart-plus mr-1"></i> Tambah ke Keranjang
                </button>
              </form>
            @else
              <button type="button" class="btn btn-secondary btn-block btn-sm" disabled>Stok Habis</button>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="card">
          <div class="card-body text-center py-5 text-muted">
            <i class="fas fa-store-slash fa-3x mb-3"></i>
            <p class="mb-0">Belum ada produk yang tersedia untuk pencarian ini.</p>
          </div>
        </div>
      </div>
    @endforelse
  </div>

  <div class="d-flex justify-content-center mt-2">
    {{ $products->links() }}
  </div>
@endsection
