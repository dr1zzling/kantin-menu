<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kantin - Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="bg-light">

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold">Daftar Produk Kantin</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
      + Tambah Produk
    </button>
  </div>

  {{-- Notifikasi sukses --}}
  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @php
    $kategoriList = ['makanan', 'minuman', 'snack', 'lainnya'];
  @endphp

  {{-- Tombol Filter Kategori --}}
  <div class="text-center mb-4">
    <button class="btn btn-outline-primary filter-btn" data-kategori="semua">Semua</button>
    @foreach($kategoriList as $kategori)
      <button class="btn btn-outline-primary filter-btn" data-kategori="{{ $kategori }}">
        {{ ucfirst($kategori) }}
      </button>
    @endforeach
  </div>

  {{-- Container produk --}}
  <div id="produk-container">
    @foreach($kategoriList as $kategori)
      <h3 class="mt-4 text-capitalize border-bottom pb-2">{{ ucfirst($kategori) }}</h3>
      <div class="row">
        @forelse($products->where('kategori', $kategori) as $product)
          <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm">
              @if($product->gambar)
                <img src="{{ asset('foto/' . $product->gambar) }}" 
                     class="card-img-top object-fit-cover" style="height:180px;"
                     alt="{{ $product->nama_product }}">
              @else
                <img src="{{ asset('foto/default.png') }}" 
                     class="card-img-top object-fit-cover" style="height:180px;" 
                     alt="Gambar default">
              @endif

              <div class="card-body">
                <h5 class="card-title">{{ $product->nama_product }}</h5>
                <p class="text-muted small">{{ $product->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                <p class="fw-bold mb-1">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                <span class="badge bg-info text-dark">{{ $product->kategori }}</span>
                <p class="mt-2 mb-0">Stok: {{ $product->stok }}</p>
              </div>

              <div class="card-footer d-flex justify-content-between">
                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal{{ $product->id }}">Edit</button>
                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $product->id }}">Hapus</button>
              </div>
            </div>
          </div>

          {{-- Modal Edit --}}
          <div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content">
                <form action="{{ route('products.update', $product->id) }}" method="POST">
                  @csrf
                  @method('PUT')
                  <div class="modal-header">
                    <h5 class="modal-title">Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="mb-3">
                      <label>Nama Produk</label>
                      <input type="text" name="nama_product" class="form-control" value="{{ $product->nama_product }}" required>
                    </div>
                    <div class="mb-3">
                      <label>Kategori</label>
                      <select name="kategori" class="form-control" required>
                        @foreach($kategoriList as $item)
                          <option value="{{ $item }}" {{ $product->kategori == $item ? 'selected' : '' }}>
                            {{ ucfirst($item) }}
                          </option>
                        @endforeach
                      </select>
                    </div>
                    <div class="mb-3">
                      <label>Deskripsi</label>
                      <textarea name="deskripsi" class="form-control">{{ $product->deskripsi }}</textarea>
                    </div>
                    <div class="mb-3">
                      <label>Stok</label>
                      <input type="number" name="stok" class="form-control" value="{{ $product->stok }}" required>
                    </div>
                    <div class="mb-3">
                      <label>Harga</label>
                      <input type="number" name="harga" class="form-control" value="{{ $product->harga }}" required>
                    </div>
                    <div class="mb-3">
                      <label>Nama File Gambar</label>
                      <input type="text" name="gambar" class="form-control" value="{{ $product->gambar }}" placeholder="contoh: teh_botol.jpg">
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Update</button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          {{-- Modal Hapus --}}
          <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content">
                <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Hapus Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus <strong>{{ $product->nama_product }}</strong>?</p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        @empty
          <p class="text-muted fst-italic">Belum ada produk di kategori ini.</p>
        @endforelse
      </div>
    @endforeach
  </div>
</div>

{{-- Modal Tambah Produk --}}
<div class="modal fade" id="createModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Produk Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_product" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
              @foreach($kategoriList as $item)
                <option value="{{ $item }}">{{ ucfirst($item) }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"></textarea>
          </div>
          <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Nama File Gambar</label>
            <input type="text" name="gambar" class="form-control" placeholder="contoh: teh_botol.jpg">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Script AJAX Filter --}}
<script>
$(function(){
  $('.filter-btn').on('click', function(){
    let kategori = $(this).data('kategori');

    $.ajax({
      url: "{{ route('products.index') }}",
      type: "GET",
      data: { kategori: kategori },
      success: function(res){
        $('#produk-container').html(res.html);
        $('.filter-btn').removeClass('btn-primary').addClass('btn-outline-primary');
        $('[data-kategori="'+kategori+'"]').removeClass('btn-outline-primary').addClass('btn-primary');
      },
      error: function(){
        alert('Terjadi kesalahan saat memuat data.');
      }
    });
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
