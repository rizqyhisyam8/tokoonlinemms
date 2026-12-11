@extends('layouts.app')

@section('title', 'Master Data Kategori')

@section('breadcrumb')
  <li class="breadcrumb-item active">Kategori</li>
@endsection

@section('content')
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">Daftar Kategori Produk</h3>
      <div class="ml-auto">
        <x-kategori.form-kategori />
      </div>
    </div>

    <div class="card-body">
      <table id="table2" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th style="width: 50px;">No</th>
            <th>Nama Kategori</th>
            <th>Slug</th>
            <th>Deskripsi</th>
            <th>Jumlah Produk</th>
            <th style="width: 150px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($categories as $index => $item)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ $item->nama_kategori }}</td>
              <td><code>{{ $item->slug }}</code></td>
              <td>{{ $item->deskripsi ?: '-' }}</td>
              <td>{{ $item->products_count }}</td>
              <td>
                <div class="d-flex align-items-center" style="gap: 6px;">
                  <x-kategori.form-kategori :id="$item->id" />
                  <form action="{{ route('master-data.kategori.destroy', $item->id) }}" method="POST" class="d-inline form-hapus">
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
