<div class="mb-3">
    <label for="nama_menu" class="form-label">Nama Makanan</label>
    <input type="text"
           name="nama_menu"
           id="nama_menu"
           class="form-control @error('nama_menu') is-invalid @enderror"
           value="{{ old('nama_menu', $menu->nama_menu ?? '') }}"
           placeholder="Masukkan nama makanan">

    @error('nama_menu')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kategori_id" class="form-label">Kategori</label>
    <select name="kategori_id"
            id="kategori_id"
            class="form-select @error('kategori_id') is-invalid @enderror">
        <option value="">-- Pilih Kategori --</option>

        @foreach ($kategori as $item)
            <option value="{{ $item->id }}"
                {{ old('kategori_id', $menu->kategori_id ?? '') == $item->id ? 'selected' : '' }}>
                {{ $item->nama_kategori }}
            </option>
        @endforeach
    </select>

    @error('kategori_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="harga" class="form-label">Harga</label>
    <input type="number"
           name="harga"
           id="harga"
           class="form-control @error('harga') is-invalid @enderror"
           value="{{ old('harga', $menu->harga ?? '') }}"
           placeholder="Masukkan harga">

    @error('harga')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="stok" class="form-label">Stok</label>
    <input type="number"
           name="stok"
           id="stok"
           class="form-control @error('stok') is-invalid @enderror"
           value="{{ old('stok', $menu->stok ?? '') }}"
           placeholder="Masukkan jumlah stok">

    @error('stok')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="gambar" class="form-label">Upload Gambar</label>
    <input type="file"
           name="gambar"
           id="gambar"
           class="form-control @error('gambar') is-invalid @enderror"
           accept="image/*">

    @error('gambar')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if ($menu->gambar)
        <img src="{{ $menu->gambar_url }}"
     alt="{{ $menu->nama_menu }}"
     class="img-thumbnail mt-2"
     style="max-height: 120px;">
    @endif
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Simpan
    </button>

    <a href="{{ route('admin.data-makanan.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>
</div>
