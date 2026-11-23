@extends('layouts.bakery-admin')

@section('title', 'Manajemen Menu')
@section('topbar_title', 'Manajemen Menu')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> Periksa kembali inputan Anda:
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Menu Bakery</h4>
            <p class="text-muted small mb-0">Kelola stok dan harga menu roti dan kue Anda.</p>
        </div>
        <button type="button" class="btn text-white fw-semibold px-4 py-2 rounded-3" style="background-color: #D92648;" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
            <i class="bi bi-plus-lg me-1"></i> Tambah Menu
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead class="table-light">
                <tr class="text-muted small">
                    <th class="py-3 ps-3">No</th>
                    <th class="py-3">Foto</th>
                    <th class="py-3">Nama Menu</th>
                    <th class="py-3">Kategori</th>
                    <th class="py-3">Harga</th>
                    <th class="py-3">Stok</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $item)
                <tr>
                    <td class="ps-3 text-muted">{{ $index + 1 }}</td>
                    <td>
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="rounded-3 object-fit-cover" width="48" height="48">
                        @else
                            <div class="rounded-3 bg-light d-flex align-items-center justify-content-center text-muted" style="width: 48px; height: 48px;">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-semibold text-dark">{{ $item->name }}</td>
                    <td class="text-muted">{{ $item->category->name ?? '-' }}</td>
                    <td class="fw-medium">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td>{{ $item->stock }}</td>
                    <td>
                        @if($item->status === 'Aktif')
                            <span class="badge rounded-pill px-3 py-2 fw-medium" style="background-color: #DCFCE7; color: #15803D;">Aktif</span>
                        @else
                            <span class="badge rounded-pill px-3 py-2 fw-medium bg-secondary-subtle text-secondary">Nonaktif</span>
                        @endif
                    </td>
                  <td class="text-end pe-3 text-nowrap">
    <div class="d-inline-flex align-items-center gap-1">
        <button type="button" class="btn btn-sm btn-info text-white fw-semibold px-3 rounded-2" data-bs-toggle="modal" data-bs-target="#modalEditMenu{{ $item->id }}">
            Edit
        </button>
        <form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Yakin ingin menghapus menu {{ $item->name }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger fw-semibold px-3 rounded-2">
                Hapus
            </button>
        </form>
    </div>
</td>
                </tr>

                <!-- Modal Edit Menu -->
                <div class="modal fade" id="modalEditMenu{{ $item->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title fw-bold">Edit Menu Bakery</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="{{ route('admin.menu.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Nama Menu</label>
                                        <input type="text" name="name" class="form-control rounded-3" value="{{ $item->name }}" required>
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Kategori</label>
                                            <select name="category_id" class="form-select rounded-3" required>
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Status</label>
                                            <select name="status" class="form-select rounded-3" required>
                                                <option value="Aktif" {{ $item->status === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                                <option value="Nonaktif" {{ $item->status === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Harga (Rp)</label>
                                            <input type="number" name="price" class="form-control rounded-3" value="{{ $item->price }}" min="0" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Stok</label>
                                            <input type="number" name="stock" class="form-control rounded-3" value="{{ $item->stock }}" min="0" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Foto Produk (Opsional)</label>
                                        <input type="file" name="image" class="form-control rounded-3" accept="image/*">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label small fw-semibold">Deskripsi</label>
                                        <textarea name="description" class="form-control rounded-3" rows="2">{{ $item->description }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn text-white rounded-3 px-4" style="background-color: #D92648;">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">Belum ada data menu bakery. Klik <strong>+ Tambah Menu</strong> untuk menambahkan produk pertama.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Menu -->
<div class="modal fade" id="modalTambahMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Tambah Menu Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Menu</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: Croissant Butter" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori</label>
                            <select name="category_id" class="form-select rounded-3" required>
                                <option value="" disabled selected>Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" class="form-select rounded-3" required>
                                <option value="Aktif" selected>Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control rounded-3" placeholder="22000" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Stok</label>
                            <input type="number" name="stock" class="form-control rounded-3" placeholder="35" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Foto Produk</label>
                        <input type="file" name="image" class="form-control rounded-3" accept="image/*">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Deskripsi</label>
                        <textarea name="description" class="form-control rounded-3" rows="2" placeholder="Deskripsi singkat menu..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white rounded-3 px-4" style="background-color: #D92648;">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
