<div>
  <button
    type="button"
    class="btn {{ $id ? 'btn-sm btn-warning' : 'btn-primary' }}"
    data-toggle="modal"
    data-target="#modalKategori{{ $id ?? 'Tambah' }}"
  >
    @if ($id)
      <i class="fas fa-edit"></i> Edit
    @else
      <i class="fas fa-plus mr-1"></i> Tambah Kategori
    @endif
  </button>

  <div class="modal fade" id="modalKategori{{ $id ?? 'Tambah' }}" tabindex="-1" role="dialog" aria-labelledby="labelModalKategori{{ $id ?? 'Tambah' }}" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form action="{{ route('master-data.kategori.store') }}" method="POST">
          @csrf
          <input type="hidden" name="id" value="{{ $id }}">

          <div class="modal-header">
            <h5 class="modal-title" id="labelModalKategori{{ $id ?? 'Tambah' }}">
              {{ $id ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
            </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>

          <div class="modal-body text-left">
            <div class="form-group">
              <label for="nama_kategori_{{ $id ?? 'tambah' }}">Nama Kategori <span class="text-danger">*</span></label>
              <input
                type="text"
                id="nama_kategori_{{ $id ?? 'tambah' }}"
                name="nama_kategori"
                class="form-control"
                value="{{ $namaKategori }}"
                placeholder="Contoh: Elektronik, Pakaian"
                required
              >
            </div>

            <div class="form-group mb-0">
              <label for="deskripsi_kategori_{{ $id ?? 'tambah' }}">Deskripsi</label>
              <textarea
                id="deskripsi_kategori_{{ $id ?? 'tambah' }}"
                name="deskripsi"
                class="form-control"
                rows="3"
                placeholder="Deskripsi singkat kategori (opsional)"
              >{{ $deskripsi }}</textarea>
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
