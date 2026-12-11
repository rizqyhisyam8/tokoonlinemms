@extends('layouts.app')

@section('title', 'Master Data Produk')

@section('breadcrumb')
  <li class="breadcrumb-item active">Produk</li>
@endsection

@section('content')
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">Daftar Produk</h3>
      <div class="ml-auto">
        <x-produk.form-produk :categories="$categories" />
      </div>
    </div>

    <div class="card-body">
      @if ($categories->isEmpty())
        <div class="alert alert-warning mb-3">
          Belum ada kategori. Tambahkan <a href="{{ route('master-data.kategori.index') }}" class="alert-link">Kategori</a> terlebih dahulu sebelum menambah produk.
        </div>
      @endif

      <table id="table2" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th style="width: 50px;">No</th>
            <th style="width: 80px;">Gambar</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th style="width: 150px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($products as $index => $item)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td class="text-center">
                @if ($item->gambar)
                  <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_produk }}" class="img-thumbnail" style="width: 56px; height: 56px; object-fit: cover;">
                @else
                  <span class="text-muted"><i class="fas fa-image fa-2x"></i></span>
                @endif
              </td>
              <td>{{ $item->nama_produk }}</td>
              <td>{{ $item->category->nama_kategori ?? '-' }}</td>
              <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
              <td>
                @if ($item->stok === 0)
                  <span class="badge badge-danger">Habis (0)</span>
                @elseif ($item->stok <= 5)
                  <span class="badge badge-warning">{{ $item->stok }}</span>
                @else
                  <span class="badge badge-success">{{ $item->stok }}</span>
                @endif
              </td>
              <td>
                <div class="d-flex align-items-center" style="gap: 6px;">
                  <x-produk.form-produk :id="$item->id" :categories="$categories" />
                  <form action="{{ route('master-data.produk.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                      <i class="fas fa-trash"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
