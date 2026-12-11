<div>
  <button
    type="button"
    class="btn {{ $id ? 'btn-sm btn-warning' : 'btn-primary' }}"
    data-toggle="modal"
    data-target="#modalProduk{{ $id ?? 'Tambah' }}"
  >
    @if ($id)
      <i class="fas fa-edit"></i> Edit
    @else
      <i class="fas fa-plus mr-1"></i> Tambah Produk
    @endif
  </button>

  <div class="modal fade" id="modalProduk{{ $id ?? 'Tambah' }}" tabindex="-1" role="dialog" aria-labelledby="labelModalProduk{{ $id ?? 'Tambah' }}" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <form action="{{ route('master-data.produk.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="id" value="{{ $id }}">

          <div class="modal-header">
            <h5 class="modal-title" id="labelModalProduk{{ $id ?? 'Tambah' }}">
              {{ $id ? 'Edit Produk' : 'Tambah Produk Baru' }}
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>

          <div class="modal-body text-left">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="nama_produk_{{ $id ?? 'tambah' }}">Nama Produk <span class="text-danger">*</span></label>
                  <input
                    type="text"
                    id="nama_produk_{{ $id ?? 'tambah' }}"
                    name="nama_produk"
                    class="form-control"
                    value="{{ $namaProduk }}"
                    placeholder="Contoh: Mouse Wireless"
                    required
                  >
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="category_id_{{ $id ?? 'tambah' }}">Kategori <span class="text-danger">*</span></label>
                  <select id="category_id_{{ $id ?? 'tambah' }}" name="category_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                      <option value="{{ $category->id }}" {{ $categoryId === $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="harga_{{ $id ?? 'tambah' }}">Harga (Rp) <span class="text-danger">*</span></label>
                  <input
                    type="number"
                    id="harga_{{ $id ?? 'tambah' }}"
                    name="harga"
                    class="form-control"
                    value="{{ $harga }}"
                    min="0"
                    required
                  >
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label for="stok_{{ $id ?? 'tambah' }}">Stok <span class="text-danger">*</span></label>
                  <input
                    type="number"
                    id="stok_{{ $id ?? 'tambah' }}"
                    name="stok"
                    class="form-control"
                    value="{{ $stok }}"
                    min="0"
                    required
                  >
                </div>
              </div>
            </div>

            <div class="form-group">
              <label for="deskripsi_produk_{{ $id ?? 'tambah' }}">Deskripsi</label>
              <textarea
                id="deskripsi_produk_{{ $id ?? 'tambah' }}"
                name="deskripsi"
                class="form-control"
                rows="3"
                placeholder="Deskripsi produk (opsional)"
              >{{ $deskripsi }}</textarea>
            </div>

            <div class="form-group mb-0">
              <label for="gambar_{{ $id ?? 'tambah' }}">Gambar Produk (JPG/PNG/WEBP, maks 2 MB)</label>
              <input
                type="file"
                id="gambar_{{ $id ?? 'tambah' }}"
                name="gambar"
                class="form-control-file"
                accept="image/jpeg,image/png,image/webp"
              >
              @if ($gambar)
                <div class="mt-2">
                  <small class="text-muted d-block mb-1">Gambar saat ini:</small>
                  <img src="{{ asset('storage/' . $gambar) }}" alt="{{ $namaProduk }}" class="img-thumbnail" style="max-height: 90px;">
                </div>
              @endif
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
